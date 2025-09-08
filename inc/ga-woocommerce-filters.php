<?php
/**
 * Guardian Angel custom WooCommerce filter hooks
 *
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

//filter hook to change the html of add to cart button of woocommerce
add_filter( 'woocommerce_loop_add_to_cart_link', 'guardian_angel_add_to_cart_button', 10, 2 );

function guardian_angel_add_to_cart_button( $button, $product ) {
	$button_text = __( 'Shop Now', 'woocommerce' );
	$button      = '<a href="' . esc_url( $product->get_permalink() ) . '" data-quantity="1" class="button product_type_simple add_to_cart_button ajax_add_to_cart" data-product_id="' . $product->get_id() . '" data-product_sku="' . $product->get_sku() . '">' . $button_text . '</a>';
	return $button;
}

/**
 * Add fancybox carousel to single product image gallery
 */
add_filter( 'woocommerce_single_product_image_thumbnail_html', 'guardian_angel_add_fancy_box_carousel', 10, 2 );

function guardian_angel_add_fancy_box_carousel( $html, $attachment_id ) {
	global $product;
	$product_title = $product->get_title();
	// Get the thumbnail and full image details
	$thumbnail_size = apply_filters( 'woocommerce_gallery_thumbnail_size', array( 100, 100 ) ); // Adjust thumbnail size as needed
	$full_size      = apply_filters( 'woocommerce_gallery_full_size', 'full' );

	// Retrieve image sources and srcset
	$thumbnail_src = wp_get_attachment_image_src( $attachment_id, $thumbnail_size );

	if ( ! $thumbnail_src ) {
		return $html;
	}

	$thumbnail_srcset = wp_get_attachment_image_srcset( $attachment_id, $thumbnail_size );
	$full_src         = wp_get_attachment_image_src( $attachment_id, $full_size );
	$alt_text         = trim( wp_strip_all_tags( get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) ) );

	// Build the HTML with srcset functionality
	$html  = '<div class="f-carousel__slide" data-thumb-src="' . esc_url( $thumbnail_src[0] ) . '">';
	$html .= '<img data-fancybox="gallery" data-src="' . esc_url( $full_src[0] ) . '" data-caption="' . esc_attr( $product_title ) . '"';
	$html .= ' srcset="' . esc_attr( $thumbnail_srcset ) . '"';
	$html .= ' alt="' . esc_attr( $alt_text ) . '">';
	$html .= '</div>';

	return $html;
}

/**
 * Display a single product image with thumbnails below for Fancybox.
 *
 * @param int $product_id The ID of the product.
 * @return string The HTML for the product image gallery.
 */
function guardian_angel_single_product_image_with_thumbnails( $product_id ) {
	// Start output buffering
	ob_start();

	$product = wc_get_product( $product_id );

	if ( ! $product || ! $product->get_id() ) {
		?>
		<p><?php echo esc_html__( 'No images available for this product.', 'woocommerce' ); ?></p>
		<?php
		return ob_get_clean(); // Return buffered content
	}

	// Get product images
	$attachment_ids = $product->get_gallery_image_ids();
	$main_image_id  = $product->get_image_id();

	if ( ! $main_image_id && empty( $attachment_ids ) ) {
		?>
		<p><?php echo esc_html__( 'No images available for this product.', 'woocommerce' ); ?></p>
		<?php
		return ob_get_clean(); // Return buffered content
	}

	// Main image
	$main_image_full = wp_get_attachment_image_src( $main_image_id, 'full' );
	$main_image_alt  = get_post_meta( $main_image_id, '_wp_attachment_image_alt', true );
	$main_image_alt  = $main_image_alt ? $main_image_alt : $product->get_title();
	$gallery_group   = 'gallery-' . $product_id;
	?>

	<div class="">
		<div class="">
			<img 
				data-fancybox="<?php echo esc_attr( $gallery_group ); ?>" 
				src="<?php echo esc_url( $main_image_full[0] ); ?>" 
				alt="<?php echo esc_attr( $main_image_alt ); ?>" 
				data-src="<?php echo esc_url( $main_image_full[0] ); ?>" 
				data-caption="<?php echo esc_attr( $product->get_title() ); ?>">
		</div>

	<?php if ( $attachment_ids ) : ?>
		<div class="f-carousel" id="singleQuickviewGallery">
			<div class="f-carousel__viewport">
				<div class="f-carousel__track">
					<?php
					foreach ( $attachment_ids as $attachment_id ) :
						$thumb_src = wp_get_attachment_image_src( $attachment_id, array( 100, 100 ) );
						$full_src  = wp_get_attachment_image_src( $attachment_id, 'full' );
						$alt_text  = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
						$alt_text  = $alt_text ? $alt_text : $product->get_title();
						?>
						<div class="f-carousel__slide">
							<img 
								data-fancybox="<?php echo esc_attr( $gallery_group ); ?>" 
								src="<?php echo esc_url( $thumb_src[0] ); ?>" 
								data-src="<?php echo esc_url( $full_src[0] ); ?>" 
								alt="<?php echo esc_attr( $alt_text ); ?>" 
								width="100" 
								height="100" 
								data-caption="<?php echo esc_attr( $product->get_title() ); ?>">
						</div>
					<?php endforeach; ?>
				</div>

				<div class="f-carousel__nav">
					<button tabindex="0" title="Next slide" class="f-button is-next" data-carousel-next="true">
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" tabindex="-1">
							<path d="M9 3l9 9-9 9"></path>
						</svg>
					</button>
					<button tabindex="0" title="Previous slide" class="f-button is-prev" data-carousel-prev="true">
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" tabindex="-1">
							<path d="M15 3l-9 9 9 9"></path>
						</svg>
					</button>
				</div>
			</div>
		</div>
	<?php endif; ?>
	</div>

	<?php
	// Return the buffered content
	return ob_get_clean();
}

