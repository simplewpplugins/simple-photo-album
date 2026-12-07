<?php
/**
 * The [simple_photo_album] shortcode.
 *
 * @package simpa
 */

namespace simpa;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'simpa\Shortcode' ) ) {

	/**
	 * Class Shortcode
	 *
	 * @package simpa
	 *
	 * [simple_photo_album]                       all albums (1.2.x)
	 * [simple_photo_album id="12"]               single album (1.2.x)
	 *
	 * Added in 1.3.0 (all optional):
	 *   ids="1,2,3"         only these albums (grid)
	 *   category="slug"     albums in category slug(s), comma separated (grid)
	 *   columns="3"         desktop columns (tablet/mobile scale down automatically)
	 *   columns_tablet="2"  columns_mobile="1"  gap="20"
	 *   limit="8"           max albums (grid) or photos (single)
	 *   orderby="date|title|menu_order|modified|rand"   order="DESC|ASC"   (grid)
	 *   lightbox="no"       disable the built-in lightbox for this instance
	 */
	class Shortcode {

		/**
		 * Shortcode instances rendered on this page, used to keep lightbox groups unique.
		 *
		 * @var int
		 */
		protected static $instance_count = 0;

		/**
		 * Filterable grids rendered on this page, used for unique IDs.
		 *
		 * @var int
		 */
		protected static $filter_count = 0;

		/**
		 * Constructor. Registers hooks.
		 */
		public function __construct() {

			add_shortcode( 'simple_photo_album', array( $this, 'shortcode_cb' ) );

			add_action( 'rest_api_init', array( $this, 'register_rest_route' ) );
		}

