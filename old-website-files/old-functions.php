<?php
// This Function Replaces the T&E Klaviyo integration we had in 2024 Site
// Added 1/23/2025 / ET

// allow user to register with email address by stripping validation errors on
// the email address, so we need to verify that it meets the following conditions:
// 1. Proper email address
// 2. Email address matches confirmation value
// 3. Email address is not already registered
add_filter( 'gform_user_registration_validation', 'custom_filter_registration', 10, 3 );
function custom_filter_registration( $form, $config, $pagenum )
{

	foreach( $form['fields'] as $k => $field )
	{
		if( strtolower($field['type']) == 'email' )
		{
			// get email address + confirmation value
			$id = $field['id'];
			$email_1 = strtolower($_POST['input_' . $id]);
			// verify: proper email, and email matches confirmation
			if( is_valid_email($email_1))
			{
				// verify: email is not already used
				if( !function_exists('username_exists') )
					require_once(ABSPATH . WPINC . "/registration.php");
				if( username_exists($email_1) )
				{
					$field['failed_validation'] = true;
					$field['validation_message'] = 'The email ' . $email_1 . ' is already registered.';
				} else {
					//OK: remove validation errors
					$field['failed_validation'] = false;
					$field['validation_message'] = '';
					$form['fields'][ $k ] = $field;
				}
			}
		}
	}
	return $form;
}

function is_valid_email($email) {
	return preg_match("/^[_a-z0-9-]+(\.[_a-z0-9+-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,})$/i", $email);
}

// All new functions from merged and modified production code.


// Sprinklr Form/Customer Data for sending customer info with Tickets

// * to Change FORM and Field. gform_save_field_value_[FORM_ID]_[Field_ID]
// ** https://docs.gravityforms.com/gform_save_field_value/

/**
 * Get shortcodes from string
 *
 * @todo Need to add ALL active forms using additional add_filters (form_id) like below
 * @todo Example: add_filter( 'gform_save_field_value_[formid]]', 'gf_prepare_ticket_extra_fields', 10, 4 );
 * @todo ** Need to add HIDDEN FORM FIELDS to all forms first
 *
 * @return array
 */
add_filter( 'gform_save_field_value_17', 'gf_prepare_ticket_extra_fields', 10, 4 );
function gf_prepare_ticket_extra_fields( $value, $entry, $field, $form ) {
    $latest_order_id = "";
    $current_user = wp_get_current_user();

    //echo "reason code: " . rgar( $entry, '1' );

    //echo "ticket reason: ". $ticket_reason;
    //print_r($value);
    //print_r($current_user);
    $customer_id = $current_user->ID;
    // Get current user role
    $user_role_array = ga_get_current_user_role();
    $customer_user_role = $user_role_array[0];
    $customer_created = date("F d, Y", strtotime($current_user->user_registered));  // date
    $customer_last_modified = date("F d, Y", $current_user->last_update);     // date
    $customer_total_spent = wc_get_customer_total_spent($current_user->ID);  // decimal
    $customer_order_count = wc_get_customer_order_count($current_user->ID);  // number


    if ($customer_order_count > 0){
      // Get the WC_Customer instance Object for the current user
      $customer = new WC_Customer($current_user->ID);

      // Get the last WC_Order Object instance from current customer
      $last_order = $customer->get_last_order();
      //print_r($last_order);
      $latest_order_id = $last_order->get_id(); // Get the order id
      $latest_order_data = $last_order->get_data(); // Get the order unprotected data in an array
      $latest_order_status = $last_order->get_status(); // Get the order status
      $latest_order_date = date("F d, Y", strtotime($last_order->get_date_created())); // Get the date created

    }


		// "_c_64c141831a530302acfaa664" : "{customer_role:21}",
		// "_c_64c134b91a530302acf92593" : "{customer_joined:15}",
		// "_c_64947e25d515bf15652c21c1" : "{Device Serial Number:11}",
		// "_c_64947498d515bf15652b40c2" : "{Phone Number:5}",
		// "_c_64c194501a530302ac03f70d" : "{customer_order_count:18}",
		// "_c_64c194421a530302ac03f603" : "{customer_total_spent:17}",
		// "_c_64c1a0981a530302ac04a1e6" : "{latest_order_status:20}",
		// "_c_64c1347a1a530302acf91d17" : "{latest_order_id:19}",
		// "_c_64c27e071a530302ac194330" : "{last_order_date:23}",
		// "_c_644817d0fac8ce57d2de7fb5" : "{ticket_reason_external:22}"},
    //see if the current field id is in the array of fields to encode; encode if so, otherwise return unaltered value
    if ($field->id == 1 ) {
            return $value;
    }
    elseif ($field->id == 15 ) {
            return $customer_created;
    } elseif($field->id == 16 ) {
        return $customer_last_modified;
     } elseif($field->id ==17 ) {
        return $customer_total_spent;
    } elseif($field->id == 18 ) {
        return $customer_order_count;
    } elseif($field->id == 19 ) {
        if($latest_order_id > 0){
          //return '<a href="' . get_site_url() . '/wp-admin/post.php?post=' . $latest_order_id . '&action=edit">' . strtoupper($latest_order_id) . '</a>';
          return $latest_order_id;
        }
    } elseif($field->id == 20) {
        return $latest_order_status;//;
    } elseif($field->id == 21) {
        return $customer_user_role;
    } elseif($field->id == 22) {
      $reason_value = rgar( $entry, '1' );
      //echo "Inside field 22-->" . $reason_value;
      return ticket_reason_for_sprinklr($reason_value);
    } elseif($field->id == 23) {
        return $latest_order_date;
    }elseif($field->id == 24) {
        return $customer_id;
    }else{
        return $value;
    }

    // GFCommon::log_debug( __METHOD__ . '(): Modified value => ' . $value );
}

//  Reason Codes Custom Case Fields (REason Code)
//https://api2.sprinklr.com/prod12/api/v2/support-ticket/case-custom-fields
function ticket_reason_for_sprinklr($value){
  $reason_types = array("General" => "68961784-84b4-492b-9de1-8519b2ef7436", "New Dealer Inquiry" => "6b470441-e574-4535-9ebd-37419b62efda","Purchase/Quote" => "e96b4952-d4c4-4ef0-9cdc-4f78cb21d624","Public Relations/Communications" => "1b38e6ae-eefd-4cb5-a461-3c88dda7645c","Shipping Issue" => "a9236e6c-651a-4a7d-a6b6-c7ce8ed72430","Device Issue" => "b301198c-585c-44ba-b766-76385667c823","Accessory Issue" => "513060c9-0659-4d34-b27f-73dd8a1ea538");
  return $reason_types[$value];


}



function ga_get_current_user_role() {
  global $wp_roles;
  if( is_user_logged_in() ) {
     $user = wp_get_current_user();
     $roles = ( array ) $user->roles;
     //print_r($roles);
     $role = $roles[0];
     return $roles;
  } else {
     return array();
  }
}



/**
 * Start Klarna code
 */

// Klarna + Woo - Inject /checkout payment method - GA - 7/28/23
//add_filter( 'woocommerce_gateway_title', 'rudr_change_payment_gateway_title', 25, 2 );

function rudr_change_payment_gateway_title( $title, $gateway_id ) {

	if(is_checkout()){
		$total        = WC()->cart->total;
		$klarna_total = ( $total / 4 );
		if ( 'stripe_klarna' === $gateway_id && is_checkout() ) {
			// you can use HTML tags here
			$title = '<style>.payment_method_stripe_klarna{display:none}</style><span id="checkout_gateway_klarna_title">Klarna <strong>&#8212; 4 interest-free payments of <span class="checkout_klarna_price">' . get_woocommerce_currency_symbol() . round( $klarna_total, 2 ) . '</strong></span> </span>';
		}

		return $title;
	}
}
//add_filter( 'woocommerce_gateway_description', 'rudr_change_payment_gateway_description', 25, 2 );  // Only using payment title for now

function rudr_change_payment_gateway_description( $description, $gateway_id ) {

	$total        = WC()->cart->total;
	$klarna_total = ( $total / 4 );
	if ( 'stripe_klarna' === $gateway_id ) {
		// you can use HTML tags here
		$description = '<div id="checkout_gateway_klarna_description">4 interest-free payments of <span class="checkout_klarna_price">Buy Now. Pay Later</span> </div>';

	}

	return $description;
}
// Klarna + Woocommerce - Inject after price - SP 7-27-23
add_filter( 'woocommerce_get_price_html', 'custom_price_message' );
function custom_price_message( $price ) {
	?>

	<?php
	//;
	$remove    = array( '&#36;', '.', '<', '>', '/', 's', 'p', 'a', 'n', 'c', 'l', 's', '=', 'b', 'd', 'i', 'w', 'm', 'o', 'e', 'r', 'u', 'P', 'T', 't', 'S', 'y', '-', '"', '&ndash;', '&ldquo;', '&rdquo;', '&bdquo;' );
	$klarnaval = str_replace( $remove, '', $price );

	if ( is_product() ) {
		echo $price;
		?>


	<!-- Placement v2 -->
		<br /><klarna-placement data-key="credit-promotion-auto-size" data-locale="en-US" data-purchase-amount="<?php echo $klarnaval; ?>"></klarna-placement>
	<!-- end Placement -->

		<?php
	} else {
		return $price;

	}
	?>
	<?php
}
?>

