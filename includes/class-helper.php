<?php
/**
 * Shared helpers, available as simple_photo_album()->helper().
 *
 * @package simpa
 */

namespace simpa;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'simpa\Helper' ) ) {


	/**
	 * Class Helper
	 *
	 * @package simpa
	 * includes common items
	 * @access simple_photo_album()->helper()->method_name();
	 */
	class Helper {

		/**
		 * Per-request cache of option values.
		 *
		 * @var array
		 */
		public $options = array();

		/**
		 * Get the cover attachment ID saved for an album.
		 *
		 * @param int|WP_Post|null $post Album ID or object. Defaults to the current post.
		 *
		 * @return int|false Attachment ID, 0 when none, false when the album does not exist.
		 */
		public function get_album_cover_id( $post = null ) {
			$post = get_post( $post );
			if ( ! $post ) {
				return false;
			}

			$thumbnail_id = (int) get_post_meta( $post->ID, '_album_cover', true );

			return (int) apply_filters(
				'album_cover_id', // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- public 1.2.x hook, name must not change.
				$thumbnail_id,
				$post
			);
		}

		/**
		 * Whether an album has a cover image saved.
		 *
		 * @param int|WP_Post|null $post Album ID or object. Defaults to the current post.
		 *
		 * @return bool
		 */
		public function has_album_cover( $post = null ) {

			$thumbnail_id = $this->get_album_cover_id( $post );

			$has_thumbnail = (bool) $thumbnail_id;

			return (bool) apply_filters(
				'has_album_cover', // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- public 1.2.x hook, name must not change.
				$has_thumbnail,
				$post,
				$thumbnail_id
			);
		}

		/**
		 * Get a plugin option, falling back to the plugin default.
		 *
		 * @param string|false $option_key Option name.
		 *
		 * @return mixed Option value, or false for an empty key.
		 */
		public function get_option( $option_key = false ) {

			if ( ! $option_key ) {

				return false;

			}

			$default_options = simple_photo_album()->action()->default_options;

			if ( ! isset( $this->options[ $option_key ] ) ) {
				$default                      = isset( $default_options[ $option_key ] ) ? $default_options[ $option_key ] : false;
				$this->options[ $option_key ] = get_option( $option_key, $default );
			}

			if ( isset( $this->options[ $option_key ] ) ) {

				return $this->options[ $option_key ];

			}

			return false;
		}

		/**
		 * Raw photo IDs saved for an album, in the order arranged in the admin.
		 *
		 * @param int $album_id Album ID.
		 *
		 * @return int[]
		 */
		public function get_saved_photo_ids( $album_id ) {

			$ids = get_post_meta( $album_id, '_simpa_photos', true );

			if ( ! $ids || ! is_array( $ids ) ) {
				return array();
			}

			$ids = array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) );