		/**
		 * [simple_photo_album] callback.
		 *
		 * @param array|string $atts           Shortcode attributes, see the class description.
		 * @param string|null  $content        Unused (WordPress passes it to shortcode callbacks).
		 * @param string       $tag            Unused (WordPress passes it to shortcode callbacks).
		 * @param bool         $is_album_page  Internal: true only when rendering the album's own page.
		 *                                     WordPress never passes a 4th argument, so page content
		 *                                     cannot set it.
		 *
		 * @return string HTML.
		 */
		public function shortcode_cb( $atts = array(), $content = null, $tag = '', $is_album_page = false ) {

			$atts = shortcode_atts(
				array(
					'id'             => false,
					'ids'            => '',
					'category'       => '',
					'columns'        => '',
					'columns_tablet' => '',
					'columns_mobile' => '',
					'gap'            => '',
					'limit'          => '',
					'orderby'        => 'date',
					'order'          => 'DESC',
					'lightbox'       => '',
					'filter'         => '',
					'per_page'       => '',
					'view'           => '',
					'layout'         => '',
					'context'        => 'shortcode',
				),
				$atts,
				'simple_photo_album'
			);

			/*
			 * "context" is internal and must never come from page content: the album
			 * page skips the password check (it already ran) and shows the header.
			 */
			$atts['context'] = $is_album_page ? 'single' : 'shortcode';

			++self::$instance_count;

			ob_start();

			if ( ! $atts['id'] ) {

				if ( 'photos' === strtolower( trim( $atts['view'], " \t\n\r\0\x0B" ) ) ) {
					$this->load_photos_view( $atts );
				} else {
					$this->load_gallery_view( $atts );
				}
			} else {

				$album = get_post( absint( $atts['id'] ) );

				if ( $album && 'simpa_album' === $album->post_type && $this->can_view( $album ) ) {

					if ( 'single' !== $atts['context'] && post_password_required( $album ) ) {

						echo get_the_password_form( $album ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup, already escaped.

					} else {

						$this->load_single_album_view( $album, $atts );
					}
				} else {

					simple_photo_album()->get_template_part( 'invalid-album' );
				}
			}

			return ob_get_clean();
		}

		/**
		 * Whether the current visitor may see an album (1.2.x showed drafts to anyone).
		 *
		 * @param WP_Post $album Album.
		 *
		 * @return bool
		 */
		protected function can_view( $album ) {

			if ( 'publish' === $album->post_status ) {
				return true;
			}

			return current_user_can( 'read_post', $album->ID );
		}

		/**
		 * Enqueue front-end assets late (fallback for widgets and page builders).
		 *
		 * @param bool $lightbox Whether the lightbox script is needed.
		 */
		protected function enqueue_assets( $lightbox = true ) {

			wp_enqueue_style( 'simple-photo-album_styles' );

			/*
			 * Rendered after <head> was printed (widgets, page builders, do_shortcode()
			 * in theme files). WordPress 6.9+ moves late styles into <head> itself; on
			 * older versions the stylesheet would print in the footer, after the gallery,
			 * causing a flash of unstyled content. Print it right before the gallery
			 * instead (valid HTML5, printed only once per page).
			 */
			if ( did_action( 'wp_head' ) && ! is_admin() && ! wp_doing_ajax() && ! ( defined( 'REST_REQUEST' ) && REST_REQUEST )
				&& ! wp_style_is( 'simple-photo-album_styles', 'done' ) && ! $this->core_hoists_late_styles() ) {
				wp_print_styles( 'simple-photo-album_styles' );
			}

			if ( $lightbox ) {
				wp_enqueue_script( 'simple-photo-album_scripts' );
			}
		}

		/**
		 * Load all photos and covers of the listed albums (posts + their meta) in two
		 * queries, instead of two queries per album.
		 *
		 * @param WP_Post[] $albums Albums from the grid query (their meta is already cached).
		 */
		protected function prime_album_images( $albums ) {

			if ( ! function_exists( '_prime_post_caches' ) ) {
				return;
			}

			$ids = array();
			foreach ( $albums as $album ) {
				$photos = get_post_meta( $album->ID, '_simpa_photos', true );
				if ( is_array( $photos ) ) {
					$ids = array_merge( $ids, array_map( 'absint', $photos ) );
				}
				$ids[] = absint( get_post_meta( $album->ID, '_album_cover', true ) );
			}

			$ids = array_values( array_unique( array_filter( $ids ) ) );

			if ( $ids ) {
				_prime_post_caches( $ids, false, true );
			}
		}

		/**
		 * Whether WordPress itself moves late-printed styles into <head> (WordPress 6.9+).
		 *
		 * @return bool
		 */
		protected function core_hoists_late_styles() {
			return function_exists( 'wp_hoist_late_printed_styles' ) && false !== has_action( 'wp_template_enhancement_output_buffer_started', 'wp_hoist_late_printed_styles' );
		}

		/**
		 * Whether the built-in lightbox handles this instance.
		 *
		 * @param array $atts Shortcode attributes.
		 *
		 * @return bool
		 */
		protected function lightbox_enabled( $atts ) {

			if ( '' !== $atts['lightbox'] ) {
				return simple_photo_album()->helper()->is_true( $atts['lightbox'] );
			}

			return 'none' !== simple_photo_album()->helper()->get_option( 'simpa_lightbox' );
		}

		/**
		 * CSS classes for a grid container, based on appearance settings.
		 *
		 * @param string $base   Base class.
		 * @param string $layout Photo layout ("grid" or "masonry"), empty for albums.
		 *
		 * @return string
		 */
		protected function container_classes( $base, $layout = '' ) {

			$h = simple_photo_album()->helper();

			$classes = array(
				$base,
				'simpa-style-' . sanitize_html_class( $h->get_option( 'simpa_card_style' ) ),
				'simpa-title-' . sanitize_html_class( $h->get_option( 'simpa_album_title' ) ),
				'simpa-hover-' . sanitize_html_class( $h->get_option( 'simpa_hover_effect' ) ),
			);

			if ( $layout ) {
				$classes[] = 'simpa-layout-' . sanitize_html_class( $layout );
			}

			return implode( ' ', apply_filters( 'simpa_container_classes', $classes, $base ) );
		}

		/**
		 * Render the albums grid.
		 *
		 * @param array $atts Shortcode attributes.
		 */
		public function load_gallery_view( $atts = array() ) {

			$atts = wp_parse_args(
				$atts,
				array(
					'ids'            => '',
					'category'       => '',
					'limit'          => '',
					'orderby'        => 'date',
					'order'          => 'DESC',
					'columns'        => '',
					'columns_tablet' => '',
					'columns_mobile' => '',
					'gap'            => '',
					'filter'         => '',
				)
			);

			$h = simple_photo_album()->helper();

			$filter = $this->parse_filter( $atts['filter'] );

			$args = $this->albums_query_args( $atts, absint( $atts['limit'] ), false !== $filter );

			$query = new \WP_Query( $args );

			if ( $query->have_posts() ) {

				$this->prime_album_images( $query->posts );

				$data = array();

				while ( $query->have_posts() ) :
					$query->the_post();

					$id = get_the_id();

					/* Password-protected: list the album, but don't reveal its photos. */
					if ( post_password_required( $id ) ) {
						$data[] = array(
							'id'           => $id,
							'title'        => get_the_title(),
							'cover'        => '',
							'cover_id'     => 0,
							'images_count' => 0,
							'protected'    => true,
							'terms'        => false !== $filter ? $this->album_term_slugs( $id ) : array(),
						);
						continue;
					}

					$image_count = count( $h->get_album_photos( $id, false ) );

					$cover_photo_id = $h->get_display_cover_id( $id );

					$cover_photo_url = '';

					if ( $cover_photo_id ) {
						$src             = wp_get_attachment_image_src( $cover_photo_id, 'simpa_album_cover' );
						$cover_photo_url = $src ? $src[0] : '';
					}

					$data[] = array(
						'id'           => $id,
						'title'        => get_the_title(),
						'cover'        => $cover_photo_url,
						'cover_id'     => $cover_photo_url ? $cover_photo_id : 0,
						'images_count' => $image_count,
						'terms'        => false !== $filter ? $this->album_term_slugs( $id ) : array(),
					);

				endwhile;

				wp_reset_postdata();

				$this->enqueue_assets( false !== $filter );

				if ( false !== $filter ) {
					++self::$filter_count;
					echo '<div class="simpa-filterable" id="simpa-filterable-' . absint( self::$filter_count ) . '">';
					$this->render_filter( $data, $filter );
				}

				simple_photo_album()->get_template_part(
					'albums',
					array(
						'data'       => $data,
						'classes'    => $this->container_classes( 'simpa-albums-container' ),
						'style'      => $h->columns_style( 'album', $atts['columns'], $atts['columns_tablet'], $atts['columns_mobile'], $atts['gap'] ),
						'show_count' => (bool) $h->get_option( 'simpa_show_count' ),
					)
				);

				if ( false !== $filter ) {
					echo '</div>';
				}
			} else {

				simple_photo_album()->get_template_part( 'no-album' );
			}
		}

		/**
		 * Read the filter="" attribute.
		 *
		 * @param string $value "yes" for every category, a comma separated list of slugs, or empty.
		 *
		 * @return array|true|false false when off, true for all categories, or a list of slugs.
		 */
		protected function parse_filter( $value ) {

			$value = trim( (string) $value, " \t\n\r\0\x0B" );

			if ( '' === $value || in_array( strtolower( $value ), array( 'no', '0', 'false', 'off' ), true ) ) {
				return false;
			}

			if ( simple_photo_album()->helper()->is_true( $value ) ) {
				return true;
			}

			$slugs = array_values( array_filter( array_map( 'sanitize_title', explode( ',', $value ) ) ) );

			return $slugs ? $slugs : false;
		}

		/**
		 * Category slugs of an album, including parent categories, so that filtering
		 * by a parent also shows albums in its sub-categories.
		 *
		 * @param int $album_id Album ID.
		 *
		 * @return string[]
		 */
		protected function album_term_slugs( $album_id ) {

			$terms = get_the_terms( $album_id, 'simpa_album_category' );

			if ( ! $terms || is_wp_error( $terms ) ) {
				return array();
			}

			$slugs = array();
			foreach ( $terms as $term ) {
				$slugs[] = $term->slug;
				foreach ( get_ancestors( $term->term_id, 'simpa_album_category', 'taxonomy' ) as $ancestor_id ) {
					$ancestor = get_term( $ancestor_id, 'simpa_album_category' );
					if ( $ancestor && ! is_wp_error( $ancestor ) ) {
						$slugs[] = $ancestor->slug;
					}
				}
			}

			return array_values( array_unique( $slugs ) );
		}

		/**
		 * Whether an album from the grid data is actually listed by albums.php.
		 *
		 * @param array $album One entry of the grid data.
		 *
		 * @return bool
		 */
		protected function album_is_listed( $album ) {

			if ( ! empty( $album['cover_id'] ) || ! empty( $album['protected'] ) ) {
				return true;
			}

			/** This filter is documented in templates/albums.php */
			return (bool) apply_filters( 'simpa_show_empty_albums', false, $album['id'] );
		}

		/**
		 * Render the category filter bar above an albums grid.
		 *
		 * @param array      $data   Grid data.
		 * @param array|true $filter True for all categories, or a list of slugs.
		 */
		protected function render_filter( $data, $filter ) {

			$map    = array();
			$counts = array();
			$total  = 0;

			foreach ( $data as $album ) {
				if ( ! $this->album_is_listed( $album ) ) {
					continue;
				}
				++$total;
				$map[ $album['id'] ] = $album['terms'];
				foreach ( $album['terms'] as $slug ) {
					$counts[ $slug ] = isset( $counts[ $slug ] ) ? $counts[ $slug ] + 1 : 1;
				}
			}

			$this->output_filter( $this->category_buttons( $filter, $counts ), $map, $total, 'albums', $filter );
		}

		/**
		 * Category filter buttons: every category with items (filter="yes", sorted by
		 * name) or the categories listed in filter="", in that order.
		 *
		 * @param array|true $filter True for all categories, or a list of slugs.
		 * @param array      $counts Category slug => number of items.
		 *
		 * @return array [ slug, name, count ]
		 */
		protected function category_buttons( $filter, $counts ) {

			if ( true === $filter ) {
				$terms = $counts ? get_terms(
					array(
						'taxonomy'   => 'simpa_album_category',
						'slug'       => array_keys( $counts ),
						'orderby'    => 'name',
						'hide_empty' => false,
					)
				) : array();
			} else {
				$terms = array();
				foreach ( $filter as $slug ) {
					$term = get_term_by( 'slug', $slug, 'simpa_album_category' );
					if ( $term ) {
						$terms[] = $term;
					}
				}
			}

			$buttons = array();
			if ( ! is_wp_error( $terms ) ) {
				foreach ( $terms as $term ) {
					$buttons[] = array(
						'slug'  => $term->slug,
						'name'  => $term->name,
						'count' => isset( $counts[ $term->slug ] ) ? $counts[ $term->slug ] : 0,
					);
				}
			}

			return $buttons;
		}

		/**
		 * Output the filter bar template.
		 *
		 * @param array      $buttons Buttons [ slug, name, count ].
		 * @param array      $map     Album ID => keys (albums grid), empty for the portfolio view.
		 * @param int        $total   Number of items.
		 * @param string     $noun    "albums" or "photos".
		 * @param array|true $filter  Parsed filter attribute.
		 */
		protected function output_filter( $buttons, $map, $total, $noun, $filter ) {

			simple_photo_album()->get_template_part(
				'album-filter',
				array(
					'buttons' => apply_filters( 'simpa_filter_buttons', $buttons, $filter, $noun ),
					'map'     => $map,
					'total'   => $total,
					'noun'    => $noun,
					/* Shown immediately in the block editor preview, where the script doesn't run. */
					'hidden'  => ! ( defined( 'REST_REQUEST' ) && REST_REQUEST ),
				)
			);
		}

		/**
		 * WP_Query arguments for the albums of the albums grid and the portfolio view.
		 *
		 * @param array $atts       Shortcode attributes (ids, category, orderby, order).
		 * @param int   $limit      Maximum number of albums, 0 for all.
		 * @param bool  $with_terms Whether album categories are needed (filter).
		 *
		 * @return array
		 */
		protected function albums_query_args( $atts, $limit = 0, $with_terms = false ) {

			$allowed_orderby = array( 'date', 'title', 'menu_order', 'modified', 'rand', 'post__in' );

			$orderby = isset( $atts['orderby'] ) && in_array( $atts['orderby'], $allowed_orderby, true ) ? $atts['orderby'] : 'date';

			$args = array(
				'post_type'              => 'simpa_album',
				'posts_per_page'         => $limit ? $limit : -1,
				'orderby'                => $orderby,
				'order'                  => isset( $atts['order'] ) && 'ASC' === strtoupper( $atts['order'] ) ? 'ASC' : 'DESC',
				'no_found_rows'          => true,
				'update_post_term_cache' => (bool) $with_terms, // Terms are only needed for the filter.
			);

			if ( ! empty( $atts['ids'] ) ) {
				$args['post__in'] = array_filter( array_map( 'absint', explode( ',', $atts['ids'] ) ) );
				if ( 'date' === $orderby ) {
					$args['orderby'] = 'post__in'; // keep the order they were listed in.
				}
			}

			if ( ! empty( $atts['category'] ) ) {
				$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- only when category="" is used.
					array(
						'taxonomy' => 'simpa_album_category',
						'field'    => 'slug',
						'terms'    => array_map( 'sanitize_title', explode( ',', $atts['category'] ) ),
					),
				);
			}

			return apply_filters( 'simpa_albums_query_args', $args, $atts );
		}

