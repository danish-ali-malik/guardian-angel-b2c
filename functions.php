<?php
/**
 * Guardian Angel functions and definitions
 *
 * @package Guardian_Angel
 */


if ( ! defined( 'GUARDIAN_ANGEL_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( 'GUARDIAN_ANGEL_VERSION', '1.0.0' );
}


/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 *  Scripts and styles.
 */

require get_template_directory() . '/inc/scripts-and-styles.php';

/**
 *  vimeo module.
 *  inc/vimeo-module.php
 */

require get_template_directory() . '/inc/vimeo-module.php';

/**
 * Guardian Angel settings page in WordPress admin settings menu.
 * inc/ga-settings.php
 */

require get_template_directory() . '/inc/ga-settings.php';

/**
 * Guardian Angel custom meta boxes.
 * inc/ga-metaboxes.php
 */

require get_template_directory() . '/inc/ga-metaboxes.php';

/**
 * Guardian Angel Ajax files.
 * inc/ga-ajax-files/shop-all-products.php
 */

require get_template_directory() . '/inc/ga-ajax-files/shop-all-products.php';


/**
 * GGuardian angel cstom woo commerce filter hooks
 * inc/ga-woocommerce-filters.php
 */

require get_template_directory() . '/inc/ga-woocommerce-filters.php';

/**
 * Guardian Angel Algolia search module.
 * inc/algolia-search-module.php
 */
// require get_template_directory() . '/inc/algolia-search-module.php';

/**
 * Guardian Angel image optimization.
 * compress images on upload, removeing exif data and type lossless
 * making formats from jpg/jpeg//png to webp
 * php extension Imagick is required
 * inc/ga-image-optimization.php
 */
require get_template_directory() . '/inc/ga-image-optimization.php';


/**
 * Guardian Angel custom shortcodes.
 * inc/ga-shortcodes.php
 * 1- [ga_user_registration] //display user set password form
 */
require get_template_directory() . '/inc/ga-shortcodes.php';

/**
 * Guardian Angel custom woocommerce reviews tab.
 * inc/ga-woocommerce-reviews-tab.php
 */
require get_template_directory() . '/inc/ga-woocommerce-reviews-tab.php';


/**
 * Guardian Angel Custom Vimeo Showcases Acf field
 * Root folder: inc\acf-vimeo-showcases-field\acf-vimeo-showcases\init.php
 */

require get_template_directory() . '/inc/acf-vimeo-showcases-field/acf-vimeo-showcases/init.php';


/**
 * Guardian Angel old website files
 * Root folder: inc\old-website-files
 * 1- inc\old-website-files\old-functions.php
 */

require get_template_directory() . '/old-website-files/old-functions.php';


/**
 * Guardian Angel old website files
 * Root folder: inc\old-website-files
 * 1- inc\old-website-files\old-functions.php
 */

require get_template_directory() . '/old-website-files/ab-tests.php';


/*
 * Registering ACF blocks
 * Root folder: /inc/acf-blocks/
 */

add_action( 'init', 'guardian_angel_acf_init_block_types' );

function guardian_angel_acf_init_block_types() {
	register_block_type( __DIR__ . '/inc/acf-blocks/sliders' );
	register_block_type( __DIR__ . '/inc/acf-blocks/ga-vimeo' );
	register_block_type( __DIR__ . '/inc/acf-blocks/ga-all-products' );
	register_block_type( __DIR__ . '/inc/acf-blocks/ga-products-grid' );
	register_block_type( __DIR__ . '/inc/acf-blocks/ga-forms' );
	register_block_type( __DIR__ . '/inc/acf-blocks/ga-scoial-sharing' );
	register_block_type( __DIR__ . '/inc/acf-blocks/ga-resources-videos' );
	register_block_type( __DIR__ . '/inc/acf-blocks/ga-posts-by-category' );
}

/**
 * Guardian Angel Custom Gutenberg Blocks
 * Root folder: /inc/gutenberg-blocks/
 */

add_action( 'init', 'guardian_angel_register_gutenberg_blocks' );

function guardian_angel_register_gutenberg_blocks() {
	register_block_type( __DIR__ . '/inc/gutenberg-blocks/ga-dynamic-background/build' );
	register_block_type( __DIR__ . '/inc/gutenberg-blocks/ga-buttons-link/build' );
	register_block_type( __DIR__ . '/inc/gutenberg-blocks/ga-accordion/build' );
	register_block_type( __DIR__ . '/inc/gutenberg-blocks/ga-innerblocks/build' );
	register_block_type( __DIR__ . '/inc/gutenberg-blocks/ga-tooltip/build' );
	register_block_type( __DIR__ . '/inc/gutenberg-blocks/ga-slider-tooltip/build' );
	register_block_type( __DIR__ . '/inc/gutenberg-blocks/ga-slider-slide/build' );
}


/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function guardian_angel_setup() {
	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 * If you're building a theme based on Guardian Angel, use a find and replace
	 * to change 'guardian-angel' to the name of your theme in all the template files.
	 */
	load_theme_textdomain( 'guardian-angel', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	add_theme_support( 'disable-custom-colors' );

	// Add support for custom color scheme.

	$transparent = 'rgba(0, 0, 0, 0)';
	$ga_white    = '#fff';
	$ga_black    = '#231F20';
	$ga_crismon  = '#CC2027';
	$ga_red      = '#900000';
	$ga_grey5    = '#F1F2F2';
	$ga_grey20   = '#D1D3D4';
	$ga_grey75   = '#636466';
	$ga_grey90   = '#414042';

	add_theme_support(
		'editor-color-palette',
		array(
			array(
				'name'  => esc_html__( 'Black', 'guardian-angel' ),
				'slug'  => 'ga_black',
				'color' => $ga_black,
			),
			array(
				'name'  => esc_html__( 'White', 'guardian-angel' ),
				'slug'  => 'ga_white',
				'color' => $ga_white,
			),
			array(
				'name'  => esc_html__( 'Crismon', 'guardian-angel' ),
				'slug'  => 'ga_crismon',
				'color' => $ga_crismon,
			),
			array(
				'name'  => esc_html__( 'Red', 'guardian-angel' ),
				'slug'  => 'ga_red',
				'color' => $ga_red,
			),
			array(
				'name'  => esc_html__( 'Grey 5', 'guardian-angel' ),
				'slug'  => 'ga_grey5',
				'color' => $ga_grey5,
			),
			array(
				'name'  => esc_html__( 'Grey 20', 'guardian-angel' ),
				'slug'  => 'ga_grey20',
				'color' => $ga_grey20,
			),
			array(
				'name'  => esc_html__( 'Grey 75', 'guardian-angel' ),
				'slug'  => 'ga_grey75',
				'color' => $ga_grey75,
			),
			array(
				'name'  => esc_html__( 'Grey 90', 'guardian-angel' ),
				'slug'  => 'ga_grey90',
				'color' => $ga_grey90,
			),
			array(
				'name'  => esc_html__( 'Transparent', 'guardian-angel' ),
				'slug'  => 'ga_transparent',
				'color' => $transparent,
			),

		)
	);

	/*
	 * Let WordPress manage the document title.
	 * By adding theme support, we declare that this theme does not use a
	 * hard-coded <title> tag in the document head, and expect WordPress to
	 * provide it for us.
	 */
	add_theme_support( 'title-tag' );

	add_theme_support( 'woocommerce' );

	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	 */
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'primaryMenu'        => esc_html__( 'Header', 'guardian-angel' ),
			'footerMenu'         => esc_html__( 'Footer', 'guardian-angel' ),
			'galoggedinuserMenu' => esc_html__( 'Header Menu for Logged-In Users', 'guardian-angel' ),
			'gasearchMenu'       => esc_html__( 'Search Menu', 'guardian-angel' ),
		)
	);

	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	// Load regular editor styles into the new block-based editor.
	add_theme_support( 'editor-styles' );

	// Load default block styles.
	add_theme_support( 'wp-block-styles' );
}
add_action( 'after_setup_theme', 'guardian_angel_setup' );


