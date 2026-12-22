<?php
/** Title, description, language links, preview picture and company data. Steps aside if an SEO plugin is active. */
defined( 'ABSPATH' ) || exit;

function pt_seo_plugin(): bool {
	return defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}

add_filter( 'pre_get_document_title', function ( $title ) {
	if ( pt_seo_plugin() ) {
		return $title;
	}
	if ( is_404() ) {
		return pt_t( 'notFound.meta.title' );
	}
	return is_singular() ? ( get_post_meta( get_queried_object_id(), 'pt_title', true ) ?: $title ) : $title;
} );
add_filter( 'document_title_separator', fn() => '|' );

add_action( 'wp_head', function () {
	if ( pt_seo_plugin() || ! is_singular() ) {
		return;
	}
	$id    = get_queried_object_id();
	$desc  = (string) get_post_meta( $id, 'pt_description', true );
	$other = pt_translation( $id );
	$en    = 'en' === pt_lang();
	if ( $desc ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	if ( $other ) {
		printf( '<link rel="alternate" hreflang="%s" href="%s">' . "\n", $en ? 'en' : 'de', esc_url( get_permalink( $id ) ) );
		printf( '<link rel="alternate" hreflang="%s" href="%s">' . "\n", $en ? 'de' : 'en', esc_url( get_permalink( $other ) ) );
		printf( '<link rel="alternate" hreflang="x-default" href="%s">' . "\n", esc_url( get_permalink( $en ? $other : $id ) ) );
	}
	$og = array(
		'og:type'         => 'website',
		'og:site_name'    => pt_opt( 'company' ),
		'og:locale'       => $en ? 'en_GB' : 'de_CH',
		'og:title'        => wp_get_document_title(),
		'og:description'  => $desc,
		'og:url'          => get_permalink( $id ),
		'og:image'        => PT_URI . '/assets/og.jpg',
		'og:image:width'  => 1200,
		'og:image:height' => 630,
	);
	foreach ( array_filter( $og ) as $k => $v ) {
		printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $k ), esc_attr( $v ) );
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";

	if ( is_front_page() ) {
		[ $zip, $town ] = array_pad( explode( ' ', pt_opt( 'city' ), 2 ), 2, '' );
		$days = array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' );
		$data = array(
			'@context'                  => 'https://schema.org',
			'@type'                     => 'LocalBusiness',
			'name'                      => pt_opt( 'company' ),
			'description'               => $desc,
			'telephone'                 => substr( pt_phone_href(), 4 ),
			'email'                     => pt_opt( 'email' ),
			'address'                   => array( '@type' => 'PostalAddress', 'streetAddress' => pt_opt( 'street' ), 'postalCode' => $zip, 'addressLocality' => $town, 'addressCountry' => 'CH' ),
			'openingHoursSpecification' => array(
				array( '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $days, 'opens' => pt_opt( 'h1_from' ), 'closes' => pt_opt( 'h1_to' ) ),
				array( '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $days, 'opens' => pt_opt( 'h2_from' ), 'closes' => pt_opt( 'h2_to' ) ),
			),
			'foundingDate'              => '1991',
			'areaServed'                => 'Schweiz',
			'url'                       => home_url( '/' ),
			'logo'                      => PT_URI . '/assets/porzi-tech-logo.svg',
			'image'                     => PT_URI . '/assets/og.jpg',
		);
		wp_print_inline_script_tag( wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ), array( 'type' => 'application/ld+json' ) );
	}
}, 2 );

/* Sitemap (/wp-sitemap.xml): pages only */
add_filter( 'wp_sitemaps_add_provider', fn( $provider, $name ) => 'pages' === $name || 'posts' === $name ? $provider : false, 10, 2 );
add_filter( 'wp_sitemaps_post_types', fn( $types ) => array_intersect_key( $types, array( 'page' => 1 ) ) );