			return $ids;
		}

		/**
		 * Photo IDs to display: ordered, deleted attachments removed, cover appended when it is not already in the album (1.2.x behaviour).
		 *
		 * @param int  $album_id      Album ID.
		 * @param bool $include_cover Whether to append the cover image.
		 *
		 * @return int[]
		 */
		public function get_album_photos( $album_id, $include_cover = true ) {

			$ids = $this->get_saved_photo_ids( $album_id );

			if ( 'id' === $this->get_option( 'simpa_photo_order' ) ) {
				sort( $ids ); // 1.2.x behaviour.
			}

			/* Drop attachments that were deleted from the media library. */
			if ( ! empty( $ids ) && function_exists( '_prime_post_caches' ) ) {
				_prime_post_caches( $ids, false, true );
			}

			$ids = array_values(
				array_filter(
					$ids,
					function ( $id ) {
						return 'attachment' === get_post_type( $id );
					}
				)
			);

			/*
			 * 1.2.x always added the cover to the gallery when it was not one of the
			 * album's photos. Kept for upgraded sites; new installs show only the photos.
			 */
			if ( $include_cover && $this->get_option( 'simpa_cover_in_gallery' ) && $this->has_album_cover( $album_id ) ) {

				$cover_id = $this->get_album_cover_id( $album_id );

				if ( $cover_id && ! in_array( $cover_id, $ids, true ) && 'attachment' === get_post_type( $cover_id ) ) {
					$ids[] = $cover_id;
				}
			}

			return apply_filters( 'simpa_album_photos', $ids, $album_id );
		}

		/**
		 * Cover image for the albums grid: the saved cover, else the first photo.
		 *
		 * @param int $album_id Album ID.
		 *
		 * @return int Attachment ID, or 0.
		 */
		public function get_display_cover_id( $album_id ) {

			if ( $this->has_album_cover( $album_id ) ) {
				$cover_id = $this->get_album_cover_id( $album_id );
				if ( $cover_id && wp_get_attachment_image_src( $cover_id, 'simpa_album_cover' ) ) {
					return $cover_id;
				}
			}

			$photos = $this->get_album_photos( $album_id, false );

			return ! empty( $photos ) ? absint( $photos[0] ) : 0;
		}

		/**
		 * Truthy check for shortcode attributes and options ("yes", "1", "true", "on").
		 *
		 * @param mixed $value Value to check.
		 *
		 * @return bool
		 */
		public function is_true( $value ) {

			if ( is_bool( $value ) ) {
				return $value;
			}

			return in_array( strtolower( (string) $value ), array( '1', 'yes', 'true', 'on' ), true );
		}

		/**
		 * Inline CSS variable overrides for a single shortcode or block instance.
		 *
		 * @param string     $prefix  "album" or "photo".
		 * @param int        $desktop Desktop columns, 0 for default.
		 * @param int        $tablet  Tablet columns, 0 to derive from desktop.
		 * @param int        $mobile  Mobile columns, 0 to derive from desktop.
		 * @param string|int $gap     Gap in px, empty for default.
		 *
		 * @return string CSS declarations.
		 */
		public function columns_style( $prefix, $desktop = 0, $tablet = 0, $mobile = 0, $gap = '' ) {

			$style = '';

			if ( absint( $desktop ) ) {
				$style .= '--' . $prefix . '_columns_desktop:repeat(' . absint( $desktop ) . ',1fr);--' . $prefix . '_cols_desktop:' . absint( $desktop ) . ';';
				/* When only "columns" is given, scale down sensibly. */
				if ( ! absint( $tablet ) ) {
					$tablet = min( absint( $desktop ), 3 );
				}
				if ( ! absint( $mobile ) ) {
					$mobile = min( absint( $desktop ), 2 );
				}
			}

			if ( absint( $tablet ) ) {
				$style .= '--' . $prefix . '_columns_tablet:repeat(' . absint( $tablet ) . ',1fr);--' . $prefix . '_cols_tablet:' . absint( $tablet ) . ';';
			}

			if ( absint( $mobile ) ) {
				$style .= '--' . $prefix . '_columns_mobile:repeat(' . absint( $mobile ) . ',1fr);--' . $prefix . '_cols_mobile:' . absint( $mobile ) . ';';
			}

			if ( '' !== $gap && null !== $gap ) {
				$style .= '--' . $prefix . '_columns_gutter:' . absint( $gap ) . 'px;';
			}

			return $style;
		}

		/**
		 * Echo HTML attributes, escaped. Empty values are skipped.
		 *
		 * @param array $attributes Attribute name => value.
		 */
		public function print_attributes( $attributes ) {

			foreach ( (array) $attributes as $name => $value ) {
				$name = preg_replace( '/[^a-zA-Z0-9_:\-]/', '', (string) $name );
				if ( '' === $name || '' === $value || null === $value || false === $value ) {
					continue;
				}
				echo ' ' . esc_attr( $name ) . '="' . ( 'href' === $name ? esc_url( $value ) : esc_attr( $value ) ) . '"';
			}
		}

		/**
		 * Photo layout for an instance: "grid" or "masonry".
		 *
		 * @param string $value Shortcode/block value, empty for the Customizer setting.
		 *
		 * @return string
		 */
		public function photo_layout( $value = '' ) {

			$value = strtolower( trim( (string) $value, " \t\n\r\0\x0B" ) );

			if ( ! in_array( $value, array( 'grid', 'masonry' ), true ) ) {
				$value = (string) $this->get_option( 'simpa_photo_layout' );
			}

			return 'masonry' === $value ? 'masonry' : 'grid';
		}

		/**
		 * Thumbnail size for a layout. Masonry needs uncropped images; WordPress's
		 * "medium_large" size (768 px wide) exists for images uploaded since WP 4.4,
		 * so no thumbnails need to be regenerated.
		 *
		 * @param string $layout "grid" or "masonry".
		 *
		 * @return string
		 */
		public function photo_image_size( $layout ) {

			$size = 'masonry' === $layout ? 'medium_large' : 'simpa_gallery_photo';

			return (string) apply_filters( 'simpa_photo_image_size', $size, $layout );
		}

		/**
		 * "sizes" attribute for masonry images, from the column counts, so browsers
		 * download a suitably small file.
		 *
		 * @param string $layout  "grid" or "masonry".
		 * @param int    $desktop Desktop columns (0 for the setting).
		 * @param int    $tablet  Tablet columns (0 for the setting / derived).
		 * @param int    $mobile  Mobile columns (0 for the setting / derived).
		 *
		 * @return string
		 */
		public function photo_sizes_attr( $layout, $desktop = 0, $tablet = 0, $mobile = 0 ) {

			if ( 'masonry' !== $layout ) {
				return '';
			}

			/* Same rules as columns_style(): "columns" alone scales tablet/mobile down. */
			$given   = absint( $desktop );
			$desktop = $given ? $given : max( 1, absint( $this->get_option( 'photo_columns_desktop' ) ) );
			$tablet  = absint( $tablet ) ? absint( $tablet ) : ( $given ? min( $given, 3 ) : max( 1, absint( $this->get_option( 'photo_columns_tablet' ) ) ) );
			$mobile  = absint( $mobile ) ? absint( $mobile ) : ( $given ? min( $given, 2 ) : max( 1, absint( $this->get_option( 'photo_columns_mobile' ) ) ) );

			return sprintf(
				'(max-width: 767px) %1$dvw, (max-width: 1280px) %2$dvw, %3$dvw',
				ceil( 100 / $mobile ),
				ceil( 100 / $tablet ),
				ceil( 100 / $desktop )
			);
		}
	}

}
