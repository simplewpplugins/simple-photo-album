<?php
/**
 * Filter bar above an albums grid or the portfolio view ([simple_photo_album filter="yes"]).
 * Override by copying to yourtheme/simple-photo-album/album-filter.php
 *
 * The bar starts hidden and is shown by the plugin's script, so visitors
 * without JavaScript simply see all albums.
 *
 * @var array $buttons [ slug, name, count ] for each category button.
 * @var array  $map    Albums grid: album ID => category slugs, used by the script. Empty for the portfolio view (photos carry data-simpa-keys).
 * @var string $noun   (1.3.0) "albums" or "photos".
 * @var int   $total   Number of albums in the grid.
 * @var bool  $hidden  Whether to start hidden (false in the block editor preview).
 *
 * @package simpa
 * @since 1.3.0
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- variables are local to Simple_Photo_Album::get_template_part().
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( empty( $buttons ) ) {
	return;
}

$noun = isset( $noun ) && 'photos' === $noun ? 'photos' : 'albums';
?>
<div class="simpa-filter" role="group" aria-label="<?php echo 'photos' === $noun ? esc_attr__( 'Filter photos', 'simple-photo-album' ) : esc_attr__( 'Filter albums by category', 'simple-photo-album' ); ?>" data-simpa-noun="<?php echo esc_attr( $noun ); ?>" data-simpa-filter="<?php echo esc_attr( wp_json_encode( (object) $map ) ); ?>"<?php echo $hidden ? ' hidden' : ''; ?>>
	<button type="button" class="simpa-filter__btn is-active" data-filter="*" aria-pressed="true">
		<?php echo esc_html( apply_filters( 'simpa_filter_all_text', __( 'All', 'simple-photo-album' ) ) ); ?>
		<span class="simpa-filter__count"><?php echo esc_html( number_format_i18n( $total ) ); ?></span>
	</button>
	<?php foreach ( $buttons as $button ) : ?>
		<button type="button" class="simpa-filter__btn" data-filter="<?php echo esc_attr( $button['slug'] ); ?>" aria-pressed="false">
			<?php echo esc_html( $button['name'] ); ?>
			<span class="simpa-filter__count"><?php echo esc_html( number_format_i18n( $button['count'] ) ); ?></span>
		</button>
	<?php endforeach; ?>
</div>
<p class="simpa-filter__status simpa-sr-only" aria-live="polite"></p>
<p class="simpa-filter__empty" hidden><?php echo 'photos' === $noun ? esc_html__( 'There are no photos to show here.', 'simple-photo-album' ) : esc_html__( 'There are no albums in this category.', 'simple-photo-album' ); ?></p>