<?php
// Klarna + Woocommerce - Inject after button on composite products - SP 10-22-23
function custom_product_klarna() {
	echo '<div class="composite-klarna"><div class="ms-floating-klarna"><p></p></div></div>';
}
	add_action( 'woocommerce_after_add_to_cart_button', 'custom_product_klarna', 18 );

/**
 * End Klarna code
 */


/**
*		Start
*
*  Activate the Gutenberg Editor for WooCommerce Products
*/

if (isset($_GET['noguten']))
{
	// DEFAULT
	// DO NOT LOAD Gutenberg
   }else{

					 // Disable new WooCommerce product template (from Version 7.7.0)
					 function bp_reset_product_template($post_type_args) {
							 if (array_key_exists('template', $post_type_args)) {
									 unset($post_type_args['template']);
							 }
							 return $post_type_args;
					 }
					 add_filter('woocommerce_register_post_type_product', 'bp_reset_product_template');

					 // Enable Gutenberg editor for WooCommerce
					 function bp_activate_gutenberg_product($can_edit, $post_type) {
							 if ($post_type == 'product') {
									 $can_edit = true;
							 }
							 return $can_edit;
					 }
					 add_filter('use_block_editor_for_post_type', 'bp_activate_gutenberg_product', 10, 2);

					 // Enable taxonomy fields for woocommerce with gutenberg on
					 function bp_enable_taxonomy_rest($args) {
							 $args['show_in_rest'] = true;
							 return $args;
					 }
					 add_filter('woocommerce_taxonomy_args_product_cat', 'bp_enable_taxonomy_rest');
					 add_filter('woocommerce_taxonomy_args_product_tag', 'bp_enable_taxonomy_rest');;


					 /**
					 *	END
					 *
					 *  Activate the Gutenberg Editor for WooCommerce Products
					 */
	 }



/**
 * Danish/Sajid Code start
 */


/**
 * Add new custom layout for Composite Product type
 *
 * @param $custom_layouts
 *
 * @return mixed
 */
function ms_composite_product_layout( $custom_layouts ){

	$custom_layouts['single-modern-layout'] = [
            'title' => esc_html__( 'Custom Layout', 'mindspike' ),
            'description' => esc_html__( 'A new layout to display the composite product in a modernized way', 'mindspike' ),
            'image_src'   => WC_CP()->plugin_url() . '/assets/images/single.svg'
    ];
	// grouped_layout_change
	$custom_layouts['single-grouped-layout'] = [
		'title' => esc_html__( 'Grouped', 'mindspike' ),
		'description' => esc_html__( 'Grouped – Group products together to create a new contextually relevant product page', 'mindspike' ),
		'image_src'   => WC_CP()->plugin_url() . '/assets/images/single.svg'
	];

	return $custom_layouts;
}

add_filter('woocommerce_composite_product_layout_variations', 'ms_composite_product_layout' );


/**
 * Check if it's composite product and has custom "Modern" layout selected
 *
 * @return bool
 */
function ms_is_modern_layout(){

    $is_layout = false;

    $id = get_the_ID();

    if( $id ) {

	    $product = wc_get_product( $id );

	    if ( is_product() && $product && ! empty( $product ) ) {

		    if ( 'composite' === $product->get_type() ) {
			    $selected_layout = $product->get_layout( 'edit' );
			    if ( 'single-modern-layout' == $selected_layout ) {
				    $is_layout = true;
			    }
		    } else {
			    $is_layout = false;
		    }
	    } else {
		    $is_layout = false;
	    }
    }

	return $is_layout;

}

/**
 * Check if it's composite product and has custom "Grouped" layout selected
 *
 * @return bool
 */
function ms_is_grouped_layout(){
	// grouped_layout_change
	$is_layout = false;

	$id = get_the_ID();

	if( $id ) {

		$product = wc_get_product( $id );

		if ( is_product() && $product && ! empty( $product ) ) {

			if ( 'composite' === $product->get_type() ) {
				$selected_layout = $product->get_layout( 'edit' );
				if ( 'single-grouped-layout' == $selected_layout ) {
					$is_layout = true;
				}
			} else {
				$is_layout = false;
			}
		} else {
			$is_layout = false;
		}
	}

	return $is_layout;

}

/**
 * Load Custom Script
 */
function ms_add_modern_layout_class( $classes ) {

    if( ms_is_modern_layout() ){
	    $classes = array_merge( $classes, array( 'composite-modern-layout' ) );
    }
	// grouped_layout_change
	if( ms_is_grouped_layout() ){
		$classes = array_merge( $classes, array( 'composite-grouped-layout' ) );
	}

    return $classes;

}
add_filter( 'body_class', 'ms_add_modern_layout_class' );

/**
 * Load Custom Script
 */
function ms_load_custom_script() {
	wp_enqueue_style( 'select2' );
	wp_enqueue_style( "fancybox", get_template_directory_uri() . '/old-website-files/css/fancybox.css' );
	wp_enqueue_script( "fancybox-js", get_template_directory_uri() . '/old-website-files/js/fancybox.umd.js' );
	wp_enqueue_script( "clipboard", get_template_directory_uri() . '/old-website-files/js/clipboard.min.js' );
  wp_enqueue_script( "custom", get_template_directory_uri() . '/old-website-files/js/ms-custom.js?v=1.15et', array('jquery', 'select2', 'clipboard') );

	wp_localize_script( 'custom', 'custom_ob',
		array(
			'ajaxurl' => admin_url( 'admin-ajax.php' )
		)
	);
}

add_action( 'wp_enqueue_scripts', 'ms_load_custom_script' );

/*
 * Hide some sections from composite product custom layout single page like:
 * Price
 * Short Description
 *
 */
function ms_hide_sections_cp() {

    // Remove price and description if product type is composite and layout is custom modern layout
    // grouped_layout_change
	if ( ms_is_modern_layout() || ms_is_grouped_layout() ) {
		remove_action('woocommerce_single_product_summary','woocommerce_template_single_price', 10 );
		remove_action('woocommerce_single_product_summary','woocommerce_template_single_excerpt', 20 );
	}

}

add_action('woocommerce_single_product_summary', 'ms_hide_sections_cp', 2  );

/**
 * Customize components sections
 */
function ms_remove_title_component(){

	if ( ms_is_modern_layout() || ms_is_grouped_layout() ) {
        remove_action( 'woocommerce_composite_component_selections_single', 'wc_cp_component_options_title', 30 );
    }
}

add_action('woocommerce_composite_component_selections_single', 'ms_remove_title_component' );

/**
 * Load Modern layout option title
 *
 * @param $component_id
 * @param $product
 */
function ms_component_options_title( $component_id, $product ) {

    if ( ms_is_modern_layout() || ms_is_grouped_layout() ) {
        	wc_get_template( 'single-product/modern-layout/component-options-title.php', array(
		        'product'                => $product,
		        'component_id'           => $component_id,
		        'component'           => $product->get_component_data($component_id),
            ), '', get_template_directory() . '/woocommerce/' );
    }

}

add_action( 'woocommerce_composite_component_selections_single', 'ms_component_options_title', 30, 2 );

/**
 * Change default option name
 *
 * @param $params
 *
 * @return mixed
 */
function ms_select_default_option( $params ) {
    $params['i18n_no_option'] =_x( 'Choose an option', 'dropdown empty-value option: optional selection (%s replaced by component title)','woocommerce-composite-products' );
    return $params;
}

add_filter('woocommerce_composite_front_end_params', 'ms_select_default_option');

/**
 * Add short description to the components for options
 *
 * @param $component_option_data
 * @param $component_option
 *
 * @return mixed
 */
function ms_add_options_data( $component_option_data, $component_option ) {

	if ( ms_is_modern_layout() || ms_is_grouped_layout() ) {

		$product =  wc_get_product(get_the_ID());
		$composite_data       = get_post_meta( get_the_ID(), '_bto_data', true );
		$component_id = $component_option->get_component_id();

		if(isset($composite_data[$component_id]['override_description']) && !empty($composite_data[$component_id]['override_description'])){
			$short_desc = $composite_data[$component_id]['override_description'];
		}


        $product_title = $component_option->get_product()->get_title();

		if(isset($composite_data[$component_id]['override_product_title']) && !empty($composite_data[$component_id]['override_product_title'])){
			$saved_product_title = $composite_data[$component_id]['override_product_title'];
            if( $saved_product_title && ! empty( $saved_product_title ) ) {
	            $saved_product_title = get_attributes_by_shortcodes( $saved_product_title, $component_option->get_product(), $saved_product_title );
                if( $saved_product_title && ! empty( $saved_product_title ) ) {
                    $product_title = $saved_product_title;
                }
            }
		}


		if(empty($short_desc)){
			$short_desc = wp_trim_words( $component_option->get_product()->get_short_description(), 25 );
		}else{
			if(isset($composite_data[$component_id]['description']) && !empty($composite_data[$component_id]['description'])){
				$short_description = $composite_data[$component_id]['description'];
			}
			$short_desc = get_attributes_by_shortcodes($short_desc, $component_option->get_product(), $short_description);
		}

		if( isset( $composite_data[$component_id]['load_gallery'] ) && ! empty( $composite_data[$component_id]['load_gallery'] ) ){
			$load_gallery = $composite_data[$component_id]['load_gallery'];
		}

    $in_stock = $component_option->get_product()->is_in_stock();

    if( $in_stock ) {
      $component_option_data['option_in_stock'] = 'yes';
    } else {
      $component_option_data['option_in_stock'] = 'no';
    }

		$component_option_data['option_short_description'] = $short_desc;
		$component_option_data['option_description'] = $component_option->get_product()->get_description();
		$component_option_data['component_id'] = $component_id;
		$component_option_data['option_price'] = $component_option->get_product()->get_price();
		$component_option_data['option_img_url'] = wp_get_attachment_url($component_option->get_product()->get_image_id());
        $component_option_data['option_title'] = $product_title;
		$component_option_data['load_gallery'] = $load_gallery;

		if( $composite_data[$component_id]['custom_type'] ){
			$component_option_data['component_type'] = $composite_data[$component_id]['custom_type'];
		}
	}

	return $component_option_data;
}


