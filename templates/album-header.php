<?php
/**
 * Shown above the photos on the album's own page (not in embedded shortcodes).
 * Override by copying to yourtheme/simple-photo-album/album-header.php
 *
 * @var WP_Post $album
 * @var int     $albums_page  page ID chosen in Customizer > Simple Photo Album > Albums
 * @since 1.3.0
 *
 * @package simpa
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- variables are local to Simple_Photo_Album::get_template_part().
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$description = has_excerpt( $album ) ? get_the_excerpt( $album ) : '';
$back_url    = $albums_page && 'publish' === get_post_status( $albums_page ) ? get_permalink( $albums_page ) : '';

if ( ! $description && ! $back_url ) {
	return;
}
?>
<div class="simpa-album-header">
	<?php if ( $back_url ) : ?>
		<a class="simpa-back-link" href="<?php echo esc_url( $back_url ); ?>">
			<span aria-hidden="true">&larr;</span> <?php echo esc_html( apply_filters( 'simpa_back_link_text', __( 'All albums', 'simple-photo-album' ) ) ); ?>
		</a>
	<?php endif; ?>
	<?php if ( $description ) : ?>
		<div class="simpa-album-description"><?php echo wp_kses_post( wpautop( esc_html( $description ) ) ); ?></div>
	<?php endif; ?>
</div>
