<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$new_instace = $block;
$anchor      = '';
if ( ! empty( $new_instace['anchor'] ) ) {
	$anchor = 'id="' . esc_attr( $new_instace['anchor'] ) . '" ';
}

// Create class attribute allowing for custom "className" and "align" values.
$class_name = '';
if ( ! empty( $new_instace['className'] ) ) {
	$class_name .= ' ' . $new_instace['className'];
}

$id = $new_instace['id'];

$product_categories_terms = get_field( 'product_categories' ); //term ids of taxonomy product_cat
$product_device_types     = get_field( 'device_types' ); //term ids of taxonomy pa_device-type
$device_colors            = get_field( 'device_colors' ); //ARRAY OF device_colors(pa_device-colors) terms and their colors in hex
$block_headline           = get_field( 'block_headline' );
$no_of_pro_shop = get_option( 'ga_no_of_pro_shop' );

// Default load products from query string
$q_colors   = isset( $_GET['colors'] ) ? $_GET['colors'] : array();
$q_device   = isset( $_GET['device'] ) ? $_GET['device'] : array();
$q_category = isset( $_GET['category'] ) ? $_GET['category'] : array();
$q_sort     = isset( $_GET['sort'] ) ? $_GET['sort'] : '';
$q_search   = isset( $_GET['search'] ) ? sanitize_text_field( $_GET['search'] ) : '';
$q_page     = isset( $_GET['page'] ) ? intval( $_GET['page'] ) : 1;


	$args = array(
		'post_type'      => 'product',
		'posts_per_page' => $no_of_pro_shop,
		'post_status'    => 'publish',
		'orderby'        => array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		),
	);

	$tax_query = array( 'relation' => 'AND' );

	// Add catalog visibility filtering
	$visibility_terms = array();
	if ( is_search() ) {
		// On search pages, exclude products that are hidden from search
		$visibility_terms[] = 'exclude-from-search';
	} else {
		// On shop/catalog pages, exclude products that are hidden from catalog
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

	// Exclude hidden products - visibility 'hidden' term
	$tax_query[] = array(
		'taxonomy' => 'product_visibility',
		'field'    => 'name',
		'terms'    => 'hidden',
		'operator' => 'NOT IN',
	);

	if ( ! empty( $q_colors ) ) {
		$tax_query[] = array(
			'taxonomy' => 'pa_device-colors',
			'field'    => 'term_id',
			'terms'    => $q_colors,
		);
	}

	if ( ! empty( $q_device ) ) {
		$tax_query[] = array(
			'taxonomy' => 'pa_device-type',
			'field'    => 'term_id',
			'terms'    => $q_device,
		);
	}

	if ( ! empty( $q_category ) ) {
		$tax_query[] = array(
			'taxonomy' => 'product_cat',
			'field'    => 'term_id',
			'terms'    => $q_category,
		);
	}

	if ( count( $tax_query ) > 1 ) {
		$args['tax_query'] = $tax_query;
	}

	switch ( $q_sort ) {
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

	if ( $q_page > 1 ) {
		$args['paged'] = $q_page;
	}

	if ( ! empty( $q_search ) ) {
		$args['s'] = $q_search;
	}

	if ( is_search() ) {
		$search_query = get_search_query();
		$args['s']    = $search_query;
	}

$loop = new WP_Query( $args );

// total fetched products
$total_products = $loop->found_posts;

if ( $loop->have_posts() ) :
	?>
	<div class="ga-all-products-block product-swatches <?php echo esc_attr( $class_name ); ?>" <?php echo $anchor; ?>
		id="<?php echo $id; ?>" data-total-products="<?php echo $loop->found_posts; ?>">
		<div class="container">
			<div class="top-block mb-24">
				<?php if ( is_search() ) { ?>
					<h4><?php echo $total_products; ?> Product Results</h4>
				<?php } else { ?>
				<h4 class="h4"><?php echo ! empty( $block_headline ) ? $block_headline : 'All products'; ?></h4>
				<?php } ?>

				<?php if ( $total_products > 1 ) { ?>
					<div class="right-block">
						<div class="ga-all-product-clear-filters" style="display: none;">
							<span class="ga-clear-filters" id="ga-clear-filters">Clear Filters</span>
							<span class="ga-clear-filters-icon">
								<svg width="14" height="14" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M2.02954 1.51465L19.0001 18.4852" stroke="#231F20" stroke-width="2"
										stroke-linecap="round" />
									<path d="M1.32251 18.4854L18.2931 1.51479" stroke="#231F20" stroke-width="2"
										stroke-linecap="round" />
								</svg>
							</span>
						</div>
						<div class="filters-block" id="ga-custom-filter-trigger">
							<button class="dropbtn">
								<span>
									<svg width="21" height="16" viewBox="0 0 21 16" fill="none"
										xmlns="http://www.w3.org/2000/svg">
										<path
											d="M9.68555 4H19.6855M9.68555 4C9.68555 5.65685 8.3424 7 6.68555 7C5.0287 7 3.68555 5.65685 3.68555 4M9.68555 4C9.68555 2.34315 8.3424 1 6.68555 1C5.0287 1 3.68555 2.34315 3.68555 4M3.68555 4H1.68555M11.6855 12H1.68555M11.6855 12C11.6855 10.3431 13.0286 9 14.6855 9C16.3424 9 17.6855 10.3431 17.6855 12M11.6855 12C11.6855 13.6569 13.0286 15 14.6855 15C16.3424 15 17.6855 13.6569 17.6855 12M17.6855 12H19.6855"
											stroke="#09090B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
									</svg>
								</span>
								Filter
							</button>
						</div>
						<div class="ga-sort-filter-dropdown">
							<div class="dropdown">
								<button class="dropdown-toggle dropbtn" type="button" id="dropdownMenuButton"
									data-toggle="dropdown">
									Sort by
									<span>
										<svg version="1.0" xmlns="http://www.w3.org/2000/svg" width="12.000000pt"
											height="7.000000pt" viewBox="0 0 12.000000 7.000000"
											preserveAspectRatio="xMidYMid meet">
											<g transform="translate(0.000000,7.000000) scale(0.100000,-0.100000)" fill="#000000"
												stroke="none">
												<path d="M10 62 c0 -5 11 -19 25 -32 l25 -23 25 23 c14 13 25 28 25 33 0 6
											-10 1 -23 -11 l-24 -22 -18 20 c-19 21 -35 26 -35 12z" />
											</g>
										</svg>
									</span>
								</button>
								<div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="display: none;">
									<a class="dropdown-item" id="sort-by-popularity" href="#">Popularity</a>
									<a class="dropdown-item" id="sort-by-date" href="#">Latest</a>
									<a class="dropdown-item" id="sort-by-price" href="#">Price: low to high</a>
									<a class="dropdown-item" id="sort-by-price-desc" href="#">Price: high to low</a>
								</div>
							</div>
						</div>
					</div>
				<?php } ?>
			</div>

			<div class="ga-all-products-filters product-block" id="ga-custom-filter" style="display: none;">
				<div class="close-icon" id="ga-custom-filter-close">
					<span>
						<img src="https://www.guardianangeldevices.com/wp-content/uploads/2024/09/Close.png" alt="">
					</span>
				</div>
				<!-- Filters -->

				<?php if ( ! is_search() ) { ?>
					<div class="ga-product-search">
						<h5 class="pb-10">Search</h5>
						<input type="text" placeholder="Product Keywords" name="productsearch">
					</div>
				<?php } ?>

				<div class="ga-product-colors">
					<h5 class="pb-10">Colors</h5>
					<div class="multi-check-colors">
						<?php
						if ( ! empty( $device_colors ) && array_filter( $device_colors ) ) {
							foreach ( $device_colors as $device_color ) {
								foreach ( $device_color as $color ) {
									$color_picker         = $color['color_picker'];
									$decice_color_term_id = $color['device_color'];
									$term                 = get_term_by( 'id', $decice_color_term_id, 'pa_device-colors' );
									$term_name            = $term->name;
									$term_slug            = $term->slug;
									$term_id              = $term->term_id;
									?>
									<div class="color-item">
										<input type="checkbox" id="<?php echo $term_slug; ?>" name="colors[]"
											value="<?php echo $term_id; ?>" style="background-color: <?php echo $color_picker; ?>">
										<label for="<?php echo $term_slug; ?>"><?php echo $term_name; ?></label>
									</div>
									<?php
								}
							}
						}
						?>

					</div>
				</div>

				<div class="ga-product-device-type product-input">
					<h5 class="pb-10">Device type</h5>
					<div class="multi-check-device-type">
						<?php
						if ( $product_device_types ) {
							foreach ( $product_device_types as $device_type ) {
								$term      = get_term_by( 'id', $device_type, 'pa_device-type' );
								$term_name = $term->name;
								$term_slug = $term->slug;
								$term_id   = $term->term_id;
								?>
								<div class="device-item">
									<input type="checkbox" id="<?php echo $term_slug; ?>" name="device[]"
										value="<?php echo $term_id; ?>">
									<label for="<?php echo $term_slug; ?>"><?php echo $term_name; ?></label>
								</div>
								<?php
							}
						}
						?>
					</div>
				</div>

				<div class="ga-product-categories product-input">
					<h5 class="pb-10">Categories</h5>
					<div class="multi-check-colors">
						<?php
						if ( $product_categories_terms ) {
							foreach ( $product_categories_terms as $category ) {
								$term      = get_term_by( 'id', $category, 'product_cat' );
								$term_name = $term->name;
								$term_slug = $term->slug;
								$term_id   = $term->term_id;
								?>
								<div class="category-item">
									<input type="checkbox" id="<?php echo $term_slug; ?>" name="category[]"
										value="<?php echo $term_id; ?>">
									<label for="<?php echo $term_slug; ?>"><?php echo $term_name; ?></label>
								</div>
								<?php
							}
						}
						?>
					</div>
				</div>
			</div>

			<!-- Product Loop -->
			<div class="product-wrapper">
				<?php
				while ( $loop->have_posts() ) :
					$loop->the_post();
					global $product;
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
									<a href="<?php the_permalink(); ?>" class="btn <?php echo $btn_class; ?>" target=""
										tabindex="0">
										Shop Now
									</a>
								</div>
							</div>
						</div>
					<?php endwhile; ?>
				</div>

				<?php if ( $total_products > $no_of_pro_shop ) { ?>
					<div class="load-more-block">
						<a href="#" id="ga-all-products-load-more" class="btn btn-black-border">See More</a>
					</div>
				<?php } ?>
			</div>
		</div>
		<?php
else :
	?>
	<div class="ga-all-products-block product-swatches <?php echo esc_attr( $class_name ); ?>" <?php echo $anchor; ?>
		id="<?php echo $id; ?>">
		<div class="container">
			<div class="top-block mb-24">
				<?php if ( is_search() ) { ?>
					<h4><?php echo $total_products; ?> Product Results</h4>
				<?php } else { ?>
				<h4 class="h4">All products</h4>
				<?php } ?>
			</div>
			<div class="product-wrapper">
				<div class="no-products-found">
					<p>No products found</p>
				</div>
			</div>
		</div>
	</div>
	<?php
endif;
wp_reset_postdata();
