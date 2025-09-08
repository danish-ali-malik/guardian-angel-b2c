<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Enqueue scripts and styles.
 */
function guardian_angel_scripts() {
	wp_enqueue_style( 'guardian-angel-style', get_template_directory_uri() . '/style.css', array(), GUARDIAN_ANGEL_VERSION );
	wp_style_add_data( 'guardian-angel-style', 'rtl', 'replace' );

	//jquery
	wp_enqueue_script( 'jquery' );

	//assets/css/base-style.css
	wp_enqueue_style( 'guardian-angel-assets-base-style', get_template_directory_uri() . '/assets/css/base-style.css', array(), GUARDIAN_ANGEL_VERSION, 'all' );

	//assets/css/style.css
	wp_enqueue_style( 'guardian-angel-assets-style', get_template_directory_uri() . '/assets/css/style.css', array(), GUARDIAN_ANGEL_VERSION, 'all' );

	//@import url("https://p.typekit.net/p.css?s=1&k=amd3tls&ht=tk&f=49647.49648.49649.49650.49651.49652.51646.51647.51650.51651.51652.51653.52690.52691.52692.52693.52694.52695&a=36034349&app=typekit&e=css");

	wp_enqueue_style( 'guardian-angel-typekit-style', 'https://p.typekit.net/p.css?s=1&k=amd3tls&ht=tk&f=49647.49648.49649.49650.49651.49652.51646.51647.51650.51651.51652.51653.52690.52691.52692.52693.52694.52695&a=36034349&app=typekit&e=css', array(), GUARDIAN_ANGEL_VERSION );

	/**
	 * slick slider
	 * assets/slick-slider/slick-slider.min.js
	 * assets/slick-slider/slick.css
	 */

	wp_enqueue_script( 'guardian-angel-slick-slider-js-file', get_template_directory_uri() . '/assets/slick-slider/slick-slider.min.js', array(), GUARDIAN_ANGEL_VERSION, true );

	wp_enqueue_style( 'guardian-angel-slick-slider-css-file', get_template_directory_uri() . '/assets/slick-slider/slick.css', array(), GUARDIAN_ANGEL_VERSION );

	/**
	 * Min files of acf blocks
	 * /inc/acf-blocks/
	 * sliders-block.min.js
	 * ga-vimeo.min.js
	 * ga-all-products.min.js
	 */

	if ( has_block( 'acf/sliders' ) ) {

		wp_enqueue_script( 'guardian-angel-sliders-js-file', get_template_directory_uri() . '/inc/acf-blocks/sliders/sliders-block.min.js', array( 'jquery' ), GUARDIAN_ANGEL_VERSION, true );
	}

	if ( has_block( 'acf/gavimeo' ) ) {

		wp_enqueue_script( 'guardian-angel-ga-vimeo-js-file', get_template_directory_uri() . '/inc/acf-blocks/ga-vimeo/ga-vimeo.min.js', array( 'jquery' ), GUARDIAN_ANGEL_VERSION, true );
	}

	if ( has_block( 'acf/gaallproducts' ) || is_search() ) {

		wp_enqueue_script( 'guardian-angel-ga-all-products-js-file', get_template_directory_uri() . '/inc/acf-blocks/ga-all-products/ga-all-products.js', array( 'jquery' ), GUARDIAN_ANGEL_VERSION, true );

		$no_of_pro_shop = get_option( 'ga_no_of_pro_shop' );
		//ajax_url
		wp_localize_script(
			'guardian-angel-ga-all-products-js-file',
			'gaAllProducts',
			array(
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'no_of_pro_shop'  => $no_of_pro_shop,
			)
		);

	}

	/**
	 * Main js file
	 */

	wp_enqueue_script( 'guardian-angel-main-js-file', get_template_directory_uri() . '/assets/js/main.js', array( 'jquery' ), GUARDIAN_ANGEL_VERSION, true );

	//assets/js/sliders.js
	// wp_enqueue_script( 'guardian-angel-sliders-js-file', get_template_directory_uri() . '/assets/js/sliders.js', array("jquery"), GUARDIAN_ANGEL_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	//https://player.vimeo.com/api/player.js
	wp_enqueue_script( 'guardian-angel-vimeo-player-js-file', 'https://player.vimeo.com/api/player.js', array(), GUARDIAN_ANGEL_VERSION, true );

	//if not is front page
	if ( ! is_front_page() ) {
			/**
			 * fancybox files
			 * assets/fancy-box/fancybox.css
			 * assets/fancy-box/fancybox.umd.js
			 */
		wp_enqueue_style( 'guardian-angel-fancybox-style', get_template_directory_uri() . '/assets/fancy-box/fancybox.css', array(), GUARDIAN_ANGEL_VERSION );

		wp_enqueue_script( 'guardian-angel-fancybox-js-file', get_template_directory_uri() . '/assets/fancy-box/fancybox.umd.js', array(), GUARDIAN_ANGEL_VERSION, true );

	}

	//if is search page than enqueue the css search.css
	if ( is_search() ) {
		wp_enqueue_style( 'guardian-angel-search-style', get_template_directory_uri() . '/assets/css/search.css', array(), GUARDIAN_ANGEL_VERSION );
	}

	wp_enqueue_script( 'guardian-angel-carousel-js-file', get_template_directory_uri() . '/assets/carousel/carousel.umd.js', array(), GUARDIAN_ANGEL_VERSION, true );

	wp_enqueue_style( 'guardian-angel-carousel-css-file', get_template_directory_uri() . '/assets/carousel/carousel.css', array(), GUARDIAN_ANGEL_VERSION );

	//carousel.thumbs.umd.js
	wp_enqueue_script( 'guardian-angel-carousel-thumbs-js-file', get_template_directory_uri() . '/assets/carousel/carousel.thumbs.umd.js', array(), GUARDIAN_ANGEL_VERSION, true );

	//carousel.thumbs.css
	wp_enqueue_style( 'guardian-angel-carousel-thumbs-css-file', get_template_directory_uri() . '/assets/carousel/carousel.thumbs.css', array(), GUARDIAN_ANGEL_VERSION );

	//assets/js/single-product.js
	wp_enqueue_script( 'guardian-angel-single-product-js-file', get_template_directory_uri() . '/assets/js/ga-single-product.js', array( 'jquery' ), GUARDIAN_ANGEL_VERSION, true );

	//assets/css/ga-single-product.css
	wp_enqueue_style( 'guardian-angel-single-product-style', get_template_directory_uri() . '/assets/css/ga-single-product.css', array(), GUARDIAN_ANGEL_VERSION );

	//if is single product page of woocommerce than enqueue the  carousel.umd.js, carousel.css from assets/carousel
	// if ( is_product() ) {

	// 	/**
	// 	 * Custom reviews AJAX
	// 	 */
	// 	wp_enqueue_script( 'ga_cr_custom_reviews', get_template_directory_uri() . '/assets/js/ga-single-custom-reviews.js', array( 'jquery' ), GUARDIAN_ANGEL_VERSION, true );
	// 	wp_localize_script(
	// 		'ga_cr_custom_reviews',
	// 		'ga_cr_ajax',
	// 		array(
	// 			'ajax_url'   => admin_url( 'admin-ajax.php' ),
	// 			'product_id' => get_the_ID(),
	// 		)
	// 	);
	// }

	wp_enqueue_script( 'ga-ajax-add-to-cart', get_template_directory_uri() . '/assets/js/ajax-add-to-cart.js', array( 'jquery' ), GUARDIAN_ANGEL_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'guardian_angel_scripts', 15 );


//admin css  assets/css/admin-style.css
function guardian_angel_admin_style() {
	wp_enqueue_style( 'guardian-angel-admin-style', get_template_directory_uri() . '/assets/css/admin-style.css', array(), GUARDIAN_ANGEL_VERSION );

	wp_enqueue_script( 'guardian-angel-slick-slider-js-file', get_template_directory_uri() . '/assets/slick-slider/slick-slider.min.js', array(), GUARDIAN_ANGEL_VERSION, true );

	wp_enqueue_style( 'guardian-angel-slick-slider-css-file', get_template_directory_uri() . '/assets/slick-slider/slick.css', array(), GUARDIAN_ANGEL_VERSION );

	//assets/js/admin-main.js
	wp_enqueue_script( 'guardian-angel-admin-main-js-file', get_template_directory_uri() . '/assets/js/admin-main.js', array( 'jquery' ), GUARDIAN_ANGEL_VERSION, true );

	wp_enqueue_script( 'guardian-angel-sliders-js-file', get_template_directory_uri() . '/inc/acf-blocks/sliders/sliders-block.min.js', array( 'jquery' ), GUARDIAN_ANGEL_VERSION, true );

	wp_enqueue_script( 'guardian-angel-ga-vimeo-js-file', get_template_directory_uri() . '/inc/acf-blocks/ga-vimeo/ga-vimeo.min.js', array( 'jquery' ), GUARDIAN_ANGEL_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'guardian_angel_admin_style' );
