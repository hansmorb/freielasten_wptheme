<?php
/**
 * --------------------------------------------------------------------------------------
* github.com/hansmorb/freielasten_wptheme                                                                                                                             ~~~
* Child theme stylesheet einbinden in Abhängigkeit vom Original-Stylesheet
*/
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( ! function_exists( 'neve_child_load_css' ) ):
	/**
	 * Load CSS file.
	 */
	function neve_child_load_css() {
		$style_file    = get_stylesheet_directory() . '/style.css';
		$style_version = file_exists( $style_file ) ? filemtime( $style_file ) : NEVE_VERSION;

		wp_enqueue_style( 'neve-child-style', trailingslashit( get_stylesheet_directory_uri() ) . 'style.css', array( 'neve-style' ), $style_version );
		wp_enqueue_script('svg-loader_min', get_stylesheet_directory_uri() . '/inc/View/js/svg-loader_min.js'); //Lädt SVG Loader (wird von custom_menu.php verwendet um SVG einzufärben)

	}
endif;
add_action( 'wp_enqueue_scripts', 'neve_child_load_css', 20 );
require_once(get_stylesheet_directory() . '/inc/acf_field_groups.php'); //ACF Feldgruppen (generiert von ACF)
require_once(get_stylesheet_directory() . '/inc/cb_meta_compat.php'); //Liest Item-Metadaten aus cb-vehicles und CB Custom Metadata (mit ACF-Fallback)
require_once(get_stylesheet_directory() . '/inc/cb_custom_metadata.php'); //Registriert Zusatzfelder über den commonsbooking_custom_metadata Filter
require_once (get_stylesheet_directory() . '/inc/um_honeypot.php'); //UltimateMember Honeypot (Registrierungsfeld)
require_once (get_stylesheet_directory() . '/inc/change_default_wp_login.php'); //WP Standard LOGIN deaktivieren, URLS zu UM URLS ändern
require_once (get_stylesheet_directory() . '/inc/custom_menu.php'); //Custom Menü
require_once (get_stylesheet_directory() . '/inc/AdminOptions.php'); //ACF Feld für Optionsmenü
require_once (get_stylesheet_directory() . '/inc/QueryFunctions.php'); //Alle Custom Funktionen um posts nach bestimmten Kriterien abzufragen
require_once (get_stylesheet_directory() . '/inc/Shortcodes.php'); //Fügt Shortcodes hinzu
require_once get_stylesheet_directory() . '/inc/current_year.php'; //Passt im footer das aktuelle Jahr an

?>
