<?php
/**
 * Albums grid. Override by copying to yourtheme/simple-photo-album/albums.php
 *
 * @var array  $data        [ id, title, cover, cover_id, images_count ]
 * @var string $classes     (1.3.0) container classes
 * @var string $style       (1.3.0) inline CSS variable overrides
 * @var bool   $show_count  (1.3.0)
 *
 * @package simpa
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- variables are local to Simple_Photo_Album::get_template_part().
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$classes    = isset( $classes ) ? $classes : 'simpa-albums-container';
$style      = isset( $style ) ? $style : '';
$show_count = isset( $show_count ) ? $show_count : true;
?>
<div class="<?php echo esc_attr( $classes ); ?>"
<?php
if ( $style ) {
	echo ' style="' . esc_attr( $style ) . '"'; }
?>
>
	
	<?php
	$album_total = count( $data );
	for ( $i = 0; $i < $album_total; $i++ ) :

			$cover_id  = $data[ $i ]['cover_id'];
			$protected = ! empty( $data[ $i ]['protected'] );

		/*
		 * Albums with no photos are hidden, as in 1.2.x. Return true from the
		 * simpa_show_empty_albums filter to list them with a placeholder.
		 */
		$no_photos = ! $cover_id && ! $protected;
		if ( $no_photos && ! apply_filters( 'simpa_show_empty_albums', false, $data[ $i ]['id'] ) ) {
			continue;
		}

			$album_id     = absint( $data[ $i ]['id'] );
			$album_title  = get_the_title( $album_id );
			$cover_id     = absint( $data[ $i ]['cover_id'] );
			$images_count = absint( $data[ $i ]['images_count'] );
			$album_link   = get_the_permalink( $album_id );
			/* translators: %s: number of photos */
			$count_label = sprintf( _n( '%s photo', '%s photos', $images_count, 'simple-photo-album' ), number_format_i18n( $images_count ) );
		?>

		<div class="simpa-album-block">
			<a class="simpa-album-link" href="<?php echo esc_url( $album_link ); ?>" data-id="<?php echo esc_attr( $album_id ); ?>" aria-label="<?php echo esc_attr( $album_title . ( $show_count && ! $protected ? ', ' . $count_label : '' ) ); ?>">
				<div class="simpa-album-cover<?php echo $protected ? ' simpa-album-cover--protected' : ''; ?><?php echo $no_photos ? ' simpa-album-cover--empty' : ''; ?>">
					<?php if ( $no_photos ) : ?>
						<span class="simpa-placeholder" aria-hidden="true"><svg viewBox="0 0 24 24" width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="1.6"/><path d="M21 16l-5-5-8 8"/></svg></span>
					<?php elseif ( $protected ) : ?>
						<span class="simpa-lock" aria-hidden="true"><svg viewBox="0 0 24 24" width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg></span>
						<?php
					else :
						echo wp_get_attachment_image(
							$cover_id,
							'simpa_album_cover',
							false,
							array(
								'loading'  => 'lazy',
								'decoding' => 'async',
								'alt'      => trim( get_post_meta( $cover_id, '_wp_attachment_image_alt', true ), " \t\n\r\0\x0B" ),
							)
						);
					endif;
					?>
				</div>
				<div class="simpa-album-detail">
					<div class="simpa-album-title"> <span><?php echo esc_html( $album_title ); ?></span> </div>
					<?php if ( $show_count && ! $protected ) : ?>
					<small class="simpa-album-photo-count"><?php echo esc_html( $count_label ); ?></small>
					<?php endif; ?>
				</div>
			</a>	
		</div>

	<?php endfor; ?>

</div>