		/**
		 * Number of photos per page for "Load More".
		 *
		 * @param array  $atts   Shortcode attributes (per_page).
		 * @param string $option Setting used when per_page="" is not given.
		 *
		 * @return int 0 = show all.
		 */
		protected function per_page( $atts, $option ) {

			if ( isset( $atts['per_page'] ) && '' !== trim( (string) $atts['per_page'], " \t\n\r\0\x0B" ) ) {
				return min( 200, absint( $atts['per_page'] ) );
			}

			return min( 200, absint( simple_photo_album()->helper()->get_option( $option ) ) );
		}

		/**
		 * All photos of the portfolio view, in display order: albums in the requested
		 * order, then each album's photos. A photo in two albums is listed once and can
		 * be found under both album buttons. Photos of password-protected albums are
		 * never included.
		 *
		 * @param array $atts Shortcode attributes (ids, category, orderby, order, seed, limit).
		 *
		 * @return array [ 'items' => [ image_id, album_id, keys ], 'albums' => [ slug => title ] ]
		 */
		public function portfolio_data( $atts ) {

			$h     = simple_photo_album()->helper();
			$limit = isset( $atts['limit'] ) ? absint( $atts['limit'] ) : 0;
			$args  = $this->albums_query_args( $atts );

			/*
			 * Random order must stay the same across "Load More" requests, so it is
			 * done here from a seed (stable on every database; MySQL's RAND(seed)
			 * is not available everywhere).
			 */
			$seed = 'rand' === $args['orderby'] && ! empty( $atts['seed'] ) ? absint( $atts['seed'] ) : 0;
			if ( $seed ) {
				$args['orderby'] = 'ID';
			}

			$query = new \WP_Query( $args );

			if ( $seed ) {
				usort(
					$query->posts,
					function ( $a, $b ) use ( $seed ) {
						return strcmp( md5( $seed . '-' . $a->ID ), md5( $seed . '-' . $b->ID ) );
					}
				);
			}

			$items  = array();
			$albums = array();

			if ( $query->posts ) {
				$this->prime_album_images( $query->posts );
			}

			foreach ( $query->posts as $album ) {

				if ( post_password_required( $album ) ) {
					continue;
				}

				$photos = $h->get_album_photos( $album->ID );
				if ( ! $photos ) {
					continue;
				}

				$key   = $album->post_name ? $album->post_name : 'album-' . $album->ID;
				$added = 0;

				foreach ( $photos as $image_id ) {
					if ( isset( $items[ $image_id ] ) ) {
						$items[ $image_id ]['keys'][] = $key;
						++$added;
						continue;
					}
					if ( $limit && count( $items ) >= $limit ) {
						break;
					}
					$items[ $image_id ] = array(
						'image_id' => $image_id,
						'album_id' => $album->ID,
						'keys'     => array( $key ),
					);
					++$added;
				}

				if ( $added ) {
					$albums[ $key ] = wp_strip_all_tags( get_the_title( $album ) );
				}
			}

			return array(
				'items'  => array_values( apply_filters( 'simpa_portfolio_items', $items, $atts ) ),
				'albums' => $albums,
			);
		}