/**
 * Removed realted products from single product page
 */
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );


// Disable WooCommerce review form while keeping existing reviews visible
add_filter( 'woocommerce_product_review_comment_form_args', 'disable_woocommerce_review_form' );

function disable_woocommerce_review_form( $comment_form ) {
	// Return false for the comment form, disabling only the form itself
	$comment_form['comment_field'] = ''; // Remove the comment field
	$comment_form['submit_button'] = ''; // Remove the submit button

	return $comment_form;
}


// Remove default actions to avoid duplicates
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );

// Re-add actions in the desired order
add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );          // Title
add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 10 );           // SKU
add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 15 );         // Reviews
add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );        // Short Description
add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 25 );          // Price
add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );    // Add to Cart Button


//after add to cart button adding customer stories
add_action( 'woocommerce_after_add_to_cart_button', 'guardian_angel_after_add_to_cart_button' );

function guardian_angel_after_add_to_cart_button() {
	global $product;
	$product_id      = $product->get_id();
	$vimeo_showcases = get_field( 'select_customer_stories', $product_id ); ///users/226279886/albums/11350508

	if ( empty( $vimeo_showcases ) ) {
		return;
	}

	$vimeo_credentials = ga_get_vimeo_credentials();
	$client_id         = isset( $vimeo_credentials['client_id'] ) ? $vimeo_credentials['client_id'] : '';
	$client_secret     = isset( $vimeo_credentials['client_secret'] ) ? $vimeo_credentials['client_secret'] : '';
	$access_token      = isset( $vimeo_credentials['access_token'] ) ? $vimeo_credentials['access_token'] : '';

	if ( empty( $client_id ) || empty( $client_secret ) || empty( $access_token ) ) {
		return;
	}

	if ( ! empty( $vimeo_showcases ) ) {
		//explode the string to get the album id
		$album_id = explode( '/', $vimeo_showcases );
		$album_id = end( $album_id );

	} else {
		return;
	}

	// Fetch videos from the album
	$videos = ga_fetch_videos_by_showcase( $album_id, $client_id, $client_secret, $access_token );

	if ( empty( $videos ) ) {
		return;
	}

	?>
	<div class="ga-single-product-customer-stories" id="ga-single-product-customer-stories">
		<h6>Customer Stories</h6>
		<?php

		//only show 10 videos
		$videos = array_slice( $videos, 0, 10 );

		foreach ( $videos as $video ) {
			// Extract relevant video information
			$video_title = esc_html( $video['name'] );
			$video_title = explode( '/', $video_title );
			$video_title = implode( '</span><span>', $video_title );
			$video_title = '<span>' . trim( $video_title ) . '</span>';

			$player_embed_url = esc_url( $video['link'] ); // Get player URL
			$thumbnail        = esc_url( $video['pictures'] ); // Get thumbnail URL

			?>
				<a href="<?php echo $player_embed_url; ?>" data-fancybox="gallery-<?php echo $product_id; ?>"
				class="ga-fancybox-video f-carousel__slide">
					<img class="video-thumbnail" alt="<?php echo esc_attr( $video_title ); ?>" width="218"
						src="<?php echo $thumbnail; ?>">
					<span class="video-icon">
						<div class="scale-animation">
							<img src="https://www.guardianangeldevices.com/wp-content/uploads/2024/09/play-button.png" alt="">
						</div>
					</span>
				</a>
			<?php
		}
		?>
	</div> 
	<?php
}


