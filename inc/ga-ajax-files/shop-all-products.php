<?php

/**
 * Shop page all products filters ajax
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

add_action( 'wp_ajax_ga_all_products_filter', 'ga_all_products_filter' );
add_action( 'wp_ajax_nopriv_ga_all_products_filter', 'ga_all_products_filter' );

function ga_all_products_filter() {

	$colors   = isset( $_POST['colors'] ) ? $_POST['colors'] : array();
	$device   = isset( $_POST['device'] ) ? $_POST['device'] : array();
	$category = isset( $_POST['category'] ) ? $_POST['category'] : array();
	$sort     = isset( $_POST['sort'] ) ? $_POST['sort'] : '';
	$search   = isset( $_POST['search'] ) ? sanitize_text_field( $_POST['search'] ) : '';
	$page     = isset( $_POST['page'] ) ? intval( $_POST['page'] ) : 1;
	$no_of_pro_shop = get_option( 'ga_no_of_pro_shop' );

	$args = array(
		'post_type'      => 'product',
		'posts_per_page' => $no_of_pro_shop,
		'post_status'    => 'publish',
		'paged'          => $page,
		's'              => $search,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		),
	);

	$tax_query = array( 'relation' => 'AND' );

	// Add catalog visibility filtering
	$visibility_terms = array();
	if ( ! empty( $search ) ) {
		// If there's a search query, show products visible in search results
		$visibility_terms[] = 'exclude-from-search';
	} else {
		// Otherwise on shop/catalog pages, show products visible in catalog
		$visibility_terms[] = 'exclude-from-catalog';
	}

	if ( ! empty( $visibility_terms ) ) {
		$tax_query[] = array(
			'taxonomy' => 'product_visibility',
			'field'    => 'name',
			'terms'    => $visibility_terms,
			'operator' => 'NOT IN',
		);
	}

	if ( ! empty( $colors ) ) {
		$tax_query[] = array(
			'taxonomy' => 'pa_device-colors',
			'field'    => 'term_id',
			'terms'    => $colors,
		);
	}

	if ( ! empty( $device ) ) {
		$tax_query[] = array(
			'taxonomy' => 'pa_device-type',
			'field'    => 'term_id',
			'terms'    => $device,
		);
	}

	if ( ! empty( $category ) ) {
		$tax_query[] = array(
			'taxonomy' => 'product_cat',
			'field'    => 'term_id',
			'terms'    => $category,
		);
	}

	if ( count( $tax_query ) > 1 ) {
		$args['tax_query'] = $tax_query;
	}

	switch ( $sort ) {
		case 'sort-by-popularity':
			$args['orderby']  = 'meta_value_num';
			$args['meta_key'] = 'total_sales';
			break;
		case 'sort-by-date':
			$args['orderby'] = 'date';
			$args['order']   = 'DESC';
			break;
		case 'sort-by-price':
			$args['orderby']  = 'meta_value_num';
			$args['meta_key'] = '_price';
			$args['order']    = 'ASC';
			break;
		case 'sort-by-price-desc':
			$args['orderby']  = 'meta_value_num';
			$args['meta_key'] = '_price';
			$args['order']    = 'DESC';
			break;
		default:
			$args['orderby'] = 'menu_order';
			$args['order']   = 'ASC';
			break;
	}

	$loop           = new WP_Query( $args );
	$total_products = $loop->found_posts;
	$html           = '';

	if ( $loop->have_posts() ) :
		while ( $loop->have_posts() ) :
			$loop->the_post();
			global $product;
			ob_start();
			?>
				<?php if ( get_post_meta( get_the_ID(), '_ga_product_background', true ) ) { ?>
						<div class="product-item-bg" itemscope itemtype="https://schema.org/Product" style="background-image: url('<?php echo get_the_post_thumbnail_url(); ?>');">

						<?php } else { ?>

							<div class="product-item" itemscope itemtype="https://schema.org/Product">
								<div class="img-block">
									<a href="<?php the_permalink(); ?>" itemprop="url">
										<?php
										echo get_the_post_thumbnail(
											$product->get_id(),
											'medium',
											array(
												'decoding' => 'async',
												'alt'      => get_the_title(),
											)
										);
										?>
									</a>
								</div>

							<?php } ?>

							<div class="content-block">
								<a class="pb-10 link-title" href="<?php the_permalink(); ?>">
									<span itemprop="name">
										<?php the_title(); ?>
									</span>
								</a>

								<p class="pb-10" itemprop="description"><?php echo wp_trim_words( get_the_excerpt(), 20 ); ?></p>

								<?php
								/**
								 * Function to display product rating
								 * args: product id
								 * return: html
								 */

								echo ga_display_product_rating( $product->get_id() );


								if ( $product->get_type() == 'composite' ) {
									$product_price = $product->get_min_raw_price();

								} else {
									$product_price = $product->get_price() ? $product->get_price() : '';
								}

									$product_currency     = get_woocommerce_currency();
									$product_availability = $product->is_in_stock() ? 'InStock' : 'OutOfStock';
								?>

								<p class="price-tag" itemprop="offers" itemscope itemtype="https://schema.org/Offer">
									<?php if ( ! $product->is_in_stock() ) : ?>
										<span class="sold-out" itemprop="availability" content="https://schema.org/OutOfStock">Sold out!</span>
									<?php else : ?>
										<span itemprop="priceCurrency" content="<?php echo $product_currency; ?>"></span>

										<?php if ( $product->is_on_sale() && $product->get_type() != 'composite' ) : ?>
											<span class="regular-price" style="text-decoration: line-through;">
												<?php echo wc_price( $product->get_regular_price() ); ?>
											</span>
											<span class="sale-price" itemprop="price">
												<?php echo wc_price( $product->get_sale_price() ); ?>
											</span>
											<meta itemprop="priceValidUntil" content="<?php //echo $product->get_date_on_sale_to() ? $product->get_date_on_sale_to()->date( 'Y-m-d' ) : ''; ?>" />
										<?php else : ?>
											<span class="price" itemprop="price">
												<?php if ( $product_price > 0 ) : ?>
													<?php echo wc_price( $product_price ); ?>
												<?php endif; ?>
											</span>
										<?php endif; ?>

										<link itemprop="availability" href="https://schema.org/<?php echo $product_availability; ?>">
									<?php endif; ?>
								</p>

								<?php
								if ( get_post_meta( get_the_ID(), '_ga_product_background', true ) ) {

									$btn_class = 'btn-white-border';
								} else {
									$btn_class = 'btn-black-border';
								}
								?>


							<div class="link-block product-link p">
								<a href="<?php the_permalink(); ?>" class="btn <?php echo $btn_class; ?>" target="" tabindex="0">
									Shop Now
								</a>
							</div>
						</div>
					</div>
				<?php
				$html .= ob_get_clean();
		endwhile;
	else :
		$html .= '<p>No results found.</p>';
	endif;
	wp_reset_postdata();

	echo json_encode(
		array(
			'html'  => $html,
			'total' => $total_products,
		)
	);
	wp_die();
}