add_filter('woocommerce_composite_component_option_data', 'ms_add_options_data', 100, 2);

/**
 * Customize variation selectbox for modern layout
 *
 * @param $html
 * @param $args
 */
function ms_customize_variation_select( $html, $args ) {
        if( !ms_is_modern_layout() || ms_is_grouped_layout() ){
            echo $html; return;
        }

        $options = $args['options'];
        $product = $args['product'];
        $attribute = $args['attribute'];
        $name = $args['name'] ? $args['name'] : 'attribute_' . sanitize_title( $attribute );
        $id = $args['id'] ? $args['id'] : sanitize_title( $attribute );
        $class = $args['class'];
        $show_option_none = $args['show_option_none'] ? true : false;
        $show_option_none_text = $args['show_option_none'] ? $args['show_option_none'] : __( 'Choose an option', 'woocommerce' ); // We'll do our best to hide the placeholder, but we'll need to show something when resetting options.

        if ( empty( $options ) && ! empty( $product ) && ! empty( $attribute ) ) {
            $attributes = $product->get_variation_attributes();
            $options = $attributes[ $attribute ];
        }

        $variations = $product->get_available_variations();

        $html = '<select id="' . esc_attr( $id ) . '" class="' . esc_attr( $class ) . ' ms-custom-variation" name="' . esc_attr( $name ) . '" data-attribute_name="attribute_' . esc_attr( sanitize_title( $attribute ) ) . '" data-show_option_none="' . ( $show_option_none ? 'yes' : 'no' ) . '">';
        $html .= '<option value="">' . esc_html( $show_option_none_text ) . '</option>';

        if ( ! empty( $options ) ) {
            if ( $product && taxonomy_exists( $attribute ) ) {
                // Get terms if this is a taxonomy - ordered. We need the names too.
                $terms = wc_get_product_terms( $product->get_id(), $attribute, array( 'fields' => 'all' ) );

                foreach ( $terms as $key =>  $term ) {
                    if ( in_array( $term->slug, $options ) ) {

					if( $variations[$key]['image']['url'] ){
                        $img_src = $variations[$key]['image']['url'];
                    }else{
                        $img_src = '';
                    }
                    if( $variations[$key]['variation_description'] ){
                        $short_description = wp_trim_words( $variations[$key]['variation_description'], 25 );
                    }else{
	                    $short_description = '';
                    }

	                if( $variations[$key]['variation_description'] ){
		                $description =  $variations[$key]['variation_description'];
	                }else{
		                $description = '';
	                }

	                if( $variations[$key]['variation_id'] ){
		                $price =  get_post_meta($variations[$key]['variation_id'], '_regular_price', true);
	                }else{
		                $price = '';
	                }

                        $html .= '<option data-component-type="Tether" data-img="'.esc_attr($img_src).'" data-price="+ $'.esc_attr($price).'" data-description="'.esc_html(esc_attr($description)).'" data-short-desc="'.esc_html(esc_attr($short_description)).'" value="' . esc_attr( $term->slug ) . '" ' . selected( sanitize_title( $args['selected'] ), $term->slug, false ) . '>' . esc_html( apply_filters( 'woocommerce_variation_option_name', $term->name ) ) . '</option>';
                    }
                }
            } else {
                foreach ( $options as $key => $option ) {

                    if( $variations[$key]['image']['url'] ){
                        $img_src = $variations[$key]['image']['url'];
                    }else{
                        $img_src = '';
                    }
                    if( $variations[$key]['variation_description'] ){
                        $short_description = wp_trim_words( $variations[$key]['variation_description'], 25 );
                    }else{
	                    $short_description = '';
                    }

	                if( $variations[$key]['variation_description'] ){
		                $description =  $variations[$key]['variation_description'];
	                }else{
		                $description = '';
	                }

	                if( $variations[$key]['variation_id'] ){
		                $price =  get_post_meta($variations[$key]['variation_id'], '_regular_price', true);
	                }else{
		                $price = '';
	                }


                    // This handles < 2.4.0 bw compatibility where text attributes were not sanitized.
                    $selected = sanitize_title( $args['selected'] ) === $args['selected'] ? selected( $args['selected'], sanitize_title( $option ), false ) : selected( $args['selected'], $option, false );
                    $html .= '<option data-component-type="Tether" data-img="'.esc_attr($img_src).'" data-price="+ $'.esc_attr($price).'" data-description="'.esc_html(esc_attr($description)).'" data-short-desc="'.esc_html(esc_attr($short_description)).'" value="' . esc_attr( $option ) . '" ' . $selected . '>' . esc_html( apply_filters( 'woocommerce_variation_option_name', $option ) ) . '</option>';
                }
            }
        }

        $html .= '</select>';

        echo $html;
}

add_filter('woocommerce_dropdown_variation_attribute_options_html', 'ms_customize_variation_select', 100, 2);

/**
 * Remove meta content if it's modern layout
 */
if( ! ms_is_modern_layout() || ms_is_grouped_layout() ) {
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
}
//if( ms_is_modern_layout() ) {
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
//}

/**
 * Add new custom meta fields for each component in backend
 *
 * @param $id
 * @param $data
 */
function ms_component_custom_meta_fields( $id, $data ){

	$custom_title = isset( $data[ 'custom_title' ] ) ? $data[ 'custom_title' ] : '';
	$custom_popup_content = isset( $data[ 'custom_popup_content' ] ) ? $data[ 'custom_popup_content' ] : '';
	$override_description = isset( $data[ 'override_description' ] ) ? $data[ 'override_description' ] : '';
	$override_product_title = isset( $data[ 'override_product_title' ] ) ? $data[ 'override_product_title' ] : '';
	$custom_type = isset( $data[ 'custom_type' ] ) ? $data[ 'custom_type' ] : '';
	$variable_products = isset( $data[ 'variable_products' ] ) ? $data[ 'variable_products' ] : '';
	$load_gallery = isset( $data[ 'load_gallery' ] ) ? $data[ 'load_gallery' ] : '';

	?>
    <div class="component_custom_title group_custom_type">
        <div class="form-field">
            <label>
				<?php echo __( 'Component Type', 'woocommerce-composite-products' ); ?>
            </label>
            <input type="text" value="<?php esc_attr_e( $custom_type ); ?>" class="group_description component_text_input" name="bto_data[<?php echo $id; ?>][custom_type]" id="group_custom_type_<?php echo $id; ?>"></input>
			<?php echo wc_help_tip( __( 'Type of component eg: Device. It will be displayed in the Whats included tab section', 'woocommerce-composite-products' ) ); ?>
        </div>
    </div>

    <div class="component_custom_title group_custom_title">
        <div class="form-field">
            <label>
				<?php echo __( 'Component Custom Title', 'woocommerce-composite-products' ); ?>
            </label>
            <input type="text" value="<?php esc_attr_e( $custom_title ); ?>" class="group_description component_text_input" name="bto_data[<?php echo $id; ?>][custom_title]" id="group_custom_title_<?php echo $id; ?>"></input>
			<?php echo wc_help_tip( __( 'Custom Title eg: What are the differences?', 'woocommerce-composite-products' ) ); ?>
        </div>
    </div>

    <div class="component_custom_popup_content group_custom_popup_content">
        <div class="form-field">
            <label>
				<?php echo __( 'Component Popup Content', 'woocommerce-composite-products' ); ?>
            </label>
            <textarea class="custom_popup_content" name="bto_data[<?php echo $id; ?>][custom_popup_content]" id="group_custom_popup_content_<?php echo $id; ?>" placeholder="" rows="2" cols="20"><?php echo esc_textarea( $custom_popup_content ); ?></textarea>
			<?php echo wc_help_tip( __( 'Content for custom Popup', 'woocommerce-composite-products' ) ); ?>
        </div>
    </div>

    <div class="component_override_description group_override_product_title">
        <div class="form-field">
            <label>
				<?php echo __( 'Override Component Product Title', 'woocommerce-composite-products' ); ?>
            </label>
            <input type="text" value="<?php esc_attr_e( $override_product_title ); ?>" class="group_product_title component_text_input" name="bto_data[<?php echo $id; ?>][override_product_title]" id="override_product_title_<?php echo $id; ?>"></input>
			<?php echo wc_help_tip( __( 'Override Component Product Title', 'woocommerce-composite-products' ) ); ?>
        </div>
    </div>

    <div class="component_override_description group_override_description">
        <div class="form-field">
            <label>
				<?php echo __( 'Override Component Short Description', 'woocommerce-composite-products' ); ?>
            </label>
            <textarea class="override_description" name="bto_data[<?php echo $id; ?>][override_description]" id="group_override_description_<?php echo $id; ?>" placeholder="" rows="2" cols="20"><?php echo esc_textarea( $override_description ); ?></textarea>
			<?php echo wc_help_tip( __( 'Override Component Short Description', 'woocommerce-composite-products' ) ); ?>
        </div>
    </div>

    <div class="component_custom_title group_custom_title">
        <div class="form-field">
            <label>
				<?php echo __( 'Load Gallery', 'woocommerce-composite-products' ); ?>
            </label>
            <input style="width: 1rem;" type="checkbox" <?php echo ( $load_gallery === 'yes' ? ' value="1"' : '' ); ?> class="group_description component_text_input" <?php echo ( $load_gallery === 'yes' ? ' checked="checked"' : '' ); ?> name="bto_data[<?php echo $id; ?>][load_gallery]" id="group_custom_title_<?php echo $id; ?>"></input>
			<?php echo wc_help_tip( __( 'Replace product gallery images with user dropdown selection', 'woocommerce-composite-products' ) ); ?>
        </div>
    </div>

    <div class="component_custom_title group_custom_title">
        <div class="form-field">
            <label>
				<?php echo __( 'Variable Products', 'woocommerce-composite-products' ); ?>
            </label>
            <input style="width: 1rem;" type="checkbox" <?php echo ( $variable_products === 'yes' ? ' value="1"' : '' ); ?> class="group_description component_text_input" <?php echo ( $variable_products === 'yes' ? ' checked="checked"' : '' ); ?> name="bto_data[<?php echo $id; ?>][variable_products]" id="group_custom_title_<?php echo $id; ?>"></input>
			<?php echo wc_help_tip( __( 'If variable products are selected mark this to hide the variable product dropdown', 'woocommerce-composite-products' ) ); ?>
        </div>
    </div>
	<?php
}
add_action('woocommerce_composite_component_admin_config_html', 'ms_component_custom_meta_fields', 20, 2);

