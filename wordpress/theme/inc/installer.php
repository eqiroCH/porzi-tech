<?php
/**
 * Einrichtung: creates pictures, pages, menus and settings from /seed, one small request at a time,
 * so shared hosting does not run into a time limit. Existing content is never overwritten: whatever
 * was created before carries the mark "pt_seed" and is skipped.
 */
defined( 'ABSPATH' ) || exit;

function pt_seed(): array {
	static $seed = null;
	return $seed ??= (array) json_decode( (string) file_get_contents( PT_DIR . '/seed/seed.json' ), true );
}

/** Post created for a seed key, e.g. "media:demoturm" or "page:automation-de" */
function pt_seed_id( string $key ): int {
	$found = get_posts( array( 'post_type' => array( 'attachment', 'page', 'wp_block' ), 'post_status' => 'any', 'meta_key' => 'pt_seed', 'meta_value' => $key, 'fields' => 'ids', 'numberposts' => 1, 'no_found_rows' => true ) );
	return (int) ( $found[0] ?? 0 );
}

/** Replaces "@media:x" and "@page:x" with the IDs on this website */
function pt_seed_resolve( $v ) {
	if ( is_array( $v ) ) {
		return array_map( 'pt_seed_resolve', $v );
	}
	return is_string( $v ) && str_starts_with( $v, '@' ) ? pt_seed_id( substr( $v, 1 ) ) : $v;
}

function pt_seed_content( array $blocks ): string {
	$out = '';
	foreach ( $blocks as $b ) {
		if ( isset( $b['html'] ) ) {
			$out .= $b['html'] . "\n\n";
			continue;
		}
		$out .= get_comment_delimited_block_content( $b['name'], pt_seed_resolve( $b['attrs'] ), '' ) . "\n\n";
	}
	return trim( $out );
}

function pt_seed_media( array $m ): void {
	if ( pt_seed_id( 'media:' . $m['key'] ) ) {
		return;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	$name   = basename( $m['file'] );
	// Written directly, because WordPress refuses SVG uploads; these files come with the theme
	$upload = wp_upload_dir();
	if ( $upload['error'] ) {
		throw new RuntimeException( $upload['error'] );
	}
	$path = $upload['path'] . '/' . wp_unique_filename( $upload['path'], $name );
	if ( ! copy( PT_DIR . '/seed/media/' . $m['file'], $path ) ) {
		throw new RuntimeException( "$name konnte nicht kopiert werden" );
	}
	$types = array( 'svg' => 'image/svg+xml', 'webp' => 'image/webp', 'png' => 'image/png', 'mp4' => 'video/mp4', 'webm' => 'video/webm', 'pdf' => 'application/pdf' );
	$id    = wp_insert_attachment( array(
		'post_title'     => $m['title'],
		'post_mime_type' => $types[ pathinfo( $name, PATHINFO_EXTENSION ) ],
		'post_status'    => 'inherit',
	), $path, 0, true );
	if ( is_wp_error( $id ) ) {
		throw new RuntimeException( $id->get_error_message() );
	}
	if ( str_ends_with( $name, '.svg' ) ) {
		wp_update_attachment_metadata( $id, array( 'width' => $m['w'], 'height' => $m['h'], 'file' => _wp_relative_upload_path( $path ) ) );
	} else {
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $path ) );
	}
	if ( ! empty( $m['alt'] ) ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $m['alt'] );
	}
	// Last, so a file that failed halfway is tried again
	update_post_meta( $id, 'pt_seed', 'media:' . $m['key'] );
}

/** Empty pages first: the texts link to each other and need the IDs */
function pt_seed_pages(): void {
	$seed = pt_seed();
	foreach ( $seed['pages'] as $p ) {
		if ( pt_seed_id( 'page:' . $p['key'] ) ) {
			continue;
		}
		$id = wp_insert_post( array(
			'post_type'   => 'page',
			'post_status' => 'draft',
			'post_title'  => wp_slash( $p['title'] ),
			'post_name'   => $p['slug'],
			'post_parent' => $p['parent'] ? pt_seed_id( 'page:' . $p['parent'] ) : 0,
			'menu_order'  => $p['order'],
			'meta_input'  => array( 'pt_seed' => 'page:' . $p['key'], 'pt_title' => $p['metaTitle'], 'pt_description' => $p['metaDescription'] ),
		), true );
		if ( is_wp_error( $id ) ) {
			throw new RuntimeException( $id->get_error_message() );
		}
		if ( 'home-en' === $p['key'] ) {
			update_option( 'pt_en_root', $id );
		}
	}
}

