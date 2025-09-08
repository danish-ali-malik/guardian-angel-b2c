<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Guardian_Angel
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<?php wp_head();

	/**
	 * Guardian Angel old website files
	 * Root folder: inc\old-website-files
	 * 1- inc\old-website-files\old-header.php
	 */

	require get_template_directory() . '/old-website-files/old-header.php';
	?>


	<style>
	/* Checkout - START */
	.wc-block-components-product-metadata__description {
	    display: none;
	}
	/*Checkout - END */

	/* Component - Start */
	.composite_wrap .quantity {
	    display: none;
	}
	.summary.entry-summary > .price {
	    display: none;
	}
	span.component-popup-title a {
	    font-size: 1.1em;
	}
	.single.modern-layout .clear_component_options, .single.grouped-layout .clear_component_options {
	    position: absolute;
	    right: 0px;
	    font-size: 1.3em;
	    color: #222222;
	}
	.product-type-composite .device_series {
	    display: none !important;
	}
	.component_summary .product.content.summary_content.populated.cart {
	    /* margin: 0 auto; */
	    width: 100%;
	    padding: 0px;
	}
	#tab-ms_whats_included_tab .ms-acc-content span {
	    font-size: 0px;
	    display: block;
	    line-height: 0px;
	    border-bottom: 2px solid #eaeaea;
	    margin: 5px 0px 4px 0px;
	}

	#tab-ms_whats_included_tab .ms-acc-content strong, .select2-results__option .ms-desc strong {
	    font-weight: normal;
	}
	.composite-grouped-layout .single-modern-layout .component_options .select2-container .select2-selection, .composite_button .quantity .input-text {
	    border: 1px solid #231f20 !important;
	    background: #fff !important;
	}

	/* Component - End */

	.product-type-composite .onsale {
	    display: none !important;
	}

	 .stars {
	    display: block !important;
	    float: left;
	}
	.star-rating-count {
	    font-size: 0.82em;
	    width: 45%;
	    top: -2px;
	    position: relative;
	    font-weight: 400;
	    left: 6px;
	}
	.woocommerce .star-rating span {
	    overflow: hidden;
	    float: left;
	    top: 0;
	    left: 0;
	    position: absolute;
	    padding-top: 1.5em;
	}


	/* Customer Stories (PDP) - Start */
	.woocommerce div.product .woocommerce-product-rating{
		    font-size: 1.4em;
	}

	/* Customer Stories (PDP) - Start */

	/* Search & Shop - Start */
	.archive.woocommerce ul.products li.product{
		justify-content: flex-start;
	}
	.woocommerce ul.products li.product .price {
	    clear: both;
	}
	/*Helps all product titles match  t same height */

	.woocommerce ul.products li.product a img{
		    margin: 0 0 0em;
	}
	.archive.woocommerce ul.products li.product .woocommerce-loop-product__title{
		    font-size: 40px;
	    line-height: 40px;
	}

	.device_series {
	    color: #515151;
	}
	.device_container.swatch-count-2 .device_swatch{
		height:50%

	}
	.device_container.swatch-count-1 .device_swatch{
		height:100%

	}
	.device_container.swatch-count-5 .device_swatch:first-child, .device_container.swatch-count-5 .device_swatch:nth-child(2), .device_container.swatch-count-5 .device_swatch:nth-child(3), .device_container.swatch-count-5 .device_swatch:nth-child(4){
			height:50%
	}
	.product:hover .device_swatch{
		 opacity: 1.0;
	}
	.device_swatch {
		width: 50%;
	    float: left;
	}
	.archive.woocommerce ul.products li.product .woocommerce-loop-product__title {
	    clear: both;
	}


	/* Updated Swatch Styling */

	.btn-bg{
		background-image: linear-gradient(270deg, rgb(35, 31, 32) 50%, rgb(144, 0, 0) 0px);
	}
	.product-swatches .top-block .right-block .ga-all-product-clear-filters {
	    background-color: #eaeaea;
	}
	.search-signup form .search-submit{
	background-image: linear-gradient(270deg, rgb(35, 31, 32) 50%, rgb(204, 33, 39) 0px);
	}

	/* Search  - End */


	</style>

	<style>
