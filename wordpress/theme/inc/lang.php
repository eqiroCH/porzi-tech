<?php
/**
 * German and English without a plugin: English pages live below the page "en" (/en/...).
 * Each page can name its counterpart (panel "Porzi Tech" in the editor); the language switch and hreflang use it.
 */
defined( 'ABSPATH' ) || exit;

function pt_en_root(): int {
	return (int) get_option( 'pt_en_root', 0 );
}

function pt_page_lang( int $id ): string {
	$root = pt_en_root();
	return $root && ( $id === $root || in_array( $root, get_post_ancestors( $id ), true ) ) ? 'en' : 'de';
}

function pt_lang(): string {
	if ( is_404() ) {
		$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
		$base = trim( (string) wp_parse_url( home_url(), PHP_URL_PATH ), '/' );
		$path = trim( substr( $path, strlen( $base ) ), '/' );
		return 'en' === $path || str_starts_with( $path, 'en/' ) ? 'en' : 'de';
	}
	$id = get_queried_object_id() ?: (int) get_the_ID();
	return $id ? pt_page_lang( $id ) : 'de';
}

/** Interface words (menu, "Mehr erfahren", office status), generated from the site's texts. */
function pt_t( string $path ) {
	static $all = null;
	$all ??= require PT_DIR . '/inc/strings.php';
	$v = $all[ pt_lang() ];
	foreach ( explode( '.', $path ) as $k ) {
		$v = $v[ $k ] ?? '';
	}
	return $v;
}

function pt_home( ?string $lang = null ): string {
	$lang ??= pt_lang();
	return 'en' === $lang && pt_en_root() ? get_permalink( pt_en_root() ) : home_url( '/' );
}

/** Counterpart of a page in the other language, 0 if there is none. */
function pt_translation( int $id ): int {
	$t = (int) get_post_meta( $id, 'pt_translation', true );
	return $t && 'publish' === get_post_status( $t ) ? $t : 0;
}

/** Keep the link between two languages mutual. */
function pt_sync_translation( $meta_id, $post_id, $key, $value ): void {
	static $busy = false;
	if ( 'pt_translation' !== $key || $busy || ! (int) $value || (int) $value === (int) $post_id ) {
		return;
	}
	$busy = true;
	update_post_meta( (int) $value, 'pt_translation', (int) $post_id );
	$busy = false;
}
add_action( 'added_post_meta', 'pt_sync_translation', 10, 4 );
add_action( 'updated_post_meta', 'pt_sync_translation', 10, 4 );

add_filter( 'language_attributes', function ( $out ) {
	return is_admin() ? $out : 'lang="' . ( 'en' === pt_lang() ? 'en' : 'de-CH' ) . '"';
} );
