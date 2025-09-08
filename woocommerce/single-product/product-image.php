<?php
/**
 * Single Product Image
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/product-image.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.0.0
 */

defined( 'ABSPATH' ) || exit;

// Note: `wc_get_gallery_image_html` was added in WC 3.3.2 and did not exist prior. This check protects against theme overrides being used on older versions of WC.
if ( ! function_exists( 'wc_get_gallery_image_html' ) ) {
	return;
}

global $product;

$columns           = apply_filters( 'woocommerce_product_thumbnails_columns', 4 );
$post_thumbnail_id = $product->get_image_id();
$wrapper_classes   = apply_filters(
	'woocommerce_single_product_image_gallery_classes',
	array(
		'woocommerce-product-gallery',
		'woocommerce-product-gallery--' . ( $post_thumbnail_id ? 'with-images' : 'without-images' ),
		'woocommerce-product-gallery--columns-' . absint( $columns ),
		'images',
	)
);
?>
<div class="<?php echo esc_attr( implode( ' ', array_map( 'sanitize_html_class', $wrapper_classes ) ) ); ?>" data-columns="<?php echo esc_attr( $columns ); ?>" style="opacity: 0; transition: opacity .25s ease-in-out;">
	<div class="woocommerce-product-gallery__wrapper">
		<?php
		 global $product;
		 $product_id = $product->get_id();
		 $product_title = $product->get_title();
		 $vimeo_video_url = get_field('featured_vimeo_video', $product_id);
	 
		 if ($vimeo_video_url) {
			 // Extract the Vimeo video ID from the URL
			 preg_match('/vimeo\.com\/(\d+)/', $vimeo_video_url, $matches);
			 $vimeo_video_id = $matches[1] ?? '';
	 
			 if ($vimeo_video_id) {
				 $thumbnail_url = "https://vumbnail.com/{$vimeo_video_id}.jpg";
				 ?>
				 <div class="f-carousel__slide" data-thumb-src="<?php echo esc_url($thumbnail_url); ?>">
					 <a href="<?php echo esc_url($vimeo_video_url); ?>" data-fancybox="gallery" class="fancybox-video" data-caption="<?php echo esc_attr($product_title); ?>">
						 <img class="video-thumbnail" alt="" width="218" src="<?php echo esc_url($thumbnail_url); ?>">
						 <span class="video-icon">
							 <div class="scale-animation">
								 <img src="https://www.guardianangeldevices.com/wp-content/uploads/2024/09/play-button.png" alt="">
							 </div>
						 </span>
					 </a>
				 </div>
				 <?php
			 }
		 }
		if ( $post_thumbnail_id ) {
			$html = wc_get_gallery_image_html( $post_thumbnail_id, true );
		} else {
			$wrapper_classname = $product->is_type( 'variable' ) && ! empty( $product->get_available_variations( 'image' ) ) ?
				'woocommerce-product-gallery__image woocommerce-product-gallery__image--placeholder' :
				'woocommerce-product-gallery__image--placeholder';
			$html              = sprintf( '<div class="%s">', esc_attr( $wrapper_classname ) );
			$html             .= sprintf( '<img src="%s" alt="%s" class="wp-post-image" />', esc_url( wc_placeholder_img_src( 'woocommerce_single' ) ), esc_html__( 'Awaiting product image', 'woocommerce' ) );
			$html             .= '</div>';
		}

		echo apply_filters( 'woocommerce_single_product_image_thumbnail_html', $html, $post_thumbnail_id ); // phpcs:disable WordPress.XSS.EscapeOutput.OutputNotEscaped

		do_action( 'woocommerce_product_thumbnails' );
		?>
	</div>
</div>
