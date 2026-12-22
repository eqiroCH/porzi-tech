<?php
/**
 * All blocks with their fields. PHP registers them, assets/js/editor.js builds the form in the sidebar from the same list.
 * Field types: text, textarea, page, image, clip, select, list (repeats a group of fields).
 */
defined( 'ABSPATH' ) || exit;

function pt_schema(): array {
	$t = fn( string $label, string $type = 'text', array $more = array() ) => array( 'label' => $label, 'type' => $type ) + $more;
	return array(
		'hero'          => array( 'title' => 'Startbild', 'icon' => 'cover-image', 'fields' => array(
			'overline'       => $t( 'Zeile über dem Titel' ),
			'title'          => $t( 'Titel' ),
			'text'           => $t( 'Text', 'textarea' ),
			'primaryLabel'   => $t( 'Knopf: Text' ),
			'primaryPage'    => $t( 'Knopf: Seite', 'page' ),
			'secondaryLabel' => $t( 'Link: Text' ),
			'secondaryPage'  => $t( 'Link: Seite', 'page' ),
			'image'          => $t( 'Bild im ersten Sechseck', 'image' ),
			'clip'           => $t( 'Video im zweiten Sechseck', 'clip' ),
		) ),
		'services'      => array( 'title' => 'Leistungen (Karten)', 'icon' => 'grid-view', 'help' => 'Die Karten entstehen von selbst aus den Leistungsseiten. Titel, Text und Bild dort ändern.', 'fields' => array(
			'overline' => $t( 'Zeile über dem Titel' ),
			'title'    => $t( 'Titel' ),
			'text'     => $t( 'Text', 'textarea' ),
		) ),
		'in-action'     => array( 'title' => 'Im Einsatz (Kacheln)', 'icon' => 'images-alt2', 'fields' => array(
			'overline' => $t( 'Zeile über dem Titel' ),
			'title'    => $t( 'Titel' ),
			'text'     => $t( 'Text', 'textarea' ),
			'items'    => $t( 'Kacheln', 'list', array( 'item' => 'caption', 'fields' => array(
				'caption' => $t( 'Beschriftung' ),
				'page'    => $t( 'Verlinkte Seite', 'page' ),
				'image'   => $t( 'Bild', 'image' ),
				'clip'    => $t( 'Oder Video (hat Vorrang)', 'clip' ),
			) ) ),
		) ),
		'industries'    => array( 'title' => 'Branchen (Übersicht)', 'icon' => 'building', 'help' => 'Die Listen kommen von selbst aus den Leistungsseiten.', 'fields' => array(
			'overline' => $t( 'Zeile über dem Text' ),
			'text'     => $t( 'Text', 'textarea' ),
		) ),
		'history'       => array( 'title' => 'Geschichte (kurz)', 'icon' => 'backup', 'fields' => array(
			'year'      => $t( 'Grosse Jahreszahl' ),
			'title'     => $t( 'Titel' ),
			'text'      => $t( 'Text', 'textarea' ),
			'linkLabel' => $t( 'Link: Text' ),
			'linkPage'  => $t( 'Link: Seite', 'page' ),
		) ),
		'steps'         => array( 'title' => 'Ablauf in Schritten', 'icon' => 'editor-ol', 'fields' => array(
			'overline' => $t( 'Überschrift' ),
			'items'    => $t( 'Schritte', 'list', array( 'item' => 'title', 'fields' => array( 'title' => $t( 'Titel' ), 'text' => $t( 'Text', 'textarea' ) ) ) ),
		) ),
		'cta'           => array( 'title' => 'Kontaktband', 'icon' => 'phone', 'help' => 'Telefon und E-Mail stehen unter Porzi Tech > Firmendaten.', 'fields' => array(
			'title' => $t( 'Titel' ),
			'text'  => $t( 'Text', 'textarea' ),
		) ),
		'page-header'   => array( 'title' => 'Seitenkopf', 'icon' => 'heading', 'fields' => array(
			'overline' => $t( 'Zeile über dem Titel' ),
			'title'    => $t( 'Titel' ),
			'lead'     => $t( 'Einleitung', 'textarea' ),
			'image'    => $t( 'Bild im Sechseck (auch auf der Startseite)', 'image' ),
		) ),
		'scope'         => array( 'title' => 'Leistungsumfang', 'icon' => 'list-view', 'help' => 'Kurztext und Titel erscheinen auch auf der Karte der Startseite.', 'fields' => array(
			'overline' => $t( 'Zeile über dem Text' ),
			'lead'     => $t( 'Kurztext', 'textarea' ),
			'items'    => $t( 'Leistungen', 'list', array( 'item' => 'title', 'fields' => array(
				'title'   => $t( 'Titel' ),
				'tagline' => $t( 'Slogan (kursiv, freiwillig)' ),
				'aka'     => $t( 'Fachbegriff in der anderen Sprache (freiwillig)' ),
				'text'    => $t( 'Text', 'textarea' ),
			) ) ),
		) ),
		'before-after'  => array( 'title' => 'Vorher und nachher', 'icon' => 'image-flip-horizontal', 'fields' => array(
			'overline'    => $t( 'Zeile über dem Titel' ),
			'title'       => $t( 'Titel' ),
			'text'        => $t( 'Text', 'textarea' ),
			'beforeLabel' => $t( 'Schild links' ),
			'beforeImage' => $t( 'Bild links', 'image' ),
			'afterLabel'  => $t( 'Schild rechts' ),
			'afterImage'  => $t( 'Bild rechts', 'image' ),
		) ),
		'torch'         => array( 'title' => 'Brenner: Zeichnung bis Einsatz', 'icon' => 'hammer', 'fields' => array(
			'overline'     => $t( 'Zeile über dem Titel' ),
			'title'        => $t( 'Titel' ),
			'text'         => $t( 'Text', 'textarea' ),
			'drawing'      => $t( 'CAD-Zeichnung (freigestellt)', 'image' ),
			'companyLabel' => $t( 'Schriftfeld: Beschriftung Firma' ),
			'company'      => $t( 'Schriftfeld: Firma' ),
			'nameLabel'    => $t( 'Schriftfeld: Beschriftung Benennung' ),
			'name'         => $t( 'Schriftfeld: Benennung' ),
			'view'         => $t( 'Schriftfeld: Ansicht' ),
			'note'         => $t( 'Schriftfeld: Bemerkung' ),
			'title1'       => $t( 'Schritt 1: Titel' ),
			'text1'        => $t( 'Schritt 1: Text', 'textarea' ),
			'title2'       => $t( 'Schritt 2: Titel' ),
			'text2'        => $t( 'Schritt 2: Text', 'textarea' ),
			'image2'       => $t( 'Schritt 2: Bild', 'image' ),
			'title3'       => $t( 'Schritt 3: Titel' ),
			'text3'        => $t( 'Schritt 3: Text', 'textarea' ),
			'image3'       => $t( 'Schritt 3: Bild', 'image' ),
		) ),
		'gallery'       => array( 'title' => 'Aus der Praxis (Galerie)', 'icon' => 'format-gallery', 'fields' => array(
			'overline' => $t( 'Überschrift' ),
			'items'    => $t( 'Bilder und Videos', 'list', array( 'item' => 'caption', 'fields' => array(
				'caption' => $t( 'Beschriftung' ),
				'size'    => $t( 'Breite', 'select', array( 'options' => array( 'third' => 'Ein Drittel', 'half' => 'Die Hälfte' ) ) ),
				'image'   => $t( 'Bild', 'image' ),
				'clip'    => $t( 'Oder Video (hat Vorrang)', 'clip' ),
			) ) ),
		) ),
		'industry-list' => array( 'title' => 'Branchenliste', 'icon' => 'building', 'fields' => array(
			'overline' => $t( 'Überschrift' ),
			'items'    => $t( 'Branchen, eine pro Zeile', 'textarea' ),
		) ),
		'other'         => array( 'title' => 'Weitere Bereiche', 'icon' => 'screenoptions', 'help' => 'Zeigt von selbst die anderen Leistungsseiten.', 'fields' => array(
			'overline' => $t( 'Überschrift' ),
		) ),
		'person'        => array( 'title' => 'Person', 'icon' => 'admin-users', 'fields' => array(
			'image' => $t( 'Porträt', 'image' ),
			'name'  => $t( 'Name' ),
			'role'  => $t( 'Funktion' ),
			'text'  => $t( 'Text, ein Absatz pro Zeile', 'textarea' ),
		) ),
		'references'    => array( 'title' => 'Kundenlogos', 'icon' => 'awards', 'help' => 'Nur Logos zeigen, für die eine schriftliche Freigabe des Kunden vorliegt.', 'fields' => array(
			'overline' => $t( 'Zeile über dem Titel' ),
			'title'    => $t( 'Titel' ),
			'items'    => $t( 'Logos', 'list', array( 'item' => 'name', 'fields' => array(
				'name'   => $t( 'Kunde' ),
				'image'  => $t( 'Logo', 'image' ),
				'height' => $t( 'Höhe in Pixel (breite Logos etwa 30, kompakte etwa 60)', 'number' ),
			) ) ),
		) ),
		'timeline'      => array( 'title' => 'Zeitachse', 'icon' => 'clock', 'fields' => array(
			'overline' => $t( 'Überschrift' ),
			'items'    => $t( 'Stationen', 'list', array( 'item' => 'title', 'fields' => array(
				'year'  => $t( 'Jahr' ),
				'title' => $t( 'Titel' ),
				'text'  => $t( 'Text, ein Absatz pro Zeile', 'textarea' ),
			) ) ),
		) ),
		'contact'       => array( 'title' => 'Kontakt', 'icon' => 'location', 'help' => 'Adresse, Telefon und E-Mail stehen unter Porzi Tech > Firmendaten.', 'fields' => array(
			'overline'      => $t( 'Zeile über dem Titel' ),
			'title'         => $t( 'Titel' ),
			'lead'          => $t( 'Einleitung', 'textarea' ),
			'addressLabel'  => $t( 'Beschriftung Adresse' ),
			'hoursLabel'    => $t( 'Beschriftung Geschäftszeiten' ),
			'hours'         => $t( 'Geschäftszeiten, eine pro Zeile', 'textarea' ),
			'registerLabel' => $t( 'Beschriftung Handelsregister' ),
			'mapTitle'      => $t( 'Titel der Karte (für Vorleseprogramme)' ),
			'mapLink'       => $t( 'Link unter der Karte' ),
		) ),
	);
}
