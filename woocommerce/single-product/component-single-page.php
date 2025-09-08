<?php
/**
 * Single Page Component template
 *
 * Override this template by copying it to 'yourtheme/woocommerce/single-product/component-single-page.php'.
 *
 * On occasion, this template file may need to be updated and you (the theme developer) will need to copy the new files to your theme to maintain compatibility.
 * We try to do this as little as possible, but it does happen.
 * When this occurs the version of the template file will be bumped and the readme will list any important changes.
 *
 * @version 4.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$selected_layout = $product->get_layout( 'edit' );

$variation_class = '';
if($component['variable_products'] == 'yes'){
    $variation_class = 'variable_component ';
}

if( $selected_layout == 'single-modern-layout' || $selected_layout == 'single-grouped-layout' ){ ?>
    <div id="component_<?php echo $component_id; ?>" class="single-modern-layout <?php echo esc_attr( implode( ' ', $component_classes ) ); ?>" data-nav_title="<?php echo esc_attr( $component->get_title() ); ?>" data-item_id="<?php echo $component_id; ?>" style="display:none;">

<div id="component_<?php echo $component_id; ?>_inner" class="component_inner" <?php echo in_array( 'toggled', $component_classes ) && in_array( 'closed', $component_classes ) ? 'style="display:none;"' : ''; ?>>

    <div class="component_selections"><?php
		/**
		 * Action 'woocommerce_composite_component_selections_single'.
		 *
		 * @param  string                $component_id
		 * @param  WC_Product_Composite  $product
		 *
		 * @hooked wc_cp_component_options_sorting           - 10
		 * @hooked wc_cp_component_options_filtering         - 20
		 * @hooked wc_cp_component_options_title             - 30
		 * @hooked wc_cp_component_options_pagination_top    - 39
		 * @hooked wc_cp_component_options                   - 40
		 * @hooked wc_cp_component_options_pagination_bottom - 41
		 * @hooked wc_cp_component_selection                 - 50
		 */
		do_action( 'woocommerce_composite_component_selections_single', $component_id, $product );

		?></div>
</div>
</div>

<?php }else{

    // Include template from plugin main file
    $template_url = WC_CP()->plugin_path() . '/templates/single-product/component-single-page.php';
    include $template_url;

} ?>