/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function guardian_angel_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'guardian_angel_content_width', 640 );
}
add_action( 'after_setup_theme', 'guardian_angel_content_width', 0 );


/**
 * Registering custom block category in Gutenberg editor named as Guardian Angel
 */

function guardian_angel_block_category( $categories ) {
	return array_merge(
		array(
			array(
				'slug'  => 'guardian-angel',
				'title' => __( 'Guardian Angel', 'guardian-angel' ),
			),
		),
		$categories
	);
}

add_filter( 'block_categories_all', 'guardian_angel_block_category' );



	// Add the action to modify the search query
add_action( 'pre_get_posts', 'ga_exclude_products_from_search' );

function ga_exclude_products_from_search( $query ) {
	// Check if it's the main query and a frontend search
	if ( $query->is_search() && $query->is_main_query() && ! is_admin() ) {
		// Exclude 'product' post type from the search results
		$query->set( 'post_type', array( 'post', 'page' ) ); // Add any other post types you want to include here
	}
}


function ga_schema_product_item( $product_id, $function_class = '', $thumbnail_size = 'medium' ) {
	// Get the product object
	$product = wc_get_product( $product_id );
	if ( ! $product ) {
		return; // Exit if the product doesn't exist
	}

	// Extract necessary data
	$product_url          = get_permalink( $product_id );
	$product_name         = get_the_title( $product_id );
	$product_description  = wp_trim_words( get_the_excerpt( $product_id ), 20 );
	$product_thumbnail    = get_the_post_thumbnail(
		$product_id,
		$thumbnail_size,
		array(
			'decoding' => 'async',
			'alt'      => $product_name,
		)
	);
	$product_currency     = get_woocommerce_currency();
	$product_availability = $product->is_in_stock() ? 'InStock' : 'OutOfStock';
	$btn_class            = 'ga_product_item_btn';

	ob_start();
	?>

	<div class="ga_product_item <?php echo esc_attr( $function_class ); ?>" itemscope itemtype="https://schema.org/Product">
		<div class="ga_product_item_content">

			<?php
			if ( $product->is_on_sale() ) {
				echo '<div class="ga_product-sale-badge"><span class="onsale">' . esc_html__( 'Sale', 'guardian-angel' ) . '</span></div>';
			}
			?>

			<div class="ga_product_item_img" itemprop="image">
				<?php echo $product_thumbnail; ?>
			</div>

			<h4 class="ga_product_item_title" itemprop="name" >
				<?php echo esc_html( $product_name ); ?>
			</h4>

			<p class="ga_product_item_description" itemprop="description"><?php echo esc_html( $product_description ); ?></p>


			<?php echo ga_display_product_rating( $product_id ); ?>

			<p class="ga_product_item_price" itemprop="offers" itemscope itemtype="https://schema.org/Offer">
				<?php if ( ! $product->is_in_stock() ) : ?>
					<span class="ga_product_item_sold_out" itemprop="availability" content="https://schema.org/OutOfStock">Out of Stock</span>
				<?php else : ?>
					<span itemprop="priceCurrency" content="<?php echo esc_attr( $product_currency ); ?>"></span>
					<span class="ga_product_item_price_html" itemprop="price">
						<?php echo $product->get_price_html(); ?>
					</span>
					<link itemprop="availability" href="https://schema.org/<?php echo esc_attr( $product_availability ); ?>">
				<?php endif; ?>
			</p>

			<div class="btn-wrapper">
				<div class="ga_product_item_link quickview-trigger">
					<button class="btn btn-black-border <?php echo esc_attr( $btn_class ); ?>">
					Quick View
					</button>
				</div>
				<div class="ga_product_item_link add_to_cart_button">
					<?php if ( $product->is_in_stock() ) { ?>
						<?php echo ga_custom_ajax_add_to_cart_form( $product_id ); ?>
					<?php } else { ?>
						<p>Out of stock</p>
					<?php } ?>
				</div>

			</div>

		</div>
		<!-- Quick View Popup -->
		<div class="popup-overlay" style="display: none"></div>
		<div class="quick-view-popup" style="display: none;">
			<div class="quick-view-popup__header">
				<h4 class="quick-view-popup__title h4"><?php echo esc_html( $product_name ); ?></h4>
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
						echo guardian_angel_single_product_image_with_thumbnails( $product_id );
						?>
					</div>

				<?php
				$sku = $product->get_sku();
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
					echo ga_display_product_rating( $product_id );
				?>

				<p class="quick-view-popup__description">
					<?php echo esc_html( $product_description ); ?>
				</p>

				<div class="quick-view-popup__price">
					<?php echo $product->get_price_html(); ?>
				</div>

			</div>

			<div class="quick-view-popup__add-to-cart">

				<div class="see-details">
					<a href="<?php echo get_permalink( $product_id ); ?>" class="anchor">See Full Details</a>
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

					<?php if ( $product->is_in_stock() ) { ?>
						<?php echo ga_custom_ajax_add_to_cart_form( $product_id ); ?>
					<?php } else { ?>
						<p>Out of stock</p>
					<?php } ?>
				</div>

			</div>
		</div>
	</div>

	<?php
	return ob_get_clean();
}