function pt_seed_texts(): void {
	$seed = pt_seed();
	foreach ( $seed['patterns'] as $p ) {
		if ( ! pt_seed_id( 'pattern:' . $p['key'] ) ) {
			wp_insert_post( array( 'post_type' => 'wp_block', 'post_status' => 'publish', 'post_title' => $p['title'], 'post_content' => wp_slash( pt_seed_content( $p['blocks'] ) ), 'meta_input' => array( 'pt_seed' => 'pattern:' . $p['key'] ) ) );
		}
	}
	foreach ( $seed['pages'] as $p ) {
		$id = pt_seed_id( 'page:' . $p['key'] );
		if ( ! $id || 'draft' !== get_post_status( $id ) || '' !== get_post_field( 'post_content', $id ) ) {
			continue;
		}
		wp_update_post( array( 'ID' => $id, 'post_status' => 'publish', 'post_name' => $p['slug'], 'post_content' => wp_slash( pt_seed_content( $p['blocks'] ) ) ) );
	}
	foreach ( $seed['pages'] as $p ) {
		$id = pt_seed_id( 'page:' . $p['key'] );
		if ( $id && ! get_post_meta( $id, 'pt_translation', true ) ) {
			update_post_meta( $id, 'pt_translation', pt_seed_id( 'page:' . $p['translation'] ) );
		}
	}
}

function pt_seed_menus(): void {
	$locations = get_nav_menu_locations();
	foreach ( pt_seed()['menus'] as $location => $m ) {
		if ( ! empty( $locations[ $location ] ) && wp_get_nav_menu_object( $locations[ $location ] ) ) {
			continue;
		}
		$old  = wp_get_nav_menu_object( $m['title'] );
		$menu = $old ? $old->term_id : wp_create_nav_menu( $m['title'] );
		if ( is_wp_error( $menu ) ) {
			throw new RuntimeException( $menu->get_error_message() );
		}
		if ( ! $old ) {
			foreach ( $m['items'] as $i => $it ) {
				wp_update_nav_menu_item( $menu, 0, array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => pt_seed_id( 'page:' . $it[0] ), 'menu-item-title' => $it[1], 'menu-item-status' => 'publish', 'menu-item-position' => $i + 1 ) );
			}
		}
		$locations[ $location ] = $menu;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
}

function pt_seed_settings(): void {
	$home = pt_seed_id( 'page:home-de' );
	if ( ! $home || 'publish' !== get_post_status( $home ) ) {
		throw new RuntimeException( 'Die Startseite fehlt oder liegt im Papierkorb' );
	}
	if ( get_option( 'pt_setup_done' ) ) {
		return; // A second run only adds missing content, settings stay as they are
	}
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home );
	update_option( 'pt_en_root', pt_seed_id( 'page:home-en' ) );
	update_option( 'pt_company', get_option( 'pt_company', array() ) + pt_seed()['options'] + array( 'agb' => wp_make_link_relative( (string) wp_get_attachment_url( pt_seed_id( 'media:agb' ) ) ) ) );
	update_option( 'blogname', 'Porzi Tech GmbH' );
	update_option( 'blogdescription', '' );
	update_option( 'timezone_string', 'Europe/Zurich' );
	update_option( 'date_format', 'j. F Y' );
	update_option( 'time_format', 'H:i' );
	update_option( 'default_comment_status', 'closed' );
	update_option( 'default_ping_status', 'closed' );

	// Sample post and page of a new WordPress go to the trash, unless someone has edited them
	foreach ( array( 1, 2 ) as $id ) {
		$p = get_post( $id );
		if ( $p && in_array( $p->post_name, array( 'hello-world', 'hallo-welt', 'sample-page', 'beispiel-seite' ), true ) && $p->post_date === $p->post_modified ) {
			wp_trash_post( $id );
		}
	}

	global $wp_rewrite;
	$wp_rewrite->set_permalink_structure( '/%postname%/' );
	require_once ABSPATH . 'wp-admin/includes/misc.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	flush_rewrite_rules();
	if ( got_mod_rewrite() ) {
		insert_with_markers( get_home_path() . '.htaccess', 'Porzi Tech Cache', array(
			'<IfModule mod_expires.c>',
			'ExpiresActive On',
			'ExpiresByType text/css "access plus 1 year"',
			'ExpiresByType application/javascript "access plus 1 year"',
			'ExpiresByType text/javascript "access plus 1 year"',
			'ExpiresByType font/woff2 "access plus 1 year"',
			'ExpiresByType image/webp "access plus 1 month"',
			'ExpiresByType image/png "access plus 1 month"',
			'ExpiresByType image/svg+xml "access plus 1 month"',
			'ExpiresByType video/mp4 "access plus 1 month"',
			'ExpiresByType video/webm "access plus 1 month"',
			'</IfModule>',
			'<IfModule mod_deflate.c>',
			'<IfModule mod_filter.c>',
			'AddOutputFilterByType DEFLATE text/html text/css application/javascript text/javascript image/svg+xml',
			'</IfModule>',
			'</IfModule>',
		) );
	}
	update_option( 'pt_setup_done', PT_VERSION );
}

