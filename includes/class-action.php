<?php
/**
 * General hooks: defaults, upgrades, CSS variables, image sizes and the single album page.
 *
 * @package simpa
 */

namespace simpa;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'simpa\Action' ) ) {

	/**
	 * Class Action
	 *
	 * @package simpa
	 */
	class Action {

		/**
		 * Default value of every plugin option, keyed by option name.
		 *
		 * @var array
		 */
		public $default_options = array();

		/**
		 * Constructor. Registers hooks.
		 */
		public function __construct() {

			register_activation_hook( SIMPLE_PHOTO_ALBUM_PLUGIN, array( $this, 'activation_hook' ) );

			register_deactivation_hook( SIMPLE_PHOTO_ALBUM_PLUGIN, array( $this, 'deactivation_hook' ) );

			$this->default_options = array(

				/* 1.2.x options (names kept for backward compatibility) */
				'cover_width'              => 300,
				'cover_height'             => 350,
				'photo_width'              => 300,
				'photo_height'             => 350,
				'album_columns_desktop'    => 4,
				'album_columns_tablet'     => 3,
				'album_columns_mobile'     => 2,
				'album_columns_gap'        => '15',
				'photo_columns_desktop'    => 4,
				'photo_columns_tablet'     => 3,
				'photo_columns_mobile'     => 2,
				'photo_columns_gap'        => '15',

				/* 1.3.0 options */
				'simpa_photo_order'        => 'manual',  // manual | id (1.2.x behaviour).
				'simpa_card_style'         => 'modern',  // modern | classic.
				'simpa_album_title'        => 'overlay', // overlay | below | hover.
				'simpa_show_count'         => 1,
				'simpa_hover_effect'       => 'zoom',    // zoom | grayscale | none.
				'simpa_border_radius'      => 8,
				'simpa_albums_page'        => 0,
				'simpa_lightbox'           => 'builtin', // builtin | none.
				'simpa_lightbox_thumbs'    => 1,
				'simpa_lightbox_captions'  => 1,
				'simpa_lightbox_download'  => 0,
				'simpa_lightbox_protect'   => 1,
				'simpa_lightbox_slideshow' => 1,
				'simpa_cover_in_gallery'   => 0,
				'simpa_photo_layout'       => 'grid',
				'simpa_album_per_page'     => 40, // Load More in single albums (0 = show all).
				'simpa_portfolio_per_page' => 24, // Load More in the portfolio view.
			);

			$this->default_options = apply_filters( 'simpa_default_options', $this->default_options );

			add_action( 'simpa_activation', array( $this, 'add_default_settings' ) );

			add_action( 'init', array( $this, 'maybe_upgrade' ), 5 );

			add_action( 'after_setup_theme', array( $this, 'add_image_sizes' ) );

			add_filter( 'enter_title_here', array( $this, 'change_title_placeholder' ) );

			add_filter( 'the_content', array( $this, 'filter_single_page_content' ), 99 );

			add_action( 'init', array( $this, 'register_block_template' ) );
		} /* end of __construct */

		/**
		 * Kept for backward compatibility. Since WordPress 4.6, translations for plugins
		 * hosted on WordPress.org are loaded automatically.
		 *
		 * @deprecated 1.3.0
		 */
		public function plugin_i18n() {
		}

		/**
		 * Fire simpa_activation on plugin activation.
		 */
		public function activation_hook() {
			/* Add default options */
			do_action( 'simpa_activation' );
		}

		/**
		 * Fire simpa_deactivation on plugin deactivation.
		 */
		public function deactivation_hook() {

			do_action( 'simpa_deactivation' );
		}

		/**
		 * Add default options on a fresh install.
		 */
		public function add_default_settings() {

			$simpa_version = get_option( 'simpa_version' );

			if ( ! $simpa_version ) {
				/*
				 * A site can have albums but no simpa_version (e.g. plugin was copied in
				 * without activation). Treat that as an upgrade, not a fresh install.
				 */
				if ( $this->has_existing_albums() ) {
					$this->maybe_upgrade();
					return;
				}

				add_option( 'simpa_version', SIMPLE_PHOTO_ALBUM_VERSION );

				foreach ( $this->default_options as $key => $value ) {
					add_option( $key, $value );
				}
			}
		} /* end add_default_settings */

