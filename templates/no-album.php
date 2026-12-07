<?php
/**
 * Shown when there are no albums. Override in yourtheme/simple-photo-album/no-album.php
 *
 * @package simpa
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- variables are local to Simple_Photo_Album::get_template_part().
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<p class="simpa-notice simpa-no-album"><?php esc_html_e( 'There are no albums to display.', 'simple-photo-album' ); ?></p>