/**
 * Filter hooks for WooCommerce product tabs
 * Show tabs from acf fields group GA Single Product Tabs
 * GA Single Product Tabs -> tabs field -> repeater field -> tab title and tab content
 */
add_filter( 'woocommerce_product_tabs', 'guardian_angel_product_tabs' );

function guardian_angel_product_tabs( $tabs ) {

	$product_id      = get_the_ID();
	$ga_product_tabs = get_field( 'ga_product_tabs', $product_id );

	if ( empty( $ga_product_tabs ) ) {
		return $tabs;
	}

	$ga_product_tabs_repeater = $ga_product_tabs['ga_product_tabs_repeater'];

	if ( empty( $ga_product_tabs_repeater ) ) {
		return $tabs;
	}

	foreach ( $ga_product_tabs_repeater as $tab ) {
		$tab_title   = $tab['title'];
		$tab_content = $tab['content'];

		$tabs[ 'ga_tab_' . sanitize_title( $tab_title ) ] = array(
			'title'    => $tab_title,
			'priority' => 50, // Set a higher priority to append after existing tabs
			'callback' => function () use ( $tab_content ) {
				echo $tab_content;
			},
		);
	}

	return $tabs;
}

/**
 * WooCommerce customizations of the checkout page
 * Change the priority of the email field to display at the top of the billing form
 * Change the priority of the email field to display at the top of the shipping form
 * Order notes remove label and add placeholder
 * Change return to shop link, send to shop page
 * Change the default address fields
 * Add custom fields to the checkout page
 * Add custom fields to the order details page
 * Add custom fields to the order emails
 * Add custom fields to the order admin
 * Add custom fields to the order meta
 * Add custom fields to the order customer details
 * Add custom fields to the order customer details in admin
 */

add_filter( 'woocommerce_default_address_fields', 'ga_overide_addresst_fields' );
function ga_overide_addresst_fields( $address_fields ) {

	unset( $address_fields['first_name']['label'] );
	$address_fields['first_name']['placeholder'] = 'First Name*';

	unset( $address_fields['last_name']['label'] );
	$address_fields['last_name']['placeholder'] = 'Last Name*';

	unset( $address_fields['company']['label'] );
	$address_fields ['company']['placeholder'] = 'Company name (optional)';

	//town/city*
	unset( $address_fields['city']['label'] );
	$address_fields ['city']['placeholder'] = 'Town/City*';

	//postcode*
	unset( $address_fields['postcode']['label'] );
	$address_fields ['postcode']['placeholder'] = 'Zip Code*';

	//phone*
	unset( $address_fields['phone']['label'] );
	$address_fields ['phone']['placeholder'] = 'Phone*';

	//email*
	unset( $address_fields['email']['label'] );
	$address_fields ['email']['placeholder'] = 'Email*';

	//address*
	$address_fields['address_1']['label']        = 'Address';
	$address_fields ['address_1']['placeholder'] = 'House number and street name*';

	//address2
	unset( $address_fields['address_2']['label'] );
	$address_fields ['address_2']['placeholder'] = 'Apartment, suite, unit etc. (optional)';

	//state
	unset( $address_fields['state']['label'] );
	$address_fields ['state']['placeholder'] = 'State/County*';

	//country
	unset( $address_fields['country']['label'] );
	$address_fields ['country']['placeholder'] = 'Country*';

	return $address_fields;
}


// change the priority of the email field to display at the top of the billing form
add_filter( 'woocommerce_billing_fields', 'ga_change_email_field_priority', 10, 1 );
function ga_change_email_field_priority( $fields ) {

	unset( $fields['billing_phone']['label'] );
	$fields['billing_phone']['placeholder'] = 'Phone*';

	unset( $fields['billing_email']['label'] );
	$fields['billing_email']['placeholder'] = 'Email*';

	$fields['billing_email']['priority'] = 1;
	return $fields;
}

