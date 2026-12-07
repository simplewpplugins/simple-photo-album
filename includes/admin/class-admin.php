<?php
/**
 * Post type, categories, list columns and album metaboxes.
 *
 * @package simpa
 */

namespace simpa\admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'simpa\admin\Admin' ) ) {


	/**
	 * Class Admin
	 *
	 * @package simpa\admin
	 */
	class Admin {
		/**
		 * Constructor. Registers hooks.
		 */
		public function __construct() {
			/*
				Add post type
			*/
			add_action( 'init', array( $this, 'create_post_type' ) );

			/*
				Admin Columns for simpa_album post type
			*/

			add_filter( 'manage_simpa_album_posts_columns', array( $this, 'add_custom_columns' ) );

			add_action( 'manage_simpa_album_posts_custom_column', array( $this, 'add_custom_column_data' ), 10, 2 );

			/* Add metaboxes */
			add_action( 'add_meta_boxes', array( $this, 'add_gallery_metabox' ) );

			/* save metabox data */
			add_action( 'save_post', array( $this, 'gallery_meta_save' ) );

			/* 1.3.0 */
			add_action( 'init', array( $this, 'create_taxonomy' ) );

			add_filter( 'post_updated_messages', array( $this, 'updated_messages' ) );
		} /* end of __construct*/

		/**
		 * Register the simpa_album post type.
		 */
		public function create_post_type() {
			$labels = array(
				'name'                  => _x( 'Albums', 'Post Type General Name', 'simple-photo-album' ),
				'singular_name'         => _x( 'Album', 'Post Type Singular Name', 'simple-photo-album' ),
				'menu_name'             => __( 'Photo Albums', 'simple-photo-album' ),
				'name_admin_bar'        => __( 'Albums', 'simple-photo-album' ),
				'archives'              => __( 'Album Archives', 'simple-photo-album' ),
				'attributes'            => __( 'Album Attributes', 'simple-photo-album' ),
				'parent_item_colon'     => __( 'Parent Album:', 'simple-photo-album' ),
				'all_items'             => __( 'All Albums', 'simple-photo-album' ),
				'add_new_item'          => __( 'Add Album', 'simple-photo-album' ),
				'add_new'               => __( 'Add Album', 'simple-photo-album' ),
				'new_item'              => __( 'New Album', 'simple-photo-album' ),
				'edit_item'             => __( 'Edit Album', 'simple-photo-album' ),
				'update_item'           => __( 'Update Album', 'simple-photo-album' ),
				'view_item'             => __( 'View Album', 'simple-photo-album' ),
				'view_items'            => __( 'View Album', 'simple-photo-album' ),
				'search_items'          => __( 'Search Album', 'simple-photo-album' ),
				'not_found'             => __( 'Not found', 'simple-photo-album' ),
				'not_found_in_trash'    => __( 'Not found in Trash', 'simple-photo-album' ),
				'featured_image'        => __( 'Album Cover Photo', 'simple-photo-album' ),
				'set_featured_image'    => __( 'Set Album Cover Photo', 'simple-photo-album' ),
				'remove_featured_image' => __( 'Remove Album Cover Image', 'simple-photo-album' ),
				'use_featured_image'    => __( 'Use as Album Cover Image', 'simple-photo-album' ),
				'insert_into_item'      => __( 'Insert into Album', 'simple-photo-album' ),
				'uploaded_to_this_item' => __( 'Uploaded to this item', 'simple-photo-album' ),
				'items_list'            => __( 'Albums list', 'simple-photo-album' ),
				'items_list_navigation' => __( 'Albums list navigation', 'simple-photo-album' ),
				'filter_items_list'     => __( 'Filter Albums list', 'simple-photo-album' ),
			);

				$rewrite = array(
					'slug'       => 'album',
					'with_front' => true,
					'pages'      => true,
					'feeds'      => true,
				);

				$rewrite = apply_filters( 'simpa_album_slug', $rewrite );

				$args = array(
					'label'               => __( 'Albums', 'simple-photo-album' ),
					'description'         => __( 'Album post type for simple photo album.', 'simple-photo-album' ),
					'labels'              => $labels,
					'supports'            => array( 'title', 'excerpt', 'page-attributes' ),
					'hierarchical'        => false,
					'public'              => true,
					'show_ui'             => true,
					'show_in_menu'        => true,
					'menu_position'       => 5,
					'menu_icon'           => 'dashicons-format-gallery',
					'show_in_admin_bar'   => true,
					'show_in_nav_menus'   => true,
					'can_export'          => true,
					'has_archive'         => false,
					'exclude_from_search' => true,
					'publicly_queryable'  => true,
					'capability_type'     => 'page',
					'rewrite'             => $rewrite,
				);

				$args = apply_filters( 'simpa_album_post_type_args', $args );

				register_post_type( 'simpa_album', $args );
		} /* end of create_post_type*/