function ga_custom_ajax_add_to_cart_form( $product_id ) {
	$product = wc_get_product( $product_id );

	if ( ! $product ) {
		return '';
	}

	ob_start();

	if ( $product->is_type( 'variable' ) ) {
		// For variable products, show "Shop Now" button that links to product page
		?>
		<a href="<?php echo get_permalink( $product_id ); ?>" class="btn btn-black-border">
			Shop Now
		</a>
		<?php
	} else {
		?>
		<form class="cart" action="<?php echo get_permalink( $product_id ); ?>" method="post" enctype='multipart/form-data'>
			<button type="submit" name="add-to-cart" value="<?php echo esc_attr( $product_id ); ?>" class="single_add_to_cart_button btn btn-black-border add_to_cart_button">
				Add to Cart
				<span class="spinner" style="display: none;">
					<svg viewBox="-25 -25 50 50" width="18">
						<circle r="20" fill="none" stroke="#231f20" stroke-width="5" stroke-dasharray="31 31">
							<animateTransform attributeName="transform" type="rotate" by="360" dur=".8s" repeatCount="indefinite"/>
						</circle>
					</svg>
				</span>
				<span class="tick-icon" style="display: none;">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18px" height="18px">
						<path d="M 19.28125 5.28125 L 9 15.5625 L 4.71875 11.28125 L 3.28125 12.71875 L 8.28125 17.71875 L 9 18.40625 L 9.71875 17.71875 L 20.71875 6.71875 Z"/>
					</svg>
				</span>
			</button>
		</form>
		<?php
	}

	return ob_get_clean();
}


