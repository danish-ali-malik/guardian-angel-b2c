<?php
/**
 * The template for displaying product content in the single-product.php template
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

/**
 * Hook: woocommerce_before_single_product.
 *
 * @hooked woocommerce_output_all_notices - 10
 */
do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
	echo get_the_password_form(); // WPCS: XSS ok.
	return;
}
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( '', $product ); ?>>

	<?php
	/**
	 * Hook: woocommerce_before_single_product_summary.
	 *
	 * @hooked woocommerce_show_product_sale_flash - 10
	 * @hooked woocommerce_show_product_images - 20
	 */
	do_action( 'woocommerce_before_single_product_summary' );
	?>

	<div class="summary entry-summary">
		<?php
		/**
		 * Hook: woocommerce_single_product_summary.
		 *
		 * @hooked woocommerce_template_single_title - 5
		 * @hooked woocommerce_template_single_rating - 10
		 * @hooked woocommerce_template_single_price - 10
		 * @hooked woocommerce_template_single_excerpt - 20
		 * @hooked woocommerce_template_single_add_to_cart - 30
		 * @hooked woocommerce_template_single_meta - 40
		 * @hooked woocommerce_template_single_sharing - 50
		 * @hooked WC_Structured_Data::generate_product_data() - 60
		 */
		do_action( 'woocommerce_single_product_summary' );
		?>
	</div>
</div>

<?php

$cross_sell_products = $product->get_cross_sell_ids();
if ( ! empty( $cross_sell_products ) ) {
	// Filter out unpublished products
	$cross_sell_products = array_filter($cross_sell_products, function($id) {
		return get_post_status($id) === 'publish';
	});
	// Limit the number of cross-sell products to 3
	$cross_sell_products = array_slice( $cross_sell_products, 0, 3 );
	?>
	<section class="ga-cross-sell cross-sell-products">
		<div class="container">
			<h4 class="cross-sell-products__title h4">Get The Most From Your Light</h4>
			<div class="sell-block">
				<?php
				foreach ( $cross_sell_products as $cross_sell_product_id ) {
					$cross_sell_product = wc_get_product( $cross_sell_product_id );
					?>
					<div class="cross-sell">
						<div class="cross-parent-content">
							<h5 class="cross-sell__image">
								<?php echo $cross_sell_product->get_image(); ?>
							</h5>
							<div class="cross-sell__content">
								<p class="cross-sell__title">
									<?php echo $cross_sell_product->get_name(); ?>
								</p>
								<div class="cross-sell__price">
									<?php echo $cross_sell_product->get_price_html(); ?>
								</div>

								<!-- Add to cart ajax button -->
								<div class="cross-sell__add-to-cart">
									<?php
									if ( $cross_sell_product->is_in_stock() ) {
										echo ga_custom_ajax_add_to_cart_form( $cross_sell_product_id );
									} else {
										?>
										<p>Out of stock</p>
									<?php } ?>
								</div>
							</div>
						</div>
						<div class="popup-overlay" style="display: none"></div>
						<div class="quick-view-popup" style="display: none;">
							<div class="quick-view-popup__header">
								<h4 class="quick-view-popup__title h4"><?php echo $cross_sell_product->get_name(); ?></h4>
								<span class="quick-view-popup__close">
									<svg width="46" height="46" viewBox="0 0 46 46" fill="none" xmlns="http://www.w3.org/2000/svg">
										<line x1="34.4122" y1="11.4127" x2="11.7848" y2="34.0401" stroke="#231F20" stroke-width="2"/>
										<line x1="34.998" y1="34.0015" x2="12.3706" y2="11.3741" stroke="#231F20" stroke-width="2"/>
									</svg>
								</span>
							</div>
							<div class="quick-view-popup__content">
								<div class="quickview-gallery">
									<?php
										echo ( guardian_angel_single_product_image_with_thumbnails( $cross_sell_product_id ) );
									?>

								</div>

								<?php
								$sku = $cross_sell_product->get_sku();
								if ( $sku ) {
									?>
									<div class="quick-view-skus">
										<p class="quick-view-popup__sku">SKU: <?php echo $sku; ?></p>
									</div>
								<?php } ?>

								<?php
								/**
								 * Function to display product rating
								 * args: product id
								 * return: html
								 */

									echo ga_display_product_rating( $cross_sell_product->get_id() );
								?>

								<div class="quick-view-popup__description">
									<?php echo $cross_sell_product->get_short_description(); ?>
								</div>

								<div class="quick-view-popup__price">
									<?php echo $cross_sell_product->get_price_html(); ?>
								</div>

								
							</div>
							<div class="quick-view-popup__add-to-cart">
								<?php
								$ga_pro_id = get_post_meta( $cross_sell_product_id, '_ga_pro_id', true );
								?>
								<div class="see-details">
									<a href="<?php echo get_permalink( $cross_sell_product_id ); ?>" class="anchor">See Full Details</a>
									<span class="arrow-icon">
										<svg width="16" height="16" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
											<mask id="path-1-inside-1_1755_9171" fill="white">
											<path d="M11.3145 0.186523L22.6282 11.5002L11.3145 22.8139L0.00074482 11.5002L11.3145 0.186523Z"/>
											</mask>
											<path d="M22.6282 11.5002L24.0424 12.9144L25.4566 11.5002L24.0424 10.086L22.6282 11.5002ZM9.90024 1.60074L21.2139 12.9144L24.0424 10.086L12.7287 -1.22769L9.90024 1.60074ZM21.2139 10.086L9.90024 21.3997L12.7287 24.2282L24.0424 12.9144L21.2139 10.086Z" fill="#231F20" mask="url(#path-1-inside-1_1755_9171)"/>
										</svg>
									</span>
								</div>
								<div class="cross-sell__add-to-cart">
									<?php if ( $cross_sell_product->is_in_stock() ) { ?>
										<?php echo ga_custom_ajax_add_to_cart_form( $cross_sell_product_id ); ?>
									<?php } else { ?>
										<p>Out of stock</p>
									<?php } ?>
								</div>
	
							</div>
						</div>
					</div>
				<?php } ?>
			</div>
		</div>
	</section>
	<?php
}