/**
 * Save custom fields values to DB
 *
 * @param $component_data
 * @param $post_data
 *
 * @return mixed
 */
function ms_component_custom_meta_save_fields( $component_data, $post_data ){

	if ( ! empty( $post_data[ 'custom_type' ] ) ) {
		$component_data[ 'custom_type' ] = sanitize_text_field( $post_data[ 'custom_type' ] );
	} else {
		$component_data[ 'custom_type' ] = '';
	}

	if ( ! empty( $post_data[ 'custom_title' ] ) ) {
		$component_data[ 'custom_title' ] = sanitize_text_field( $post_data[ 'custom_title' ] );
	} else {
		$component_data[ 'custom_title' ] = '';
	}

	if ( ! empty( $post_data[ 'override_product_title' ] ) ) {
		$component_data[ 'override_product_title' ] = sanitize_text_field( $post_data[ 'override_product_title' ] );
	} else {
		$component_data[ 'override_product_title' ] = '';
	}

	if ( ! empty( $post_data[ 'custom_popup_content' ] ) ) {
		$component_data[ 'custom_popup_content' ] = $post_data[ 'custom_popup_content' ];
	} else {
		$component_data[ 'custom_popup_content' ] = '';
	}

	if ( ! empty( $post_data[ 'override_description' ] ) ) {
		$component_data[ 'override_description' ] = $post_data[ 'override_description' ];
	} else {
		$component_data[ 'override_description' ] = '';
	}

	if ( isset( $post_data[ 'variable_products' ] ) ) {
		$component_data[ 'variable_products' ] = "yes";
	} else {
		$component_data[ 'variable_products' ] = 'no';
	}

	if ( isset( $post_data[ 'load_gallery' ] ) ) {
		$component_data[ 'load_gallery' ] = "yes";
	} else {
		$component_data[ 'load_gallery' ] = 'no';
	}

	return $component_data;

}
add_filter('woocommerce_composite_process_component_data', 'ms_component_custom_meta_save_fields', 10, 2);


/**
 * Add comparison button with popup
 */
function ms_comparison_btn(){

    if( ms_is_modern_layout() ) { ?>
        <a data-fancybox href="#ms-comparison-popup" class="button ms-comparison-btn">
            <span class="ms-comparison-icon"><svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 422.686 422.686" xml:space="preserve">
<g>
	<g>
		<path d="M211.343,422.686C94.812,422.686,0,327.882,0,211.343C0,94.812,94.812,0,211.343,0
			s211.343,94.812,211.343,211.343C422.694,327.882,327.882,422.686,211.343,422.686z M211.343,16.257
			c-107.565,0-195.086,87.52-195.086,195.086s87.52,195.086,195.086,195.086c107.574,0,195.086-87.52,195.086-195.086
			S318.917,16.257,211.343,16.257z"/>
	</g>
	<g>
		<g>
			<path  d="M192.85,252.88l-0.569-7.397c-1.707-15.371,3.414-32.149,17.647-49.227
				c12.811-15.078,19.923-26.182,19.923-38.985c0-14.51-9.112-24.182-27.044-24.467c-10.242,0-21.622,3.414-28.735,8.819
				l-6.828-17.924c9.388-6.828,25.605-11.38,40.692-11.38c32.726,0,47.52,20.2,47.52,41.83c0,19.346-10.811,33.295-24.483,49.511
				c-12.51,14.794-17.07,27.312-16.216,41.83l0.284,7.397H192.85V252.88z M186.583,292.718c0-10.526,7.121-17.923,17.078-17.923
				c9.966,0,16.785,7.397,16.785,17.924c0,9.957-6.544,17.639-17.07,17.639C193.419,310.349,186.583,302.667,186.583,292.718z"/>
		</g>
	</g>
</g>
</svg></span>
            <span class="ms-comparison-btn-text">
                <?php esc_html_e( get_field('comparison_title', get_the_ID() ) );  ?>
            </span>
        </a>
        <div class="ms-custom-fancybox-popup" id="ms-comparison-popup">
		    <?php the_field('comparison_video_url', get_the_ID() ); ?>
        </div>
    <?php }
}

add_action( 'woocommerce_composite_add_to_cart_button', 'ms_comparison_btn' );

/**
 * Add optional Products
 */
function ms_optional_product(){

	if( ms_is_modern_layout() || ms_is_grouped_layout() ) {

		$product =  wc_get_product(get_the_ID());

		$upsell_ids = $product->get_upsell_ids();

		$feat_img_src = wp_get_attachment_url($product->get_image_id());
		?>

		<input type="hidden" id="cml-default-img" value="<?php echo esc_url($feat_img_src); ?>">

		<?php if( $upsell_ids ){ ?>
             <div class="single-modern-layout ms-bundle-holder">
                 <p class="component_section_title">
                     <label class="select_label">
                         <span class="dashicons dashicons-plus-alt2"></span>
	                     <?php esc_html_e( get_field('optional_bundle_title', get_the_ID() ) );  ?>
                     </label>
                     <span class="component-popup-title">
	                    <?php esc_html_e( get_field('optional_bundle_info_title', get_the_ID() ) );  ?>
                         <span class="component-popup-holder">
                             <a data-fancybox="" class="component-popup-icon" href="#ms-bundle-info-popup"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M12 0c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm-2.033 16.01c.564-1.789 1.632-3.932 1.821-4.474.273-.787-.211-1.136-1.74.209l-.34-.64c1.744-1.897 5.335-2.326 4.113.613-.763 1.835-1.309 3.074-1.621 4.03-.455 1.393.694.828 1.819-.211.153.25.203.331.356.619-2.498 2.378-5.271 2.588-4.408-.146zm4.742-8.169c-.532.453-1.32.443-1.761-.022-.441-.465-.367-1.208.164-1.661.532-.453 1.32-.442 1.761.022.439.466.367 1.209-.164 1.661z"></path></svg></a>
                         </span>
                    </span>
                 </p>
                 <div class="ms-custom-fancybox-popup" id="ms-bundle-info-popup">
		             <?php the_field('optional_bundle_info', get_the_ID() ); ?>
                 </div>
                 <div class="component_options">
                    <select id="ms_optional_bundle" class="component_options_select" name="ms_optional_bundle[]" multiple="multiple">
                  <?php  foreach ( $upsell_ids as $upsell_id){
	                  $description = ''; $price = ''; $short_description = '';
                      $product = wc_get_product($upsell_id);
	                  $img_src = wp_get_attachment_url($product->get_image_id());
	                  if( $product->get_short_description() ){
		                  $short_description = wp_trim_words( $product->get_short_description(), 25 );
	                  }
	                  if( $product->get_description() ){
		                  $description = $product->get_description();
	                  }
	                  $price =  $product->get_price();
	                  ?>
                      <option data-img="<?php echo esc_url($img_src); ?>" data-optional-bundle="1" data-price="+ $<?php echo esc_attr($price); ?>" data-description="<?php echo esc_attr( esc_html($description)); ?>" data-short-desc="<?php echo esc_attr( esc_html($short_description)); ?>" value="<?php echo esc_attr( $product->get_id() ); ?>"><?php esc_html_e( $product->get_name() ); ?></option>
                    <?php } ?>
                    </select>
                 </div>
             </div>
		<?php } ?>

	<?php }
}