function ga_block_dealer_login( $validation_error, $username, $password ) {
	// Get user by username or email
	$user = get_user_by( 'login', $username );
	if ( ! $user ) {
		$user = get_user_by( 'email', $username );
	}

	// Ensure we have a valid user
	if ( $user instanceof WP_User ) {
		$current_blog_id = get_current_blog_id(); // Get current site ID
		$user_caps       = get_user_meta( $user->ID, 'wp_2_capabilities', true ); // Get user capabilities

		//if blog id is 1, then we are on the main site and we need to check for the dealer role
		if ( $current_blog_id == 1 && (
			( isset( $user_caps['dealer'] ) && $user_caps['dealer'] == 1 ) ||
			( isset( $user_caps['distributor'] ) && $user_caps['distributor'] == 1 )
		) ) {
			// Block login and add error notice
			$validation_error->add( 'dealer_login_blocked', __( ' We have moved the dealer portal. Visit the <a class="ga-login-error" href="https://dealers.guardianangeldevices.com/my-account/">Dealers Portal</a> to login.', 'woocommerce' ) );

			// Prevent further login processing
			return $validation_error;
		}
	}

	return $validation_error; // Return error if other validations exist
}

// Hook into WooCommerce login validation to check for dealers
add_filter( 'woocommerce_process_login_errors', 'ga_block_dealer_login', 10, 3 );


function ga_check_dealer_authentication( $user, $username, $password ) {
	// Ensure we have a valid user object
	if ( $user instanceof WP_User ) {
		$current_blog_id = get_current_blog_id(); // Get current site ID
		$user_caps       = get_user_meta( $user->ID, 'wp_2_capabilities', true ); // Get user capabilities

		// If blog id is 1 (main site) and user is dealer/distributor, redirect to dealer portal
		if ( $current_blog_id == 1 && (
			( isset( $user_caps['dealer'] ) && $user_caps['dealer'] == 1 ) ||
			( isset( $user_caps['distributor'] ) && $user_caps['distributor'] == 1 )
		) ) {
			// Set dealer portal URL
			$dealer_portal_url = 'https://dealers.guardianangeldevices.com/my-account/';

			// Redirect before login completes
			wp_safe_redirect( $dealer_portal_url );
			exit();
		}
	}

	return $user; // Return user object if no redirect happens
}

// Hook into both WordPress and WooCommerce authentication
add_filter( 'authenticate', 'ga_check_dealer_authentication', 30, 3 );


// Hook into WooCommerce Checkout to "Default" Terms and Conditions checkbox to "checked"
add_filter( 'woocommerce_terms_is_checked_default', '__return_true' );

/**
 *      Register Guest Users @ WooCommerce Checkout
 */

add_action( 'woocommerce_thankyou', 'bbloomer_register_guests', 9999 );

