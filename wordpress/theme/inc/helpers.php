<?php
/** Small pieces used by several blocks: pictures, clips, overline, arrow, logo, contact tiles. */
defined( 'ABSPATH' ) || exit;

/** Text with line breaks kept */
function pt_text( $s ): string {
	return nl2br( esc_html( trim( (string) $s ) ), false );
}

/** Lines of a multi-line field */
function pt_lines( $s ): array {
	return array_values( array_filter( array_map( 'trim', explode( "\n", (string) $s ) ), 'strlen' ) );
}

/** Attributes for an element that fades in on scroll; $i staggers neighbours */
function pt_reveal( int $i = 0 ): string {
	return $i ? ' data-reveal style="--d:' . $i . '"' : ' data-reveal';
}

function pt_page_url( $id ): string {
	return $id ? (string) get_permalink( (int) $id ) : '';
}

/** A picture field: array( id, alt, x, y ) with the focal point from 0 to 1 */
function pt_img( $img, string $class = '', array $o = array() ): string {
	$id = (int) ( $img['id'] ?? 0 );
	if ( ! $id ) {
		return '';
	}
	$eager = ! empty( $o['eager'] );
	return wp_get_attachment_image( $id, 'full', false, array(
		'class'         => $class,
		'alt'           => $o['alt'] ?? ( $img['alt'] ?? '' ),
		'style'         => sprintf( 'object-position:%d%% %d%%', round( 100 * (float) ( $img['x'] ?? .5 ) ), round( 100 * (float) ( $img['y'] ?? .5 ) ) ) . ( $o['style'] ?? '' ),
		'sizes'         => $o['sizes'] ?? '100vw',
		'loading'       => $eager ? 'eager' : 'lazy',
		'fetchpriority' => $eager ? 'high' : 'auto',
		'decoding'      => 'async',
	) );
}

function pt_hex( $img, string $class = '', array $o = array(), int $delay = 0, bool $drift = false ): string {
	$html = pt_img( $img, $drift ? 'drift' : '', $o );
	return $html ? '<div class="hex ' . esc_attr( $class ) . '"><div data-shutter class="h-full w-full" style="--d:' . $delay . '">' . $html . '</div></div>' : '';
}

/** A clip field: array( mp4, webm, poster, alt ). Loads only near the screen, see site.js */
function pt_clip( $v, string $class = '' ): string {
	$mp4  = wp_get_attachment_url( (int) ( $v['mp4'] ?? 0 ) );
	$webm = wp_get_attachment_url( (int) ( $v['webm'] ?? 0 ) );
	if ( ! $mp4 && ! $webm ) {
		return '';
	}
	$poster = wp_get_attachment_image_src( (int) ( $v['poster'] ?? 0 ), 'full' );
	$out    = sprintf(
		'<video data-loop class="%s"%s muted loop playsinline preload="none" disablepictureinpicture role="img" aria-label="%s">',
		esc_attr( $class ),
		$poster ? sprintf( ' width="%d" height="%d" poster="%s"', $poster[1], $poster[2], esc_url( $poster[0] ) ) : '',
		esc_attr( $v['alt'] ?? '' )
	);
	$out .= $webm ? '<source src="' . esc_url( $webm ) . '" type="video/webm">' : '';
	$out .= $mp4 ? '<source src="' . esc_url( $mp4 ) . '" type="video/mp4">' : '';
	return $out . '</video>';
}

function pt_overline( $text, bool $dark = false ): string {
	return '' === trim( (string) $text ) ? '' : '<p class="mb-5 flex items-center gap-2.5 font-display text-small font-bold uppercase tracking-[0.16em] '
		. ( $dark ? 'text-accent-pale' : 'text-accent-strong' ) . '"><span class="hex-dot" aria-hidden="true"></span>' . esc_html( $text ) . '</p>';
}

function pt_arrow(): string {
	return '<svg viewBox="0 0 20 20" width="20" height="20" fill="none" aria-hidden="true" class="transition-transform duration-200 group-hover:translate-x-1"><path d="M3 10h13M11 5l5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="square"/></svg>';
}

function pt_text_link( string $url, $label, bool $dark = false ): string {
	return $url && $label ? '<a href="' . esc_url( $url ) . '" class="group inline-flex items-center gap-2 font-display font-bold ' . ( $dark ? 'text-accent-pale' : 'text-accent-strong' )
		. '"><span class="link">' . esc_html( $label ) . '</span>' . pt_arrow() . '</a>' : '';
}