		/**
		 * Render the portfolio view: photos from several albums in one grid, with an
		 * optional filter by album and "Load More" ([simple_photo_album view="photos"]).
		 *
		 * @param array $atts Shortcode attributes.
		 */
		public function load_photos_view( $atts = array() ) {

			$atts = wp_parse_args(
				$atts,
				array(
					'ids'            => '',
					'category'       => '',
					'limit'          => '',
					'orderby'        => 'date',
					'order'          => 'DESC',
					'columns'        => '',
					'columns_tablet' => '',
					'columns_mobile' => '',
					'gap'            => '',
					'filter'         => '',
					'layout'         => '',
					'lightbox'       => '',
					'per_page'       => '',
				)
			);

			$h        = simple_photo_album()->helper();
			$filter   = false !== $this->parse_filter( $atts['filter'] );
			$layout   = $h->photo_layout( $atts['layout'] );
			$lightbox = $this->lightbox_enabled( $atts );
			$per_page = $this->per_page( $atts, 'simpa_portfolio_per_page' );

			if ( 'rand' === $atts['orderby'] ) {
				$atts['seed'] = wp_rand( 1, 999999 );
			}

			$data  = $this->portfolio_data( $atts );
			$items = $data['items'];
			$total = count( $items );

			if ( ! $total ) {
				simple_photo_album()->get_template_part( 'no-album' );
				return;
			}

			$paged = $per_page && $total > $per_page;
			$group = 'portfolio-' . self::$instance_count;

			$this->enqueue_assets( $lightbox || $filter || $paged );

			$wrapper = array( 'simpa-portfolio-wrap' );
			if ( $filter ) {
				++self::$filter_count;
				$wrapper[] = 'simpa-filterable';
				$wrapper[] = 'simpa-filterable--photos';
			}

			$config = $paged ? $this->paged_config(
				array(
					'ids'            => $atts['ids'],
					'category'       => $atts['category'],
					'orderby'        => $atts['orderby'],
					'order'          => $atts['order'],
					'seed'           => isset( $atts['seed'] ) ? $atts['seed'] : '',
					'limit'          => $atts['limit'],
					'columns'        => $atts['columns'],
					'columns_tablet' => $atts['columns_tablet'],
					'columns_mobile' => $atts['columns_mobile'],
				),
				$per_page,
				$total,
				$layout,
				$lightbox,
				$group
			) : null;

			$this->open_wrapper( $wrapper, $filter ? 'simpa-filterable-' . self::$filter_count : '', $config );

			if ( $filter ) {
				$counts = array();
				foreach ( $items as $item ) {
					foreach ( $item['keys'] as $key ) {
						$counts[ $key ] = isset( $counts[ $key ] ) ? $counts[ $key ] + 1 : 1;
					}
				}
				$buttons = array();
				foreach ( $data['albums'] as $slug => $title ) {
					$buttons[] = array(
						'slug'  => $slug,
						'name'  => $title,
						'count' => isset( $counts[ $slug ] ) ? $counts[ $slug ] : 0,
					);
				}
				$this->output_filter( $buttons, array(), $total, 'photos', true );
			}

			simple_photo_album()->get_template_part(
				'photos',
				array(
					'items'      => $paged ? array_slice( $items, 0, $per_page ) : $items,
					'classes'    => $this->container_classes( 'simpa-gallery-container', $layout ) . ' simpa-portfolio',
					'style'      => $h->columns_style( 'photo', $atts['columns'], $atts['columns_tablet'], $atts['columns_mobile'], $atts['gap'] ),
					'lightbox'   => $lightbox,
					'group'      => $group,
					'image_size' => $h->photo_image_size( $layout ),
					'sizes'      => $h->photo_sizes_attr( $layout, $atts['columns'], $atts['columns_tablet'], $atts['columns_mobile'] ),
					'batch'      => 'masonry' === $layout,
				)
			);

			$this->close_wrapper( $paged ? min( $per_page, $total ) : $total, $total, 'photos', $paged );
		}