		/**
		 * Register album categories, used by [simple_photo_album category="slug"].
		 */
		public function create_taxonomy() {

			register_taxonomy(
				'simpa_album_category',
				'simpa_album',
				apply_filters(
					'simpa_album_category_args',
					array(
						'labels'             => array(
							'name'          => _x( 'Album Categories', 'taxonomy general name', 'simple-photo-album' ),
							'singular_name' => _x( 'Album Category', 'taxonomy singular name', 'simple-photo-album' ),
							'menu_name'     => __( 'Categories', 'simple-photo-album' ),
							'all_items'     => __( 'All Categories', 'simple-photo-album' ),
							'edit_item'     => __( 'Edit Category', 'simple-photo-album' ),
							'add_new_item'  => __( 'Add New Category', 'simple-photo-album' ),
							'new_item_name' => __( 'New Category Name', 'simple-photo-album' ),
							'search_items'  => __( 'Search Categories', 'simple-photo-album' ),
							'not_found'     => __( 'No categories found.', 'simple-photo-album' ),
						),
						'hierarchical'       => true,
						'public'             => false,
						'publicly_queryable' => false,
						'show_ui'            => true,
						'show_admin_column'  => true,
						'show_in_nav_menus'  => false,
						'show_tagcloud'      => false,
						'rewrite'            => false,
					)
				)
			);
		}

		/**
		 * Add cover, photo count and shortcode columns to the albums list.
		 *
		 * @param array $columns Existing columns.
		 *
		 * @return array
		 */
		public function add_custom_columns( $columns ) {

			$new = array();

			foreach ( $columns as $key => $label ) {

				if ( 'title' === $key ) {
					$new['cover_photo']  = __( 'Cover', 'simple-photo-album' );
					$new['title']        = __( 'Album Title', 'simple-photo-album' );
					$new['no_of_photos'] = __( 'Photos', 'simple-photo-album' );
					$new['shortcode']    = __( 'Shortcode', 'simple-photo-album' );
					continue;
				}

				$new[ $key ] = $label;
			}

			return $new;
		} /* end of add_custom_columns */

		/**
		 * Output the custom column values in the albums list.
		 *
		 * @param string $column  Column key.
		 * @param int    $post_id Album ID.
		 */
		public function add_custom_column_data( $column, $post_id ) {

			$helper = simple_photo_album()->helper();

			switch ( $column ) {

				case 'cover_photo':
					$cover_id = $helper->get_display_cover_id( $post_id );

					$image = $cover_id ? wp_get_attachment_image_src( $cover_id, 'thumbnail' ) : false;

					if ( $image ) {
						echo '<img class="simpa-col-cover" src="' . esc_url( $image[0] ) . '" width="56" height="56" alt="" loading="lazy"/>';
					} else {
						echo '<span class="simpa-col-cover simpa-col-cover--empty dashicons dashicons-format-gallery" aria-hidden="true"></span>';
					}
					break;

				case 'no_of_photos':
					echo '<strong>' . esc_html( number_format_i18n( count( $helper->get_saved_photo_ids( $post_id ) ) ) ) . '</strong>';

					break;

				case 'shortcode':
					$code = '[simple_photo_album id="' . absint( $post_id ) . '"]';

					echo '<span class="simpa-copy-wrap"><code>' . esc_html( $code ) . '</code> <button type="button" class="button-link simpa-copy" data-copy="' . esc_attr( $code ) . '" aria-label="' . esc_attr__( 'Copy shortcode', 'simple-photo-album' ) . '"><span class="dashicons dashicons-clipboard" aria-hidden="true"></span></button></span>';

					break;
			}
		} /* end of add_custom_column_data */

		/**
		 * Album-specific "updated / published" admin notices.
		 *
		 * @param array $messages Messages keyed by post type.
		 *
		 * @return array
		 */
		public function updated_messages( $messages ) {

			global $post;

			$link = $post ? ' <a href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html__( 'View album', 'simple-photo-album' ) . '</a>' : '';

			$messages['simpa_album'] = array(
				0  => '',
				1  => __( 'Album updated.', 'simple-photo-album' ) . $link,
				4  => __( 'Album updated.', 'simple-photo-album' ),
				6  => __( 'Album published.', 'simple-photo-album' ) . $link,
				7  => __( 'Album saved.', 'simple-photo-album' ),
				8  => __( 'Album submitted.', 'simple-photo-album' ),
				9  => __( 'Album scheduled.', 'simple-photo-album' ),
				10 => __( 'Album draft updated.', 'simple-photo-album' ),
			);

			return $messages;
		}

