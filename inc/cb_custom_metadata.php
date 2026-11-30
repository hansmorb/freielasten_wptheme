<?php
/**
 * Registers the item fields that are not part of cb-vehicles through
 * CommonsBooking's custom metadata API.
 *
 * The field IDs intentionally match the old ACF field names.  The existing
 * values therefore remain in place and the theme can read them with
 * get_post_meta().  The cb-vehicles fields are not registered here; they are
 * managed by the cb-vehicles plugin.
 *
 * @package freielasten_wptheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the custom metadata field definitions.
 *
 * @return array<int, array<string, mixed>>
 */
function fl_get_cb_custom_metadata_fields() {
	$number_attributes = array(
		'type' => 'number',
		'step' => 'any',
	);
	$int_attributes    = array(
		'type' => 'number',
		'step' => '1',
	);
	$url_attributes    = array(
		'type' => 'url',
	);

	return array(
		array(
			'id'   => 'anhaenger_desc',
			'name' => 'Kurzer Beschreibungstext (Anhänger)',
			'type' => 'text',
			'desc' => 'Kurze Beschreibung des Anhängers.',
		),
		array(
			'id'      => 'inklusion_desc',
			'name'    => 'Beschreibungstext (Inklusionsrad)',
			'type'    => 'wysiwyg',
			'desc'    => 'Beschreibung des Inklusionsrades.',
			'options' => array(
				'textarea_rows' => 6,
				'media_buttons' => false,
			),
		),
		array(
			'id'      => 'zubehoer_desc',
			'name'    => 'Beschreibungstext (Zubehör)',
			'type'    => 'wysiwyg',
			'desc'    => 'Beschreibung des Zubehörs.',
			'options' => array(
				'textarea_rows' => 6,
				'media_buttons' => false,
			),
		),
		array(
			'id'         => 'icon',
			'name'       => 'Icon',
			'type'       => 'file',
			'desc'       => 'SVG-Icon für den Artikel (wird unter anderem im Menü verwendet).',
			'query_args' => array(
				'type' => 'image/svg+xml',
			),
		),
		array(
			'id'         => 'foerderlogo',
			'name'       => 'Förderlogo(s)',
			'type'       => 'file_list',
			'desc'       => 'Logos der Initiativen, von denen der Artikel gefördert wurde.',
			'query_args' => array(
				'type' => 'image',
			),
		),
		array(
			'id'      => 'kupplungen',
			'name'    => 'Kupplungen + Extras (Altbestand)',
			'type'    => 'multicheck',
			'desc'    => 'Enthält auch Ausstattung, die keine Kupplung ist (Kindersitz, Gepäckträger, Boxen) sowie das Carla-Cargo-Sensorset. Für die Kompatibilität werden die Kupplungen im Feld „Kupplungen“ des CB-Vehicles-Plugins verwendet.',
			'options' => array(
				'weber'           => 'Weber-Kupplung',
				'haerry'          => 'Haerry-Kupplung',
				'sensor'          => 'Sensorset (Carla-Cargo)',
				'other'           => 'Andere Kupplung (bitte angeben)',
				'kindersitz'      => 'Kindersitz',
				'gepaecktraeger'  => 'Gepäckträger',
				'tbox'            => 'Transportbox',
				'tkiste'          => 'Transportkiste',
				'tkisteverdeck'   => 'Transportkiste mit Regenverdeck',
			),
			'inline'  => true,
		),
		array(
			'id'   => 'alt_kupplung',
			'name' => 'Kupplungsname (andere Kupplung)',
			'type' => 'text',
			'desc' => 'Name der alternativen Kupplung, falls „Andere Kupplung“ ausgewählt wurde.',
		),
		array(
			'id'   => 'motortyp',
			'name' => 'Motortyp',
			'type' => 'text',
			'desc' => 'Art des Motors.',
		),
		array(
			'id'         => 'akkugroesse',
			'name'       => 'Akkugröße (Wh)',
			'type'       => 'text',
			'desc'       => 'Größe des Akkus in Wattstunden.',
			'attributes' => $number_attributes,
		),
		array(
			'id'         => 'ersatzakkus',
			'name'       => 'Ersatzakkus',
			'type'       => 'text',
			'desc'       => 'Anzahl der verfügbaren Ersatzakkus.',
			'attributes' => $int_attributes,
		),
		array(
			'id'   => 'schaltung',
			'name' => 'Schaltungstyp',
			'type' => 'text',
			'desc' => 'Typ der Schaltung.',
		),
		array(
			'id'         => 'bremsen',
			'name'       => 'Bremsen',
			'type'       => 'textarea',
			'desc'       => 'Art der Bremsen (mehrere Zeilen bei mehreren Bremsen).',
			'attributes' => array( 'rows' => 3 ),
		),
		array(
			'id'         => 'extrainfo',
			'name'       => 'Zusätzlicher Infotext',
			'type'       => 'textarea',
			'desc'       => 'Welche zusätzliche Info ist noch wichtig?',
			'attributes' => array( 'rows' => 4 ),
		),
		array(
			'id'   => 'besonderheiten',
			'name' => 'Besonderheiten',
			'type' => 'text',
			'desc' => 'Was macht das Fahrrad herausfordernd(er) zu fahren?',
		),
		array(
			'id'         => 'ladeflache',
			'name'       => 'Ladefläche (Text)',
			'type'       => 'textarea',
			'desc'       => 'Ein kleiner Text zu den Maßen der Ladefläche.',
			'attributes' => array( 'rows' => 3 ),
		),
		array(
			'id'         => 'stext_masse',
			'name'       => 'Sondertext Maße',
			'type'       => 'textarea',
			'desc'       => 'Zusatzinfo zu den Maßen (z. B. zur Deichsel).',
			'attributes' => array( 'rows' => 3 ),
		),
		array(
			'id'         => 'stext_zuladung',
			'name'       => 'Sondertext Zuladung',
			'type'       => 'textarea',
			'desc'       => 'Zusatzinfo zur Zuladung (z. B. Kompatibilität mit Euronorm-Kisten).',
			'attributes' => array( 'rows' => 3 ),
		),
		array(
			'id'         => 'redmine_link',
			'name'       => 'Redmine-Link',
			'type'       => 'text',
			'desc'       => 'Link zur Wiki-Seite des Artikels.',
			'attributes' => $url_attributes,
		),
		array(
			'id'         => 'gesamtbelastung',
			'name'       => 'Maximale Belastung (kg)',
			'type'       => 'text',
			'desc'       => 'Zulässiges Gesamtgewicht des Fahrrads mit fahrender Person.',
			'attributes' => $number_attributes,
		),
		array(
			'id'   => 'hwagen',
			'name' => 'Handwagenbetrieb möglich?',
			'type' => 'checkbox',
			'desc' => 'Kann der Anhänger als Handwagen betrieben werden?',
		),
		array(
			'id'   => 'hwagen_elektro',
			'name' => 'Elektrischer Handwagen?',
			'type' => 'checkbox',
			'desc' => 'Bietet der Handwagen eine elektrische Unterstützung?',
		),
		array(
			'id'         => 'hwagen_zuladung',
			'name'       => 'Maximalzuladung Handwagen (kg)',
			'type'       => 'text',
			'desc'       => 'Zuladung des Anhängers im Handwagenbetrieb.',
			'attributes' => $number_attributes,
		),
		array(
			'id'         => 'hwagen_unterstuetzungkmh',
			'name'       => 'Unterstützung Handwagen (km/h)',
			'type'       => 'text',
			'desc'       => 'Geschwindigkeit, bis zu der der Handwagen unterstützt wird.',
			'attributes' => $number_attributes,
		),
		array(
			'id'   => 'text_zubehor',
			'name' => 'Text Zubehör',
			'type' => 'text',
			'desc' => 'Infotext zu dem Zubehör.',
		),
		array(
			'id'           => 'zubehoer',
			'name'         => 'Zubehör (fest verbunden mit)',
			'type'         => 'post_ajax_search',
			'multiple-item' => true,
			'sortable'     => true,
			'query_args'   => array(
				'post_type'   => 'cb_item',
				'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'orderby'     => 'title',
				'order'       => 'ASC',
			),
			'desc'         => 'Artikel, die fest mit diesem Artikel verbunden sind.',
		),
		array(
			'id'           => 'attached_to',
			'name'         => 'Verbunden mit',
			'type'         => 'post_ajax_search',
			'multiple-item' => true,
			'sortable'     => true,
			'query_args'   => array(
				'post_type'   => 'cb_item',
				'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'orderby'     => 'title',
				'order'       => 'ASC',
			),
			'desc'         => 'Mit welchem Artikel ist dieses Zubehör fest verbunden?',
		),
		array(
			'id'           => 'kompatibel_mit',
			'name'         => 'Kompatibel mit',
			'type'         => 'post_ajax_search',
			'multiple-item' => true,
			'sortable'     => true,
			'query_args'   => array(
				'post_type'   => 'cb_item',
				'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'orderby'     => 'title',
				'order'       => 'ASC',
			),
			'desc'         => 'Mit welchen Artikeln ist dieses Zubehör kompatibel?',
		),
		array(
			'id'   => 'change_to_extra',
			'name' => 'Zubehör-Foto/Icon in Artikelgalerien einbinden?',
			'type' => 'checkbox',
			'desc' => 'Historisches Feld, aktuell ohne Funktion.',
		),
	);
}

/**
 * Adds the theme fields to the CommonsBooking custom metadata list.
 *
 * @param array $metadata Existing metadata definition.
 *
 * @return array
 */
function fl_register_cb_custom_metadata( $metadata ) {
	if ( ! is_array( $metadata ) ) {
		$metadata = array();
	}

	if ( ! isset( $metadata['item'] ) || ! is_array( $metadata['item'] ) ) {
		$metadata['item'] = array();
	}

	$existing = array();
	foreach ( $metadata['item'] as $field ) {
		if ( isset( $field['id'] ) ) {
			$existing[ $field['id'] ] = true;
		}
	}

	foreach ( fl_get_cb_custom_metadata_fields() as $field ) {
		if ( isset( $existing[ $field['id'] ] ) ) {
			continue;
		}
		$metadata['item'][] = $field;
		$existing[ $field['id'] ] = true;
	}

	return $metadata;
}
add_filter( 'commonsbooking_custom_metadata', 'fl_register_cb_custom_metadata' );