		/**
		 * Settings the "Load More" script sends back to the REST route.
		 *
		 * @param array  $query    Query parameters.
		 * @param int    $per_page Photos per page.
		 * @param int    $total    Total photos.
		 * @param string $layout   "grid" or "masonry".
		 * @param bool   $lightbox Whether the lightbox is used.
		 * @param string $group    Lightbox group.
		 *
		 * @return array
		 */
		protected function paged_config( $query, $per_page, $total, $layout, $lightbox, $group ) {

			$query = array_filter(
				$query,
				function ( $value ) {
					return '' !== $value && null !== $value;
				}
			);

			return array(
				'url'     => rest_url( 'simple-photo-album/v1/photos' ),
				'nonce'   => is_user_logged_in() ? wp_create_nonce( 'wp_rest' ) : '',
				'query'   => array_merge(
					$query,
					array(
						'per_page' => $per_page,
						'layout'   => $layout,
						'lightbox' => $lightbox ? 1 : 0,
						'group'    => $group,
					)
				),
				'page'    => 1,
				'total'   => $total,
				'masonry' => 'masonry' === $layout,
			);
		}

		/**
		 * Open the wrapper around a photo grid (filter bar, grid, "Load More").
		 *
		 * @param string[]   $classes Wrapper classes.
		 * @param string     $id      HTML id, or empty.
		 * @param array|null $config  Paging settings, or null when everything is shown.
		 */
		protected function open_wrapper( $classes, $id, $config ) {

			if ( $config ) {
				$classes[] = 'simpa-paged';
			}

			echo '<div';
			simple_photo_album()->helper()->print_attributes(
				array(
					'class'            => implode( ' ', $classes ),
					'id'               => $id,
					'data-simpa-paged' => $config ? wp_json_encode( $config ) : '',
				)
			);
			echo '>';
		}

