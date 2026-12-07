<?php
/**
 * Customizer panel and settings.
 *
 * @package simpa
 */

namespace simpa\admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'simpa\admin\Customizer' ) ) {

	/**
	 * Class Customizer
	 *
	 * @package simpa
	 *
	 * Setting IDs are unchanged from 1.2.x (stored as plain options), new 1.3.0
	 * settings use the simpa_ prefix.
	 */
	class Customizer {
		/**
		 * Constructor. Registers hooks.
		 */
		public function __construct() {

			add_action( 'customize_register', array( $this, 'simpa_customize_register' ) );

			add_action( 'customize_preview_init', array( $this, 'preview_script' ) );
		}

		/**
		 * Enqueue the live preview script for the Customizer preview frame.
		 */
		public function preview_script() {

			wp_enqueue_script( 'simple-photo-album-customizer', SIMPLE_PHOTO_ALBUM_URL . 'assets/js/simple-photo-album-customizer.js', array( 'customize-preview' ), SIMPLE_PHOTO_ALBUM_VERSION, true );
		}

		/**
		 * Default value of a plugin option.
		 *
		 * @param string $key Option name.
		 *
		 * @return mixed
		 */
		protected function defaults( $key ) {
			$d = simple_photo_album()->action()->default_options;
			return isset( $d[ $key ] ) ? $d[ $key ] : '';
		}

		/**
		 * Sanitize a column count (1-12).
		 *
		 * @param mixed $value Raw value.
		 *
		 * @return int
		 */
		public function sanitize_columns( $value ) {
			return max( 1, min( 12, absint( $value ) ) );
		}

		/**
		 * Sanitize a "photos per page" value (0-200, 0 = all).
		 *
		 * @param mixed $value Raw value.
		 *
		 * @return int
		 */
		public function sanitize_per_page( $value ) {
			return min( 200, absint( $value ) );
		}

		/**
		 * Sanitize a pixel value (0-200).
		 *
		 * @param mixed $value Raw value.
		 *
		 * @return int
		 */
		public function sanitize_px( $value ) {
			return min( 200, absint( $value ) );
		}

		/**
		 * Sanitize an image dimension (50-4000).
		 *
		 * @param mixed $value Raw value.
		 *
		 * @return int
		 */
		public function sanitize_size( $value ) {
			return max( 50, min( 4000, absint( $value ) ) );
		}

		/**
		 * Sanitize a checkbox value.
		 *
		 * @param mixed $value Raw value.
		 *
		 * @return int 1 or 0.
		 */
		public function sanitize_checkbox( $value ) {
			return $value ? 1 : 0;
		}

		/**
		 * Checkbox value for the Customizer's JavaScript.
		 *
		 * @since 1.3.0
		 *
		 * @param mixed $value Stored value ("1", "0", 1, 0 or "").
		 *
		 * @return bool
		 */
		public function checkbox_js_value( $value ) {
			return (bool) absint( $value );
		}

		/**
		 * Sanitize a select/radio value against the control's choices.
		 *
		 * @param string               $value   Raw value.
		 * @param WP_Customize_Setting $setting Setting being sanitized.
		 *
		 * @return string
		 */
		public function sanitize_choice( $value, $setting ) {
			$control = $setting->manager->get_control( $setting->id . '_control' );
			$choices = $control && ! empty( $control->choices ) ? array_keys( $control->choices ) : array();
			return in_array( $value, $choices, true ) ? $value : $setting->default;
		}

		/**
		 * Register a number setting and control.
		 *
		 * @param WP_Customize_Manager $wp_customize Customizer manager.
		 * @param string               $id           Setting ID.
		 * @param string               $section      Section ID.
		 * @param string               $label        Control label.
		 * @param string               $description  Control description.
		 * @param string               $sanitize     Sanitize method name on this class.
		 * @param int                  $min          Minimum value.
		 * @param int                  $max          Maximum value.
		 * @param string               $transport    "postMessage" or "refresh".
		 */
		protected function number( $wp_customize, $id, $section, $label, $description, $sanitize, $min, $max, $transport = 'postMessage' ) {

			$wp_customize->add_setting(
				$id,
				array(
					'default'           => $this->defaults( $id ),
					'type'              => 'option',
					'transport'         => $transport,
					'sanitize_callback' => array( $this, $sanitize ),
				)
			);

			$wp_customize->add_control(
				$id . '_control',
				array(
					'label'       => $label,
					'section'     => $section,
					'settings'    => $id,
					'type'        => 'number',
					'description' => $description,
					'input_attrs' => array(
						'min'  => $min,
						'max'  => $max,
						'step' => 1,
					),
				)
			);
		}

