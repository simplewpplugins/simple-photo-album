<?php
/**
 * Plugin Name:       Simple Photo Album – Albums Grid & Filterable Photo Gallery
 * Plugin URI:        https://wordpress.org/plugins/simple-photo-album
 * Description:       Photo albums with an albums grid, a filterable portfolio gallery, masonry layout, Load More and a lightbox. Styled in the Customizer.
 * Version:           1.3.0
 * Requires at least: 5.0
 * Requires PHP:      7.2
 * Author:            Simple Plugins
 * Author URI:        https://github.com/simplewpplugins
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       simple-photo-album
 * Domain Path:       /languages
 *
 * @package simpa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'SIMPLE_PHOTO_ALBUM_PLUGIN' ) ) {
	define( 'SIMPLE_PHOTO_ALBUM_PLUGIN', __FILE__ );
}

if ( ! defined( 'SIMPLE_PHOTO_ALBUM_VERSION' ) ) {
	define( 'SIMPLE_PHOTO_ALBUM_VERSION', '1.3.0' );
}

if ( ! defined( 'SIMPLE_PHOTO_ALBUM_URL' ) ) {
	define( 'SIMPLE_PHOTO_ALBUM_URL', trailingslashit( plugin_dir_url( __FILE__ ) ) );
}

if ( ! defined( 'SIMPLE_PHOTO_ALBUM_PATH' ) ) {
	define( 'SIMPLE_PHOTO_ALBUM_PATH', trailingslashit( plugin_dir_path( __FILE__ ) ) );
}

require SIMPLE_PHOTO_ALBUM_PATH . 'includes/init.php';