add_action( 'woocommerce_after_add_to_cart_button', 'ms_optional_product' );

/**
 * Add optional products to the cart
 *
 * @param $passed
 *
 * @return mixed
 */
function ms_optional_add_product($passed){

    if( isset($_POST) && !empty( $_POST ) && isset($_POST['ms_optional_bundle'])  && !empty( $_POST['ms_optional_bundle'] ) ){
	    global $woocommerce;

	    foreach ( $_POST['ms_optional_bundle'] as $product_id ){
		    $woocommerce->cart->add_to_cart( $product_id );
        }

    }
    return $passed;
}

add_filter( 'woocommerce_add_to_cart_validation', 'ms_optional_add_product', 10);

/**
 * Remove tabs for grouped layout and display from template
 */
function ms_remove_tabs_for_grouped() {
    if ( ms_is_grouped_layout() ) {
	    remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
    }
}
//add_action( 'woocommerce_before_single_product', 'ms_remove_tabs_for_grouped' );

/**
 * Add new tabs to modern layout
 *
 * @param $tabs
 *
 * @return mixed
 */
function ms_custom_tabs( $tabs ){

	global $product;
	unset( $tabs['reviews'] ); // Remove the reviews tab

    if( ms_is_modern_layout() || ms_is_grouped_layout() ) {

        //$reviews = $tabs['reviews'];
		unset($tabs['description']);

        $tabs['ms_description_tab'] = [
            'title'    => get_field( 'description_tab_label', get_the_ID() ),
            'priority' => 1, // Adjusted priority to show first on tab
            'callback' => 'woo_custom_description_tab_content'
        ];

	    $whats_included_title = '<div class="ms-tab-title-wrap"><span class="ms-tb-title">'.get_field( 'whats_included_tab_label', get_the_ID() ).'</span> <span class="ms-tb-counter">(<span class="ms-tb-counter-no">0</span>)</span> </div>';
        $tabs['ms_whats_included_tab'] = [
            'title'    => $whats_included_title,
			'priority' => 10,
            'callback' => 'ms_whats_included_tab_html'
        ];
	    if( ! ms_is_grouped_layout() ) {
		    $tabs['ms_tech_specs_tab'] = [
			    'title'    => get_field( 'tech_specs_tab_label', get_the_ID() ),
			    'priority' => 15,
			    'callback' => 'ms_tech_specs_tab_html'
		    ];
	    }

        if( ms_is_grouped_layout() ) {  // disabled until we can get Vimeo Gallery Working 02/05/25 -ET
	        // $tabs['ms_videos_tab'] = [
		      //   'title'    => 'Videos',
		      //   'priority' => 20,
		      //   'callback' => 'ms_videos_tab_html'
	        // ];
        }
	    // unset($tabs['reviews']);
		// 		if( ms_is_grouped_layout() ) {
		// 			//$review_count = get_comment_count(get_the_ID()):
		// 			$tabs['ms_reviews_tab'] = [
		// 				'title'    => 'Customer Reviews',
		// 				'priority' => 20,
		// 				'callback' => 'get_reviews_for_component_item'
		// 			];
		// 		}


      unset($tabs['videos']);
	    // unset($tabs['reviews']);
			  unset( $tabs['additional_information'] );
        // if(ms_is_grouped_layout() ) {
	      //   $tabs['reviews'] = $reviews;
        // }

    }else{ // Non Composite Items
			if ( isset( $tabs['additional_information'] ) ) {
				unset( $tabs['additional_information'] );
			}

	}

	// Check if reviews are enabled
	if ( get_option( 'woocommerce_enable_reviews' ) === 'yes' ) {

		if ( comments_open() ) {

			$final_review_count = ga_get_reviews_count( $product->get_id() );
			$tabs['ga_cr_reviews'] = array(
				'title'    => sprintf( __( 'Reviews (%d)', 'guardian-angel' ), $final_review_count ),
				'priority' => 50,
				'callback' => 'ga_cr_reviews_tab_content',
			);
		}
	}

	return $tabs;
}

add_filter( 'woocommerce_product_tabs', 'ms_custom_tabs' );


function woo_custom_description_tab_content() {
		global $product;
	//echo $product->get_description();
	echo the_content();
}

/**
 * Description tab html
 */
function ms_description_tab_html(){

    if( ms_is_grouped_layout() ) {
        if( have_rows( 'more_info_accordions', get_the_ID() ) ) { ?>
    <div class="ms-more-info-wrapper">
        <?php
	    // Loop through the rows of data
	    while ( have_rows('more_info_accordions', get_the_ID() ) ) { the_row();
            if( get_sub_field( 'open_by_default' ) ) {
                $active = 'active';
            } else {
                $active = '';
            }
        ?>
            <div class="ms-more-info-accordion-outer">
                <div class="ms-more-info-accordion-title ms-ac-label <?php echo esc_attr( $active ); ?>">
                    <h4><?php echo esc_html( get_sub_field('title') ); ?></h4>
                    <div class="ms-info-acc-icon">
                        <i class="fas fa-plus"></i>
                        <i class="fas fa-minus"></i>
                    </div>
                </div>
                <div class="ms-more-info-accordion-wrap ms-acc-content <?php echo esc_attr( $active ); ?>">
                    <div class="ms-tab-content-wrap col-xs-12 col-sm-12 col-md-6">
                        <?php echo wp_kses_post( get_sub_field('content') ); ?>
                    </div>
                    <div class="ms-tab-video-wrap col-xs-12 col-sm-12 col-md-6">
                        <?php the_sub_field( 'media' ); ?>
                    </div>
                </div>
            </div>
    <?php } ?>
    </div>
    <?php  }
    } else { ?>
    <div class="ms-tab-content-wrap col-xs-12 col-sm-12 col-md-8">
		<?php the_content(); ?>
    </div>

    <div class="ms-tab-video-wrap col-xs-12 col-sm-12 col-md-4">
	    <?php the_field('description_tab_video', get_the_ID() ); ?>
    </div>

    <?php }
}

/**
 * What's included tab html
 */
function ms_whats_included_tab_html(){ ?>
	<div class="ms-wi-tab-wrap">
        <div class="ms-accordion-wrap">
        <?php
        $product = wc_get_product( get_the_ID() );
        $components = $product->get_components();
        $upsell_ids = $product->get_upsell_ids();
        if( isset( $_GET ) && !empty( $_GET) && isset( $_GET['wccp_component_selection'] ) ){
            $selected = $_GET['wccp_component_selection'];
	        $variations = $_GET['wccp_variation_id'];
	        if(isset($variations)){
		        foreach ( $variations as $var_key => $value ){
		            if(isset($components[$var_key])){
			            unset($components[$var_key]);
		            }
		        }
	        }

        }else{
            $selected = false;
        }

        if( $components ){

            $i = 0;
            foreach ( $components as $key => $component ){  ?>
                <div class="ms-wi-tab ms-wi-tab-<?php echo esc_attr($key) ?>">
                    <?php
                        if( isset($selected[$key]) && !empty($selected[$key]) ){
                            $id = $selected[$key];

	                        $html = ms_get_selected_tab( $id, $key );
	                        if(  isset( $html ) && !empty( $html ) ){
	                           echo $html;
	                           $i++;
	                        }

                        }

                    ?>
                </div>
           <?php }

            if( isset( $variations ) ){
                foreach ( $variations as $variation_key => $variation_id ){ ?>
                    <div class="ms-wi-tab ms-wi-tab-<?php echo esc_attr($variation_key) ?>">
                        <?php

                        $html = ms_get_selected_tab($variation_id, $variation_key, true);
                        if(  isset( $html ) && !empty( $html ) ){
	                        echo $html;
	                        $i++;
                        }
                        ?>
                    </div>
            <?php }
            }

        }

        if( $upsell_ids ){
	        foreach ( $upsell_ids as $upsell_id ){
		        $product = wc_get_product($upsell_id); ?>
                <div class="ms-wi-tab-<?php echo esc_attr($product->get_id()) ?>"></div>
	        <?php }
        }

        ?>
            <input type="hidden" id="ms-product-url" data-counted="<?php esc_attr_e($i); ?>" value="<?php esc_attr_e(get_permalink(get_the_ID())); ?>" />
        </div>
    </div>
<?php }

/**
 * Tech Specifications tab html
 */
function ms_tech_specs_tab_html(){
	the_field( 'tech_specs_html', get_the_ID() );
}

/**
 * Videos tabs for grouped layout
 */
function ms_videos_tab_html(){
	the_field( 'videos_tab', get_the_ID() );
}