		/**
		 * Register a select or radio setting and control.
		 *
		 * @param WP_Customize_Manager $wp_customize Customizer manager.
		 * @param string               $id           Setting ID.
		 * @param string               $section      Section ID.
		 * @param string               $label        Control label.
		 * @param array                $choices      Value => label pairs.
		 * @param string               $description  Control description.
		 * @param string               $type         "select" or "radio".
		 */
		protected function choice( $wp_customize, $id, $section, $label, $choices, $description = '', $type = 'select' ) {

			$wp_customize->add_setting(
				$id,
				array(
					'default'           => $this->defaults( $id ),
					'type'              => 'option',
					'transport'         => 'refresh',
					'sanitize_callback' => array( $this, 'sanitize_choice' ),
				)
			);

			$wp_customize->add_control(
				$id . '_control',
				array(
					'label'       => $label,
					'section'     => $section,
					'settings'    => $id,
					'type'        => $type,
					'choices'     => $choices,
					'description' => $description,
				)
			);
		}

		/**
		 * Register a checkbox setting and control.
		 *
		 * @param WP_Customize_Manager $wp_customize Customizer manager.
		 * @param string               $id           Setting ID.
		 * @param string               $section      Section ID.
		 * @param string               $label        Control label.
		 * @param string               $description  Control description.
		 */
		protected function checkbox( $wp_customize, $id, $section, $label, $description = '' ) {

			$wp_customize->add_setting(
				$id,
				array(
					'default'              => $this->defaults( $id ),
					'type'                 => 'option',
					'transport'            => 'refresh',
					'sanitize_callback'    => array( $this, 'sanitize_checkbox' ),
					// Stored options are strings and JavaScript treats "0" as true: send a boolean.
					'sanitize_js_callback' => array( $this, 'checkbox_js_value' ),
				)
			);

			$wp_customize->add_control(
				$id . '_control',
				array(
					'label'       => $label,
					'section'     => $section,
					'settings'    => $id,
					'type'        => 'checkbox',
					'description' => $description,
				)
			);
		}

