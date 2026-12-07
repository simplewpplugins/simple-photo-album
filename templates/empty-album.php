<?php
/**
 * Shown when an album has no photos. Override in yourtheme/simple-photo-album/empty-album.php
 *
 * @package simpa
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- variables are local to Simple_Photo_Album::get_template_part().
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<p class="simpa-notice simpa-empty-album"><?php esc_html_e( 'This album is empty.', 'simple-photo-album' ); ?></p>