function ms_get_selected_tab( $id, $component_id, $is_variation = false ){
        $html = '';
        if( isset( $id ) && !empty( $id ) ){
	        $description = ''; $title = ''; $type = '';
	        $product = wc_get_product($id);
//	        $parent_product = wc_get_product(get_the_ID());
	        $img_src = wp_get_attachment_url($product->get_image_id());
	        $composite_data  = get_post_meta( get_the_ID(), '_bto_data', true );

	        if($is_variation){
		        if( $product->get_description() ){
			        $description = $product->get_description();
		        }

		        if( $product->get_name() ){
			        $title = str_replace($product->get_title().' - ', '', $product->get_name() );
		        }

            }else{

		        if(isset($composite_data[$component_id]['override_description']) && !empty($composite_data[$component_id]['override_description'])){
			        $description = $composite_data[$component_id]['override_description'];
		        }

		        if(isset($composite_data[$component_id]['description']) && !empty($composite_data[$component_id]['description'])){
			        $short_description = $composite_data[$component_id]['description'];
		        }

		        if($description){
			        $description = get_attributes_by_shortcodes($description, $product, $short_description);
                }else{
			        if( $product->get_short_description() ){
				        $description = $product->get_short_description();
			        }
                }

		        if( $product->get_title() ){
			        $title = $product->get_title();
		        }
            }

	        if( $composite_data[$component_id]['custom_type'] ){
		        $type =  $composite_data[$component_id]['custom_type'];
	        }

	        $html = '<div class="ms-accordion" id="ms-accordion">
	                    <div class="ms-ac-label"><div class="ms-ac-title-content">
	                        <img src="'.esc_attr($img_src).'" />
                               <div class="ms-acc-title">
                                     <span class="ms-acc-comp-title">'.esc_html($type).'</span>
                                         <span class="ms-acc-comp-label">'.esc_html($title).'</span>
                                             </div>
                                          <span class="ms-acc-arrow"></span>
                              </div>
	                    </div>
                          <div class="ms-acc-content">
                                '.$description.'
                         </div>
	                  </div>';
        }else{
            return false;
        }
        return  $html;
}
/**
 * Create edit URL for future use
 */
function ms_build_product_url(){
    if( isset( $_POST['action'] ) && $_POST['action'] == "ms_build_product_url" ){

        if( isset( $_POST['product_url'] ) && !empty( $_POST['product_url'] ) ){
	        $url = esc_url( $_POST['product_url'] );

	        if( isset( $_POST['form_data'] ) && !empty( $_POST['form_data'] ) ){
		        parse_str($_POST['form_data'], $form);

		        if( isset( $form['wccp_variation_id'] ) ){
		            foreach (  $form['wccp_variation_id'] as $key => $variation ){
			            $form['wccp_component_selection'][$key] = '';
                    }
                }

		        $is_empty = true;
                if( isset( $form['wccp_component_selection'] )  ) {
                    foreach ( $form['wccp_component_selection'] as $item ){
                        if( !empty( $item ) ){
                            $is_empty = false;
                        }
                    }

                    if( empty( $is_empty )  ){
	                    unset( $form['add-to-cart'] );
	                    $form['compress'] = 1;
	                    $convert_url  = new WC_CP_Query_String();
	                    $compressed = $convert_url->compress( $form );
	                    $final_url  = add_query_arg( $compressed, $url );
	                    wp_send_json_success( $final_url );
                    }else{
	                    wp_send_json_success( $url );
                    }


                }
            }
        }else{
	        wp_send_json_error( __('Product URL is not defined', 'mindspike') );
        }

    }else{
	    wp_send_json_error( __('Action is not defined', 'mindspike') );
    }

}

add_action( 'wp_ajax_ms_build_product_url', 'ms_build_product_url' );
add_action( 'wp_ajax_nopriv_ms_build_product_url', 'ms_build_product_url' );

/**
 * Add share kit modal
 */
function ms_add_share_btn(){

    if( ms_is_modern_layout() ) { ?>
        <div class="ms-share-button-holder">
            <div class="ms-share-button-wrap">
        <a data-fancybox data-touch="false" data-type="inline" class="btn" href="#ms-share-popup"><?php esc_html_e('Share Kit', 'mindspike'); ?> <span class="dashicons dashicons-share"></span></a>
        <div class="ms-custom-fancybox-popup" id="ms-share-popup">
		    <h2><?php esc_html_e('Share your Kit', 'mindspike'); ?></h2>
            <p><?php esc_html_e('Share your ', 'mindspike'); the_title(); esc_html_e(' Kit with this link', 'mindspike'); ?></p>
            <div class="ms-share-link-wrap">
                <div class="ms-share-link"><?php the_permalink(); ?></div>
                <div class="ms-share-link-copy" data-clipboard-text='<?php the_permalink(); ?>'><span class="dashicons dashicons-admin-links"></span>
                    <span class="ms-copy-text"><?php esc_html_e('Copy', 'mindspike'); ?></span>
                </div>
            </div>
            <div class="ms-share-url-icons">
                <p><?php esc_html_e('Or use these buttons', 'mindspike'); ?></p>
                <div class="social-links">
                    <a class="ms-fb-icon" href="https://www.facebook.com/sharer.php?u=<?php the_permalink(); ?>" target="_blank" rel="nofollow noopener"><i class="fab fa-facebook" aria-hidden="true"></i></a>
                    <a class="ms-twitter-icon" href="https://twitter.com/share?text=<?php the_title(); ?>&url=<?php the_permalink(); ?>" target="_blank" rel="nofollow noopener"><i class="fab fa-twitter" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
        </div>
    </div>

<?php
    }
}

add_action('woocommerce_after_single_product_summary','ms_add_share_btn', 10 );

// Additional code for grouped layout

/**
 * Add text above the title
 *
 */
function ms_text_above_title() {
	$gpl_model = get_field( 'gpl_model', get_the_ID() );
	if( ms_is_grouped_layout() && ! empty( $gpl_model ) ) { ?>
            <h2 class="elite-series"><?php echo esc_html( $gpl_model ); ?> for</h2>
	<?php }
}
add_action( 'woocommerce_single_product_summary', 'ms_text_above_title', 4 );

/**
 * Add short description after title
 *
 */
function ms_short_description_after_title() {
	if( ms_is_grouped_layout() ) {
		global $post; ?>
		<div class="short-description">
            <?php echo apply_filters( 'the_content', $post->post_excerpt ); ?>
		</div>
        <?php
	}
}

add_action( 'woocommerce_single_product_summary', 'ms_short_description_after_title', 11 );

/**
 * Update gallery for grouped layout
 */
function ms_update_gallery(){

    if( isset( $_POST['product_id'] ) && ! empty( $_POST['product_id'] ) ){
        $product_id = absint( $_POST['product_id'] );
	    if($product_id > 0) {

	    	$response = capture_gallery_html( $product_id );
		    wp_send_json_success(  array( $response[0],  $response[1] ) );

	    } else {
		    wp_send_json_error( __('Invalid product ID', 'mindspike') );
	    }
	    wp_die();
	}else{
		wp_send_json_error( __('Action is not defined', 'mindspike') );
	}

}

add_action( 'wp_ajax_ms_update_gallery', 'ms_update_gallery' );
add_action( 'wp_ajax_nopriv_ms_update_gallery', 'ms_update_gallery' );

function capture_gallery_html($product_id) {
	// Include the class file; adjust the path as needed.
	include_once WP_PLUGIN_DIR . '/product-video-gallery-slider-for-woocommerce/admin/js/nickx_live.php';
	include_once WP_PLUGIN_DIR . '/product-video-gallery-slider-for-woocommerce/public/class-rendering.php';

	if (class_exists('WC_PRODUCT_VIDEO_GALLERY_RENDERING')) {

		$post = get_post($product_id);
		setup_postdata($post);
		$GLOBALS['post'] = $post;
		$product = wc_get_product($product_id);
		$a = new WC_PRODUCT_VIDEO_GALLERY_RENDERING();


		ob_start();


		$a->nickx_show_product_image();

		$main_slider = ob_get_clean();

		ob_start();

		$a->nickx_show_product_thumbnails();

		$carousel_slider = ob_get_clean();

		return array($main_slider, $carousel_slider);

		wp_reset_postdata();
	} else {
		return "Class WC_PRODUCT_VIDEO_GALLERY_RENDERING not found.";
	}
}

/**
 * Convert link to clickable
 *
 * @param          $value
 * @param string[] $protocols
 * @param array    $attributes
 *
 * @return array|string|string[]|null
 */