/* Shop */
#ga-all-products-load-more {
    width: 50%;
    font-size: 1.1em;
    font-weight: bold;
    background: #231f20;
    color: #fff;
}
/* Login Tweaks */
	a.ga-login-error {
	    color: #cc2127;
	    font-weight: bold;
	}

	/* Out of stock Tweaks */
	.woocommerce .product .entry-summary .woocommerce_waitlist {
    font-weight: bold;
    font-size: 1em;
}
	.woocommerce div.product p.stock.out-of-stock {
	    font-size: 20px;
	    font-weight: bold;
	    border-bottom: 1px solid #ccc;
	    padding-bottom: 13px;
			color: #606060;
	}

	.outofstock klarna-placement {
    display: none;
}
	/* Product Waitlist / Out of stock signup. - 02/24/25 - et */
	.wcwl_intro p {
	    margin-top: 11px;
	    font-size: 18px;
	    font-weight: 600;
			color: #cc2127;
	}
	.wcwl_email {
	    background: #fff;
	    width: 100%;
	    margin: 12px 0px 6px 0px;
	    border: 2px solid #231f20;
	}


	/* Product Video Gallery Tweaks - 02/24/25 - et */
.woocommerce div.product div img.video-thumbnail {
	background: #000;
}

	/* Reviews Tweaks - 02/24/25 - et */

		.ga-cr-reviews-content-wrapper .ga-cr-section-4 .mentioned-reviews .filter-wrapper {
	    border-bottom: 1px solid #f1f2f2;
	    margin-bottom: 15px;
	    padding-bottom: 8px;
	}
	.ga-cr-reviews-content-wrapper .ga-cr-section-4 .mentioned-reviews .mentioned-filter span {
		  font-weight: 500;
	    background: #f1f2f2;
	    padding: 3px;
	}
	.ga-cr-reviews-content-wrapper .ga-cr-section-4 .mentioned-reviews .filter-wrapper .clear-mention-filter .cross-icon path {
    stroke: #000;
	}
	.ga-cr-section-3 .ga-cr-carousel-wrapper {
	    display: none;
	}
	.ga-questions-see-all {
	    display: none;
	}

	.ga-cr-reviews-content-wrapper .ga-cr-section-1 .ga-cr-stars .star-rating-value, .ga-cr-reviews-content-wrapper .ga-cr-section-1 .total-ratings {
	    font-size: 18px;
	    line-height: 20px;
	    font-weight: 600;
	}
	.ga-cr-reviews-content-wrapper .ga-cr-section-1 .ga-cr-stars .star-rating-value{margin-left: 20px;}

	.ga-cr-reviews-content-wrapper .ga-review-by-feature .ga-review-by-feature-average {
	    margin-left: 16px;
	    font-size: 15px;
	    line-height: 23px;
	    font-weight: 600;
	    color: #414042;
	}

	.ga-cr-reviews-content-wrapper .ga-review-by-feature .ga-review-by-feature-item .ga-review-by-feature-label {
	    font-size: 15px;
	    font-weight: 600;
	    color: #636466;
	}

	.ga-review-this-product h4 {
	    font-size: 36px;
	}
	.ga-review-this-product p {
	    color: #636466;
	}
	.stars {
	    color: #b64239;
	}
	.ga-cr-rating .star svg {
	    width: 23px;
	    height: 21px;
	}
	.ga-cr-rating .star svg path, #ga_cr_reviews_content .star svg path{
	    fill: #bc3430;
	    stroke: #bc3430;
	}

	.right-question-section h4 {
	    font-size: 36px;
	    color: #414042;
	}
	p.ga-question-reply {
	    font-size: 16px;
	    padding: 5px 14px 0px 18px;
	}
	.ga-cr-reviews-content-wrapper .right-question-section .ga-question .ga-question-author {
	    color: #636466;
	}

	.ga-cr-reviews-content-wrapper .ga_cr_review h5 {
	    margin-bottom: 10px;
	    font-family: articulat-cf, sans-serif;
	    font-size: 24px;
	}
	p.ga_cr_review_description.font-demi {
	    line-height: normal;
	}

	#ga_cr_video_reviews_carousel .s2-title-headline {
	    font-weight: 600;
	    color: #414042;
	    font-size: 15px;
	}
	#ga_cr_video_reviews_carousel span.s2-title-name {
    font-weight: 600;
    color: #414042;
    font-size: 14px;
    line-height: normal;
}
.ga-cr-reviews-content-wrapper .ga-video-reviews-carousel .f-carousel__slide{
			height: 200px;
}
.ga-cr-reviews-content-wrapper .btn-block button {
    background: #bc3430;
    width: 100% !important;
    font-size: 23px;
    padding: 15px 30px;
    color: #fff;
		font-weight: bold;
		    flex-wrap: nowrap;
}
.ga-cr-reviews-content-wrapper .ga-cr-section-2 .ga-cr-video-carousel-wrapper {
    height: 400px;
}
	</style>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
	<div id="page" class="site">

		<?php
		$menu_items   = array();
		$top_bar_text = '';

		$locations = get_nav_menu_locations();

		if ( isset( $locations['primaryMenu'] ) ) {
			// Default menu is the primary menu
			$ga_menu = wp_get_nav_menu_object( $locations['primaryMenu'] );

			// Check if the user is logged in and if the logged-in menu location exists
			if ( is_user_logged_in() && isset( $locations['galoggedinuserMenu'] ) ) {
				// Fetch the logged-in menu
				$ga_loggedin_menu = wp_get_nav_menu_object( $locations['galoggedinuserMenu'] );

				// Get the ACF field for 'show_menu_to_logged_in_user' from the logged-in menu
				$primary_menu_acf_field = get_field( 'show_menu_to_logged_in_user', $ga_loggedin_menu );

				// Switch to the logged-in menu if the ACF field is checked ('yes') and the menu is valid
				if ( $primary_menu_acf_field === 'yes' && $ga_loggedin_menu instanceof WP_Term ) {
					$ga_menu = $ga_loggedin_menu;
				}
			}

			// Fetch menu items for the selected menu
			$menu_items = ! empty( $ga_menu->term_id ) ? wp_get_nav_menu_items( $ga_menu->term_id ) : array();
		} else {
			// Handle case where no menu is assigned to 'primaryMenu'
			$menu_items = array();
		}



		if ( isset( $ga_menu ) ) {
			$top_bar_text = get_field( 'top_bar_text', $ga_menu );
			$top_bar_text = apply_filters( 'the_content', $top_bar_text );
		}

		?>

		<header id="masthead" class="ga-search-and-popup">
			<div class="top-bar">
				<div class="container">
					<div class="bar-wrapper">

						<div class="top-bar-text copy-sm">
							<?php echo isset( $top_bar_text ) ? $top_bar_text : ''; ?>
						</div>

						<div class="top-bar-search-form">
							<div class="form-container">
								<label>
									<span class="screen-reader-text">Search for:</span>
									<input readonly type="search" class="search-field" placeholder="Search" value="<?php echo get_search_query(); ?>" name="s">
								</label>
								<button type="submit" class="search-submit">
								<svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
									<g clip-path="url(#clip0_99_501)">
									<path d="M17.93 17.3498C19.39 15.6798 20.29 13.4898 20.29 11.0998C20.29 5.84984 16.03 1.58984 10.78 1.58984C5.53003 1.58984 1.28003 5.84984 1.28003 11.0998C1.28003 16.3498 5.54003 20.6098 10.79 20.6098C13.64 20.6098 16.2 19.3498 17.94 17.3598" stroke="#231F20" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
									<path d="M25.9999 24.4096L17.9299 17.3496" stroke="#231F20" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
									</g>
									<defs>
									<clipPath id="clip0_99_501">
									<rect width="26.72" height="24.82" fill="white" transform="translate(0.280029 0.589844)"/>
									</clipPath>
									</defs>
								</svg>
								</button>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="form-container-pop-up">
				<div class="container">
					<div class="search-form">
						<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
							<div class="form-container">
								<label>
									<span class="screen-reader-text">Search for:</span>
									<input type="search" class="search-field" placeholder="Search Topic" value="<?php echo get_search_query(); ?>" name="s">
								</label>
								<button type="submit" class="search-submit-pop-up btn btn-bg">
									Search
								</button>
							</div>
						</form>
						<span class="close-icon">
							<svg width="23" height="26" viewBox="0 0 20 19" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M2.02942 1.01465L19 17.9852" stroke="#231F20" stroke-width="2" stroke-linecap="round"/>
								<path d="M1.32239 17.9854L18.2929 1.01479" stroke="#231F20" stroke-width="2" stroke-linecap="round"/>
							</svg>
						</span>
					</div>
					<div class="search-default-content">
						<?php
						$search_products     = array();
						$products_categories = array();
						if ( isset( $locations['gasearchMenu'] ) ) {
							$search_menu_name  = wp_get_nav_menu_object( $locations['gasearchMenu'] );
							$search_menu_items = wp_get_nav_menu_items( $search_menu_name );

							// Check if the menu has items
							if ( $search_menu_items ) {
								foreach ( $search_menu_items as $menu_item ) {
									// Retrieve the custom field value
									$search_menu_show_in = get_field( 'search_menu_show_in', $menu_item->ID );

									// Filter for "Popular Right Now" products
									if ( $search_menu_show_in == 'popular_right_now' ) {
										$product = wc_get_product( $menu_item->object_id );
										if ( $product && $product instanceof WC_Product ) {
											$search_products[] = $product;
										}
									}

									// Filter for "Shop and Compare" categories
									if ( $search_menu_show_in == 'product_categories' ) {
										// Retrieve WooCommerce product category
										$category = get_term( $menu_item->object_id, 'product_cat' );
										if ( $category && ! is_wp_error( $category ) ) {
											$products_categories[] = $category;
										}
									}
								}
							}
						}
						?>

						<!-- Display "Popular Right Now" Products -->
						<div class="popular-products">
							<h5>Popular Products</h5>
							<?php if ( ! empty( $search_products ) ) : ?>
								<?php foreach ( $search_products as $product ) : ?>
									<div class="product">
										<a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>">
											<?php echo $product->get_image( 'woocommerce_gallery_thumbnail' ); ?>
											<div class="content-block">
												<p class="copy-lg"><?php echo esc_html( $product->get_name() ); ?></p>
												<p class="price"><?php echo $product->get_price_html(); ?></p>
											</div>
										</a>
									</div>
								<?php endforeach; ?>
							<?php else : ?>
								<p>No popular products available.</p>
							<?php endif; ?>
						</div>

						<!-- Display "Shop and Compare" Categories -->
						<div class="shop-and-compare-pages">
							<h5>Product Categories</h5>
							<?php if ( ! empty( $products_categories ) ) : ?>
								<?php foreach ( $products_categories as $category ) : ?>
									<div class="page">
										<a href="<?php echo esc_url( get_term_link( $category ) ); ?>">
											<p class="copy-lg"><?php echo esc_html( $category->name ); ?></p>
										</a>
									</div>
								<?php endforeach; ?>
							<?php else : ?>
								<p>No product categories available.</p>
							<?php endif; ?>
						</div>
					</div>

				</div>
			</div>
			<div class="site-header">
				<div class="container">
					<div class="header-wrapper">
						<div class="site-logo logo-no-checkout">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
								<?php
									$custom_logo_id = get_theme_mod( 'custom_logo' );
									$logo           = wp_get_attachment_image_src( $custom_logo_id, 'full' );
								if ( has_custom_logo() ) {
									echo '<img src="' . esc_url( $logo[0] ) . '" alt="' . get_bloginfo( 'name' ) . '">';
								} else {
									echo '<span>' . get_bloginfo( 'name' ) . '</span>';
								}
								?>
							</a>
						</div>
						<div class="site-logo logo-checkout" style="display:none">
							<a href="/cart?from-checkout=1" rel="cart">
								<?php
									$custom_logo_id = get_theme_mod( 'custom_logo' );
									$logo           = wp_get_attachment_image_src( $custom_logo_id, 'full' );
								if ( has_custom_logo() ) {
									echo '<img src="' . esc_url( $logo[0] ) . '" alt="' . get_bloginfo( 'name' ) . '">';
								} else {
									echo '<span>' . get_bloginfo( 'name' ) . '</span>';
								}
								?>
							</a>
						</div>

						<ul class="site-navigation primary-menu">
							<?php

							$menu_parents = array();

							// First, filter out the parent menu items
							foreach ( $menu_items as $menu_item ) {
								if ( $menu_item->menu_item_parent == 0 ) {
									$menu_parents[] = $menu_item;
									if ( count( $menu_parents ) >= 4 ) {
										break;
									}
								}
							}

							// Loop through each parent menu item
							foreach ( $menu_parents as $parent ) {
								// Check if this parent has children
								$has_children = false;
								foreach ( $menu_items as $menu_item ) {
									if ( $menu_item->menu_item_parent == $parent->ID ) {
										$has_children = true;
										break;
									}
								}
								?>
								<li class="menu-item">
									<a href="<?php echo esc_url( $parent->url ); ?>" class="menu-link<?php echo $parent->classes ? ' ' . implode( ' ', $parent->classes ) : ''; ?>" title="<?php echo esc_attr( $parent->title ); ?>" target="<?php echo esc_attr( $parent->target ); ?>">
										<?php echo esc_html( $parent->title ); ?>
										<?php if ( $has_children ) : ?>
										<img src="<?php echo get_template_directory_uri() . '/assets/images/'; ?>Rectangle-17.png" alt="">
										<?php endif; ?>
									</a>

									<?php
									// If it has children, create the dropdown
									if ( $has_children ) {
										?>
										<div class="dropdown">
											<div class="dropdown-wrapper">
												<div class="dropdown-column">
													<h5><?php echo esc_html( $parent->title ); ?></h5>
													<div class="dropdown-menu">
														<?php
														// Create columns of child items
														$column_count = 0;
														foreach ( $menu_items as $menu_item ) {
															if ( $menu_item->menu_item_parent == $parent->ID ) {
																if ( $column_count % 4 == 0 ) { // Adjust 4 to however many items you want per column
																	if ( $column_count > 0 ) {
																		echo '</ul>'; // Close previous <ul>
																	}
																	echo '<ul>'; // Start new column
																}
																echo '<li><a href="' . esc_url( $menu_item->url ) . '" title="' . esc_attr( $menu_item->title ) . '" target="' . esc_attr( $menu_item->target ) . '" class="menu-link' . ( $menu_item->classes ? ' ' . implode( ' ', $menu_item->classes ) : '' ) . '">' . esc_html( $menu_item->title ) . '</a></li>';
																++$column_count;
															}
														}
														echo '</ul>'; // Close the last column
														?>
													</div>

													<?php
													$explore_link        = get_field( 'explore_all', $parent->ID );
													$explore_link_title  = isset( $explore_link['title'] ) ? $explore_link['title'] : 'Explore all';
													$explore_link_url    = isset( $explore_link['url'] ) ? $explore_link['url'] : '';
													$explore_link_target = isset( $explore_link['target'] ) ? $explore_link['target'] : '';

													$explore_product        = get_field( 'explore_products', $parent->ID );
													$explore_product_title  = isset( $explore_product['title'] ) ? $explore_product['title'] : 'Explore Products';
													$explore_product_url    = isset( $explore_product['url'] ) ? $explore_product['url'] : '';
													$explore_product_target = isset( $explore_product['target'] ) ? $explore_product['target'] : '';

													$image_heading = get_field( 'image_heading', $parent->ID );

													$image_Array = get_field( 'add_image', $parent->ID );

													if ( ! empty( $explore_link ) ) :
														?>

													<div class="explore-anchor">
														<a href="<?php echo esc_url( $explore_link_url ); ?>" target="<?php echo esc_attr( $explore_link_target ); ?>">
															<?php echo esc_html( $explore_link_title ); ?>
															<img src="https://www.guardianangeldevices.com/wp-content/uploads/2024/09/right-arrow-icon.svg" alt="">
														</a>
													</div>

													<?php endif; ?>
												</div>
												<div class="dropdown-image-block">

													<?php if ( ! empty( $image_Array ) ) : ?>
														<?php echo wp_get_attachment_image( $image_Array['ID'], 'full' ); ?>
													<?php endif; ?>
													<div class="text-block">

														<?php if ( ! empty( $image_heading ) ) : ?>
															<h5><?php echo esc_html( $image_heading ); ?></h5>
														<?php endif; ?>

														<?php if ( ! empty( $explore_product ) ) : ?>
															<a href="<?php echo esc_url( $explore_product_url ); ?>" target="<?php echo esc_attr( $explore_product_target ); ?>">
																<?php echo esc_html( $explore_product_title ); ?>
															</a>
														<?php endif; ?>
													</div>
												</div>
											</div>
										</div>
										<?php
									}
									?>
								</li>
								<?php
							}
							?>
						</ul>

						<div class="icons-block">
							<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="contact-icon">
								<img src="<?php echo get_template_directory_uri() . '/assets/icons/'; ?>GA_Web_Icons__Account.svg"
									alt="My Account">
							</a>
							<?php
								// echo do_blocks( '<!-- wp:woocommerce/mini-cart {"addToCartBehaviour":"open_drawer","productCountVisibility":"always"} /-->' );
								//if woocoomerce cart count is greater than 0
								$cart_count = 0;
								$custom_cart_class = '';
								if ( WC()->cart->get_cart_contents_count() > 0 ) {
									$custom_cart_class = 'ga-item-added';
									$cart_count = WC()->cart->get_cart_contents_count();
								}
							?>
							<a href="<?php echo esc_url( wc_get_page_permalink( 'cart') ); ?>" class="ga-c-icon ga-cart-desktop contact-icon <?php echo $custom_cart_class; ?>">
								<span class="ga-cart-count"><?php echo $cart_count > 0 ? $cart_count : ''; ?></span>
								<img src="<?php echo get_template_directory_uri() . '/assets/images/'; ?>cart-icon.svg" alt="Cart">
							</a>

							<div class="toggle-icon hamburger-menu">
								<img class="toggle-img"
									src="<?php echo get_template_directory_uri() . '/assets/icons/'; ?>GA_Web_Icons__Menu.svg"
									alt="Hamburger Menu">
								<img class="close-img"
									src="<?php echo get_template_directory_uri() . '/assets/images/'; ?>cross-icon.svg">
									<div class="toggle-menu">
										<?php if ( $menu_items ) : ?>
											<?php
											$menuParents = array_filter(
												$menu_items,
												function ( $item ) {
													return $item->menu_item_parent == 0; // Find parent menu items
												}
											);

											$i = 1;

											foreach ( $menuParents as $parent ) :
												?>
												<div class="menu-block" data-index="<?php echo $i++; ?>">
													<a href="<?php echo esc_url( $parent->url ); ?>" class="h5<?php echo $parent->classes ? ' ' . implode( ' ', $parent->classes ) : ''; ?>" target="<?php echo esc_attr( $parent->target ); ?>"><?php echo esc_html( $parent->title ); ?></a>
													<ul>
														<?php
														$childItems = array_filter(
															$menu_items,
															function ( $item ) use ( $parent ) {
																return $item->menu_item_parent == $parent->ID; // Find child menu items
															}
														);

														foreach ( $childItems as $child ) :
															?>
															<li>
																<a href="<?php echo esc_url( $child->url ); ?>" title="<?php echo esc_attr( $child->title ); ?>" target="<?php echo esc_attr( $child->target ); ?>" class="menu-link<?php echo $child->classes ? ' ' . implode( ' ', $child->classes ) : ''; ?>">
																	<?php echo esc_html( $child->title ); ?>
																</a>
															</li>
														<?php endforeach; ?>
													</ul>
												</div>
											<?php endforeach; ?>
										<?php endif; ?>
									</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</header>


		<div class="mobile-menu-block mobile-menu">
			<div class="mobile-top-bar">
				<div class="bar-wrapper">
					<div class="top-bar-text">
						<div class="promotional-message">
							<?php echo $top_bar_text; ?>
						</div>
						<?php //get_search_form() ?>
					</div>

					<div class="icons-block-mobile">
						<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="contact-icon">
							<img src="<?php echo get_template_directory_uri() . '/assets/icons/'; ?>GA_Web_Icons__Account_White.svg" alt="My Account">
						</a>
					</div>

					<div class="top-bar-search-form">
						<span class="search-icon">
							<svg width="27" height="26" viewBox="0 0 27 26" fill="none"
								xmlns="http://www.w3.org/2000/svg">
								<g clip-path="url(#clip0_99_501)">
									<path
										d="M17.93 17.3498C19.39 15.6798 20.29 13.4898 20.29 11.0998C20.29 5.84984 16.03 1.58984 10.78 1.58984C5.53003 1.58984 1.28003 5.84984 1.28003 11.0998C1.28003 16.3498 5.54003 20.6098 10.79 20.6098C13.64 20.6098 16.2 19.3498 17.94 17.3598"
										stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"
										stroke-linejoin="round"></path>
									<path d="M25.9999 24.4096L17.9299 17.3496" stroke="#FFFFFF" stroke-width="2"
										stroke-linecap="round" stroke-linejoin="round"></path>
								</g>
								<defs>
									<clipPath id="clip0_99_501">
										<rect width="26.72" height="24.82" fill="white"
											transform="translate(0.280029 0.589844)"></rect>
									</clipPath>
								</defs>
							</svg>
						</span>
						<span class="close-icon">
							<svg width="23" height="26" viewBox="0 0 20 19" fill="none"
								xmlns="http://www.w3.org/2000/svg">
								<path d="M2.02942 1.01465L19 17.9852" stroke="white" stroke-width="2"
									stroke-linecap="round" />
								<path d="M1.32239 17.9854L18.2929 1.01479" stroke="white" stroke-width="2"
									stroke-linecap="round" />
							</svg>
						</span>
					</div>
				</div>
			</div>
			<div class="container">
					<?php
					if ( has_custom_logo() ) {
						the_custom_logo();
					} else {
						echo '<h1>' . get_bloginfo( 'name' ) . '</h1>';
					}
					?>

				<?php
				//echo do_blocks( '<!-- wp:woocommerce/mini-cart {"addToCartBehaviour":"open_drawer","productCountVisibility":"always"} /-->' );
				$custom_cart_class_m = '';
				$cart_count_m = 0;
				if ( WC()->cart->get_cart_contents_count() > 0 ) {
					$custom_cart_class_m = 'ga-item-added';
					$cart_count_m = WC()->cart->get_cart_contents_count();
				}
				 ?>
				<a href="<?php echo esc_url( wc_get_page_permalink( 'cart') ); ?>" class="ga-c-icon ga-cart-mobile contact-icon <?php echo $custom_cart_class_m; ?>" style="display: none;">
					<span class="ga-cart-count"><?php echo $cart_count_m > 0 ? $cart_count_m : ''; ?></span>
					<img src="<?php echo get_template_directory_uri() . '/assets/images/'; ?>cart-icon.svg" alt="Cart">
				</a>
				<div class="toggle-icon">
					<img class="toggle-img"
						src="<?php echo get_template_directory_uri() . '/assets/icons/'; ?>GA_Web_Icons__Menu.svg" alt="Hamburger Menu">
					<img class="close-img" src="<?php echo get_template_directory_uri() . '/assets/images/'; ?>cross-icon.svg"
						alt="Close">
					<div class="toggle-menu">
						<?php
						$menu_items_mobile = ! empty( $ga_menu->term_id ) ? wp_get_nav_menu_items( $ga_menu->term_id ) : array();
						if ( $menu_items_mobile ) :
							$menuParents = array_filter(
								$menu_items_mobile,
								function ( $item ) {
									return $item->menu_item_parent == 0; // Find parent menu items
								}
							);

							$i = 1;

							foreach ( $menuParents as $parent ) :

								$explore_link        = get_field( 'explore_all', $parent->ID );
								$explore_link_title  = isset( $explore_link['title'] ) ? $explore_link['title'] : 'Explore all';
								$explore_link_url    = isset( $explore_link['url'] ) ? $explore_link['url'] : '';
								$explore_link_target = isset( $explore_link['target'] ) ? $explore_link['target'] : '';

								$explore_product        = get_field( 'explore_products', $parent->ID );
								$explore_product_title  = isset( $explore_product['title'] ) ? $explore_product['title'] : 'Explore Products';
								$explore_product_url    = isset( $explore_product['url'] ) ? $explore_product['url'] : '';
								$explore_product_target = isset( $explore_product['target'] ) ? $explore_product['target'] : '';

								$image_heading = get_field( 'image_heading', $parent->ID );

								$image_Array = get_field( 'add_image', $parent->ID );

								?>
									<div class="dropdown">

										<button class="dropbtn">
											<?php echo esc_html( $parent->title ); ?>
											<img src="<?php echo get_template_directory_uri() . '/assets/images/'; ?>Rectangle-17.png" alt="">
										</button>

										<div class="dropdown-content">
											<div class="dropdown-column">
												<a href="<?php echo esc_url( $parent->url ); ?>" class="h5<?php echo $parent->classes ? ' ' . implode( ' ', $parent->classes ) : ''; ?>" target="<?php echo esc_attr( $parent->target ); ?>">
													<?php echo esc_html( $parent->title ); ?>
												</a>
												<div class="dropdown-menu">
													<ul>
													<?php
														$childItems = array_filter(
															$menu_items,
															function ( $item ) use ( $parent ) {
																return $item->menu_item_parent == $parent->ID; // Find child menu items
															}
														);

													foreach ( $childItems as $child ) {
														?>
															<li>
																<a href="<?php echo esc_url( $child->url ); ?>" title="<?php echo esc_attr( $child->title ); ?>" target="<?php echo esc_attr( $child->target ); ?>" class="menu-link<?php echo $child->classes ? ' ' . implode( ' ', $child->classes ) : ''; ?>">
															<?php echo esc_html( $child->title ); ?>
																</a>
															</li>
														<?php
													}
													?>
													</ul>
												</div>

												<?php

												if ( ! empty( $explore_link ) ) :
													?>

												<div class="explore-anchor">
													<a href="<?php echo esc_url( $explore_link_url ); ?>" target="<?php echo esc_attr( $explore_link_target ); ?>">
														<?php echo esc_html( $explore_link_title ); ?>
														<img src="https://guardianangeldevices.com/wp-content/themes/guardian-angel/assets/images/right-arrow-icon.svg" alt="">
													</a>
												</div>

												<?php endif; ?>
											</div>
											<div class="dropdown-image-block">

												<?php if ( ! empty( $image_Array ) ) : ?>
													<?php echo wp_get_attachment_image( $image_Array['ID'], 'full' ); ?>
												<?php endif; ?>

												<div class="text-block">

													<?php if ( ! empty( $image_heading ) ) : ?>
														<h5><?php echo esc_html( $image_heading ); ?></h5>
													<?php endif; ?>

													<?php if ( ! empty( $explore_product ) ) : ?>
														<a href="<?php echo esc_url( $explore_product_url ); ?>" target="<?php echo esc_attr( $explore_product_target ); ?>">
															<?php echo esc_html( $explore_product_title ); ?>
														</a>
													<?php endif; ?>
												</div>

											</div>
										</div>

									</div>
								<?php
							endforeach;
						endif;
						?>
					</div>
				</div>
			</div>
		</div>
