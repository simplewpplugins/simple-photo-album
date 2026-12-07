<?php
/**
 * "Display this album" metabox.
 *
 * @package simpa
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- variables are local to Simple_Photo_Album::get_template_part().
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$code = '[simple_photo_album id="' . absint( $post->ID ) . '"]';
?>
<p><?php esc_html_e( 'Paste this shortcode into any page or post, or use the "Photo Album" block.', 'simple-photo-album' ); ?></p>
<div class="simpa-shortcode-field">
	<input type="text" readonly value="<?php echo esc_attr( $code ); ?>" onfocus="this.select();" aria-label="<?php esc_attr_e( 'Shortcode', 'simple-photo-album' ); ?>">
	<button type="button" class="button simpa-copy" data-copy="<?php echo esc_attr( $code ); ?>"><?php esc_html_e( 'Copy', 'simple-photo-album' ); ?></button>
</div>
<details class="simpa-shortcode-options">
	<summary><?php esc_html_e( 'More options', 'simple-photo-album' ); ?></summary>
	<p><code>columns="3"</code> <?php esc_html_e( 'columns on desktop', 'simple-photo-album' ); ?></p>
	<p><code>limit="8"</code> <?php esc_html_e( 'show only the first photos', 'simple-photo-album' ); ?></p>
	<p><code>gap="20"</code> <?php esc_html_e( 'space between photos (px)', 'simple-photo-album' ); ?></p>
	<p><code>lightbox="no"</code> <?php esc_html_e( 'open images directly / use your theme\'s lightbox', 'simple-photo-album' ); ?></p>
</details>
