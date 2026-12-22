<?php
/** Registers the blocks and loads the editor form. Markup: /blocks/<name>.php, where $a holds the fields. */
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	wp_register_script( 'porzi-tech-editor', PT_URI . '/assets/js/editor.js',
		array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-server-side-render', 'wp-data', 'wp-core-data', 'wp-plugins', 'wp-editor' ), PT_VERSION, true );
	wp_add_inline_script( 'porzi-tech-editor', 'window.ptBlocks=' . wp_json_encode( pt_schema() ) . ';', 'before' );

	$types = array( 'list' => 'array', 'image' => 'object', 'clip' => 'object', 'page' => 'integer' );
	foreach ( pt_schema() as $name => $def ) {
		$attributes = array();
		foreach ( $def['fields'] as $key => $f ) {
			$type               = $types[ $f['type'] ] ?? 'string';
			$attributes[ $key ] = array( 'type' => $type, 'default' => array( 'array' => array(), 'object' => (object) array(), 'integer' => 0, 'string' => '' )[ $type ] );
		}
		register_block_type( "pt/$name", array(
			'api_version'           => 3,
			'title'                 => $def['title'],
			'category'              => 'porzi-tech',
			'icon'                  => $def['icon'],
			'attributes'            => $attributes,
			'supports'              => array( 'html' => false, 'customClassName' => false, 'className' => false, 'reusable' => true ),
			'editor_script_handles' => array( 'porzi-tech-editor' ),
			'render_callback'       => function ( $a ) use ( $name ) {
				// Object defaults arrive as stdClass, saved values as arrays
				$a = array_map( fn( $v ) => is_object( $v ) ? (array) $v : $v, $a );
				ob_start();
				include PT_DIR . "/blocks/$name.php";
				return ob_get_clean();
			},
		) );
	}

	$meta = array( 'show_in_rest' => true, 'single' => true, 'auth_callback' => fn() => current_user_can( 'edit_pages' ) );
	register_post_meta( 'page', 'pt_title', $meta + array( 'type' => 'string', 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
	register_post_meta( 'page', 'pt_description', $meta + array( 'type' => 'string', 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
	register_post_meta( 'page', 'pt_translation', $meta + array( 'type' => 'integer', 'default' => 0, 'sanitize_callback' => 'absint' ) );
} );

add_filter( 'block_categories_all', fn( $c ) => array_merge( array( array( 'slug' => 'porzi-tech', 'title' => 'Porzi Tech' ) ), $c ) );

/* Only blocks that look right in this design */
add_filter( 'allowed_block_types_all', function ( $allowed, $context ) {
	if ( empty( $context->post ) || ! in_array( $context->post->post_type, array( 'page', 'wp_block' ), true ) ) {
		return $allowed;
	}
	return array_merge(
		array_map( fn( $n ) => "pt/$n", array_keys( pt_schema() ) ),
		array( 'core/block', 'core/paragraph', 'core/heading', 'core/list', 'core/list-item', 'core/image', 'core/table', 'core/quote', 'core/separator', 'core/shortcode', 'core/html', 'core/file' )
	);
}, 10, 2 );

/** Plain text blocks between the sections get the frame and measure of a text page. */
add_filter( 'the_content', function ( $content ) {
	if ( ! is_singular( 'page' ) || ! in_the_loop() || ! has_blocks( $content ) ) {
		return $content;
	}
	$out = $buffer = '';
	$flush = function () use ( &$out, &$buffer ) {
		if ( '' !== trim( $buffer ) ) {
			$out .= '<section class="py-[clamp(4rem,3rem+5vw,8rem)]"><div class="frame"><div class="richtext max-w-[68ch]">' . $buffer . '</div></div></section>';
		}
		$buffer = '';
	};
	foreach ( parse_blocks( $content ) as $b ) {
		$name = (string) $b['blockName'];
		if ( str_starts_with( $name, 'pt/' ) || 'core/block' === $name ) {
			$flush();
			$out .= serialize_block( $b );
		} else {
			$buffer .= serialize_block( $b );
		}
	}
	$flush();
	return $out;
}, 8 );
