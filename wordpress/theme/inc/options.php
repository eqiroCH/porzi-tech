<?php
/** Company data (menu "Porzi Tech" > Firmendaten): used in the footer, on the contact page and for Google. */
defined( 'ABSPATH' ) || exit;

function pt_option_fields(): array {
	return array(
		'company'    => array( 'Firma', 'Porzi Tech GmbH' ),
		'street'     => array( 'Strasse', 'Churerstrasse 160A' ),
		'city'       => array( 'PLZ und Ort', '8808 Pfäffikon SZ' ),
		'phone'      => array( 'Telefon', '055 525 98 08' ),
		'email'      => array( 'E-Mail', 'info@porzi-tech.ch' ),
		'uid'        => array( 'UID', 'CHE-137.297.616' ),
		'register'   => array( 'Handelsregister', 'HR Schwyz' ),
		'maps_url'   => array( 'Link zu Google Maps', 'https://www.google.com/maps/search/?api=1&query=Porzi+Tech+GmbH+Churerstrasse+160A+8808+Pf%C3%A4ffikon' ),
		'h1_from'    => array( 'Vormittag von', '08:00' ),
		'h1_to'      => array( 'Vormittag bis', '12:00' ),
		'h2_from'    => array( 'Nachmittag von', '13:00' ),
		'h2_to'      => array( 'Nachmittag bis', '17:30' ),
		'tagline_de' => array( 'Satz in der Fusszeile (Deutsch)', '' ),
		'tagline_en' => array( 'Satz in der Fusszeile (Englisch)', '' ),
		'agb'        => array( 'AGB (Adresse der PDF-Datei aus der Mediathek)', '' ),
	);
}

function pt_opt( string $key ): string {
	$saved = get_option( 'pt_company', array() );
	return (string) ( $saved[ $key ] ?? pt_option_fields()[ $key ][1] ?? '' );
}

/** Swiss number as tel: link, e.g. 055 525 98 08 becomes tel:+41555259808 */
function pt_phone_href(): string {
	$n = preg_replace( '/[^0-9+]/', '', pt_opt( 'phone' ) );
	if ( str_starts_with( $n, '00' ) ) {
		$n = '+' . substr( $n, 2 );
	} elseif ( str_starts_with( $n, '0' ) ) {
		$n = '+41' . substr( $n, 1 );
	}
	return 'tel:' . $n;
}

add_action( 'admin_menu', function () {
	add_menu_page( 'Porzi Tech', 'Porzi Tech', 'manage_options', 'porzi-tech', 'pt_options_page', 'dashicons-admin-generic', 3 );
	add_submenu_page( 'porzi-tech', 'Firmendaten', 'Firmendaten', 'manage_options', 'porzi-tech', 'pt_options_page' );
	add_submenu_page( 'porzi-tech', 'Einrichtung', 'Einrichtung', 'manage_options', 'porzi-tech-setup', 'pt_setup_page' );
} );

add_action( 'admin_init', function () {
	register_setting( 'pt_company', 'pt_company', array(
		'type'              => 'array',
		'sanitize_callback' => function ( $in ) {
			$out = get_option( 'pt_company', array() );
			foreach ( pt_option_fields() as $key => $f ) {
				if ( ! isset( $in[ $key ] ) ) {
					continue;
				}
				$v = sanitize_text_field( $in[ $key ] );
				if ( in_array( $key, array( 'maps_url', 'agb' ), true ) ) {
					$v = esc_url_raw( $in[ $key ] );
				} elseif ( 'email' === $key ) {
					$v = sanitize_email( $v );
				} elseif ( preg_match( '/^h[12]_/', $key ) && ! preg_match( '/^([01]\d|2[0-3]):[0-5]\d$/', $v ) ) {
					$v = $f[1];
				}
				$out[ $key ] = $v;
			}
			return $out;
		},
	) );
} );

function pt_options_page(): void {
	?>
	<div class="wrap">
		<h1>Firmendaten</h1>
		<p>Diese Angaben erscheinen in der Fusszeile, auf der Kontaktseite und in den Daten für Google. Einmal ändern reicht.</p>
		<?php settings_errors(); ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'pt_company' ); ?>
			<table class="form-table" role="presentation">
				<?php foreach ( pt_option_fields() as $key => $f ) : ?>
					<tr>
						<th scope="row"><label for="pt-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $f[0] ); ?></label></th>
						<td>
							<input id="pt-<?php echo esc_attr( $key ); ?>" name="pt_company[<?php echo esc_attr( $key ); ?>]"
								type="<?php echo preg_match( '/^h[12]_/', $key ) ? 'time' : 'text'; ?>" class="regular-text" value="<?php echo esc_attr( pt_opt( $key ) ); ?>">
							<?php if ( 'h1_from' === $key ) : ?>
								<p class="description">Montag bis Freitag. Steuert die Anzeige «Jetzt erreichbar». Die sichtbaren Geschäftszeiten stehen auf der Kontaktseite im Baustein «Kontakt».</p>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