		/**
		 * Register the album metaboxes.
		 */
		public function add_gallery_metabox() {

			add_meta_box( 'simpa-album-cover', __( 'Album Cover', 'simple-photo-album' ), array( $this, 'album_covermetabox_ui' ), 'simpa_album', 'side', 'high' );

			add_meta_box( 'simpa-album-metabox', __( 'Photos', 'simple-photo-album' ), array( $this, 'gallery_metabox_ui' ), 'simpa_album', 'normal', 'high' );

			add_meta_box( 'simpa-album-shortcode', __( 'Display this album', 'simple-photo-album' ), array( $this, 'shortcode_metabox_ui' ), 'simpa_album', 'side', 'default' );

			/* Rename the excerpt box, it is shown as the album description. */
			remove_meta_box( 'postexcerpt', 'simpa_album', 'normal' );
			add_meta_box( 'postexcerpt', __( 'Album Description (optional)', 'simple-photo-album' ), array( $this, 'description_metabox_ui' ), 'simpa_album', 'normal', 'default' );
		}

		/**
		 * Render the album cover metabox (also outputs the nonce).
		 *
		 * @param WP_Post $post Album being edited.
		 */
		public function album_covermetabox_ui( $post ) {

			wp_nonce_field( 'simpa_album_meta', 'simpa_album_nonce' );

			simple_photo_album()->get_template_part( 'admin/metabox/album-cover', array( 'post' => $post ) );
		}

		/**
		 * Render the photos metabox.
		 *
		 * @param WP_Post $post Album being edited.
		 */
		public function gallery_metabox_ui( $post ) {

			$ids = simple_photo_album()->helper()->get_saved_photo_ids( $post->ID );

			simple_photo_album()->get_template_part(
				'admin/metabox/gallery',
				array(
					'post'     => $post,
					'ids'      => $ids,
					'cover_id' => simple_photo_album()->helper()->get_album_cover_id( $post ),
					'order'    => simple_photo_album()->helper()->get_option( 'simpa_photo_order' ),
				)
			);
		}

		/**
		 * Render the "Display this album" metabox.
		 *
		 * @param WP_Post $post Album being edited.
		 */
		public function shortcode_metabox_ui( $post ) {

			simple_photo_album()->get_template_part( 'admin/metabox/shortcode', array( 'post' => $post ) );
		}

		/**
		 * Render the album description (excerpt) metabox.
		 *
		 * @param WP_Post $post Album being edited.
		 */
		public function description_metabox_ui( $post ) {
			?>
				<label class="screen-reader-text" for="excerpt"><?php esc_html_e( 'Album description', 'simple-photo-album' ); ?></label>
				<textarea rows="3" cols="40" name="excerpt" id="excerpt" class="large-text"><?php echo esc_textarea( $post->post_excerpt ); ?></textarea>
				<p class="description"><?php esc_html_e( 'Shown above the photos on the album page.', 'simple-photo-album' ); ?></p>
				<?php
		}

		/**
		 * Save photos and cover from the album metaboxes. Only runs when the metabox nonce is present, so Quick Edit, bulk edit and REST saves never touch album data.
		 *
		 * @param int $post_id Post ID being saved.
		 */
		public function gallery_meta_save( $post_id ) {
			/*
			 * 1.2.x had no nonce check and deleted all photos whenever _simpa_photos
			 * was missing from the request, so Quick Edit / bulk edit / REST saves
			 * wiped albums. Only act when our metabox was actually submitted.
			 */
			if ( ! isset( $_POST['simpa_album_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['simpa_album_nonce'] ) ), 'simpa_album_meta' ) ) {
				return;
			}

			if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
				return;
			}

			if ( 'simpa_album' !== get_post_type( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
				return;
			}

			/* Save gallery photos*/
			if ( isset( $_POST['_simpa_photos'] ) && is_array( $_POST['_simpa_photos'] ) ) {

				$photos = array_values( array_unique( array_filter( array_map( 'absint', wp_unslash( $_POST['_simpa_photos'] ) ) ) ) );

				/* Only real image attachments (rejects arbitrary post IDs). */
				$photos = array_values( array_filter( $photos, 'wp_attachment_is_image' ) );

				if ( ! empty( $photos ) ) {
					update_post_meta( $post_id, '_simpa_photos', $photos );
				} else {
					delete_post_meta( $post_id, '_simpa_photos' );
				}
			} else {

					delete_post_meta( $post_id, '_simpa_photos' );

			}

				/* Save album cover */
				$cover_id = isset( $_POST['_album_cover'] ) ? absint( $_POST['_album_cover'] ) : 0;

			if ( $cover_id > 0 && wp_attachment_is_image( $cover_id ) ) {

				update_post_meta( $post_id, '_album_cover', $cover_id );

			} else {

				delete_post_meta( $post_id, '_album_cover' );

			}

				do_action( 'simpa_album_saved', $post_id );
		}
	}

}
