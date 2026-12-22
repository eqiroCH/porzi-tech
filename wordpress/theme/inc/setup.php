<?php
/** Theme basics: supports, menus, styles and scripts, and no needless requests to other servers. */
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'script', 'style', 'gallery', 'caption' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'disable-custom-colors' );
	add_theme_support( 'disable-custom-gradients' );
	add_theme_support( 'disable-custom-font-sizes' );
	add_theme_support( 'editor-color-palette', array() );
	add_theme_support( 'editor-font-sizes', array() );
	remove_theme_support( 'core-block-patterns' );
	add_editor_style( 'assets/css/editor.css' );
	register_nav_menus( array(
		'main_de'  => 'Hauptmenü Deutsch (letzter Eintrag wird zum Knopf)',
		'main_en'  => 'Hauptmenü Englisch (letzter Eintrag wird zum Knopf)',
		'legal_de' => 'Rechtliches Deutsch (Fusszeile)',
		'legal_en' => 'Rechtliches Englisch (Fusszeile)',
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'porzi-tech', PT_URI . '/assets/css/site.css', array(), PT_VERSION );
	wp_enqueue_script( 'porzi-tech', PT_URI . '/assets/js/site.js', array(), PT_VERSION, array( 'strategy' => 'defer', 'in_footer' => false ) );
} );

/* WordPress' general block styles would override this design (e.g. margins on every figure). Blocks that need their own get them singly. */
add_filter( 'should_load_separate_core_block_assets', '__return_true' );
add_action( 'wp_enqueue_scripts', function () {
	foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles' ) as $handle ) {
		wp_dequeue_style( $handle );
	}
}, 100 );

add_action( 'wp_head', function () {
	foreach ( array( 'libre-franklin', 'source-serif-4' ) as $font ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( PT_URI . "/assets/fonts/$font.woff2" ) );
	}
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" type="image/svg+xml" href="%s">' . "\n", esc_url( PT_URI . '/assets/favicon.svg' ) );
	}
	echo '<meta name="theme-color" content="#F4F6F5">' . "\n";
	// Hidden start states of the animations apply only when scripts run
	wp_print_inline_script_tag( "document.documentElement.classList.add('js')" );
}, 1 );

/* No emoji script (it would load from s.w.org), no feeds, no version number */
add_action( 'init', function () {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'wp_head', 'feed_links', 2 );
	remove_action( 'wp_head', 'feed_links_extra', 3 );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_post_type_support( 'page', 'comments' );
} );
add_filter( 'emoji_svg_url', '__return_false' );
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_filter( 'run_wptexturize', '__return_false' );

/* Pages of the first draft that no longer exist */
add_action( 'template_redirect', function () {
	if ( is_404() && 'fahrzeugtechnik' === trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
} );

/** Menu entries of a location as simple rows. */
function pt_menu( string $location ): array {
	$locations = get_nav_menu_locations();
	$items     = empty( $locations[ $location ] ) ? array() : ( wp_get_nav_menu_items( $locations[ $location ] ) ?: array() );
	$here      = get_queried_object_id();
	return array_map( fn( $i ) => array(
		'label'  => $i->title,
		'url'    => $i->url,
		'page'   => 'page' === $i->object ? (int) $i->object_id : 0,
		'active' => 'page' === $i->object && (int) $i->object_id === $here,
	), $items );
}