// change the priority of the email field to display at the top of the shipping form
add_filter( 'woocommerce_shipping_fields', 'ga_change_shipping_email_field_priority', 10, 1 );
function ga_change_shipping_email_field_priority( $fields ) {
	$fields['shipping_email']['priority'] = 1;
	return $fields;
}

//order notes remove label and add placeholder
add_filter( 'woocommerce_enable_order_notes_field', '__return_true' );
add_filter( 'woocommerce_checkout_fields', 'ga_custom_order_notes_placeholder' );
function ga_custom_order_notes_placeholder( $fields ) {
	$fields['order']['order_comments']['label']       = '';
	$fields['order']['order_comments']['placeholder'] = 'Order notes (optional)';
	return $fields;
}

/**

 * Change return to shop link, send to shop page

 */

	add_filter( 'woocommerce_return_to_shop_redirect', 'ga_change_return_shop_url' );

function ga_change_return_shop_url() {

	return home_url() . '/shop';
}


/**
 * Function to get custom average rating and count of the product based on type of reviews (  photo, video, review )
 */
// function ga_get_custom_product_rating( $product_id ) {
// 	$args = array(
// 		'post_id' => $product_id,
// 		'status'  => 'approve',
// 		'type'    => array( 'review', 'photo', 'video' ),
// 	);

// 	$comments             = get_comments( $args );
// 	$product_review_count = count( $comments );

// 	if ( $product_review_count <= 0 ) {
// 		return; // Exit if no reviews
// 	}

// 	// Calculate average rating from comment meta
// 	$total_rating = 0;
// 	foreach ( $comments as $comment ) {
// 		$rating = get_comment_meta( $comment->comment_ID, 'rating', true );
// 		if ( $rating ) {
// 			$total_rating += floatval( $rating );
// 		}
// 	}

// 	// Round to 2 decimal places
// 	$average_rating = $product_review_count > 0 ? round( $total_rating / $product_review_count, 2 ) : 0;

// 	//return an array with average rating and review count
// 	$rating_data = array(
// 		'average_rating'       => $average_rating,
// 		'product_review_count' => $product_review_count,
// 	);

// 	return $rating_data;
// }

function ga_get_custom_product_rating( $product_id ) {
	$product = wc_get_product( $product_id );
	if ( !$product ) {
		return;
	}

	$args = array(
		'status'  => 'approve',
		'type'    => array( 'review', 'photo', 'video' ),
	);

	// Handle composite products
	if ( $product->get_type() === 'composite' ) {
		$components = $product->get_components();
		if ( !empty( $components ) ) {
			$component = reset( $components );
			$component_ids = $component->get_options();
			
			if ( !empty( $component_ids ) ) {
				$args['post_type'] = 'product';
				$args['post__in'] = $component_ids;
			}
		}
	} else {
		$args['post_id'] = $product_id;
	}

	$product_review_count = ga_get_reviews_count( $product_id );

	if ( $product_review_count <= 0 ) {
		return; // Exit if no reviews
	}

	$comments = get_comments( $args );

	// Calculate average rating from comment meta
	$total_rating = 0;
	foreach ( $comments as $comment ) {
		$rating = get_comment_meta( $comment->comment_ID, 'rating', true );
		if ( $rating ) {
			$total_rating += floatval( $rating );
		}
	}

	// Round to 2 decimal places
	$average_rating = $product_review_count > 0 ? round( $total_rating / $product_review_count, 2 ) : 0;

	//return an array with average rating and review count
	$rating_data = array(
		'average_rating'       => $average_rating,
		'product_review_count' => $product_review_count,
	);

	return $rating_data;
}


/**
 * Display product rating stars.
 *
 * @param int $product_id WooCommerce product ID.
 */
