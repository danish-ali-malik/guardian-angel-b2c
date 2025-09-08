<?php
/**
 * Dropdown Options template
 *
 * Override this template by copying it to 'yourtheme/woocommerce/single-product/js/options-dropdown.php'.
 *
 * On occasion, this template file may need to be updated and you (the theme developer) will need to copy the new files to your theme to maintain compatibility.
 * We try to do this as little as possible, but it does happen.
 * When this occurs the version of the template file will be bumped and the readme will list any important changes.
 *
 * @version 3.12.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if( ms_is_modern_layout() || ms_is_grouped_layout() ){
?><script type="text/template" id="tmpl-wc_cp_options_dropdown">
    <# for ( var index = 0; index <= data.length - 1; index++ ) {
    let productImg = '';
    let componentID = '';
    if( data[ index ].option_img_url ){
        productImg = data[ index ].option_img_url;
    }
    let shortDesc = '';
    if( data[ index ].option_short_description ){
        shortDesc = data[ index ].option_short_description;
    }
    let description = '';
    if( data[ index ].option_description ){
    description = data[ index ].option_description;
    }
    let price = '';
    if( data[ index ].option_price ){
        price = data[ index ].option_price;
    }
    if( data[ index ].component_id ){
    componentID = data[ index ].component_id;
    }
    let component_type = '';
    if( data[ index ].component_type ){
     component_type = data[ index ].component_type;
    }

    let loadGallery = '';
    if( data[ index ].load_gallery ){
    loadGallery = data[ index ].load_gallery;
    }

    let inStock = '';
    if( data[ index ].option_in_stock ){
    inStock = data[ index ].option_in_stock;
    }

    #>
    <# if ( false === data[ index ].is_hidden ) { #>
    <option data-component-id="{{ componentID }}" data-in-stock="{{ inStock }}" data-load-gallery="{{ loadGallery }}" data-component-type="{{ component_type }}" data-optional-bundle="0" data-price="+ ${{ price }}" data-description="{{ description }}" data-img="{{ productImg }}" value="{{ data[ index ].option_id }}" data-short-desc="{{ shortDesc }}"  <# if ( data[ index ].is_disabled ) { #>disabled="disabled"<# } #> <# if ( data[ index ].is_selected ) { #>selected="selected"<# } #>>{{{ data[ index ].option_display_title }}}</option>
    <# } #>
    <# } #>
</script>
<?php }else{

	// Include template from plugin main file
	$template_url = WC_CP()->plugin_path() . '/templates/single-product/js/options-dropdown.php';
	include $template_url;

} ?>