function ms_make_clickable_links(
		$value, $protocols = [
		'http',
		'mail',
		'https',
	], array $attributes = []
	) {
		// Link attributes
		$attr = '';
		foreach ( $attributes as $key => $val ) {
			$attr .= ' ' . $key . '="' . htmlentities( $val ) . '"';
		}

		$links = [];

		// Extract existing links and tags
		$value = preg_replace_callback( '~(<a .*?>.*?</a>|<.*?>)~i', function ( $match ) use ( &$links ) {
			return '<' . array_push( $links, $match[1] ) . '>';
		}, $value );

		// Extract text links for each protocol
		foreach ( (array) $protocols as $protocol ) {
			switch ( $protocol ) {
				case 'http':
				case 'https':
					$value = preg_replace_callback( '~(?:(https?)://([^\s<]+)|(www\.[^\s<]+?\.[^\s<]+))(?<![\.,:])~i', function ( $match ) use ( $protocol, &$links, $attr ) {
						if ( $match[1] ) {
							$protocol = $match[1];
						}
						$link = $match[2] ?: $match[3];

						return '<' . array_push( $links, "<a $attr href=\"$protocol://$link\">$link</a>" ) . '>';
					}, $value );
					break;
				case 'mail':
					$value = preg_replace_callback( '~([^\s<]+?@[^\s<]+?\.[^\s<]+)(?<![\.,:])~', function ( $match ) use ( &$links, $attr ) {
						return '<' . array_push( $links, "<a $attr href=\"mailto:{$match[1]}\">{$match[1]}</a>" ) . '>';
					}, $value );
					break;
				case 'twitter':
					$value = preg_replace_callback( '~(?<!\w)[@#](\w++)~', function ( $match ) use ( &$links, $attr ) {
						return '<' . array_push( $links, "<a $attr href=\"https://twitter.com/" . ( $match[0][0] == '@' ? '' : 'search/%23' ) . $match[1] . "\">{$match[0]}</a>" ) . '>';
					}, $value );
					break;
				default:
					$value = preg_replace_callback( '~' . preg_quote( $protocol, '~' ) . '://([^\s<]+?)(?<![\.,:])~i', function ( $match ) use ( $protocol, &$links, $attr ) {
						return '<' . array_push( $links, "<a $attr href=\"$protocol://{$match[1]}\">{$match[1]}</a>" ) . '>';
					}, $value );
					break;
			}
		}

		// Insert all link
		return preg_replace_callback( '/<(\d+)>/', function ( $match ) use ( &$links ) {
			return $links[ $match[1] - 1 ];
		}, $value );
	}



  /**
   * Get shortcodes from string
   *
   * @param $str
   * @param $startDelimiter
   * @param $endDelimiter
   *
   * @return array
   */
  function get_shortcodes($str, $startDelimiter, $endDelimiter) {
  	$contents = array();
  	$startDelimiterLength = strlen($startDelimiter);
  	$endDelimiterLength = strlen($endDelimiter);
  	$startFrom = $contentStart = $contentEnd = 0;
  	while (false !== ($contentStart = strpos($str, $startDelimiter, $startFrom))) {
  		$contentStart += $startDelimiterLength;
  		$contentEnd = strpos($str, $endDelimiter, $contentStart);
  		if (false === $contentEnd) {
  			break;
  		}
  		$contents[] = substr($str, $contentStart, $contentEnd - $contentStart);
  		$startFrom = $contentEnd + $endDelimiterLength;
  	}

  	return $contents;
  }

  /**
   * Return description with attributes
   *
   * @param $description
   * @param $product
   *
   * @return array|mixed|string|string[]
   */
  function get_attributes_by_shortcodes($description, $product, $short_description){

  	if($description && $product){
  		$shortcodes = get_shortcodes($description, '[', ']');
  		if(isset($shortcodes)){
  			foreach ($shortcodes as $shortcode){
  				$attribute = lcfirst($shortcode);
  				if ($attribute == 'short_description'){
  					$attribute = $short_description;
  				}elseif ($attribute == 'pa_instruction_manual'){
  					// Slightly different way for grabbing Attribute->description (vs just the name)
  					$attr_values = get_the_terms($product->id, 'pa_instruction_manual');
  					$attribute = $attr_values[0]->description;
  				}else{
  					$attribute = $product->get_attribute($attribute);

                      // Create a color swatch if the attribute is a color
                      if( $attribute && strpos( $attribute, '#' ) !== false ) {
  	                    $swatch = explode(",", $attribute );
                          if( $swatch && is_array( $swatch ) && count( $swatch ) > 0 ) {
                              $attribute = '<div class="ms-swatch-wrap"><div class="ms-swatch">';
                              foreach( $swatch as $color ) {
                                  $attribute .= '<div class="ms-swatch-item" style="background-color: ' . $color . '"></div>';
                              }
                              $attribute .= '</div></div>';
                          }
                      }
  				}

  				if($attribute){
  					$description = str_replace('['.$shortcode.']', $attribute, $description);
  				}
  			}
  			$description = ms_make_clickable_links($description, [
  				'http',
  				'mail',
  				'https',
  			],
  				['target' => '_blank']);
  		}

  	}
  	return $description;

  }

	/**
	*   END
	 * Danish/Sajid Code end
	 */


	 /**
 	 * Erik Custom Review Code
 	 */


	 if ( ! is_admin() ) {
	      add_shortcode('DisplaysAllReviews', 'render_all_reviews2');
	 }

function get_first_component_ids() {
	global $product;
	$product_id = $product->get_id();
	// Get an instance of the WC_Product_Composite object

	// Get an instance of the WC_Product_Composite object
	$product = wc_get_product( $product_id );

	$components  = $product->get_components();
	$array_components_ids = "";
	//
	foreach ( $components as $component ) {
		$array_components_ids = $component->get_options();
		break;
	}
	 return $array_components_ids;

}



function get_reviews_for_component_item() {
	$per_page = 30;


	$component_product_ids = get_first_component_ids();

	$review_prod_ids = implode(',',$component_product_ids);
	//echo "print_ids=".$review_prod_ids;


// NOt sure if I need code from here:
	// $a = shortcode_atts( array(
  //   'search' => '', 'product_ids' => '', 'show_images' => 'true'
  // ), $atts );
// to here (ET)

	$args = array ('status' => 'approve', 'post_type' => 'product', 'post__in' => explode(",", $review_prod_ids));
	$comments = get_comments( $args );
	echo  "<style>li#tab-title-ga_cr_reviews {display: none;}</style>";
wp_list_comments( array('echo' => true, 'style' => 'ol', 'page' => '1','per_page' => $per_page,'format' => 'xhtml',  'callback' => 'woocommerce_comments' ), $comments);

}




	 function render_all_reviews($atts = array()) {

	//wp_enqueue_style( 'wc-product-reviews-pro-frontend', wc_product_reviews_pro()->get_plugin_url() . '/assets/css/frontend/wc-product-reviews-pro-frontend.min.css', array( 'dashicons' ), WC_Product_Reviews_Pro::VERSION );

  //set up default parameters
  $a = shortcode_atts( array(
    'search' => '', 'product_ids' => '', 'show_images' => 'true'
  ), $atts );

	print_r($a);

  $url_parts = explode("/", $_SERVER['REQUEST_URI']);
  if (count($url_parts) > 1){
      $page = $url_parts[2];
  }else{
    $page = 1;
  }

 $comments = get_all_reviews($page, $a['search'], $a['product_ids']);

	global $comments, $comment;

	//print_r($comments);

	$contribution_excerpt_length = 9999;  // If we want to clip the reviews

	if ( $comments ) {

    if($a['product_ids'] != ''){
      $total_comments = get_comments(array(
        // 'number'      => 5,
        // 'offset'      => 1,
        'status'      => 'approve',
        'post_status' => 'publish',
        'post_type'   => 'product',
        'type'        => 'review',
        'post__in'  => explode(",", $a['product_ids']),
        //'search'        => $a['search'],
      ));

    }else{
      $total_comments = get_comments(array(
        // 'number'      => 5,
        // 'offset'      => 1,
        'status'      => 'approve',
        'post_status' => 'publish',
        'post_type'   => 'product',
        'type'        => 'review',
        'search'        => $a['search'],
      ));
    }



    $total_comments = count($total_comments);
    $pages = ceil($total_comments/25);


    $args = array(
            'base'         => '%_%',
            'format'       => 'https://www.guardianangeldevices.com/safety-device-reviews/%#%/#reviews_pagination',
            'total'        => $pages,
            'current'      => $page,
            'show_all'     => False,
            'end_size'     => 3,
            'mid_size'     => 3,
            'prev_next'    => True,
            'prev_text'    => __('&laquo;'),
            'next_text'    => __('&raquo;'),
            'type'         => 'plain');
    // PAGENATION
    $pagination_html = '<div id="reviews_pagination"><div id="pagination_links">' . paginate_links( $args ) . '</div></div>';
    echo $pagination_html;

		//get_products_reviews(TRUE);

		echo '<div id="reviews"><div id="comments"><ol class="commentlist">';

		foreach ( (array) $comments as $comment ) {

			$_product     = wc_get_product( $comment->comment_post_ID );
//$contribution = wc_product_reviews_pro_get_contribution( $comment  );

        if($a['product_ids'] != ''){
          echo '<li class="review even thread-even depth-1" id="li-comment-5581"><div id="comment-5581" class="comment_container"><small class="contribution-karma"></small><div class="comment-text">
          <div class="col-md-3"><a rel="nofollow" href="'
          . esc_url( get_comment_link( $comment->comment_ID ) )
          . '"><div class="all-review side-crop">'
          .str_replace("src=","data-src=",$_product->get_image())
          .'</div></a></div><div class="col-md-9">
          <h3 class="contribution-title review-title">
          <div class="star-rating" role="img" aria-label="Rated [rating]  out of 5">
          <span style="width:100%">Rated <strong class="rating"></strong>[rating] out of 5</span
          ></div><span> title-> '.get_the_title($comment->comment_post_ID).'</span></h3><span>'
          . '</span></h3>';
        }else{
            $rating_html  = $rating_html; //wc_get_rating_html( $contribution->get_rating());
            /**
             * Filters the contribution title, which is used automatically as the widget content
             *
             * @since 1.6.4
             * @param string $contribution_title the title for the contribution, shown for each contribution in the widget
             * @param \WC_Contribution $contribution the contribution (comment) object
             */
            $contribution_title = 'contribution_title'; //apply_filters( 'wc_product_reviews_pro_widget_contribution_title', $contribution->get_title(), $contribution );

            echo '<li class="review even thread-even depth-1" id="li-comment-5581"><div id="comment-5581" class="comment_container"><small class="contribution-karma"></small><div class="comment-text">
            <div class="col-md-3"><a rel="nofollow" href="'
            . esc_url( get_comment_link( $comment->comment_ID ) )
            . '"><div class="all-review side-crop">'
            .str_replace("src=","data-src=",$_product->get_image())
            .'</div></a></div><div class="col-md-9"><h3 class="contribution-title review-title">'.$rating_html.'<span> '
            . $contribution_title
            . '</span></h3>';
        }



      //print_r($_product);


			//wc_product_reviews_pro_contribution_meta( $contribution );
			echo '<div class="description">[contribution]</div>';

			echo '<div class="review-attachments">';
      ob_start();
      //wc_product_reviews_pro_contribution_attachments( $contribution );
      $out1 = ob_get_contents();
      ob_end_clean();
						str_replace("src=","data-src=",$out1); // images/videos attached to review
			echo '</div>';

			//wc_product_reviews_pro_contribution_actions( $contribution );  // Thumbs up/down
			 echo '</div></div></div></li>';

		} // end for

		echo '</ol></div></div>';
    echo $pagination_html;
    if(isset($args['after_widget'])){
      echo $args['after_widget'];
    }

	}

}