$key_features_repeater_field = get_field( 'key_features' );

if ( $key_features_repeater_field ) {
	?>
	<section class="ga-key-features-section">
		<div class="container">
			<div class="features-wrapper">
				<?php
				foreach ( $key_features_repeater_field as $key_feature ) {
					?>
					<div class="ga-key-feature">
						<div class="ga-key-feature__icon">
							<?php echo wp_get_attachment_image( $key_feature['icon'], 'full' ); ?>
						</div>
						<div class="ga-key-feature__content">
							<h4 class="ga-key-feature__title"><?php echo $key_feature['name']; ?></h4>
							<p><?php echo $key_feature['description']; ?></p>
						</div>
					</div>
				<?php } ?>
			</div>
		</div>
	</section>
	<?php
}

/**
 * Hook: woocommerce_after_single_product_summary.
 *
 * @hooked woocommerce_output_product_data_tabs - 10
 * @hooked woocommerce_upsell_display - 15
 * @hooked woocommerce_output_related_products - 20
 */
do_action( 'woocommerce_after_single_product_summary' );
?>

<?php // Submit Your Review Block - Boone 12-13 ?>
<div class="wp-block-ga-ga-dynamic-background magnet-mounting" style="background-image:url(https://dev.guardianangeldevices.com/wp-content/uploads/2024/11/GA_Web_Homepage_Elite_Banner_Desktop_1440x600.jpg)" data-mobile-image="https://dev.guardianangeldevices.com/wp-content/uploads/2024/11/GA_Web_Homepage_Elite_Banner_Mobile_692x1000.jpg" data-desktop-image="https://dev.guardianangeldevices.com/wp-content/uploads/2024/11/GA_Web_Homepage_Elite_Banner_Desktop_1440x600.jpg">
	<div class="container">
		<div class="wrapper-block">
			<h4 class="wp-block-heading pb-16 h4 has-ga-white-color">Tell Us How Ya Really Feel</h4>
			<p class="has-ga-white-color">When you share your review it doesn’t just go into a virtual bin. It’s our customers, and their thousands of reviews, who have helped us continue to innovate and improve our lights and mounts since we sold our first hands-free safety light.</p>
			<span class="btn btn-white-border ga-toggle-review-popup-wrapper" style="margin-top: 15px"><a href="#leave-a-review" data-type="internal" data-id="#Leave-A-Review">Submit Your Review</a></span>
		</div>
	</div>
</div>
<?php // End Submit Review Block - Boone ?>

</div>

<?php do_action( 'woocommerce_after_single_product' ); ?>