		/**
		 * Close the wrapper, with the "Load More" button when there are more photos.
		 *
		 * @param int    $shown Photos shown.
		 * @param int    $total Total photos.
		 * @param string $noun  "photos".
		 * @param bool   $paged Whether "Load More" is used.
		 */
		protected function close_wrapper( $shown, $total, $noun, $paged ) {

			if ( $paged ) {
				simple_photo_album()->get_template_part(
					'load-more',
					array(
						'shown' => $shown,
						'total' => $total,
					)
				);
			}

			echo '</div>';
		}

		/**
		 * Register the public route that returns more photos for "Load More".
		 */
		public function register_rest_route() {

			register_rest_route(
				'simple-photo-album/v1',
				'/photos',
				array(
					'methods'             => 'GET',
					'callback'            => array( $this, 'rest_photos' ),
					'permission_callback' => '__return_true', // Public, like the pages it serves. Only viewable albums are returned.
					'args'                => array(
						'album'          => array(
							'type'    => 'integer',
							'default' => 0,
							'minimum' => 0,
						),
						'ids'            => array(
							'type'              => 'string',
							'default'           => '',
							'sanitize_callback' => 'sanitize_text_field',
						),
						'category'       => array(
							'type'              => 'string',
							'default'           => '',
							'sanitize_callback' => 'sanitize_text_field',
						),
						'orderby'        => array(
							'type'    => 'string',
							'default' => 'date',
							'enum'    => array( 'date', 'title', 'menu_order', 'modified', 'rand' ),
						),
						'order'          => array(
							'type'    => 'string',
							'default' => 'DESC',
							'enum'    => array( 'ASC', 'DESC', 'asc', 'desc' ),
						),
						'seed'           => array(
							'type'    => 'integer',
							'default' => 0,
							'minimum' => 0,
						),
						'limit'          => array(
							'type'    => 'integer',
							'default' => 0,
							'minimum' => 0,
						),
						/* Not 'sanitize_title' directly: REST passes the request as its 2nd argument, the "fallback title". */
						'key'            => array(
							'type'              => 'string',
							'default'           => '',
							'sanitize_callback' => function ( $value ) {
								return sanitize_title( (string) $value );
							},
						),
						'page'           => array(
							'type'    => 'integer',
							'default' => 1,
							'minimum' => 1,
						),
						'per_page'       => array(
							'type'    => 'integer',
							'default' => 24,
							'minimum' => 1,
							'maximum' => 200,
						),
						'layout'         => array(
							'type'    => 'string',
							'default' => 'grid',
							'enum'    => array( 'grid', 'masonry' ),
						),
						'lightbox'       => array(
							'type'    => 'boolean',
							'default' => true,
						),
						'group'          => array(
							'type'              => 'string',
							'default'           => 'simpa',
							'sanitize_callback' => 'sanitize_key',
						),
						'columns'        => array(
							'type'    => 'integer',
							'default' => 0,
							'minimum' => 0,
							'maximum' => 12,
						),
						'columns_tablet' => array(
							'type'    => 'integer',
							'default' => 0,
							'minimum' => 0,
							'maximum' => 12,
						),
						'columns_mobile' => array(
							'type'    => 'integer',
							'default' => 0,
							'minimum' => 0,
							'maximum' => 12,
						),
					),
				)
			);
		}