/**
 * END    Erik Custom Review Code
 */



 /**
  * Start - Erik Test and Evaluate
  */
//   add_filter("gform_user_registration_validation", "ignore_already_registered_error", 10, 3);
// function ignore_already_registered_error($form, $config, $pagenum){
//
//     // Make sure we only run this code on the specified form ID
//     if($form['id'] != 14) {
//         return $form;
//     }
//
//     // Get the ID of the email field from the User Registration config
//     $email_id = $config['meta']['email'];
//
//     // Loop through the current form fields
//     foreach($form['fields'] as &$field) {
//
//     // confirm that we are on the current field ID and that it has failed validation because the email already exists
//     //if($field->id == $email_id && $field->validation_message == 'This email address is already registered')
//         $field->failed_validation = false;
//   //  }
//
//     return $form;
//
// }
 // add_filter("gform_user_registration_validation_message", "update_validation_msgs", 10, 2);
 // function update_validation_msgs($message, $form){
 // 		$url_redirect = "";
 //
 //
 //
 // 		if($form['id'] == 14){
 // 			$url_redirect = "?redirect_to=/test-evaluate";  // Redirects back to the form after login
 // 		}
 //
 //     if($message == 'This email address is already registered'){
 // 			  $message = '<a href="/my-account/' .$url_redirect .'">Email/Account already registered. Please LOGIN to complete form.</a>';
 // 		}
 //
 //
 //     return $message;
 // }



/**
 * Start - Erik Various Production Functions (frontend)
 */



function ga_device_series(){
	global $product;
	// This is also used for the "DEVICE SERIES" on the shop pages.
	$device_series = $product->get_attribute('series');
	if (!empty($device_series)){
		return $device_series;

	}
}

 /**
  * Shop Page
  *
  * @return array|void
  */

	// Removes the words "Wearble Safety Light" on SHOP Page only
	//add_filter( 'the_title', 'custom_the_title', 10, 2 );

	function custom_the_title( $title, $post_id ) {
	    $post_type = get_post_field( 'post_type', $post_id, true );

	    if( $post_type === 'product') { //  || $post_type === 'product_variation'
				if(is_shop()){
					  $title = str_replace( ' Wearable Safety Light', '', $title ); // we replace '|' by ￼'<br>'
						$title = str_replace( ' Multi-Functional', '', $title ); // we replace '|' by ￼'<br>'
						$title = str_replace( 'Micro Series', '', $title ); // we replace '|' by ￼'<br>'
						$title = str_replace( '™', '', $title ); // we replace '|' by ￼'<br>'
						$title = str_replace( '–', '', $title ); // we replace '|' by ￼'<br>'

				}

	    }

	    return $title;
	}


	// Swatch Related Functions
  add_action('woocommerce_before_shop_loop_item_title', 'product_swatch_attribute', 10);

  function product_swatch_attribute()
  {
 	 global $product;

 	 $swatches = $product->get_attribute('swatch');
 	 if (empty($swatches)){
 		  return;
 		}else{
 			build_swatch2(explode(",", $swatches), $product);
 	 }



  }

function build_swatch2($colors, $product){
	// This is also used for the "DEVICE SERIES" on the shop pages.
	$device_series = $product->get_attribute('series');

	$prd_sku = $product->get_sku();
	$matched_skus = array("ELT-R/B", "ELT-R/B-IR");


	$color_top = "";
	$color_left = "";
	$color_right = "";
	$color_bottom = "";
	$color_top_light = ""; // IR light

	$border_style = ""; // for all whites

		switch (count($colors)) {
				case 1:
						$color_top = $colors[0];
						$color_left = $colors[0];
						$color_right = $colors[0];
						$color_bottom = $colors[0];
						if($colors[0] == "#fff"){
							$color_left = "#dcdcdc";
							$color_top = "#dcdcdc";
						}
						break;
				case 2:
						$color_top = $colors[0];
						$color_left = $colors[0];
						$color_right = $colors[1];
						$color_bottom = $colors[1];
						if($colors[0] == "#fff"){
							$color_left = "#dcdcdc";
							$color_top = "#dcdcdc";
						}
						break;
				case 3:
						$color_top = $colors[0];
						$color_left = $colors[1];
						$color_right = $colors[2];
						$color_bottom = $colors[2];
						if($colors[2] == "#fff"){
							$color_left = "#dcdcdc";
							$color_top = "#dcdcdc";
						}

						break;
				case 4:
						$color_top = $colors[0];
						$color_left = $colors[1];
						$color_right = $colors[3];
						$color_bottom = $colors[2];
						break;
				case 5:
								$color_top = $colors[0];
								$color_left = $colors[1];
								$color_right = $colors[3];
								$color_bottom = $colors[2];
								$color_top_light = $colors[4];
								break;
	}
	// echo "sku: " . $prd_sku;
	// Red/Blue swapping color order to "Blue/Red"
	if (in_array($prd_sku, $matched_skus)) {
		$color_top = "#3953a4";
		$color_left = "#ed1c24";
	}


	?>
	 <?php if (!empty($device_series)){ ?>
			<div class="device_series"><?php echo $device_series ?></div>
			<?php
	 }
	 //add_sticker_badge_to_category(); // Turn off - SP 12-31-24
			 ?>
	<div class="device_container swatch-count-<?php echo count($colors); ?>">
		<?php // echo $color_top . " ~ " . $color_left . " ~ " . $color_right  . " ~ " . $color_bottom . " ~ " . $color_top_light?>
		<div class="device_swatch"  style="background: <?php echo $color_top?>"></div>
		<div class="device_swatch"  style="background: <?php echo $color_left?>"></div>
</div>
	 <?php //echo build_product_video()  // Disabled due to performance of A/b test hiding VIDEO PLAY button?>
<?php
}

function build_swatch($colors, $product){
	// This is also used for the "DEVICE SERIES" on the shop pages.
	$device_series = $product->get_attribute('series');

	$color_top = "";
	$color_left = "";
	$color_right = "";
	$color_bottom = "";
	$color_top_light = ""; // IR light

		switch (count($colors)) {
				case 1:
						$color_top = $colors[0];
						$color_left = $colors[0];
						$color_right = $colors[0];
						$color_bottom = $colors[0];
						break;
				case 2:
						$color_top = $colors[0];
						$color_left = $colors[0];
						$color_right = $colors[1];
						$color_bottom = $colors[1];
						break;
				case 3:
						$color_top = $colors[0];
						$color_left = $colors[1];
						$color_right = $colors[2];
						$color_bottom = $colors[2];
						break;
				case 4:
						$color_top = $colors[0];
						$color_left = $colors[1];
						$color_right = $colors[3];
						$color_bottom = $colors[2];
						break;
				case 5:
								$color_top = $colors[0];
								$color_left = $colors[1];
								$color_right = $colors[3];
								$color_bottom = $colors[2];
								$color_top_light = $colors[4];
								break;
	}
	?>
	 <?php if (!empty($device_series)){ ?>
			<div class="device_series"><?php echo $device_series ?></div>
			<?php
	 }
	 //add_sticker_badge_to_category(); // Turn off - SP 12-31-24
			 ?>
	<div class="device_container">
		<div class="device_swatch" style="background-color: <?php echo $color_top_light?>"></div>
		<div class="device_swatch" style="border-top-color:<?php echo $color_top?>; border-right-color:<?php echo $color_right?>; border-bottom-color:<?php echo $color_bottom?>; border-left-color:<?php echo $color_left?>;"></div>
	</div>
	 <?php //echo build_product_video()  // Disabled due to performance of A/b test hiding VIDEO PLAY button?>
<?php
}

// Waitlist Code
function change_waitlist_message_text( $text ) {
 return __( 'Get notified when available: Enter your email below.' );
 }
add_filter( 'wcwl_join_waitlist_message_text', 'change_waitlist_message_text');