		/**
		 * Run upgrade routines. Called on every load (one autoloaded option) because the activation hook does not run when a plugin is updated.
		 */
		public function maybe_upgrade() {

			$installed = get_option( 'simpa_version' );

			if ( $installed && version_compare( $installed, SIMPLE_PHOTO_ALBUM_VERSION, '>=' ) ) {
				return;
			}

			if ( ! $installed && ! $this->has_existing_albums() ) {
				/* Fresh install that never ran the activation hook. */
				$this->add_default_settings();
				return;
			}

			/*
			 * Upgrading from 1.2.x or older.
			 * 1.2.x always displayed photos sorted by attachment ID (ignoring the
			 * drag & drop order in admin). Keep that so existing albums look exactly
			 * the same; site owners can switch to "manual" in the Customizer.
			 */
			if ( ! $installed || version_compare( $installed, '1.3.0', '<' ) ) {
				add_option( 'simpa_photo_order', 'id' );
				add_option( 'simpa_cover_in_gallery', 1 );
				add_option( 'simpa_album_per_page', 0 ); // 1.2.x showed every photo of an album at once.
			}

			update_option( 'simpa_version', SIMPLE_PHOTO_ALBUM_VERSION );

			do_action( 'simpa_upgraded', $installed, SIMPLE_PHOTO_ALBUM_VERSION );
		}

		/**
		 * Whether any album exists, used to tell a fresh install from an upgrade.
		 *
		 * @return bool
		 */
		public function has_existing_albums() {

			$found = get_posts(
				array(
					'post_type'      => 'simpa_album',
					'post_status'    => 'any',
					'posts_per_page' => 1,
					'fields'         => 'ids',
					'no_found_rows'  => true,
				)
			);

			return ! empty( $found );
		}

		/**
		 * CSS variables built from plugin settings, as a ":root" rule.
		 *
		 * Added to the plugin stylesheet with wp_add_inline_style(), so it only
		 * loads on pages that show a gallery.
		 *
		 * @since 1.3.0
		 *
		 * @return string
		 */
		public function get_css_variables() {

			$h = simple_photo_album()->helper();

			$vars = array(
				'--album_columns_desktop' => 'repeat(' . absint( $h->get_option( 'album_columns_desktop' ) ) . ',1fr)',
				'--album_columns_tablet'  => 'repeat(' . absint( $h->get_option( 'album_columns_tablet' ) ) . ',1fr)',
				'--album_columns_mobile'  => 'repeat(' . absint( $h->get_option( 'album_columns_mobile' ) ) . ',1fr)',
				'--album_columns_gutter'  => absint( $h->get_option( 'album_columns_gap' ) ) . 'px',
				'--photo_columns_desktop' => 'repeat(' . absint( $h->get_option( 'photo_columns_desktop' ) ) . ',1fr)',
				'--photo_columns_tablet'  => 'repeat(' . absint( $h->get_option( 'photo_columns_tablet' ) ) . ',1fr)',
				'--photo_columns_mobile'  => 'repeat(' . absint( $h->get_option( 'photo_columns_mobile' ) ) . ',1fr)',
				'--photo_columns_gutter'  => absint( $h->get_option( 'photo_columns_gap' ) ) . 'px',
				/* 1.3.0: plain numbers, used by the masonry layout */
				'--photo_cols_desktop'    => max( 1, absint( $h->get_option( 'photo_columns_desktop' ) ) ),
				'--photo_cols_tablet'     => max( 1, absint( $h->get_option( 'photo_columns_tablet' ) ) ),
				'--photo_cols_mobile'     => max( 1, absint( $h->get_option( 'photo_columns_mobile' ) ) ),
				/* 1.3.0 */
				'--simpa-radius'          => absint( $h->get_option( 'simpa_border_radius' ) ) . 'px',
				'--simpa-cover-ratio'     => max( 1, absint( $h->get_option( 'cover_width' ) ) ) . ' / ' . max( 1, absint( $h->get_option( 'cover_height' ) ) ),
				'--simpa-photo-ratio'     => max( 1, absint( $h->get_option( 'photo_width' ) ) ) . ' / ' . max( 1, absint( $h->get_option( 'photo_height' ) ) ),
			);

			$vars = apply_filters( 'simpa_css_variables', $vars );

			$css = '';
			foreach ( (array) $vars as $name => $value ) {
				/* Only characters that are valid in custom property names and these values. */
				$name  = preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $name );
				$value = preg_replace( '/[^a-zA-Z0-9 ,.%()\/#_-]/', '', (string) $value );
				if ( 0 === strpos( $name, '--' ) && '' !== $value ) {
					$css .= $name . ':' . $value . ';';
				}
			}

