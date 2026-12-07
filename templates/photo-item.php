<?php
/**
 * One photo in an album, the portfolio view and photos added by "Load More".
 * Override by copying to yourtheme/simple-photo-album/photo-item.php
 *
 * @var int      $image_id    attachment ID
 * @var int      $album_id    album the photo belongs to
 * @var string[] $keys        filter keys (portfolio view), may be empty
 * @var bool     $lightbox    whether the built-in lightbox handles clicks
 * @var string   $group       lightbox group (unique per gallery)
 * @var string   $image_size  thumbnail size
 * @var string   $sizes       "sizes" attribute for responsive images, or empty
 *
 * @package simpa
 * @since 1.3.0
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- variables are local to Simple_Photo_Album::get_template_part().
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$image_id   = absint( $image_id );
$full_image = wp_get_attachment_image_src( $image_id, 'full' );

if ( ! $full_image ) {
	return;
}

$keys = isset( $keys ) ? (array) $keys : array();

$alt         = trim( get_post_meta( $image_id, '_wp_attachment_image_alt', true ), " \t\n\r\0\x0B" );
$caption     = wp_get_attachment_caption( $image_id );
$photo_title = get_the_title( $image_id );
$srcset      = wp_get_attachment_image_srcset( $image_id, 'full' );

$link_attributes = array(
	'href'         => $full_image[0],
	'class'        => 'desc simpa-photo-link',
	'data-srcset'  => $srcset ? $srcset : '',
	'data-width'   => $full_image[1],
	'data-height'  => $full_image[2],
	'data-title'   => $photo_title,
	'data-caption' => $caption,
	'data-alt'     => $alt,
);

if ( $lightbox ) {
	/* Ask other lightbox scripts (Elementor, Easy FancyBox, etc.) to leave our links alone. */
	$link_attributes['class']                       .= ' nolightbox no-lightbox';
	$link_attributes['data-elementor-open-lightbox'] = 'no';
	$link_attributes['data-simpa-lightbox']          = $group;
	$link_attributes['aria-label']                   = $alt ? $alt : ( $caption ? $caption : $photo_title );
}

$link_attributes = apply_filters( 'simpa_photo_link_attributes', $link_attributes, $image_id, $album_id );

$image_attributes = array(
	'loading'  => 'lazy',
	'decoding' => 'async',
	'alt'      => $alt,
	'title'    => $photo_title,
);
if ( $sizes ) {
	$image_attributes['sizes'] = $sizes;
}
?>
<div class="item"
<?php
simple_photo_album()->helper()->print_attributes(
	array(
		'data-album'      => $keys ? $album_id : '',
		'data-simpa-keys' => implode( ' ', $keys ),
	)
);
?>
>
	<a<?php simple_photo_album()->helper()->print_attributes( $link_attributes ); ?>>
		<?php echo wp_get_attachment_image( $image_id, $image_size, false, $image_attributes ); ?>
		<span class="simpa-hover-overlay" aria-hidden="true"><span><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg></span></span>
	</a>
</div>