function pt_logo( bool $dark, string $layout, string $class ): string {
	static $n = 0, $l = null;
	$l ??= require PT_DIR . '/inc/logo.php';
	$id  = 'pt-logo-' . ( ++$n );
	$ink = $dark ? $l['BRAND_ON_DARK'] : $l['BRAND'];
	$out = '<svg viewBox="' . ( 'stacked' === $layout ? '34 26 172.6 104' : '49 26 391 73' ) . '" class="' . esc_attr( $class ) . '" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><defs>'
		. '<linearGradient id="' . $id . '" gradientUnits="userSpaceOnUse" x1="50.88" y1="0" x2="189.72" y2="0">';
	foreach ( $l[ $dark ? 'GRADIENT_DARK' : 'GRADIENT_LIGHT' ] as $s ) {
		$out .= '<stop offset="' . $s[0] . '" stop-color="' . $s[1] . '"/>';
	}
	$out .= '</linearGradient></defs><g fill="none" stroke="url(#' . $id . ')"><path d="' . $l['HEX'] . '" stroke-width="' . $l['HEX_STROKE'] . '" stroke-miterlimit="10"/>'
		. '<path d="' . $l['BARS'] . '" stroke-width="' . $l['BAR_STROKE'] . '"/></g><path d="' . $l['PT'] . '" fill="' . $ink . '"/>'
		. '<path d="' . $l['WORDMARK'] . '" fill="' . $ink . '"' . ( 'stacked' === $layout ? '' : ' transform="translate(204 62.52) scale(1.42) translate(-38.03 -118.11)"' ) . '/>';
	return $out . '</svg>';
}

/** Phone and email as two big targets, with the live office status (filled in by site.js) */
function pt_contact_actions( bool $dark ): string {
	$cell   = 'group flex min-h-[7.5rem] flex-col justify-between gap-6 p-6 md:p-8 transition-colors duration-200';
	$label  = 'flex items-center justify-between font-display text-small font-bold uppercase tracking-[0.14em] ';
	$status = array( 'hours' => array( array( pt_opt( 'h1_from' ), pt_opt( 'h1_to' ) ), array( pt_opt( 'h2_from' ), pt_opt( 'h2_to' ) ) ), 't' => pt_t( 'status' ) );
	ob_start();
	?>
	<div>
		<div class="grid gap-[3px] sm:grid-cols-2">
			<a href="<?php echo esc_attr( pt_phone_href() ); ?>" class="<?php echo $cell; ?> bg-accent text-white hover:bg-accent-strong">
				<span class="<?php echo $label; ?> text-white/80"><?php echo esc_html( pt_t( 'ui.call' ) ) . pt_arrow(); ?></span>
				<span class="font-display text-lead font-bold tracking-[-0.02em]"><?php echo esc_html( pt_opt( 'phone' ) ); ?></span>
			</a>
			<a href="mailto:<?php echo esc_attr( pt_opt( 'email' ) ); ?>" class="<?php echo $cell . ( $dark ? ' bg-night-2 text-on-night hover:bg-tint-1' : ' bg-paper-2 text-ink hover:bg-tint-5' ); ?>">
				<span class="<?php echo $label . ( $dark ? 'text-on-night-soft' : 'text-ink-soft' ); ?>"><?php echo esc_html( pt_t( 'ui.writeEmail' ) ) . pt_arrow(); ?></span>
				<span class="break-words font-display text-lead font-bold tracking-[-0.02em]"><?php echo esc_html( pt_opt( 'email' ) ); ?></span>
			</a>
		</div>
		<p class="mt-5 flex items-center gap-2.5 font-display text-small font-medium <?php echo $dark ? 'text-on-night-soft' : 'text-ink-soft'; ?>" aria-live="polite" data-status="<?php echo esc_attr( wp_json_encode( $status ) ); ?>">
			<span class="hex-dot opacity-60" aria-hidden="true"></span><span data-status-text>&nbsp;</span>
		</p>
	</div>
	<?php
	return ob_get_clean();
}

/** First block of a given type on a page, with its fields */
function pt_find_block( int $page, string $name ): ?array {
	static $cache = array();
	$cache[ $page ] ??= parse_blocks( (string) get_post_field( 'post_content', $page ) );
	foreach ( $cache[ $page ] as $b ) {
		if ( "pt/$name" === $b['blockName'] ) {
			return $b['attrs'];
		}
	}
	return null;
}

/**
 * Service pages of the current language, in page order: every page with the block "Leistungsumfang".
 * Cards on the home page, the footer and "Weitere Bereiche" are built from them, so a text is changed in one place only.
 */
function pt_services(): array {
	static $cache = array();
	$lang = pt_lang();
	if ( isset( $cache[ $lang ] ) ) {
		return $cache[ $lang ];
	}
	$out = array();
	foreach ( get_pages( array( 'sort_column' => 'menu_order,post_title' ) ) as $p ) {
		if ( ! has_block( 'pt/scope', $p ) || pt_page_lang( $p->ID ) !== $lang ) {
			continue;
		}
		$scope = pt_find_block( $p->ID, 'scope' );
		$out[] = array(
			'id'         => $p->ID,
			'title'      => get_the_title( $p ),
			'url'        => get_permalink( $p ),
			'lead'       => $scope['lead'] ?? '',
			'items'      => array_column( $scope['items'] ?? array(), 'title' ),
			'image'      => pt_find_block( $p->ID, 'page-header' )['image'] ?? array(),
			'industries' => pt_lines( pt_find_block( $p->ID, 'industry-list' )['items'] ?? '' ),
		);
	}
	return $cache[ $lang ] = $out;
}
