<?php
/**
 * Photos metabox.
 *
 * @package simpa
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- variables are local to Simple_Photo_Album::get_template_part().
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ids      = is_array( $ids ) ? $ids : array();
$cover_id = isset( $cover_id ) ? absint( $cover_id ) : 0;
$count    = count( $ids );
?>
<div class="simpa-photos-metabox<?php echo $count ? '' : ' is-empty'; ?>">

	<div class="simpa-photos-toolbar">
		<a class="photo-add button button-primary" href="#" data-uploader-title="<?php esc_attr_e( 'Add image(s) to gallery', 'simple-photo-album' ); ?>" data-uploader-button-text="<?php esc_attr_e( 'Add image(s)', 'simple-photo-album' ); ?>">
			<span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span> <?php esc_html_e( 'Add Photos', 'simple-photo-album' ); ?>
		</a>
		<span class="simpa-photo-count" aria-live="polite"><?php /* translators: %s: number of photos */ echo esc_html( sprintf( _n( '%s photo', '%s photos', $count, 'simple-photo-album' ), number_format_i18n( $count ) ) ); ?></span>
		<span class="simpa-toolbar-spacer"></span>
		<button type="button" class="button-link simpa-link-delete simpa-remove-all"><?php esc_html_e( 'Remove all', 'simple-photo-album' ); ?></button>
	</div>

	<?php if ( 'id' === $order ) : ?>
	<div class="notice notice-info inline simpa-order-notice"><p>
		<?php
		printf(
			/* translators: %s: link to customizer */
			esc_html__( 'Photos are currently shown in upload order (as in version 1.2), so drag & drop does not change the front end. %s', 'simple-photo-album' ),
			'<a href="' . esc_url( admin_url( 'customize.php?autofocus[control]=simpa_photo_order_control' ) ) . '">' . esc_html__( 'Use the order arranged here', 'simple-photo-album' ) . '</a>'
		);
		?>
	</p></div>
	<?php endif; ?>

	<ul id="gallery-metabox-list" class="simpa-photo-grid">
	<?php
	foreach ( $ids as $value ) :
		$image   = wp_get_attachment_image_src( $value, 'thumbnail' );
		$missing = ! $image;
		?>
			<li class="simpa-photo
			<?php
			echo $missing ? ' is-missing' : '';
			echo ( $cover_id && absint( $value ) === $cover_id ) ? ' is-cover' : '';
			?>
			" data-id="<?php echo absint( $value ); ?>">
			<input type="hidden" name="_simpa_photos[]" value="<?php echo absint( $value ); ?>">
			<?php if ( $missing ) : ?>
				<span class="simpa-missing" title="<?php esc_attr_e( 'This image was deleted from the Media Library.', 'simple-photo-album' ); ?>"><span class="dashicons dashicons-warning" aria-hidden="true"></span></span>
			<?php else : ?>
				<img class="image-preview" src="<?php echo esc_url( $image[0] ); ?>" alt="" draggable="false">
			<?php endif; ?>
			<span class="simpa-cover-badge"><?php esc_html_e( 'Cover', 'simple-photo-album' ); ?></span>
			<span class="controls">
				<button type="button" class="simpa-set-cover" title="<?php esc_attr_e( 'Set as cover', 'simple-photo-album' ); ?>" aria-label="<?php esc_attr_e( 'Set as cover', 'simple-photo-album' ); ?>"><span class="dashicons dashicons-star-filled" aria-hidden="true"></span></button>
				<a class="simpa-edit-image" href="<?php echo esc_url( admin_url( 'post.php?action=edit&post=' . absint( $value ) ) ); ?>" target="_blank" rel="noopener" title="<?php esc_attr_e( 'Edit details (alt text, caption)', 'simple-photo-album' ); ?>" aria-label="<?php esc_attr_e( 'Edit details', 'simple-photo-album' ); ?>"><span class="dashicons dashicons-edit" aria-hidden="true"></span></a>
				<button type="button" class="remove-image" title="<?php esc_attr_e( 'Remove', 'simple-photo-album' ); ?>" aria-label="<?php esc_attr_e( 'Remove', 'simple-photo-album' ); ?>"><span class="dashicons dashicons-no-alt" aria-hidden="true"></span></button>
			</span>
			</li>
		<?php
		endforeach;
	?>
	</ul>

	<div class="simpa-photos-empty">
		<span class="dashicons dashicons-format-gallery" aria-hidden="true"></span>
		<p><?php esc_html_e( 'No photos yet.', 'simple-photo-album' ); ?></p>
		<a class="photo-add button" href="#" data-uploader-title="<?php esc_attr_e( 'Add image(s) to gallery', 'simple-photo-album' ); ?>" data-uploader-button-text="<?php esc_attr_e( 'Add image(s)', 'simple-photo-album' ); ?>"><?php esc_html_e( 'Add Photos', 'simple-photo-album' ); ?></a>
	</div>

	<p class="description simpa-photos-help"><?php esc_html_e( 'Drag photos to reorder. Captions and alt text come from the Media Library (use the pencil icon).', 'simple-photo-album' ); ?></p>

</div>
