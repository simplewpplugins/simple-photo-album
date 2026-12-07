<?php
/**
 * Shown when an album ID is invalid or not viewable. Override in yourtheme/simple-photo-album/invalid-album.php
 *
 * @package simpa
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- variables are local to Simple_Photo_Album::get_template_part().
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<p class="simpa-notice simpa-invalid-album"><?php esc_html_e( 'Invalid album.', 'simple-photo-album' ); ?></p>