		/**
		 * Register the Simple Photo Album panel, sections, settings and controls.
		 *
		 * @param WP_Customize_Manager $wp_customize Customizer manager.
		 */
		public function simpa_customize_register( $wp_customize ) {

			// Create our panels.

			$wp_customize->add_panel(
				'simpa',
				array(
					'title'       => __( 'Simple Photo Album', 'simple-photo-album' ),
					'description' => __( 'Customize photo album settings', 'simple-photo-album' ),
				)
			);

			// Create our sections.

			$wp_customize->add_section(
				'simpa_albums',
				array(
					'title'       => __( 'Albums', 'simple-photo-album' ),
					'panel'       => 'simpa',
					'description' => __( 'These settings will be used when displaying all albums using <code>[simple_photo_album]</code> shortcode.', 'simple-photo-album' ),
				)
			);

			$wp_customize->add_section(
				'simpa_photos',
				array(
					'title'       => __( 'Album Photos', 'simple-photo-album' ),
					'panel'       => 'simpa',
					'description' => __( 'These settings will be used when displaying individual albums.', 'simple-photo-album' ),
				)
			);

			$wp_customize->add_section(
				'simpa_lightbox',
				array(
					'title'       => __( 'Lightbox', 'simple-photo-album' ),
					'panel'       => 'simpa',
					'description' => __( 'The built-in lightbox blocks other lightbox scripts on album photos, so only one viewer opens.', 'simple-photo-album' ),
				)
			);

			$wp_customize->add_section(
				'simpa_advanced',
				array(
					'title'       => __( 'Advanced', 'simple-photo-album' ),
					'panel'       => 'simpa',
					'description' => __( 'Sizes for image thumbnail generation. <strong>Regeneration of thumbnail is required once you change these settings.</strong> <em style="color:red;">If you are not sure what it is, leave it as default.</em>', 'simple-photo-album' ),
				)
			);

			/* Albums */
			$this->choice(
				$wp_customize,
				'simpa_card_style',
				'simpa_albums',
				__( 'Style', 'simple-photo-album' ),
				array(
					'modern'  => __( 'Modern', 'simple-photo-album' ),
					'classic' => __( 'Classic (version 1.2)', 'simple-photo-album' ),
				),
				__( 'Applies to album cards and photos.', 'simple-photo-album' )
			);

			$this->choice(
				$wp_customize,
				'simpa_album_title',
				'simpa_albums',
				__( 'Album title', 'simple-photo-album' ),
				array(
					'overlay' => __( 'On the cover (always visible)', 'simple-photo-album' ),
					'below'   => __( 'Below the cover', 'simple-photo-album' ),
					'hover'   => __( 'Show on hover', 'simple-photo-album' ),
				),
				__( 'Modern style only. On touch screens "Show on hover" is always visible.', 'simple-photo-album' )
			);

			$this->choice(
				$wp_customize,
				'simpa_hover_effect',
				'simpa_albums',
				__( 'Hover effect', 'simple-photo-album' ),
				array(
					'zoom'      => __( 'Zoom', 'simple-photo-album' ),
					'grayscale' => __( 'Grayscale', 'simple-photo-album' ),
					'none'      => __( 'None', 'simple-photo-album' ),
				),
				__( 'Modern style only.', 'simple-photo-album' )
			);

			$this->checkbox( $wp_customize, 'simpa_show_count', 'simpa_albums', __( 'Show number of photos', 'simple-photo-album' ) );

			$this->number( $wp_customize, 'simpa_border_radius', 'simpa_albums', __( 'Corner radius (px)', 'simple-photo-album' ), __( 'Modern style only.', 'simple-photo-album' ), 'sanitize_px', 0, 40 );

			$this->number( $wp_customize, 'album_columns_desktop', 'simpa_albums', __( 'No. of album columns (Desktop)', 'simple-photo-album' ), __( 'Desktop/Laptop', 'simple-photo-album' ), 'sanitize_columns', 1, 12 );
			$this->number( $wp_customize, 'album_columns_tablet', 'simpa_albums', __( 'No. of album columns (Tablet)', 'simple-photo-album' ), __( 'Tablet/Ipad', 'simple-photo-album' ), 'sanitize_columns', 1, 12 );
			$this->number( $wp_customize, 'album_columns_mobile', 'simpa_albums', __( 'No. of album columns (Mobile)', 'simple-photo-album' ), __( 'Mobile', 'simple-photo-album' ), 'sanitize_columns', 1, 12 );
			$this->number( $wp_customize, 'album_columns_gap', 'simpa_albums', __( 'Space between columns and rows (px)', 'simple-photo-album' ), __( 'Gap between 2 album blocks in (px)', 'simple-photo-album' ), 'sanitize_px', 0, 200 );

			$wp_customize->add_setting(
				'simpa_albums_page',
				array(
					'default'           => 0,
					'type'              => 'option',
					'transport'         => 'refresh',
					'sanitize_callback' => 'absint',
				)
			);
			$wp_customize->add_control(
				'simpa_albums_page_control',
				array(
					'label'       => __( 'Albums page', 'simple-photo-album' ),
					'section'     => 'simpa_albums',
					'settings'    => 'simpa_albums_page',
					'type'        => 'dropdown-pages',
					'description' => __( 'The page that contains [simple_photo_album]. Adds an "All albums" link on each album page.', 'simple-photo-album' ),
				)
			);

			/* Photos */
			$this->choice(
				$wp_customize,
				'simpa_photo_order',
				'simpa_photos',
				__( 'Photo order', 'simple-photo-album' ),
				array(
					'manual' => __( 'As arranged in the album editor (drag & drop)', 'simple-photo-album' ),
					'id'     => __( 'Upload order (version 1.2 behaviour)', 'simple-photo-album' ),
				)
			);

			$this->choice(
				$wp_customize,
				'simpa_photo_layout',
				'simpa_photos',
				__( 'Photo layout', 'simple-photo-album' ),
				array(
					'grid'    => __( 'Grid (equal size, cropped)', 'simple-photo-album' ),
					'masonry' => __( 'Masonry (natural shape, staggered columns)', 'simple-photo-album' ),
				),
				__( 'For album photos and the portfolio view. Can be changed per gallery with layout="".', 'simple-photo-album' )
			);

			$this->number( $wp_customize, 'simpa_album_per_page', 'simpa_photos', __( 'Photos per page in an album', 'simple-photo-album' ), __( 'Albums with more photos get a "Load more" button. 0 shows all photos at once.', 'simple-photo-album' ), 'sanitize_per_page', 0, 200, 'refresh' );

			$this->number( $wp_customize, 'simpa_portfolio_per_page', 'simpa_photos', __( 'Photos per page in the portfolio view', 'simple-photo-album' ), __( 'For [simple_photo_album view="photos"]. 0 shows all photos at once (not recommended for many photos).', 'simple-photo-album' ), 'sanitize_per_page', 0, 200, 'refresh' );

			$this->checkbox( $wp_customize, 'simpa_cover_in_gallery', 'simpa_photos', __( 'Add the cover photo to the album', 'simple-photo-album' ), __( 'When the cover is not one of the album\'s photos, show it as the last photo (version 1.2 behaviour).', 'simple-photo-album' ) );

			$this->number( $wp_customize, 'photo_columns_desktop', 'simpa_photos', __( 'No. of photo columns (Desktop)', 'simple-photo-album' ), __( 'Desktop/Laptop', 'simple-photo-album' ), 'sanitize_columns', 1, 12 );
			$this->number( $wp_customize, 'photo_columns_tablet', 'simpa_photos', __( 'No. of photo columns (Tablet)', 'simple-photo-album' ), __( 'Tablet', 'simple-photo-album' ), 'sanitize_columns', 1, 12 );
			$this->number( $wp_customize, 'photo_columns_mobile', 'simpa_photos', __( 'No. of photo columns (Mobile)', 'simple-photo-album' ), __( 'Mobile', 'simple-photo-album' ), 'sanitize_columns', 1, 12 );
			$this->number( $wp_customize, 'photo_columns_gap', 'simpa_photos', __( 'Space between columns and rows (px)', 'simple-photo-album' ), __( 'Gap between 2 photos in (px)', 'simple-photo-album' ), 'sanitize_px', 0, 200 );

			/* Lightbox */
			$this->choice(
				$wp_customize,
				'simpa_lightbox',
				'simpa_lightbox',
				__( 'Lightbox', 'simple-photo-album' ),
				array(
					'builtin' => __( 'Built-in lightbox (recommended)', 'simple-photo-album' ),
					'none'    => __( 'None: link to the image file / let my theme handle it', 'simple-photo-album' ),
				)
			);

			$this->checkbox( $wp_customize, 'simpa_lightbox_thumbs', 'simpa_lightbox', __( 'Show thumbnail strip', 'simple-photo-album' ) );
			$this->checkbox( $wp_customize, 'simpa_lightbox_captions', 'simpa_lightbox', __( 'Show captions', 'simple-photo-album' ), __( 'Uses the image caption from the Media Library.', 'simple-photo-album' ) );
			$this->checkbox( $wp_customize, 'simpa_lightbox_slideshow', 'simpa_lightbox', __( 'Show slideshow button', 'simple-photo-album' ) );
			$this->checkbox( $wp_customize, 'simpa_lightbox_download', 'simpa_lightbox', __( 'Show download button', 'simple-photo-album' ) );
			$this->checkbox( $wp_customize, 'simpa_lightbox_protect', 'simpa_lightbox', __( 'Discourage saving images', 'simple-photo-album' ), __( 'Disables right-click and dragging on photos. This only deters casual copying.', 'simple-photo-album' ) );

			/* Advanced: thumbnail sizes */
			$this->number( $wp_customize, 'cover_width', 'simpa_advanced', __( 'Cover image width', 'simple-photo-album' ), __( 'Displayed in album block. (Size in px)', 'simple-photo-album' ), 'sanitize_size', 50, 4000, 'refresh' );
			$this->number( $wp_customize, 'cover_height', 'simpa_advanced', __( 'Cover image height', 'simple-photo-album' ), __( 'Displayed in album block. (Size in px)', 'simple-photo-album' ), 'sanitize_size', 50, 4000, 'refresh' );
			$this->number( $wp_customize, 'photo_width', 'simpa_advanced', __( 'Album photo width', 'simple-photo-album' ), __( 'Displayed in individual album view. (Size in px)', 'simple-photo-album' ), 'sanitize_size', 50, 4000, 'refresh' );
			$this->number( $wp_customize, 'photo_height', 'simpa_advanced', __( 'Album photo height', 'simple-photo-album' ), __( 'Displayed in individual album view. (Size in px)', 'simple-photo-album' ), 'sanitize_size', 50, 4000, 'refresh' );
		}
	}

}
