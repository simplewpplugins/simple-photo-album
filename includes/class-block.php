<?php
/**
 * "Photo Album" block for the block editor.
 *
 * @package simpa
 */

namespace simpa;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'simpa\Block' ) ) {

	/**
	 * Class Block
	 * "Photo Album" block for the block editor. Rendered on the server with the
	 * same code as the shortcode, so output is identical.
	 *
	 * @package simpa
	 * @since 1.3.0
	 */
	class Block {
		/**
		 * Constructor. Registers hooks.
		 */
		public function __construct() {

			add_action( 'init', array( $this, 'register' ), 20 );
		}

		/**
		 * Register the block, its editor script and style.
		 */
		public function register() {

			if ( ! function_exists( 'register_block_type' ) ) {
				return;
			}

			wp_register_script(
				'simple-photo-album-block',
				SIMPLE_PHOTO_ALBUM_URL . 'assets/js/simple-photo-album-block.js',
				array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-i18n', 'wp-server-side-render', 'wp-block-editor', 'wp-api-fetch' ),
				SIMPLE_PHOTO_ALBUM_VERSION,
				true
			);

			wp_register_style(
				'simple-photo-album-block-editor',
				SIMPLE_PHOTO_ALBUM_URL . 'assets/css/simple-photo-album.css',
				array(),
				SIMPLE_PHOTO_ALBUM_VERSION
			);

			wp_add_inline_style( 'simple-photo-album-block-editor', simple_photo_album()->action()->get_css_variables() );

			if ( function_exists( 'wp_set_script_translations' ) ) {
				wp_set_script_translations( 'simple-photo-album-block', 'simple-photo-album', SIMPLE_PHOTO_ALBUM_PATH . 'languages' );
			}

			register_block_type(
				'simple-photo-album/album',
				array(
					'api_version'     => 2,
					'editor_script'   => 'simple-photo-album-block',
					'editor_style'    => 'simple-photo-album-block-editor',
					'render_callback' => array( $this, 'render' ),
					'attributes'      => array(
						'albumId'   => array(
							'type'    => 'number',
							'default' => 0,
						),
						'category'  => array(
							'type'    => 'string',
							'default' => '',
						),
						'columns'   => array(
							'type'    => 'number',
							'default' => 0,
						),
						'limit'     => array(
							'type'    => 'number',
							'default' => 0,
						),
						'orderby'   => array(
							'type'    => 'string',
							'default' => 'date',
						),
						'order'     => array(
							'type'    => 'string',
							'default' => 'DESC',
						),
						'filter'    => array(
							'type'    => 'boolean',
							'default' => false,
						),
						'view'      => array(
							'type'    => 'string',
							'default' => 'albums',
						),
						'layout'    => array(
							'type'    => 'string',
							'default' => '',
						),
						'perPage'   => array(
							'type'    => 'number',
							'default' => -1,
						),
						'className' => array(
							'type'    => 'string',
							'default' => '',
						),
						'align'     => array(
							'type'    => 'string',
							'default' => '',
						),
					),
				)
			);

			add_action( 'enqueue_block_editor_assets', array( $this, 'editor_data' ) );

			add_action( 'rest_api_init', array( $this, 'register_rest_route' ) );
		}

		/**
		 * Pass the category list and a few URLs to the block editor script.
		 * Albums are searched on demand through the REST route below, so there is
		 * no limit on how many albums a site can have.
		 */
		public function editor_data() {

			$cats        = get_terms(
				array(
					'taxonomy'   => 'simpa_album_category',
					'hide_empty' => false,
				)
			);
			$cat_options = array();
			if ( ! is_wp_error( $cats ) ) {
				foreach ( $cats as $term ) {
					$cat_options[] = array(
						'value' => $term->slug,
						'label' => $term->name,
					);
				}
			}

			wp_add_inline_script(
				'simple-photo-album-block',
				'window.simpaBlockData = ' . wp_json_encode(
					array(
						'categories' => $cat_options,
						'restPath'   => '/simple-photo-album/v1/albums',
						'newAlbum'   => admin_url( 'post-new.php?post_type=simpa_album' ),
					)
				) . ';',
				'before'
			);
		}