/** All steps in order: one per file, then pages, texts, menus, settings */
function pt_seed_steps(): array {
	$steps = array();
	foreach ( pt_seed()['media'] as $m ) {
		$steps[] = array( $m['title'], fn() => pt_seed_media( $m ) );
	}
	$steps[] = array( 'Seiten', 'pt_seed_pages' );
	$steps[] = array( 'Texte', 'pt_seed_texts' );
	$steps[] = array( 'Menüs', 'pt_seed_menus' );
	$steps[] = array( 'Einstellungen', 'pt_seed_settings' );
	return $steps;
}

add_action( 'wp_ajax_pt_setup', function () {
	check_ajax_referer( 'pt_setup' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( 'Dafür braucht es ein Administrator-Konto.' );
	}
	$steps = pt_seed_steps();
	$i     = absint( $_POST['step'] ?? 0 );
	if ( ! isset( $steps[ $i ] ) ) {
		wp_send_json_error( 'Unbekannter Schritt' );
	}
	try {
		$steps[ $i ][1]();
	} catch ( Throwable $e ) {
		wp_send_json_error( $steps[ $i ][0] . ': ' . $e->getMessage() );
	}
	wp_send_json_success( array( 'label' => $steps[ $i ][0] ) );
} );

add_action( 'admin_notices', function () {
	if ( ! get_option( 'pt_setup_done' ) && current_user_can( 'manage_options' ) && 'porzi-tech_page_porzi-tech-setup' !== get_current_screen()->id ) {
		echo '<div class="notice notice-info"><p><strong>Porzi Tech:</strong> Das Theme ist aktiv, die Inhalte fehlen noch. <a href="' . esc_url( admin_url( 'admin.php?page=porzi-tech-setup' ) ) . '">Jetzt einrichten</a></p></div>';
	}
} );

function pt_setup_page(): void {
	$done = get_option( 'pt_setup_done' );
	?>
	<div class="wrap">
		<h1>Einrichtung</h1>
		<p>Legt alle Seiten auf Deutsch und Englisch an, dazu Bilder, Videos, Menüs und Firmendaten. Dauert etwa eine Minute.</p>
		<p>Bestehende Inhalte werden nicht überschrieben. Die Startseite, der Name der Website und die Form der Adressen (Permalinks) werden eingestellt.</p>
		<?php if ( $done ) : ?>
			<div class="notice notice-success inline"><p>Die Einrichtung ist gelaufen. Nochmals starten ergänzt nur, was fehlt.</p></div>
		<?php endif; ?>
		<p><button type="button" class="button button-primary button-hero" id="pt-go"><?php echo $done ? 'Fehlendes ergänzen' : 'Inhalte einrichten'; ?></button></p>
		<progress id="pt-bar" max="<?php echo count( pt_seed_steps() ); ?>" value="0" style="width:100%;max-width:480px" hidden></progress>
		<p id="pt-msg" role="status"></p>
	</div>
	<script>
	document.getElementById('pt-go').addEventListener('click', async function () {
		const bar = document.getElementById('pt-bar'), msg = document.getElementById('pt-msg'), home = <?php echo wp_json_encode( home_url( '/' ) ); ?>;
		this.disabled = true; bar.hidden = false;
		for (let i = 0; i < bar.max; i++) {
			let r;
			try {
				const res = await fetch(ajaxurl, { method: 'POST', body: new URLSearchParams({ action: 'pt_setup', step: i, _ajax_nonce: <?php echo wp_json_encode( wp_create_nonce( 'pt_setup' ) ); ?> }) });
				r = await res.json();
			} catch (e) { r = { success: false, data: 'Der Server hat nicht richtig geantwortet.' }; }
			if (!r.success) {
				msg.textContent = 'Angehalten bei Schritt ' + (i + 1) + '. ' + r.data + ' Nochmals klicken macht dort weiter.';
				this.disabled = false; return;
			}
			bar.value = i + 1; msg.textContent = r.data.label;
		}
		msg.innerHTML = '<strong>Fertig.</strong> <a href="' + home + '">Website ansehen</a>';
	});
	</script>
	<?php
}
