<?php
/**
 * "Load More" button below a photo grid.
 * Override by copying to yourtheme/simple-photo-album/load-more.php
 *
 * Keep the simpa-load-more classes, the script uses them.
 *
 * @var int $shown Photos shown so far.
 * @var int $total Total photos.
 *
 * @package simpa
 * @since 1.3.0
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- variables are local to Simple_Photo_Album::get_template_part().
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="simpa-load-more">
	<button type="button" class="simpa-load-more__btn" hidden>
		<span class="simpa-load-more__label"><?php echo esc_html( apply_filters( 'simpa_load_more_text', __( 'Load more photos', 'simple-photo-album' ) ) ); ?></span>
	</button>
	<p class="simpa-load-more__count" aria-live="polite">
		<?php
		/* translators: 1: number of photos shown, 2: total number of photos */
		printf( esc_html__( 'Showing %1$s of %2$s photos', 'simple-photo-album' ), '<span class="simpa-load-more__shown">' . esc_html( number_format_i18n( $shown ) ) . '</span>', '<span class="simpa-load-more__total">' . esc_html( number_format_i18n( $total ) ) . '</span>' );
		?>
	</p>
</div>