function bbloomer_register_guests( $order_id ) {
	$order = wc_get_order( $order_id );
	$email = $order->get_billing_email();
	if ( ! email_exists( $email ) && ! username_exists( $email ) ) {
		$customer_id = wc_create_new_customer(
			$email,
			'',
			'',
			array(
				'first_name' => $order->get_billing_first_name(),
				'last_name'  => $order->get_billing_last_name(),
			)
		);
		if ( is_wp_error( $customer_id ) ) {
			throw new Exception( $customer_id->get_error_message() );
		}
		wc_update_new_customer_past_orders( $customer_id );
		wc_set_customer_auth_cookie( $customer_id );
	} else {
		$user = get_user_by( 'email', $email );
		wc_update_new_customer_past_orders( $user->ID );
	}
}


/**
 * Add a custom field to the order when status changes to completed
 */

function ga_add_custom_field_after_shipping( $order_id, $old_status, $new_status ) {
	// Only proceed if the new status is 'completed'
	if ( $new_status !== 'completed' ) {
		return;
	}

	// Get the order object using HPOS compatible method
	$order = wc_get_order( $order_id );

	if ( ! $order ) {
		return;
	}

	// Get tracking details using HPOS compatible method
	$tracking_items = $order->get_meta( '_wc_shipment_tracking_items' );

	if ( empty( $tracking_items ) || ! is_array( $tracking_items ) ) {
		return; // No tracking data found
	}

	// Loop through tracking items (if multiple exist)
	foreach ( $tracking_items as $tracking ) {
		if ( ! empty( $tracking['date_shipped'] ) ) {
			// Convert timestamp to a formatted date
			$ship_date = date( 'Y-m-d', $tracking['date_shipped'] );

			// Calculate "Ship Date + 30 days"
			$future_date = date( 'Y-m-d', strtotime( $ship_date . ' +30 days' ) );

			// Save the calculated date using HPOS compatible method
			$order->update_meta_data( '_ga_quickBooks_due_date', $future_date );
			$order->save();

			break; // Stop after the first tracking entry
		}
	}
}

// Hook into WooCommerce order status changes
add_action( 'woocommerce_order_status_changed', 'ga_add_custom_field_after_shipping', 10, 3 );

/**
 * Registering a new woocoomerce custom order status "Returned" it will show on both HPOS and CPT classic odrders
 */

function ga_register_returned_order_status() {
	register_post_status(
		'wc-returned',
		array(
			'label'                     => 'Returned',
			'public'                    => true,
			'exclude_from_search'       => false,
			'show_in_admin_all_list'    => true,
			'show_in_admin_status_list' => true,
			'label_count'               => _n_noop( 'Returned <span class="count">(%s)</span>', 'Returned <span class="count">(%s)</span>' ),
		)
	);
}

add_action( 'init', 'ga_register_returned_order_status' );

/**
 * Add the "Returned" status to the list of order statuses
 */

function ga_add_returned_order_status( $order_statuses ) {
	$order_statuses['wc-returned'] = 'Returned';
	return $order_statuses;
}

add_filter( 'wc_order_statuses', 'ga_add_returned_order_status' );


add_action( 'handle_bulk_actions-edit-shop_order', 'ga_bulk_process_custom_status', 20, 3 );
add_action( 'handle_bulk_actions-woocommerce_page_wc-orders', 'ga_bulk_process_custom_status', 20, 3 );

function ga_bulk_process_custom_status( $redirect, $doaction, $object_ids ) {

	if ( 'mark_returned' === $doaction ) {

		// change status of every selected order
		foreach ( $object_ids as $order_id ) {
			$order = wc_get_order( $order_id );
			$order->update_status( 'wc-returned' );
		}

		// do not forget to add query args to URL because we will show notices later
		$redirect = add_query_arg(
			array(
				'bulk_action' => 'marked_returned',
				'changed'     => count( $object_ids ),
			),
			$redirect
		);

	}

	return $redirect;
}

// Add "Mark as Returned" to bulk actions dropdown
function ga_add_returned_bulk_actions( $bulk_actions ) {
	$bulk_actions['mark_returned'] = 'Change status to Returned';
	return $bulk_actions;
}
add_filter( 'bulk_actions-edit-shop_order', 'ga_add_returned_bulk_actions' );
add_filter( 'bulk_actions-woocommerce_page_wc-orders', 'ga_add_returned_bulk_actions' );