function ga_display_product_rating( $product_id ) {
	// Get approved comments of specific types for this product
	$ga_ratings = ga_get_custom_product_rating( $product_id );

	$average_rating       = isset( $ga_ratings['average_rating'] ) ? $ga_ratings['average_rating'] : 0;
	$product_review_count = isset( $ga_ratings['product_review_count'] ) ? $ga_ratings['product_review_count'] : 0;

	if ( $average_rating == 0 ) {
		return; // Exit if zero rating
	}

	// Generate a unique ID for the gradient
	$unique_id = uniqid( 'gradient_' );

	$full_star_svg = '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.0898 0.852051L13.0904 6.80595L19.6368 7.84057L14.943 12.5542L15.9921 19.1475L10.0898 16.1079L4.19061 19.1475L5.23971 12.5542L0.545898 7.84057L7.09236 6.80595L10.0898 0.852051Z" fill="#231F20" stroke="#231F20"/></svg>';

	$empty_star_svg = '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.0898 0.852051L13.0904 6.80595L19.6368 7.84057L14.943 12.5542L15.9921 19.1475L10.0898 16.1079L4.19061 19.1475L5.23971 12.5542L0.545898 7.84057L7.09236 6.80595L10.0898 0.852051Z" fill="none" stroke="#231F20"/></svg>';

	$half_star_svg = '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="' . $unique_id . '" x1="0" y1="0" x2="1" y2="0"><stop offset="50%" stop-color="#231F20" /><stop offset="50%" stop-color="transparent" /></linearGradient></defs><path d="M10.0898 0.852051L13.0904 6.80595L19.6368 7.84057L14.943 12.5542L15.9921 19.1475L10.0898 16.1079L4.19061 19.1475L5.23971 12.5542L0.545898 7.84057L7.09236 6.80595L10.0898 0.852051Z" fill="url(#' . $unique_id . ')" stroke="#231F20" stroke-width="0.5" /></svg>';
	// Initialize stars array
	$stars = array();

	// Loop through the 5 star positions
	for ( $i = 1; $i <= 5; $i++ ) {
		if ( $average_rating >= $i ) {
			// Full star
			$stars[] = 'full';
		} elseif ( $average_rating >= $i - 0.5 ) {
			// Half star
			$stars[] = 'half';
		} else {
			// Empty star
			$stars[] = 'empty';
		}
	}

	// Render stars and reviews block
	?>
	<div class="review-block">
		<div class="stars">
			<?php foreach ( $stars as $star_class ) : ?>
				<span class="star <?php echo $star_class; ?>">
					<?php
						// Use the correct SVG/icon for each class
					if ( $star_class === 'full' ) {
						echo $full_star_svg;
					} elseif ( $star_class === 'half' ) {
						echo $half_star_svg;
					} else {
						echo $empty_star_svg;
					}
					?>
				</span>
			<?php endforeach; ?>
		</div>
		<div class="total-reviews">
			<span itemprop="aggregateRating" itemscope itemtype="https://schema.org/AggregateRating">
				(<?php echo esc_html( $product_review_count ); ?>)
				<meta itemprop="reviewCount" content="<?php echo esc_attr( $product_review_count ); ?>">
				<meta itemprop="ratingValue" content="<?php echo esc_attr( $average_rating ); ?>">
			</span>
		</div>
	</div>
	<?php
}

/**
 * Changing the markup of deafult woocommerce rating on single template and repalcing with our own markup function ga_display_product_rating
 */
add_filter( 'woocommerce_product_get_rating_html', 'ga_single_display_product_rating', 10, 2 );

function ga_single_display_product_rating( $html, $product_rating ) {

	ob_start();

	// Generate a unique ID for the gradient
	$unique_id = uniqid( 'gradient_' );

	$star_svg = '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.0898 0.852051L13.0904 6.80595L19.6368 7.84057L14.943 12.5542L15.9921 19.1475L10.0898 16.1079L4.19061 19.1475L5.23971 12.5542L0.545898 7.84057L7.09236 6.80595L10.0898 0.852051Z" fill="#231F20" stroke="#231F20"/></svg>';

	$empty_star_svg = '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.0898 0.852051L13.0904 6.80595L19.6368 7.84057L14.943 12.5542L15.9921 19.1475L10.0898 16.1079L4.19061 19.1475L5.23971 12.5542L0.545898 7.84057L7.09236 6.80595L10.0898 0.852051Z" fill="none" stroke="#231F20"/></svg>';

	$half_star_svg = '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="' . $unique_id . '" x1="0" y1="0" x2="1" y2="0"><stop offset="50%" stop-color="#231F20" /><stop offset="50%" stop-color="transparent" /></linearGradient></defs><path d="M10.0898 0.852051L13.0904 6.80595L19.6368 7.84057L14.943 12.5542L15.9921 19.1475L10.0898 16.1079L4.19061 19.1475L5.23971 12.5542L0.545898 7.84057L7.09236 6.80595L10.0898 0.852051Z" fill="url(#' . $unique_id . ')" stroke="#231F20" stroke-width="0.5" /></svg>';

	$stars = array();

	for ( $i = 1; $i <= 5; $i++ ) {
		if ( $product_rating >= $i ) {
			$stars[] = 'full';
		} elseif ( $product_rating >= $i - 0.5 ) {
			$stars[] = 'half';
		} else {
			$stars[] = 'empty';
		}
	}

	?>
	<div class="review-block">
		<div class="stars">
			<?php foreach ( $stars as $star_class ) : ?>
				<span class="star <?php echo $star_class; ?>">
					<?php
					// Use the correct SVG/icon for each class
					if ( $star_class === 'full' ) {
						echo $star_svg;
					} elseif ( $star_class === 'half' ) {
						echo $half_star_svg;
					} else {
						echo $empty_star_svg;
					}
					?>
				</span>
			<?php endforeach; ?>
		</div>
	</div>
	<?php

	return ob_get_clean();
}