		/**
		 * "Load More" / filter results: rendered photos for one page.
		 *
		 * @param WP_REST_Request $request Request.
		 *
		 * @return WP_REST_Response|WP_Error
		 */
		public function rest_photos( $request ) {

			$h = simple_photo_album()->helper();

			if ( $request['album'] ) {

				$album = get_post( $request['album'] );

				if ( ! $album || 'simpa_album' !== $album->post_type || ! $this->can_view( $album ) || post_password_required( $album ) ) {
					return new \WP_Error( 'simpa_not_found', __( 'Invalid album.', 'simple-photo-album' ), array( 'status' => 404 ) );
				}

				$all = array();
				foreach ( $h->get_album_photos( $album->ID ) as $image_id ) {
					$all[] = array(
						'image_id' => $image_id,
						'album_id' => $album->ID,
						'keys'     => array(),
					);
				}
				if ( $request['limit'] ) {
					$all = array_slice( $all, 0, $request['limit'] );
				}
			} else {

				$data = $this->portfolio_data(
					array(
						'ids'      => $request['ids'],
						'category' => $request['category'],
						'orderby'  => $request['orderby'],
						'order'    => strtoupper( $request['order'] ),
						'seed'     => $request['seed'],
						'limit'    => $request['limit'],
					)
				);
				$all  = $data['items'];

				if ( '' !== $request['key'] ) {
					$key = $request['key'];
					$all = array_values(
						array_filter(
							$all,
							function ( $item ) use ( $key ) {
								return in_array( $key, $item['keys'], true );
							}
						)
					);
				}
			}

			$per_page = (int) $request['per_page'];
			$page     = (int) $request['page'];
			$total    = count( $all );
			$items    = array_slice( $all, ( $page - 1 ) * $per_page, $per_page );
			$layout   = $request['layout'];

			ob_start();
			if ( 'masonry' === $layout ) {
				echo '<div class="simpa-batch">';
			}
			foreach ( $items as $item ) {
				simple_photo_album()->get_template_part(
					'photo-item',
					array(
						'image_id'   => $item['image_id'],
						'album_id'   => $item['album_id'],
						'keys'       => $item['keys'],
						'lightbox'   => (bool) $request['lightbox'],
						'group'      => $request['group'],
						'image_size' => $h->photo_image_size( $layout ),
						'sizes'      => $h->photo_sizes_attr( $layout, $request['columns'], $request['columns_tablet'], $request['columns_mobile'] ),
					)
				);
			}
			if ( 'masonry' === $layout ) {
				echo '</div>';
			}
			$html = ob_get_clean();

			return rest_ensure_response(
				array(
					'html'     => $html,
					'page'     => $page,
					'per_page' => $per_page,
					'total'    => $total,
					'shown'    => min( $total, $page * $per_page ),
					'has_more' => $page * $per_page < $total,
				)
			);
		}

