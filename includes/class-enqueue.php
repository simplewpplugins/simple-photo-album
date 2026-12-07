<?php
/**
 * Front-end and admin assets.
 *
 * @package simpa
 */

namespace simpa;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'simpa\Enqueue' ) ) {

	/**
	 * Class Enqueue
	 *
	 * @package simpa
	 */
	class Enqueue {

		/**
		 * Asset suffix: '.min', or '' when SCRIPT_DEBUG is on.
		 *
		 * @var string
		 */
		public $suffix = '';

		/**
		 * Constructor. Registers hooks.
		 */
		public function __construct() {

			$this->suffix = ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? '' : '.min';

			add_action( 'wp_enqueue_scripts', array( $this, 'frontend_assets' ) );

			add_action( 'admin_enqueue_scripts', array( $this, 'admin_assets' ) );
		}

		/**
		 * Register front-end assets and enqueue them early when the page needs them.
		 */
		public function frontend_assets() {

			$this->register_frontend_assets();

			if ( $this->page_needs_assets() ) {

				wp_enqueue_style( 'simple-photo-album_styles' );

				if ( 'none' !== simple_photo_album()->helper()->get_option( 'simpa_lightbox' ) ) {
					wp_enqueue_script( 'simple-photo-album_scripts' );
				}
			}
		}

		/**
		 * Register the front-end style, script and lightbox settings. Handle names are unchanged from 1.2.x so existing dequeue snippets keep working.
		 */
		public function register_frontend_assets() {

			if ( wp_style_is( 'simple-photo-album_styles', 'registered' ) ) {
				return;
			}

			$h = simple_photo_album()->helper();

			wp_register_style( 'simple-photo-album_styles', SIMPLE_PHOTO_ALBUM_URL . 'assets/css/simple-photo-album' . $this->get_asset_sufix() . '.css', array(), SIMPLE_PHOTO_ALBUM_VERSION );

			wp_add_inline_style( 'simple-photo-album_styles', simple_photo_album()->action()->get_css_variables() );

			wp_register_script( 'simple-photo-album_scripts', SIMPLE_PHOTO_ALBUM_URL . 'assets/js/simple-photo-album' . $this->get_asset_sufix() . '.js', array(), SIMPLE_PHOTO_ALBUM_VERSION, true );

			$settings = apply_filters(
				'simpa_lightbox_settings',
				array(
					'thumbs'         => (bool) $h->get_option( 'simpa_lightbox_thumbs' ),
					'captions'       => (bool) $h->get_option( 'simpa_lightbox_captions' ),
					'download'       => (bool) $h->get_option( 'simpa_lightbox_download' ),
					'protect'        => (bool) $h->get_option( 'simpa_lightbox_protect' ),
					'slideshow'      => (bool) $h->get_option( 'simpa_lightbox_slideshow' ),
					'slideshowSpeed' => 4000,
					'loop'           => true,
					'i18n'           => array(
						'dialog'     => __( 'Image viewer', 'simple-photo-album' ),
						'close'      => __( 'Close (Esc)', 'simple-photo-album' ),
						'prev'       => __( 'Previous image', 'simple-photo-album' ),
						'next'       => __( 'Next image', 'simple-photo-album' ),
						'zoomIn'     => __( 'Zoom in', 'simple-photo-album' ),
						'zoomOut'    => __( 'Zoom out', 'simple-photo-album' ),
						'play'       => __( 'Start slideshow', 'simple-photo-album' ),
						'pause'      => __( 'Pause slideshow', 'simple-photo-album' ),
						'fullscreen' => __( 'Toggle fullscreen', 'simple-photo-album' ),
						'download'   => __( 'Download image', 'simple-photo-album' ),
						/* translators: 1: current image number, 2: total images */
						'counter'    => __( '%1$s / %2$s', 'simple-photo-album' ),
						'error'      => __( 'This image could not be loaded.', 'simple-photo-album' ),
						'thumbs'     => __( 'Thumbnails', 'simple-photo-album' ),
						/* translators: %s: number of albums shown by the category filter (one). */
						'filterOne'  => __( '%s album', 'simple-photo-album' ),
						/* translators: %s: number of albums shown by the category filter (several). */
						'filterMany' => __( '%s albums', 'simple-photo-album' ),
						/* translators: %s: number of photos shown by the filter (one). */
						'photoOne'   => __( '%s photo', 'simple-photo-album' ),
						/* translators: %s: number of photos shown by the filter (several). */
						'photoMany'  => __( '%s photos', 'simple-photo-album' ),
						'loading'    => __( 'Loading…', 'simple-photo-album' ),
						'loadError'  => __( 'Couldn’t load more photos. Try again.', 'simple-photo-album' ),
					),
				)
			);

			wp_add_inline_script( 'simple-photo-album_scripts', 'window.simpaLightboxSettings = ' . wp_json_encode( $settings ) . ';', 'before' );
		}

		/**
		 * Whether the current page uses the plugin, so CSS can load in the head.
		 *
		 * @return bool
		 */
		public function page_needs_assets() {

			if ( is_singular( 'simpa_album' ) ) {
				return true;
			}

			$post = get_post();

			$needs = false;

			if ( is_singular() && $post && ( has_shortcode( $post->post_content, 'simple_photo_album' ) || ( function_exists( 'has_block' ) && has_block( 'simple-photo-album/album', $post ) ) ) ) {
				$needs = true;
			}

			return (bool) apply_filters( 'simpa_load_assets', $needs );
		}

		/**
		 * Enqueue admin assets on album screens.
		 */
		public function admin_assets() {

			$screen = get_current_screen();

			if ( is_object( $screen ) && 'simpa_album' === $screen->post_type ) {

				wp_enqueue_style( 'simple-photo-album_admin_styles', SIMPLE_PHOTO_ALBUM_URL . 'assets/css/simple-photo-album-admin-style' . $this->get_asset_sufix() . '.css', array(), SIMPLE_PHOTO_ALBUM_VERSION );

				if ( 'post' === $screen->base ) {
					wp_enqueue_media();
				}

				wp_enqueue_script( 'simple-photo-album_main_scripts', SIMPLE_PHOTO_ALBUM_URL . 'assets/js/simple-photo-album-admin-script' . $this->get_asset_sufix() . '.js', array( 'jquery', 'jquery-ui-sortable' ), SIMPLE_PHOTO_ALBUM_VERSION, true );

				wp_localize_script(
					'simple-photo-album_main_scripts',
					'simpaAdmin',
					array(
						'confirmRemoveAll' => __( 'Remove all photos from this album? (The images stay in your Media Library.)', 'simple-photo-album' ),
						'copied'           => __( 'Copied!', 'simple-photo-album' ),
						'setCover'         => __( 'Set as cover', 'simple-photo-album' ),
						'isCover'          => __( 'Cover', 'simple-photo-album' ),
						'remove'           => __( 'Remove', 'simple-photo-album' ),
						'edit'             => __( 'Edit details', 'simple-photo-album' ),
						'editUrl'          => admin_url( 'post.php?action=edit&post=' ),
						'duplicates'       => __( 'Some selected images were already in the album and were skipped.', 'simple-photo-album' ),
						/* translators: %s: number of photos */
						'countSingular'    => __( '%s photo', 'simple-photo-album' ),
						/* translators: %s: number of photos */
						'countPlural'      => __( '%s photos', 'simple-photo-album' ),
					)
				);

			}
		}

		/**
		 * Asset file suffix: ".min" unless SCRIPT_DEBUG is on.
		 *
		 * @return string
		 */
		public function get_asset_sufix() {

			return $this->suffix;
		}
	}

}
