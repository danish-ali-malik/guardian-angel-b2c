<?php
/**
 * Cross-sells
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cross-sells.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 4.4.0
 */

defined( 'ABSPATH' ) || exit;

if ( $cross_sells ) : ?>

	<div class="cross-sells">
		<?php
		$heading = apply_filters( 'woocommerce_product_cross_sells_products_heading', __( 'Many Customers Added the Following:', 'woocommerce' ) );

		if ( $heading ) :
			?>
			<h4 class="pb-16"><?php echo esc_html( $heading ); ?></h4>
		<?php endif; ?>

		<?php woocommerce_product_loop_start(); ?>

			<?php
			//only show three
			$cross_sells = array_slice( $cross_sells, 0, 3 );

			foreach ( $cross_sells as $cross_sell ) :
				?>

				<?php
					$post_object = get_post( $cross_sell->get_id() );

					setup_postdata( $GLOBALS['post'] =& $post_object ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited, Squiz.PHP.DisallowMultipleAssignments.Found
				?>
					<div class="cross-sell">
						<a href="<?php echo get_permalink( $cross_sell->get_id() ); ?>" class="cross-sell__image"> <?php echo $cross_sell->get_image(); ?>
						</a>
						<div class="cross-sell__content">
							<a class="cross-sell__title" href="<?php echo get_permalink( $cross_sell->get_id() ); ?>">
								<?php echo $cross_sell->get_name(); ?>
							</a>
							<div class="cross-sell__price">
								<?php echo $cross_sell->get_price_html(); ?>
							</div>
							<div class="cross-sell__add-to-cart">
								<!-- add to cart form -->
								<?php
									$product_id = $cross_sell->get_id();
									echo '<a class="btn btn-black-border" href="?add-to-cart=' . $product_id . '" data-quantity="1" data-product_id="' . $product_id . '" class="button add_to_cart_button ajax_add_to_cart">Add to cart</a>';
								?>

							</div>
						</div>
					</div>

			<?php endforeach; ?>

		<?php woocommerce_product_loop_end(); ?>

	</div>

	<?php
endif;

wp_reset_postdata();