		/**
		 * Render the photos of one album.
		 *
		 * @param WP_Post $album Album.
		 * @param array   $atts  Shortcode attributes.
		 */
		public function load_single_album_view( $album, $atts = array() ) {

			$atts = wp_parse_args(
				$atts,
				array(
					'limit'          => '',
					'columns'        => '',
					'columns_tablet' => '',
					'columns_mobile' => '',
					'gap'            => '',
					'lightbox'       => '',
					'layout'         => '',
					'per_page'       => '',
					'context'        => 'shortcode',
				)
			);

			$h = simple_photo_album()->helper();

			$layout = $h->photo_layout( $atts['layout'] );

			$per_page = $this->per_page( $atts, 'simpa_album_per_page' );

			$lightbox = $this->lightbox_enabled( $atts );

			$images = $h->get_album_photos( $album->ID );

			if ( absint( $atts['limit'] ) ) {
				$images = array_slice( $images, 0, absint( $atts['limit'] ) );
			}

			$total = count( $images );
			$paged = $per_page && $total > $per_page;
			$group = 'album-' . $album->ID . '-' . self::$instance_count;

			$this->enqueue_assets( $lightbox || $paged );

			if ( 'single' === $atts['context'] ) {
				simple_photo_album()->get_template_part(
					'album-header',
					array(
						'album'       => $album,
						'albums_page' => absint( $h->get_option( 'simpa_albums_page' ) ),
					)
				);
			}

			if ( empty( $images ) ) {

				simple_photo_album()->get_template_part( 'empty-album' );

			} else {

				if ( $paged ) {
					$this->open_wrapper(
						array( 'simpa-album-wrap' ),
						'',
						$this->paged_config(
							array(
								'album'          => $album->ID,
								'limit'          => $atts['limit'],
								'columns'        => $atts['columns'],
								'columns_tablet' => $atts['columns_tablet'],
								'columns_mobile' => $atts['columns_mobile'],
							),
							$per_page,
							$total,
							$layout,
							$lightbox,
							$group
						)
					);
				}

				simple_photo_album()->get_template_part(
					'album',
					array(
						'id'         => $album->ID,
						'photos'     => $paged ? array_slice( $images, 0, $per_page ) : $images,
						'classes'    => $this->container_classes( 'simpa-gallery-container', $layout ),
						'style'      => $h->columns_style( 'photo', $atts['columns'], $atts['columns_tablet'], $atts['columns_mobile'], $atts['gap'] ),
						'lightbox'   => $lightbox,
						'group'      => $group,
						'image_size' => $h->photo_image_size( $layout ),
						'sizes'      => $h->photo_sizes_attr( $layout, $atts['columns'], $atts['columns_tablet'], $atts['columns_mobile'] ),
						'batch'      => 'masonry' === $layout,
					)
				);

				if ( $paged ) {
					$this->close_wrapper( $per_page, $total, 'photos', true );
				}
			}
		}
	}

}
