<?php
/**
 * Single Product Up-Sells
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/up-sells.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     3.0.0
 */

if (!defined('ABSPATH')) {
	exit;
}

if ($upsells): ?>

	<section class="up-sells upsells">
		<div class="container">
			<?php
			$heading = apply_filters('woocommerce_product_upsells_products_heading', __('TOP-SELLING MOUNTS & Accessories', 'woocommerce'));

			if ($heading):
				?>
				<h4 class="h4"><?php echo esc_html($heading); ?></h4>
			<?php endif; ?>

			<div class="quickview-wrapper">
			<?php
			$upsells = array_slice($upsells, 0, 3);
			foreach ($upsells as $upsell): ?>

				<?php
				// $post_object = get_post($upsell->get_id());

				// setup_postdata($GLOBALS['post'] =& $post_object); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited, Squiz.PHP.DisallowMultipleAssignments.Found
		
				// wc_get_template_part('content', 'product');

				/**
				 * ga custom function to show product item
				 * ga_schema_product_item( $product_id, $function_class = '', $thumbnail_size = 'medium' )
				 */
				echo ga_schema_product_item($upsell->get_id(), '', 'medium');
				?>

			<?php endforeach; ?>
			</div>
		</div>

	</section>

	<?php
endif;
