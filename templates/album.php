<?php
/**
 * Single album photo grid. Override by copying to yourtheme/simple-photo-album/album.php
 *
 * @var int    $id          album ID
 * @var int[]  $photos      attachment IDs
 * @var string $classes     (1.3.0) container classes
 * @var string $style       (1.3.0) inline CSS variable overrides
 * @var bool   $lightbox    (1.3.0) whether the built-in lightbox handles clicks
 * @var string $group       (1.3.0) lightbox group (unique per instance)
 * @var string $image_size  (1.3.0) thumbnail size: 'simpa_gallery_photo' (grid) or an uncropped size (masonry)
 * @var string $sizes       (1.3.0) "sizes" attribute for responsive images, or empty
 * @var bool   $batch       (1.3.0) wrap photos in .simpa-batch (masonry, so "Load More" doesn't reshuffle them)
 *
 * Each photo is rendered by photo-item.php, which "Load More" also uses.
 *
 * @package simpa
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- variables are local to Simple_Photo_Album::get_template_part().
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$classes    = isset( $classes ) ? $classes : 'simpa-gallery-container';
$style      = isset( $style ) ? $style : '';
$lightbox   = isset( $lightbox ) ? $lightbox : true;
$group      = isset( $group ) ? $group : 'album-' . $id;
$image_size = isset( $image_size ) ? $image_size : 'simpa_gallery_photo';
$sizes      = isset( $sizes ) ? $sizes : '';
$batch      = ! empty( $batch );
?>
<div class="<?php echo esc_attr( $classes ); ?>"<?php echo $style ? ' style="' . esc_attr( $style ) . '"' : ''; ?>>
	<?php
	$item_args = array(
		'album_id'   => $id,
		'keys'       => array(),
		'lightbox'   => $lightbox,
		'group'      => $group,
		'image_size' => $image_size,
		'sizes'      => $sizes,
	);
	if ( $batch ) {
		echo '<div class="simpa-batch">';
	}
	foreach ( $photos as $image_id ) {
		simple_photo_album()->get_template_part( 'photo-item', array_merge( $item_args, array( 'image_id' => $image_id ) ) );
	}
	if ( $batch ) {
		echo '</div>';
	}
	?>
</div>
