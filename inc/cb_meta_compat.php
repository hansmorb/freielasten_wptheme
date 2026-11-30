<?php
/**
 * Small compatibility layer for the metadata that the kept theme still uses.
 *
 * The item metadata itself is displayed by cb-vehicles.  The theme only needs
 * the form factor, the hitches and the item icon for its menu and shortcode
 * queries.  Fields without a cb-vehicles equivalent are registered through the
 * CommonsBooking custom metadata API (see cb_custom_metadata.php).
 *
 * @package freielasten_wptheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the post ID from a post object, numeric ID or the current post.
 *
 * @param mixed $post_id Post ID, post object or null for the current post.
 *
 * @return int
 */
function fl_post_id( $post_id = null ) {
	if ( null === $post_id ) {
		$post_id = get_the_ID();
	}

	if ( is_object( $post_id ) ) {
		return isset( $post_id->ID ) ? (int) $post_id->ID : 0;
	}

	return is_numeric( $post_id ) ? (int) $post_id : 0;
}

/**
 * Checks whether a meta value is empty.  "0" is a valid value for the legacy
 * true/false fields, so it is not considered empty.
 *
 * @param mixed $value Value.
 *
 * @return bool
 */
function fl_is_empty( $value ) {
	if ( null === $value || '' === $value || array() === $value ) {
		return true;
	}

	return is_string( $value ) && '' === trim( $value );
}

/**
 * Returns the item category slugs including all ancestors.
 *
 * @param int $post_id Post ID.
 *
 * @return string[]
 */
function fl_get_item_category_slugs( $post_id ) {
	$post_id = fl_post_id( $post_id );
	if ( ! $post_id ) {
		return array();
	}

	$slugs = wp_get_post_terms( $post_id, 'cb_items_category', array( 'fields' => 'slugs' ) );
	if ( is_wp_error( $slugs ) || ! is_array( $slugs ) ) {
		return array();
	}

	$all_slugs = $slugs;
	foreach ( $slugs as $slug ) {
		$term = get_term_by( 'slug', $slug, 'cb_items_category' );
		if ( ! $term || is_wp_error( $term ) ) {
			continue;
		}

		foreach ( get_ancestors( $term->term_id, 'cb_items_category', 'taxonomy' ) as $ancestor_id ) {
			$ancestor = get_term( $ancestor_id, 'cb_items_category' );
			if ( $ancestor && ! is_wp_error( $ancestor ) ) {
				$all_slugs[] = $ancestor->slug;
			}
		}
	}

	return array_values( array_unique( $all_slugs ) );
}

/**
 * Returns the hitch types of an item from the cb-vehicles metadata.
 *
 * @param int $post_id Post ID.
 *
 * @return string[]
 */
function fl_get_hitch_types( $post_id ) {
	$post_id = fl_post_id( $post_id );
	if ( ! $post_id ) {
		return array();
	}

	$types   = array();
	$hitches = get_post_meta( $post_id, '_cbvehicles_hitches', true );

	if ( is_array( $hitches ) ) {
		foreach ( $hitches as $hitch ) {
			if ( is_array( $hitch ) && ! empty( $hitch['_cbvehicles_hitch_type'] ) ) {
				$types[] = (string) $hitch['_cbvehicles_hitch_type'];
			}
		}
	}

	return array_values( array_unique( array_filter( $types ) ) );
}

/**
 * Returns the form factor of an item.  New cb-vehicles data is preferred; the
 * legacy category structure is used as a fallback.
 *
 * @param int $post_id Post ID.
 *
 * @return string
 */
function fl_get_form_factor( $post_id ) {
	$post_id = fl_post_id( $post_id );
	$value   = get_post_meta( $post_id, '_cbvehicles_form_factor', true );

	if ( ! fl_is_empty( $value ) ) {
		return (string) $value;
	}

	$categories = fl_get_item_category_slugs( $post_id );

	if ( in_array( 'anhaenger', $categories, true ) || in_array( 'handwagen', $categories, true ) ) {
		return 'bicycle_trailer';
	}

	if ( in_array( 'lastenrad', $categories, true )
		|| in_array( 'zweiraedriges-lastenrad', $categories, true )
		|| in_array( 'dreiraedriges-lastenrad', $categories, true ) ) {
		return 'cargo_bicycle';
	}

	if ( in_array( 'inklusion', $categories, true ) ) {
		return 'adaptive_bicycle';
	}

	if ( in_array( 'fahrrad', $categories, true ) || in_array( 'zugrad', $categories, true ) ) {
		return 'bicycle';
	}

	if ( in_array( 'zubehoer', $categories, true ) ) {
		return 'other';
	}

	return '';
}

/**
 * Returns the item icon URL.  The icon is custom theme metadata and may be
 * stored as an attachment ID (legacy) or as a URL (CMB2 file field).
 *
 * @param int $post_id Post ID.
 *
 * @return string
 */
function fl_get_item_icon_url( $post_id ) {
	$post_id = fl_post_id( $post_id );
	$icon    = get_post_meta( $post_id, 'icon', true );

	if ( fl_is_empty( $icon ) && function_exists( 'get_field' ) ) {
		$icon = get_field( 'icon', $post_id );
	}

	if ( is_array( $icon ) ) {
		$icon = $icon['url'] ?? ( $icon['ID'] ?? '' );
	}

	if ( is_numeric( $icon ) ) {
		return (string) wp_get_attachment_url( (int) $icon );
	}

	return ( is_string( $icon ) && false !== strpos( $icon, '://' ) ) ? $icon : '';
}
