<?php
/**
 * Album cover metabox.
 *
 * @package simpa
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- variables are local to Simple_Photo_Album::get_template_part().
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cover_id = simple_photo_album()->helper()->has_album_cover( $post ) ? simple_photo_album()->helper()->get_album_cover_id( $post ) : 0;
$image    = $cover_id ? wp_get_attachment_image_src( $cover_id, 'medium' ) : false;
if ( ! $image ) {
	$cover_id = 0;
}
?>
<div id="simpa-album-cover-metabox-container" class="<?php echo $cover_id ? 'has-cover' : 'no-cover'; ?>">

	<a href="#" class="image-preview simpa-cover-preview" id="simpa-album-cover-preview" data-uploader-title="<?php esc_attr_e( 'Select Album Cover Photo', 'simple-photo-album' ); ?>" data-uploader-button-text="<?php esc_attr_e( 'Use as cover', 'simple-photo-album' ); ?>">
		<?php if ( $image ) : ?>
			<img src="<?php echo esc_url( $image[0] ); ?>" alt=""/>
		<?php endif; ?>
		<span class="simpa-cover-placeholder">
			<span class="dashicons dashicons-format-image" aria-hidden="true"></span>
			<?php esc_html_e( 'Set album cover', 'simple-photo-album' ); ?>
		</span>
	</a>

	<p class="simpa-cover-actions">
		<a href="#" id="simpa-album-cover-trigger" class="button" data-uploader-title="<?php esc_attr_e( 'Select Album Cover Photo', 'simple-photo-album' ); ?>" data-uploader-button-text="<?php esc_attr_e( 'Use as cover', 'simple-photo-album' ); ?>" data-set-text="<?php esc_attr_e( 'Set Album Cover Photo', 'simple-photo-album' ); ?>" data-change-text="<?php esc_attr_e( 'Change Album Cover Photo', 'simple-photo-album' ); ?>"><?php echo $cover_id ? esc_html__( 'Change Album Cover Photo', 'simple-photo-album' ) : esc_html__( 'Set Album Cover Photo', 'simple-photo-album' ); ?></a>
		<a href="#" id="simpa-album-cover-remove" class="simpa-link-delete"><?php esc_html_e( 'Remove', 'simple-photo-album' ); ?></a>
	</p>

	<p class="description"><?php esc_html_e( 'Optional. If no cover is set, the first photo of the album is used.', 'simple-photo-album' ); ?></p>

	<input type="hidden" id="_album_cover" name="_album_cover" value="<?php echo $cover_id ? absint( $cover_id ) : ''; ?>">

</div>