			return ':root{' . $css . '}';
		}

		/**
		 * Kept for backward compatibility. Since 1.3.0 the CSS variables are added
		 * with wp_add_inline_style(); see get_css_variables().
		 *
		 * @deprecated 1.3.0
		 */
		public function root_define() {
		}

		/**
		 * Register a simple album page template for block themes (WordPress 6.7+).
		 *
		 * Block themes otherwise use their blog post template, which shows an
		 * empty "Written by ... in ..." line for albums. A theme's own
		 * single-simpa_album template still takes priority.
		 *
		 * @since 1.3.0
		 */
		public function register_block_template() {

			if ( ! function_exists( 'register_block_template' ) || ! function_exists( 'wp_is_block_theme' ) || ! wp_is_block_theme() ) {
				return;
			}

			register_block_template(
				'simple-photo-album//single-simpa_album',
				array(
					'title'       => __( 'Single Album', 'simple-photo-album' ),
					'description' => __( 'Displays a single photo album.', 'simple-photo-album' ),
					'post_types'  => array( 'simpa_album' ),
					'content'     => '<!-- wp:template-part {"slug":"header","tagName":"header"} /-->'
						. '<!-- wp:group {"tagName":"main","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->'
						. '<main class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">'
						. '<!-- wp:post-title {"level":1} /-->'
						. '<!-- wp:post-content {"layout":{"type":"constrained"}} /-->'
						. '</main><!-- /wp:group -->'
						. '<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->',
				)
			);
		}

		/**
		 * Register the album cover and photo image sizes.
		 */
		public function add_image_sizes() {

			$cover_width  = simple_photo_album()->helper()->get_option( 'cover_width' );
			$cover_height = simple_photo_album()->helper()->get_option( 'cover_height' );

			$photo_width  = simple_photo_album()->helper()->get_option( 'photo_width' );
			$photo_height = simple_photo_album()->helper()->get_option( 'photo_height' );

			add_image_size( 'simpa_album_cover', absint( $cover_width ), absint( $cover_height ), true );
			add_image_size( 'simpa_gallery_photo', absint( $photo_width ), absint( $photo_height ), true );
		}

		/**
		 * Use "Album title" as the title placeholder on the album editor.
		 *
		 * @param string $title Placeholder text.
		 *
		 * @return string
		 */
		public function change_title_placeholder( $title ) {

			$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

			if ( $screen && 'simpa_album' === $screen->post_type ) {
				$title = __( 'Album title', 'simple-photo-album' );
			}

			return $title;
		}

		/**
		 * Replace the content of a single album page with its gallery (or the password form).
		 *
		 * @param string $content Post content.
		 *
		 * @return string
		 */
		public function filter_single_page_content( $content ) {

			if ( is_singular( 'simpa_album' ) ) {
				/* 1.2.x bypassed password protection here. */
				if ( post_password_required() ) {
					return get_the_password_form();
				}

				$content = simple_photo_album()->shortcode()->shortcode_cb( array( 'id' => get_the_id() ), null, 'simple_photo_album', true );

			}

			return $content;
		}
	}

}
