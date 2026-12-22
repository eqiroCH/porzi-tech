<?php
/** Porzi Tech theme. Each file in /inc covers one topic. */
defined( 'ABSPATH' ) || exit;

define( 'PT_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );
define( 'PT_DIR', get_template_directory() );
define( 'PT_URI', get_template_directory_uri() );

foreach ( array( 'options', 'lang', 'setup', 'helpers', 'schema', 'blocks', 'seo', 'installer' ) as $pt_file ) {
	require PT_DIR . "/inc/$pt_file.php";
}
