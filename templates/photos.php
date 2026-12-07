<?php
/**
 * Portfolio view: photos from several albums in one grid
 * ([simple_photo_album view="photos"]).
 * Override by copying to yourtheme/simple-photo-album/photos.php
 *
 * @var array  $items       each: image_id, album_id, keys (filter keys: album slug or category slugs)
 * @var string $classes     container classes
 * @var string $style       inline CSS variable overrides
 * @var bool   $lightbox    whether the built-in lightbox handles clicks
 * @var string $group       lightbox group (unique per instance)
 * @var string $image_size  thumbnail size
 * @var string $sizes       "sizes" attribute for responsive images, or empty
 *
 * @var bool   $batch       wrap photos in .simpa-batch (masonry)
 *
 * Each photo is rendered by photo-item.php, which "Load More" also uses.
 *
 * @package simpa
 * @since 1.3.0
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- variables are local to Simple_Photo_Album::get_template_part().
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="<?php echo esc_attr( $classes ); ?>"<?php echo $style ? ' style="' . esc_attr( $style ) . '"' : ''; ?>>
	<?php
	if ( ! empty( $batch ) ) {
		echo '<div class="simpa-batch">';
	}
	foreach ( $items as $photo_item ) {
		simple_photo_album()->get_template_part(
			'photo-item',
			array(
				'image_id'   => $photo_item['image_id'],
				'album_id'   => $photo_item['album_id'],
				'keys'       => $photo_item['keys'],
				'lightbox'   => $lightbox,
				'group'      => $group,
				'image_size' => $image_size,
				'sizes'      => $sizes,
			)
		);
	}
	if ( ! empty( $batch ) ) {
		echo '</div>';
	}
	?>
</div>