/**
 * Custom product category block
 */

function ga_custom_product_category( $block_content, $block ) {
	if ( $block['blockName'] !== 'woocommerce/product-category' ) {
		return $block_content;
	}

	if ( is_admin() ) {
		return $block_content;
	}

	$block_attrs = wp_parse_args(
		$block['attrs'],
		array(
			'anchor'      => '',
			'className'   => '',
			'categories'  => array(),
			'orderby'     => '',
			'rows'        => 1,
			'columns'     => 3,
			'limit'       => 3,
			'stockStatus' => array(),
		)
	);

	$query_args = apply_filters( 'ga_product_block_query_args', ga_prepare_product_query_args( $block_attrs ), $block_attrs );
	$products   = wc_get_products( $query_args );

	if ( empty( $products ) ) {
			$category_names = ! empty( $block_attrs['categories'] ) ? implode(
				', ',
				array_map(
					function ( $id ) {
						$term = get_term( $id );
						return $term ? $term->name : '';
					},
					$block_attrs['categories']
				)
			) : 'selected categories';

				return '<p>No products found in ' . esc_html( $category_names ) . '. Please adjust your filters or add products.</p>';
	}

	ob_start();
	?>
	<div class="ga-quickview-products-grid <?php echo esc_attr( $block_attrs['className'] ); ?>" id="<?php echo esc_attr( $block_attrs['anchor'] ); ?>">
			<div class="quickview-wrapper">
				<?php foreach ( $products as $product ) : ?>
					<?php echo ga_schema_product_item( $product->get_id(), '', 'medium' ); ?>
				<?php endforeach; ?>
			</div>
	</div>
	<?php
	return ob_get_clean();
}

add_filter( 'render_block', 'ga_custom_product_category', 10, 2 );

function ga_prepare_product_query_args( $attrs ) {
	$query_args = array(
		'post_type'           => 'product',
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => false,
		'orderby'             => '',
		'order'               => '',
		'meta_query'          => array(),
		'tax_query'           => array(),
		'posts_per_page'      => $attrs['limit'] ?? 3,
	);

	if ( ! empty( $attrs['categories'] ) ) {
		$categories                = array_map( 'absint', $attrs['categories'] );
		$query_args['tax_query'][] = array(
			'taxonomy' => 'product_cat',
			'terms'    => $categories,
			'field'    => 'term_id',
			'operator' => 'IN',
		);
	}

	if ( isset( $attrs['orderby'] ) ) {
		switch ( $attrs['orderby'] ) {
			case 'price_desc':
				$query_args['orderby'] = 'price';
				$query_args['order']   = 'DESC';
				break;
			case 'price_asc':
				$query_args['orderby'] = 'price';
				$query_args['order']   = 'ASC';
				break;
			case 'date':
				$query_args['orderby'] = 'date';
				$query_args['order']   = 'DESC';
				break;
			default:
				$query_args['orderby'] = $attrs['orderby'];
		}
	}

	if ( isset( $attrs['stockStatus'] ) ) {
		$query_args['meta_query'][] = array(
			'key'     => '_stock_status',
			'value'   => array_merge( array( '' ), $attrs['stockStatus'] ),
			'compare' => 'IN',
		);
	}

	return $query_args;
}