		/**
		 * Register the album search route used by the block's album picker.
		 */
		public function register_rest_route() {

			register_rest_route(
				'simple-photo-album/v1',
				'/albums',
				array(
					'methods'             => 'GET',
					'callback'            => array( $this, 'rest_albums' ),
					'permission_callback' => function () {
						return current_user_can( 'edit_posts' );
					},
					'args'                => array(
						'search'   => array(
							'type'              => 'string',
							'default'           => '',
							'sanitize_callback' => 'sanitize_text_field',
						),
						'include'  => array(
							'type'              => 'string',
							'default'           => '',
							'sanitize_callback' => 'sanitize_text_field',
						),
						'per_page' => array(
							'type'    => 'integer',
							'default' => 50,
							'minimum' => 1,
							'maximum' => 100,
						),
					),
				)
			);
		}

		/**
		 * Album search results for the block editor: [ { value, label } ].
		 * Editors and admins also see drafts and private albums; other users only
		 * published ones.
		 *
		 * @param WP_REST_Request $request Request.
		 *
		 * @return WP_REST_Response
		 */
		public function rest_albums( $request ) {

			$args = array(
				'post_type'              => 'simpa_album',
				'post_status'            => current_user_can( 'edit_others_pages' ) ? array( 'publish', 'private', 'draft', 'future', 'pending' ) : 'publish',
				'posts_per_page'         => (int) $request['per_page'],
				'orderby'                => 'title',
				'order'                  => 'ASC',
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			);

			if ( '' !== $request['search'] ) {
				$args['s'] = $request['search'];
			}

			if ( '' !== $request['include'] ) {
				$args['post__in']       = array_filter( array_map( 'absint', explode( ',', $request['include'] ) ) );
				$args['posts_per_page'] = count( $args['post__in'] );
			}

			$results = array();
			foreach ( get_posts( $args ) as $id ) {
				$title     = get_the_title( $id );
				$results[] = array(
					'value' => (int) $id,
					/* translators: %d: album ID */
					'label' => $title ? html_entity_decode( $title, ENT_QUOTES, get_bloginfo( 'charset' ) ) : sprintf( __( '(no title) #%d', 'simple-photo-album' ), $id ),
				);
			}

			return rest_ensure_response( $results );
		}

		/**
		 * Server-side render callback, same output as the shortcode.
		 *
		 * @param array $attributes Block attributes.
		 *
		 * @return string HTML.
		 */
		public function render( $attributes ) {

			$atts = array(
				'columns'  => ! empty( $attributes['columns'] ) ? absint( $attributes['columns'] ) : '',
				'limit'    => ! empty( $attributes['limit'] ) ? absint( $attributes['limit'] ) : '',
				'layout'   => isset( $attributes['layout'] ) && in_array( $attributes['layout'], array( 'grid', 'masonry' ), true ) ? $attributes['layout'] : '',
				/* -1 = use the Customizer setting, 0 = all, n = photos per page. */
				'per_page' => isset( $attributes['perPage'] ) && (int) $attributes['perPage'] >= 0 ? (int) $attributes['perPage'] : '',
			);

			if ( ! empty( $attributes['albumId'] ) ) {
				$atts['id'] = absint( $attributes['albumId'] );
			} else {
				$atts['category'] = isset( $attributes['category'] ) ? sanitize_text_field( $attributes['category'] ) : '';
				$atts['orderby']  = isset( $attributes['orderby'] ) ? sanitize_key( $attributes['orderby'] ) : 'date';
				$atts['order']    = isset( $attributes['order'] ) ? sanitize_key( strtoupper( $attributes['order'] ) ) : 'DESC';
				$atts['order']    = strtoupper( $atts['order'] );
				$atts['filter']   = ! empty( $attributes['filter'] ) ? 'yes' : '';
				$atts['view']     = isset( $attributes['view'] ) && 'photos' === $attributes['view'] ? 'photos' : '';
			}

			$html = simple_photo_album()->shortcode()->shortcode_cb( $atts );

			$class = 'wp-block-simple-photo-album-album';
			if ( ! empty( $attributes['align'] ) ) {
				$class .= ' align' . sanitize_html_class( $attributes['align'] );
			}
			if ( ! empty( $attributes['className'] ) ) {
				$class .= ' ' . $attributes['className'];
			}

			return '<div class="' . esc_attr( $class ) . '">' . $html . '</div>';
		}
	}

}
