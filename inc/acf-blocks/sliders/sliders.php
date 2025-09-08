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

$star_svg = '<svg
				width="17"
				height="16"
				viewBox="0 0 17 16"
				fill="none"
				xmlns="http://www.w3.org/2000/svg"
				>
				<path
					d="M8.66468 0.333374L11.1795 5.32331L16.666 6.19042L12.7322 10.1409L13.6114 15.6667L8.66468 13.1192L3.72063 15.6667L4.59987 10.1409L0.666016 6.19042L6.15257 5.32331L8.66468 0.333374Z"
					fill="#231F20"
				/>
			</svg>';

if ( have_rows( 'guardian_angel_sliders' ) ) {
	while ( have_rows( 'guardian_angel_sliders' ) ) {
		the_row();
		if ( get_row_layout() == 'heroslider' ) {


			$select_background_type      = get_sub_field( 'select_background_type' );
			$background_image_url        = ''; // Initialize the variable to prevent undefined notices
			$background_image_mobile_url = ''; // Initialize the mobile variable to prevent undefined notices
			$data_desktop_image          = ''; // Initialize the desktop image variable to prevent undefined notices


			if ( $select_background_type == 'background_image' ) {
				$background_image_desktop = get_sub_field( 'background_image_desktop' );
				$background_image_mobile  = get_sub_field( 'background_image_mobile' );

				// Check and set desktop background image URL
				if ( ! empty( $background_image_desktop['url'] ) ) {
					$background_image_url = 'style="background-image: url(' . esc_url( $background_image_desktop['url'] ) . ')"';
					$data_desktop_image   = 'data-desktop-image="' . esc_url( $background_image_desktop['url'] ?? '' ) . '"';
				}

				// Check and set mobile background image URL attribute
				if ( ! empty( $background_image_mobile['url'] ) ) {
					$background_image_mobile_url = 'data-mobile-image="' . esc_url( $background_image_mobile['url'] ) . '"';
				}
			}
			?>

			<section class="hero <?php echo $select_background_type; ?> <?php echo esc_attr( $class_name ); ?>" <?php echo $anchor; ?> data-id="<?php echo esc_attr( $id ); ?>" <?php echo $background_image_url; ?> <?php echo $background_image_mobile_url; ?> <?php echo $data_desktop_image; ?>>

				<div class="ga-hero-background-video">

				<?php
				if ( $select_background_type == 'background_youtube' ) {
					$youtube_link_desktop = get_sub_field( 'youtube' );
					$youtube_link_mobile  = get_sub_field( 'youtube_mobile' );

					// Function to extract YouTube video ID from any valid YouTube URL format
					function get_youtube_video_id( $url ) {
						// Regular expression to capture YouTube video ID
						preg_match( '/(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/(?:watch\?v=|embed\/|v\/|.+\?v=)|youtu\.be\/)([^&?\/\s]{11})/i', $url, $matches );
						return $matches[1] ?? ''; // Return the video ID or an empty string if not found
					}

					// Extract video IDs for desktop and mobile URLs
					$youtube_id_desktop = get_youtube_video_id( $youtube_link_desktop );
					$youtube_id_mobile  = get_youtube_video_id( $youtube_link_mobile );

					// Ensure video ID is available, otherwise do not render iframe
					if ( $youtube_id_desktop ) {
						?>
							<div class="ga-youtube-background" style="padding:56.25% 0 0 0;position:relative;">
								<iframe src="https://www.youtube.com/embed/<?php echo esc_attr( $youtube_id_desktop ); ?>?autoplay=1&loop=1&controls=0&mute=1&showinfo=0&rel=0" style="position:absolute;top:0;left:0;width:100%;height:100%;" frameborder="0" allow="autoplay; fullscreen; modestbranding; picture-in-picture; encrypted-media; gyroscope" allowfullscreen></iframe>
							</div>
						<?php
					}

					// Optional: Render mobile iframe if different mobile video ID exists
					if ( $youtube_id_mobile && $youtube_id_mobile !== $youtube_id_desktop ) {
						?>
							<div style="display: none;" class="ga-youtube-background-mobile" style="padding:56.25% 0 0 0;position:relative;">
								<iframe src="https://www.youtube.com/embed/<?php echo esc_attr( $youtube_id_mobile ); ?>?autoplay=1&loop=1&controls=0&mute=1&showinfo=0&rel=0" style="position:absolute;top:0;left:0;width:100%;height:100%;" frameborder="0" allow="autoplay; fullscreen; modestbranding; picture-in-picture; encrypted-media; gyroscope" allowfullscreen></iframe>
							</div>
						<?php
					}
				}


				if ( $select_background_type == 'background_vimeo' ) {
					$vimeo_id_desktop = get_sub_field( 'vimeo' );
					$vimeo_id_mobile  = get_sub_field( 'vimeo_mobile' );

					if ( $vimeo_id_desktop ) {
						?>
							<div class="ga-hero-viemo-background" style="padding:56.25% 0 0 0;position:relative;">
								<iframe src="https://player.vimeo.com/video/<?php echo $vimeo_id_desktop; ?>?autoplay=1&loop=1&title=0&byline=0&portrait=0&controls=0&muted=1" style="position:absolute;top:0;left:0;width:100%;height:100%;" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
							</div>
							<?php
					}

					if ( $vimeo_id_mobile && $vimeo_id_mobile !== $vimeo_id_desktop ) {
						?>
							<div style="display: none;" class="ga-hero-viemo-background-mobile" style="padding:56.25% 0 0 0;position:relative;">
								<iframe src="https://player.vimeo.com/video/<?php echo $vimeo_id_mobile; ?>?autoplay=1&loop=1&title=0&byline=0&portrait=0&controls=0&muted=1" style="position:absolute;top:0;left:0;width:100%;height:100%;" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
							</div>
							<?php
					}
				}

				if ( $select_background_type == 'background_mp4' ) {
					$mp4_video_desktop_link = get_sub_field( 'desktop_mp4_mkv' );
					$mp4_video_mobile_link  = get_sub_field( 'mobile_mp4_mkv' );

					$fallback_desktop_image_url = get_sub_field( 'desktop_bg_poster' );
					$fallback_mobile_image_url  = get_sub_field( 'mobile_bg_poster' );

					if ( $mp4_video_desktop_link ) {
						?>
							<video class="ga-hero-video-background" autoplay muted loop playsinline poster="<?php echo $fallback_desktop_image_url; ?>">
								<source src="<?php echo $mp4_video_desktop_link; ?>" type="video/mp4">
							</video>
							<?php
					}

					if ( $mp4_video_mobile_link && $mp4_video_mobile_link !== $mp4_video_desktop_link ) {
						?>
							<video style="display: none;" class="ga-hero-video-background-mobile" autoplay muted loop playsinline poster="<?php echo $fallback_mobile_image_url; ?>">
								<source src="<?php echo $mp4_video_mobile_link; ?>" type="video/mp4">
							</video>
							<?php
					}
				}
				?>

				</div>

				<div class="container">
					<div class="hero-wrapper">
						<div class="slider-<?php echo $id; ?> hero-slider">
							<?php
							if ( have_rows( 'hero_slider_content' ) ) :
								while ( have_rows( 'hero_slider_content' ) ) :
									the_row();
									$heading               = get_sub_field( 'heading' );
									$content               = get_sub_field( 'content' );
									$button_label_and_link = get_sub_field( 'button_label_and_link' );
									$button_title          = isset( $button_label_and_link['title'] ) ? $button_label_and_link['title'] : '';
									$button_url            = isset( $button_label_and_link['url'] ) ? $button_label_and_link['url'] : '';
									$button_target         = isset( $button_label_and_link['target'] ) ? $button_label_and_link['target'] : '';

									?>
									<div class="hero-text slider-item">
										<h2><?php echo $heading; ?></h2>
										<p>
											<?php echo $content; ?>
										</p>
										<div class="btn-wrapper">
											<a href="<?php echo $button_url; ?>" class="btn btn-white-border"
												target="<?php echo $button_target; ?>"><?php echo $button_title; ?></a>
										</div>
									</div>
									<?php

								endwhile;
							endif;
							?>
						</div>
						<div class="progress">
							<div class="hero-progress-bar"></div>
						</div>
					</div>
				</div>
			</section>

			<?php
		}

		if ( get_row_layout() == 'products_and_categories' ) {

			$block_settings           = get_sub_field( 'block_settings' );
			$section_heading          = isset( $block_settings['section_heading'] ) ? $block_settings['section_heading'] : '';
			$section_background_color = isset( $block_settings['section_background_color'] ) ? $block_settings['section_background_color'] : '';

			$slider_options = isset( $block_settings['slider_option'] ) ? $block_settings['slider_option'] : '';

			?>
			<div class="products-slider py-64 <?php echo $slider_options . ' ' . $class_name; ?>" <?php echo $anchor; ?>
				data-id="<?php echo $id; ?>" style="background-color: <?php echo $section_background_color; ?>">
				<div class="container">
					<h4><?php echo $section_heading; ?></h4>
				</div>
				<div class="slider-wrapper">

					<?php
					if ( have_rows( 'slides' ) ) :
						?>
						<div class="our-products-slider slider-<?php echo $id; ?>">
							<?php
							while ( have_rows( 'slides' ) ) :
								the_row();


								if ( get_sub_field( 'slide_type' ) == 'product' && $slider_options == 'onlyproducts' || $slider_options == 'bothcategorybackground' ) {

									if ( have_rows( 'slide_content_product' ) ) {
										while ( have_rows( 'slide_content_product' ) ) {
											the_row();

											$button_textlink = get_sub_field( 'button_textlink' );
											$button_link     = isset( $button_textlink['url'] ) ? $button_textlink['url'] : '';
											$button_text     = isset( $button_textlink['title'] ) ? $button_textlink['title'] : '';
											$button_target   = isset( $button_textlink['target'] ) ? $button_textlink['target'] : '';

											$product_id = get_sub_field( 'select_product' );

											if ( empty( $product_id ) ) {
												continue;
											}
											$ga_product       = wc_get_product( $product_id[0] );
											$product_category = get_the_terms( $product_id[0], 'product_cat' ); // echo $product_category[0]->name;
											$product_link     = get_permalink( $product_id[0] );

											$product_device_series = $ga_product->get_attribute('series');

											?>
											<div class="slider-item" itemscope itemtype="https://schema.org/Product" >

												<div class="img-block">
													<a href="<?php echo $product_link; ?>" itemprop="url">
														<?php
														echo get_the_post_thumbnail(
															$product_id[0],
															'medium',
															array(
																'decoding' => 'async',
																'alt'      => get_the_title(),
															)
														);
														?>
													</a>
												</div>
												<div class="content-block">

													<a href="<?php echo $product_link; ?>" itemprop="url">
															<h4><?php  echo $ga_product->get_title(); ?></h4>
														<p itemprop="name"><?php echo $product_device_series; ?></p>
													</a>

													<?php
													if ( $ga_product->get_review_count() > 0 ) :
														/**
														 * Display the product rating
														 * param 1: product id
														 */
														echo ga_display_product_rating( $product_id[0] );
													endif;
													?>

													<?php
													if($ga_product->get_type() == "composite"){  // ET ADDED logic to show proper price
														$product_price        = $ga_product->get_min_raw_price();

													}else{
														$product_price        = $ga_product->get_price();
													}

														$product_currency     = get_woocommerce_currency();
														$product_availability = $ga_product->is_in_stock() ? 'InStock' : 'OutOfStock';
													?>

													<p class="price-tag" itemprop="offers" itemscope itemtype="https://schema.org/Offer">
														<?php if ( ! $ga_product->is_in_stock() ) : ?>
															<span class="sold-out" itemprop="availability" content="https://schema.org/OutOfStock">Sold out!</span>
														<?php else : ?>
															<span itemprop="priceCurrency" content="<?php echo $product_currency; ?>"></span>

															<?php if ( $ga_product->is_on_sale() && $ga_product->get_type() != "composite") : ?>
																<span class="regular-price" style="text-decoration: line-through;">
																	<?php echo wc_price( $ga_product->get_regular_price() ); ?>
																</span>
																<span class="sale-price" itemprop="price">
																	<?php echo wc_price( $ga_product->get_sale_price() ); ?>
																</span>
																<meta itemprop="priceValidUntil" content="<?php //echo $product->get_date_on_sale_to() ? $product->get_date_on_sale_to()->date( 'Y-m-d' ) : ''; ?>" />
															<?php else : ?>
																<span class="price" itemprop="price">
																	<?php echo $product_price > 0 ? wc_price( $product_price ) : ''; ?>
																</span>
															<?php endif; ?>

															<link itemprop="availability" href="https://schema.org/<?php echo $product_availability; ?>">
														<?php endif; ?>
													</p>

													<div class="link-block product-link">
														<a href="<?php echo $button_link; ?>" class="btn btn-black-border"
															target="<?php echo $button_target; ?>"><?php echo $button_text; ?></a>
													</div>
												</div>
											</div>
											<?php
										}
									}
								}

								if ( get_sub_field( 'slide_type' ) == 'category' && $slider_options == 'onlycategory' || $slider_options == 'bothcategorybackground' ) {

									if ( have_rows( 'slide_content_category' ) ) {
										while ( have_rows( 'slide_content_category' ) ) {
											the_row();
											$btn_class = '';
											if ( $slider_options == 'bothcategorybackground' ) {
												$btn_class = 'btn-black-border';
											}

											if ( get_sub_field( 'select_category_content_layout' ) == 'default' ) {

												$default_category_content = get_sub_field( 'default_category_content' );

												$product_term = $default_category_content['select_product_category'];

												if ( ! empty( $product_term ) ) {


													$product_term_id = $product_term->term_id;

													$product_term = get_term( $product_term_id, 'product_cat' );

													$product_term_name = $product_term->name;

													$product_term_link = get_term_link( $product_term_id, 'product_cat' );

													$product_term_thumbnail = get_term_meta( $product_term_id, 'thumbnail_id', true );

													$product_term_thumbnail = wp_get_attachment_url( $product_term_thumbnail );

													?>
													<div class="slider-item slider-item-bg"
														style="background-image: url('<?php echo $product_term_thumbnail; ?>');">
														<div class="content-block">
															<a href="<?php echo $product_term_link; ?>">	<h4><?php echo $product_term_name; ?></h4></a>
															<div class="link-block product-link">
																<a href="<?php echo $product_term_link; ?>" class="btn <?php echo $btn_class; ?>">Explore
																	<?php echo $product_term_name; ?></a>
															</div>
														</div>
													</div>
													<?php
												}
											}

											if ( get_sub_field( 'select_category_content_layout' ) == 'custom' ) {
												$custom_category_content = get_sub_field( 'custom_category_content' );

												$custom_category_content_heading = isset( $custom_category_content['slide_heading'] ) ? $custom_category_content['slide_heading'] : '';

												$custom_button_textlink = $custom_category_content['button_textlink'];

												$custom_button_link = isset( $custom_button_textlink['url'] ) ? $custom_button_textlink['url'] : '';

												$custom_button_text = isset( $custom_button_textlink['title'] ) ? $custom_button_textlink['title'] : '';

												$custom_button_target = isset( $custom_button_textlink['target'] ) ? $custom_button_textlink['target'] : '';

												$custom_button_type_class = $custom_category_content['button_type'];

												if ( $custom_button_type_class == 'border' ) {
													$custom_button_type_class = 'btn btn-black-border';
												}

												$custom_slide_background_image = isset( $custom_category_content['slide_background_image'] ) ? $custom_category_content['slide_background_image'] : '';

												$custom_slide_background_image_url = isset( $custom_slide_background_image['url'] ) ? $custom_slide_background_image['url'] : '';

												?>
												<div class="slider-item slider-item-bg"
													style="background-image: url('<?php echo $custom_slide_background_image_url; ?>');">
													<div class="content-block">
															<a href="<?php echo $custom_button_link; ?>">	<h4><?php echo $custom_category_content_heading; ?></h4></a>
														<div class="link-block product-link">
															<a href="<?php echo $custom_button_link; ?>"
																class="<?php echo $custom_button_type_class; ?>"><?php echo $custom_button_text; ?></a>
														</div>
													</div>
												</div>
												<?php
											}
										}
									}
								}

							endwhile;
							?>
						</div>
						<div class="slider-counter">
							<span class="custom-prev-arrow">
								<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
									<mask id="path-1-inside-1_1_737" fill="white">
										<path
											d="M5.65674 11.6567L-0.000116348 5.99988L5.65674 0.34303L11.3136 5.99988L5.65674 11.6567Z" />
									</mask>
									<path
										d="M-0.000116348 5.99988L-1.41433 4.58567L-2.82854 5.99988L-1.41433 7.4141L-0.000116348 5.99988ZM7.07095 10.2425L1.4141 4.58567L-1.41433 7.4141L4.24252 13.071L7.07095 10.2425ZM1.4141 7.4141L7.07095 1.75724L4.24252 -1.07118L-1.41433 4.58567L1.4141 7.4141Z"
										fill="#231F20" mask="url(#path-1-inside-1_1_737)" />
								</svg>
							</span>
							<span class="current-slide">1</span> / <span class="total-slides">3</span>
							<span class="custom-next-arrow">
								<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
									<mask id="path-1-inside-1_1_739" fill="white">
										<path d="M5.97046 0.343262L11.6273 6.00012L5.97046 11.657L0.313605 6.00012L5.97046 0.343262Z" />
									</mask>
									<path
										d="M11.6273 6.00012L13.0415 7.41433L14.4557 6.00012L13.0415 4.5859L11.6273 6.00012ZM4.55625 1.75748L10.2131 7.41433L13.0415 4.5859L7.38467 -1.07095L4.55625 1.75748ZM10.2131 4.5859L4.55625 10.2428L7.38467 13.0712L13.0415 7.41433L10.2131 4.5859Z"
										fill="#231F20" mask="url(#path-1-inside-1_1_739)" />
								</svg>
							</span>
						</div>
						<?php
					endif;
					?>
				</div>
			</div>
			<?php
		}

		if ( get_row_layout() == 'trusted_logos' ) {
			$section_heading = get_sub_field( 'section_heading' );
			if ( have_rows( 'add_image' ) ) {
				?>
				<div class="trusted-organization py-64">
					<div class="container">

						<h5><?php echo $section_heading; ?></h5>
						<div class="marquee-slider">
						<?php
						while ( have_rows( 'add_image' ) ) {
							the_row();
							$logo_image = get_sub_field( 'upload_image' );

							// Define parameters for ga_custom_post_thumbnail_html function
							$html              = ''; // Initial HTML content, empty as it will be generated by the function
							$post_id           = get_the_ID(); // Current post ID in the loop
							$post_thumbnail_id = $logo_image['ID']; // Image ID from the ACF field
							$size              = 'medium'; // Define the size you want to use, e.g., 'medium'
							$attr              = array(); // Additional attributes, can be left empty if not needed

							// Call the function to generate the custom HTML for the image
							$custom_image_html = ga_custom_post_thumbnail_html( $html, $post_id, $post_thumbnail_id, $size, $attr );

							// Output the custom HTML
							?>
								<div class="marquee-block">
								<?php echo $custom_image_html; ?>
								</div>
								<?php
						}
						?>
						</div>
					</div>
				</div>
				<?php
			}
		}

		if ( get_row_layout() == 'testimonialsreviews' ) {

			$section_background_image     = get_sub_field( 'section_background_image' );
			$section_background_image_url = isset( $section_background_image['url'] ) ? $section_background_image['url'] : '';

			$left_content                   = get_sub_field( 'left_content' );
			$left_content_heading           = isset( $left_content['heading'] ) ? $left_content['heading'] : '';
			$left_content_subheading        = isset( $left_content['content'] ) ? $left_content['content'] : '';
			$left_content_reviews_image_id  = isset( $left_content['reviews_stars'] ) ? $left_content['reviews_stars'] : '';
			$left_content_reviews_image_url = wp_get_attachment_url( $left_content_reviews_image_id );

			$right_content = get_sub_field( 'testimonials' );
			?>
			<section class="testimonials py-64" style="background-image: url('<?php echo $section_background_image_url; ?>');">
				<div class="container">
					<div class="left-block">
						<div class="flex-space">
							<h3><?php echo $left_content_heading; ?></h3>
							<p><?php echo $left_content_subheading; ?></p>
							<div class="review-block">
								<img src="<?php echo $left_content_reviews_image_url; ?>" alt="">
							</div>
						</div>
						<div class="testimonial-counter">
							<span class="custom-prev-arrow">
								<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
									<mask id="path-1-inside-1_1_737" fill="white">
										<path
											d="M5.65674 11.6567L-0.000116348 5.99988L5.65674 0.34303L11.3136 5.99988L5.65674 11.6567Z" />
									</mask>
									<path
										d="M-0.000116348 5.99988L-1.41433 4.58567L-2.82854 5.99988L-1.41433 7.4141L-0.000116348 5.99988ZM7.07095 10.2425L1.4141 4.58567L-1.41433 7.4141L4.24252 13.071L7.07095 10.2425ZM1.4141 7.4141L7.07095 1.75724L4.24252 -1.07118L-1.41433 4.58567L1.4141 7.4141Z"
										fill="#231F20" mask="url(#path-1-inside-1_1_737)" />
								</svg>
							</span>
							<span class="current-slide">1</span> / <span class="total-slides">3</span>
							<span class="custom-next-arrow">
								<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
									<mask id="path-1-inside-1_1_739" fill="white">
										<path d="M5.97046 0.343262L11.6273 6.00012L5.97046 11.657L0.313605 6.00012L5.97046 0.343262Z" />
									</mask>
									<path
										d="M11.6273 6.00012L13.0415 7.41433L14.4557 6.00012L13.0415 4.5859L11.6273 6.00012ZM4.55625 1.75748L10.2131 7.41433L13.0415 4.5859L7.38467 -1.07095L4.55625 1.75748ZM10.2131 4.5859L4.55625 10.2428L7.38467 13.0712L13.0415 7.41433L10.2131 4.5859Z"
										fill="#231F20" mask="url(#path-1-inside-1_1_739)" />
								</svg>
							</span>
						</div>
					</div>
					<div class="testimonial-slider">
						<?php
						if ( have_rows( 'testimonials' ) ) :
							?>
								<?php
								while ( have_rows( 'testimonials' ) ) :
									the_row();
									if ( have_rows( 'add_slide' ) ) {
										while ( have_rows( 'add_slide' ) ) {
											the_row();

											$testimonial_title   = get_sub_field( 'title' );
											$testimonial_content = get_sub_field( 'content' );
											$testimonial_author  = get_sub_field( 'arthur' );
											?>
											<div class="testimonial-slide">
												<h2><?php echo $testimonial_title; ?></h2>
												<p class="h6"><?php echo $testimonial_content; ?></p>
												<span class="arthur"><?php echo $testimonial_author; ?></span>
											</div>
											<?php
										}
									}
								endwhile;
								?>
							<?php
						endif;
						?>
					</div>
				</div>
			</section>
			<?php
		}
	}
}
