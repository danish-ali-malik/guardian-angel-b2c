<?php
/**
 * Reviews tab on WooCommerce product page
 * unset default reviews tab and add custom reviews tab according to design
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * Registering another comment type for reviews
 */

// Add custom review types "Question" and "Photo" in the reviews filter
add_filter( 'woocommerce_product_reviews_list_table_item_types', 'ga_add_review_types' );

function ga_add_review_types( $item_types ) {
	$item_types['question'] = __( 'Questions', 'guardian-angel' );
	$item_types['photo']    = __( 'Photos', 'guardian-angel' );
	$item_types['video']    = __( 'Videos', 'guardian-angel' );

	return $item_types;
}

// Adding anothe column name as Comment Type in the reviews list table

add_filter( 'woocommerce_product_reviews_table_columns', 'ga_add_review_type_column' );
function ga_add_review_type_column( $columns ) {
	$new_columns = array();
	foreach ( $columns as $key => $value ) {
		if ( 'author' === $key ) {
			$new_columns['comment_type'] = __( 'Type', 'guardian-angel' );
		}
		$new_columns[ $key ] = $value;
	}

	unset( $new_columns['type'] );

	return $new_columns;
}


//output the content of the column
add_filter( 'woocommerce_product_reviews_table_column_comment_type_content', 'ga_output_review_type_column_content', 10, 2 );

function ga_output_review_type_column_content( $output, $item ) {

	$comment_type = $item->comment_type;

	if ( ! empty( $comment_type ) ) {
		if ( 'question' === $comment_type ) {
			$output = 'Question';
		} elseif ( 'photo' === $comment_type ) {
			$output = 'Photo';
		} elseif ( 'review' === $comment_type ) {
			$output = 'Review';
		} elseif ( 'comment' === $comment_type ) {
			$output = 'Reply';
		} elseif ( 'video' === $comment_type ) {
			$output = 'Video';
		}
	}

	return $output;
}

/**
 * Function to get the reviews count
 */
function ga_get_reviews_count( $product_id ) {
	$product = wc_get_product( $product_id );
	if ( !$product ) {
		return 0;
	}

	$args = array(
		'status' => 'approve',
		'type' => array('review', 'photo', 'video'),
		'count' => true // Use count query instead of fetching all comments
	);

	if ( $product->get_type() === 'composite' ) {
		$components = $product->get_components();
		if ( !empty( $components ) ) {
			// Get first component's options without loop
			$component = reset( $components );
			$component_ids = $component->get_options();
			
			if ( !empty( $component_ids ) ) {
				// Include both composite product ID and component IDs
				$post_ids = array_merge([$product->get_id()], $component_ids);
				$args['post_type'] = 'product';
				$args['post__in'] = $post_ids;
			}
		}
	} else {
		$args['post_id'] = $product_id;
	}

	// Get count directly from database
	return get_comments( $args );
}


// add_filter( 'woocommerce_product_tabs', 'ga_woocommerce_product_tabs');

function ga_woocommerce_product_tabs( $tabs ) {
	global $product;
	unset( $tabs['reviews'] ); // Remove the reviews tab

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

function ga_get_old_review_photo($custom_id) {
	
    $attachment = get_posts([
        'post_type'      => 'attachment',
        'meta_key'       => '_original_image_id',
        'meta_value'     => $custom_id,
        'posts_per_page' => 1,
        'fields'         => 'ids', // Optimized: Fetch only IDs
    ]);

    return !empty($attachment) ? wp_get_attachment_url($attachment[0]) : false;
}


// Display Reviews in the custom tab
function ga_cr_reviews_tab_content() {

	$full_star_svg = '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.0898 0.852051L13.0904 6.80595L19.6368 7.84057L14.943 12.5542L15.9921 19.1475L10.0898 16.1079L4.19061 19.1475L5.23971 12.5542L0.545898 7.84057L7.09236 6.80595L10.0898 0.852051Z" fill="#231F20" stroke="#231F20"/></svg>';

	$half_star_svg = '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="halfStarGradient" x1="0" y1="0" x2="1" y2="0"><stop offset="50%" stop-color="#231F20" /><stop offset="50%" stop-color="transparent" /</linearGradient></defs><path d="M10.0898 0.852051L13.0904 6.80595L19.6368 7.84057L14.943 12.5542L15.9921 19.1475L10.0898 16.1079L4.19061 19.1475L5.23971 12.5542L0.545898 7.84057L7.09236 6.80595L10.0898 0.852051Z" fill="url(#halfStarGradient)" stroke="#231F20" stroke-width="0.5"/></svg>';

	$empty_star_svg = '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.0898 0.852051L13.0904 6.80595L19.6368 7.84057L14.943 12.5542L15.9921 19.1475L10.0898 16.1079L4.19061 19.1475L5.23971 12.5542L0.545898 7.84057L7.09236 6.80595L10.0898 0.852051Z" fill="none" stroke="#231F20"/></svg>';

	$empty_star_svg_popup = '<svg width="26" height="25" viewBox="0 0 26 25" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0_2100_9120)"><path d="M12.6057 1.36635L16.0952 8.29018L16.2105 8.51902L16.4636 8.55903L24.084 9.76338L18.6177 15.2529L18.4382 15.4331L18.4782 15.6842L19.6992 23.3581L12.8344 19.8229L12.6054 19.705L12.3765 19.8229L5.51604 23.3578L6.73703 15.6842L6.77699 15.4331L6.59753 15.2529L1.13114 9.76338L8.75158 8.55903L9.00484 8.519L9.12013 8.28999L12.6057 1.36635Z" stroke="#636466"/></g><defs><clipPath id="clip0_2100_9120"><rect width="25.0433" height="23.9998" fill="white" transform="translate(0.0859375 0.254883)"/></clipPath></defs></svg>';

	$total_reviews = ga_get_reviews_count( get_the_ID() );

	?>
	<div class="ga-cr-reviews-content-wrapper">
		<div class="ga-cr-section-1">
			<div class="left-review-section">
				<?php
				//if rating count > 1 then show reviews otherwise show review
				if ( $total_reviews >= 1 ) {
					?>
					<div class="ga-customer-reviews">
						<h4><?php esc_html_e( 'Customer Reviews', 'guardian-angel' ); ?></h4>
						<div class="ga-cr-rating">
							<div class="ga-cr-stars">
								<?php

								$ga_ratings = ga_get_custom_product_rating( get_the_ID() );

								$average        = isset( $ga_ratings['average_rating'] ) ? $ga_ratings['average_rating'] : 0;
								$rating_count   = isset( $ga_ratings['product_review_count'] ) ? $ga_ratings['product_review_count'] : 0;
								$average_rating = wc_get_rating_html( $average, $rating_count );

								//if star rating is 5 then dont use decimal in star rating otherwise use decimal
								if ( $average == 5.00 ) {
									$average_rating = str_replace( '.00', '', $average_rating );
								}
								echo $average_rating . '<span class="star-rating-value">' . esc_html( $average ) . ' ' . __( 'out of 5', 'guardian-angel' ) . '</span>';

								?>
							</div>
						</div>
						<div class="ga-toggle-review-by-feature">
							<p class="total-ratings"><?php echo esc_html( $total_reviews ); ?> <?php esc_html_e( 'ratings', 'guardian-angel' ); ?></p>
							<span class="toggle-link">
								<?php esc_html_e( 'See more', 'guardian-angel' ); ?>
								<span class="arrow-icon">
									<svg width="8" height="8" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
										<mask id="path-1-inside-1_2102_9453" fill="white">
										<path d="M12 6L6.34315 11.6569L0.686292 6L6.34315 0.343146L12 6Z"/>
										</mask>
										<path d="M6.34315 11.6569L4.92893 13.0711L6.34315 14.4853L7.75736 13.0711L6.34315 11.6569ZM10.5858 4.58579L4.92893 10.2426L7.75736 13.0711L13.4142 7.41421L10.5858 4.58579ZM7.75736 10.2426L2.10051 4.58579L-0.727922 7.41421L4.92893 13.0711L7.75736 10.2426Z" fill="#231F20" mask="url(#path-1-inside-1_2102_9453)"/>
									</svg>
								</span>
							</span>
						</div>
					</div>

					<div class="ga-review-by-feature" style="display: none;">
						<h5 class="ga-review-by-feature-title"><?php esc_html_e( 'By feature', 'guardian-angel' ); ?></h5>
						<?php
						$rating_categories = array(
							'easy_to_use'     => __( 'Easy to use', 'guardian-angel' ),
							'battery_life'    => __( 'Battery Life', 'guardian-angel' ),
							'brightness'      => __( 'Brightness', 'guardian-angel' ),
							'durability'      => __( 'Durability', 'guardian-angel' ),
							'value_for_money' => __( 'Value for money', 'guardian-angel' ),
						);

						$rating_sums   = array_fill_keys( array_keys( $rating_categories ), 0 );
						$rating_counts = array_fill_keys( array_keys( $rating_categories ), 0 );

						// Get all reviews
						$product = wc_get_product(get_the_ID());
						$args = array(
							'status' => 'approve',
							'type' => array('review', 'photo', 'video') // Add type filter to only get reviews
						);

						if ($product->get_type() === 'composite') {
							$components = $product->get_components();
							if (!empty($components)) {
								// Get first component's options
								$component = reset($components);
								$component_ids = $component->get_options();
								
								if (!empty($component_ids)) {
									// Include both composite product ID and component IDs
									$post_ids = array_merge([$product->get_id()], $component_ids);
									$args['post_type'] = 'product';
									$args['post__in'] = $post_ids;
								}
							}
						} else {
							$args['post_id'] = get_the_ID();
						}

						$comments = get_comments($args);

						// Process ratings
						foreach ( $comments as $comment ) {
							$ratings = get_comment_meta( $comment->comment_ID, 'rating_by_features', true );
							
							// Handle old ratings
							$old_ratings = array(
								'easy_to_use'     => get_comment_meta( $comment->comment_ID, 'wc_product_reviews_pro_review_qualifier_386', true ),
								'battery_life'    => get_comment_meta( $comment->comment_ID, 'wc_product_reviews_pro_review_qualifier_387', true ),
								'brightness'      => get_comment_meta( $comment->comment_ID, 'wc_product_reviews_pro_review_qualifier_388', true ),
								'durability'      => get_comment_meta( $comment->comment_ID, 'wc_product_reviews_pro_review_qualifier_389', true ),
								'value_for_money' => get_comment_meta( $comment->comment_ID, 'wc_product_reviews_pro_review_qualifier_390', true ),
							);

							// Merge new and old ratings
							foreach ( $rating_categories as $key => $label ) {
								$new_rating = is_array( $ratings ) && isset( $ratings[ $key ] ) ? floatval( $ratings[ $key ] ) : 0;
								$old_rating = ! empty( $old_ratings[ $key ] ) ? floatval( $old_ratings[ $key ] ) : 0;

								// Only add valid ratings (greater than 0)
								if ( $new_rating > 0 ) {
									$rating_sums[ $key ] += $new_rating;
									$rating_counts[ $key ]++;
								}
								if ( $old_rating > 0 ) {
									$rating_sums[ $key ] += $old_rating;
									$rating_counts[ $key ]++;
								}
							}
						}

						$loop_count = 0;

						// Render average ratings
						foreach ( $rating_categories as $key => $label ) :
							++$loop_count;
							$average_rating = $rating_counts[ $key ] > 0 ? round( $rating_sums[ $key ] / $rating_counts[ $key ], 1 ) : 0;
							?>
							<div class="ga-review-by-feature-item" style="<?php echo $loop_count > 3 ? 'display:none;' : ''; ?>">
								<div class="ga-review-by-feature-label"><?php echo esc_html( $label ); ?></div>
								<div class="ga-review-by-feature-stars">
									<?php
									$full_stars = floor( $average_rating );
									$half_star = $average_rating - $full_stars >= 0.5;
									$empty_stars = 5 - $full_stars - ( $half_star ? 1 : 0 );

									// Output full stars
									for ( $i = 0; $i < $full_stars; $i++ ) {
										echo '<span class="star">' . $full_star_svg . '</span>';
									}

									// Output half star if needed
									if ( $half_star ) {
										echo '<span class="star">' . $half_star_svg . '</span>';
									}

									// Output empty stars
									for ( $i = 0; $i < $empty_stars; $i++ ) {
										echo '<span class="star">' . $empty_star_svg . '</span>';
									}
									?>
									<span class="ga-review-by-feature-average"><?php echo number_format( $average_rating, 1 ); ?></span>
								</div>
							</div>
						<?php endforeach; ?>

						<div class="ga-toggle-review-by-feature-item">
							<span class="toggle-link">
								<?php esc_html_e( 'See More', 'guardian-angel' ); ?>
								<span class="arrow-icon">
									<svg width="8" height="8" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M12 6L6.34315 11.6569L0.686292 6L6.34315 0.343146L12 6Z" fill="#231F20" />
									</svg>
								</span>
							</span>
						</div>
					</div>


					<?php
				}

				// Check if reviews are restricted to verified owners
				$require_verified = get_option( 'woocommerce_review_rating_verification_required' ) === 'yes';

				// Check if the current user is verified for the product
				$is_verified_user = false;

				if ( is_user_logged_in() && $require_verified ) {
					$current_user     = wp_get_current_user();
					$is_verified_user = wc_customer_bought_product( $current_user->user_email, $current_user->ID, get_the_ID() );
				}

				// Determine whether to show the review form
				if ( ! $require_verified || ( $require_verified && $is_verified_user ) ) {

					?>
					<div class="ga-review-this-product">
						<h4>
							<?php echo $total_reviews >= 1 ? esc_html__( 'Review This Product', 'guardian-angel' ) : esc_html__( 'Be the first to review this product', 'guardian-angel' ); ?>
						</h4>
						<p><?php esc_html_e( 'Share your thoughts with other customers', 'guardian-angel' ); ?></p>
						<button class="ga-toggle-review-popup-wrapper btn btn-black-border"><?php esc_html_e( 'Write a customer review', 'guardian-angel' ); ?></button>
						<div class="ga-review-popup-wrapper" style="display: none;">
							<div class="ga-review-popup">
								<button class="ga-review-popup-close">
									<span>
										<svg width="32" height="32" viewBox="0 0 46 46" fill="none" xmlns="http://www.w3.org/2000/svg">
											<line x1="34.418" y1="11.0401" x2="11.7906" y2="33.6675" stroke="#231F20" stroke-width="2"/>
											<line x1="35.0038" y1="33.629" x2="12.3764" y2="11.0016" stroke="#231F20" stroke-width="2"/>
										</svg>
									</span>
								</button>
								<div class="ga-review-popup-header">
									<h5 class="ga-review-popup-tab active"><?php esc_html_e( 'Review Product', 'guardian-angel' ); ?></h5>
									<h5 class="ga-review-popup-tab-question"><?php esc_html_e( 'Ask Question', 'guardian-angel' ); ?></h5>
								</div>
								<div class="ga-review-popup-form-wrapper">
									<hr class="ga-review-popup-divider" />
									<p class="ga-review-popup-instructions"><?php esc_html_e( 'Share your thoughts with other customers', 'guardian-angel' ); ?></p>
									<form class="ga-review-popup-form" enctype="multipart/form-data" method="post" action="">
										<div class="ga-review-popup-group">
											<input type="text" id="headline" name="headline" class="ga-review-popup-input" placeholder="<?php esc_html_e( 'Add a Headline (optional)', 'guardian-angel' ); ?>" />
										</div>
										<div class="ga-review-popup-group">
											<textarea id="review" name="review" class="ga-review-popup-textarea" placeholder="<?php esc_html_e( 'Write your review*', 'guardian-angel' ); ?>" required ></textarea>
										</div>
										<div class="ga-review-popup-star-group">
												<?php
												$rating_categories_popup = array(
													'easy_to_use'     => __( 'Easy to use', 'guardian-angel' ),
													'battery_life'    => __( 'Battery Life', 'guardian-angel' ),
													'brightness'      => __( 'Brightness', 'guardian-angel' ),
													'durability'      => __( 'Durability', 'guardian-angel' ),
													'value_for_money' => __( 'Value for money', 'guardian-angel' ),
												);
												foreach ( $rating_categories_popup as $key => $label ) : ?>
												<div class="ga-review-popup-rating">
													<label class="ga-review-popup-label"><?php echo esc_html( $label ); ?></label>
													<div class="ga-review-popup-stars">
														<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
															<span class="star" data-value="<?php echo esc_attr( $i ); ?>" data-category="<?php echo esc_attr( $key ); ?>"><?php echo $empty_star_svg_popup; ?></span>
														<?php endfor; ?>
													</div>
												</div>
											<?php endforeach; ?>
										</div>

										<div class="ga-review-popup-group">
											<label for="upload_type_photo">
												<input type="radio" id="upload_type_photo" name="upload_type" value="photo" checked />
												<?php esc_html_e( 'Upload Photos', 'guardian-angel' ); ?>
											</label>
											<label for="upload_type_video">
												<input type="radio" id="upload_type_video" name="upload_type" value="video" />
												<?php esc_html_e( 'Upload Video', 'guardian-angel' ); ?>
											</label>
										</div>

										<!-- Photo Upload Section -->
										<div class="ga-review-popup-group photo-upload">
											<label for="ga_review_photos" class="ga-review-popup-label">
												<?php esc_html_e( 'Upload Photos (Max 5)', 'guardian-angel' ); ?>
											</label>

											<input type="file" id="ga_review_photos" name="ga_review_photos[]" class="ga-review-popup-file-input" multiple />
											<div class="file-upload-error" style="color: red; font-size: 12px;"></div>
											<div class="image-preview-container" style="margin-top: 10px;"></div>
											<div class="progress-bar-wrapper" style="display:none;margin-top: 10px;width: 100%;background-color: #f0f0f0;height: 20px;position: relative;">
												<div class="progress-bar" style="height: 100%;background-color: #4CAF50;width: 0%;transition: width 0.3s ease;"></div>
												<div class="progress-status" style="position: absolute;top: 100%;left: 0;width: 100%;text-align: center;margin-top: 5px;font-size: 12px;"></div>
											</div>
										</div>

										<!-- Video Upload Section -->
										<div class="ga-review-popup-group video-upload" style="display: none;">
											<label for="ga_video_review" class="ga-review-popup-label">
												<?php esc_html_e( 'Video Review (optional)', 'guardian-angel' ); ?>
											</label>

											<input type="file" id="ga_video_review" name="ga_video_review" accept="video/*" max="104857600" class="ga-review-popup-file-input" />
											<div class="file-upload-error" style="color: red; font-size: 12px;"></div>

											<div class="video-progress-bar-container" style="display:none;margin-top: 10px;">
												<div class="video-progress-bar" style="height: 20px;background-color: #f0f0f0;">
													<div class="video-progress-bar-fill" style="height: 100%;background-color: #4CAF50;width: 0%;transition: width 0.3s ease;"></div>
												</div>
												<div class="video-progress-status" style="margin-top: 5px;font-size: 12px;"></div>
											</div>
										</div>

										<?php
										if ( is_user_logged_in() ) {
											$current_user = wp_get_current_user();
											?>
												<input type="hidden" id="name" name="name" value="<?php echo esc_attr( $current_user->display_name ); ?>" />
												<input type="hidden" id="email" name="email" value="<?php echo esc_attr( $current_user->user_email ); ?>" />
												<?php
										} else {
											?>
												<div class="ga-review-popup-group">
													<input type="text" id="name" name="name" class="ga-review-popup-input" placeholder="<?php esc_html_e( 'Name*', 'guardian-angel' ); ?>" required  />
												</div>
												<div class="ga-review-popup-group">
													<input type="email" id="email" name="email" class="ga-review-popup-input" placeholder="<?php esc_html_e( 'Email*', 'guardian-angel' ); ?>" required />
												</div>
											<?php
										}
										?>

										<button type="submit" class="ga-review-popup-submit"><?php esc_html_e( 'Submit Review', 'guardian-angel' ); ?><span class="ga-review-loader" style="display: none;">
											<svg viewBox="-25 -25 50 50" width="18">
												<circle r="20" fill="none" stroke="#fff" stroke-width="5" stroke-dasharray="31 31">
													<animateTransform attributeName="transform" type="rotate" by="360" dur=".8s" repeatCount="indefinite"></animateTransform>
												</circle>
											</svg>
										</span></button>
									</form>
									<div class="review-form-notices"></div>
								</div>
								<div class="ga-review-popup-question-wrapper" style="display: none;">
									<p class="ga-review-popup-instructions"><?php esc_html_e( 'Ask a question about the product', 'guardian-angel' ); ?></p>
									<form class="ga-review-popup-question-form" method="post" action="">
										<div class="ga-review-popup-group">
											<textarea id="question" name="question" class="ga-review-popup-textarea" placeholder="<?php esc_html_e( 'Write your question', 'guardian-angel' ); ?>" required ></textarea>
										</div>

										<?php
										if ( is_user_logged_in() ) {
											$current_user = wp_get_current_user();
											?>
												<input type="hidden" id="name" name="question_name" value="<?php echo esc_attr( $current_user->display_name ); ?>" />
												<input type="hidden" id="email" name="question_email" value="<?php echo esc_attr( $current_user->user_email ); ?>" />
												<?php
										} else {
											?>
												<div class="ga-review-popup-group">
													<input type="text" id="name" name="question_name" class="ga-review-popup-input" placeholder="<?php esc_html_e( 'Name*', 'guardian-angel' ); ?>" required />
												</div>
												<div class="ga-review-popup-group">
													<input type="email" id="email" name="question_email" class="ga-review-popup-input" placeholder="<?php esc_html_e( 'Email*', 'guardian-angel' ); ?>" required />
												</div>
											<?php
										}
										?>
										<button type="submit" class="ga-review-popup-question-submit"><?php esc_html_e( 'Submit Question', 'guardian-angel' ); ?><span class="ga-question-loader" style="display: none;">
											<svg viewBox="-25 -25 50 50" width="18">
												<circle r="20" fill="none" stroke="#fff" stroke-width="5" stroke-dasharray="31 31">
													<animateTransform attributeName="transform" type="rotate" by="360" dur=".8s" repeatCount="indefinite"></animateTransform>
												</circle>
											</svg>
										</span></button>
									</form>
									<div class="review-question-form-notices"></div>
								</div>
							</div>
						</div>
					</div>

					<?php
				}
				?>

			</div>

			<div class="right-question-section">
				<h4>Customer Questions</h4>
				<div class="question-search">
					<input type="text" class="question-search-input" placeholder="Have a question? Search for answers." />
					<span class="question-search-button">
						<svg width="27" height="25" viewBox="0 0 27 25" fill="none" xmlns="http://www.w3.org/2000/svg">
							<g clip-path="url(#clip0_2102_9525)">
							<path d="M17.9303 16.76C19.3903 15.09 20.2903 12.9 20.2903 10.51C20.2903 5.26 16.0303 1 10.7803 1C5.53027 1 1.28027 5.26 1.28027 10.51C1.28027 15.76 5.54027 20.02 10.7903 20.02C13.6403 20.02 16.2003 18.76 17.9403 16.77" stroke="#231F20" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M26.0007 23.8198L17.9307 16.7598" stroke="#231F20" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							</g>
							<defs>
							<clipPath id="clip0_2102_9525">
							<rect width="26.72" height="24.82" fill="white" transform="translate(0.280273)"/>
							</clipPath>
							</defs>
						</svg>
					</span>
				</div>

				<div class="ga-questions">
					<?php
						echo ga_display_nested_qa_comments( get_the_ID() , 1 );
					?>
				</div>

				<div class="ga-questions-see-all">
					<a href="<?php echo esc_url( home_url( '/help/' ) ); ?>"><?php esc_html_e( 'See all questions', 'guardian-angel' ); ?></a>
				</div>
			</div>
		</div>

		<div class="ga-cr-section-2">
			<?php
			$select_reviews_with_videos = get_field( 'select_reviews_with_videos' );

			if ( $select_reviews_with_videos ) {

				$vimeo_credentials = ga_get_vimeo_credentials();
				$client_id         = isset( $vimeo_credentials['client_id'] ) ? $vimeo_credentials['client_id'] : '';
				$client_secret     = isset( $vimeo_credentials['client_secret'] ) ? $vimeo_credentials['client_secret'] : '';
				$access_token      = isset( $vimeo_credentials['access_token'] ) ? $vimeo_credentials['access_token'] : '';

				if ( empty( $client_id ) || empty( $client_secret ) || empty( $access_token ) ) {
					return;
				}

				if ( ! empty( $select_reviews_with_videos ) ) {
					//explode the string to get the album id
					$album_id = explode( '/', $select_reviews_with_videos );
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
				<div class="ga-cr-video-carousel-wrapper">

					<h4>Reviews With Videos</h4>
					<div class="ga-video-reviews-carousel" id="ga_cr_video_reviews_carousel">
						<?php
						//only show 10 videos
						$videos = array_slice( $videos, 0, 10 );

						foreach ( $videos as $video ) {
							// Extract relevant video information
							$video_title = esc_html( $video['name'] );
							$video_title = explode( '/', $video_title );
							$video_title = implode( '</span><span class="s2-title-name">', $video_title );
							$video_title = '<span class="s2-title-headline">' . trim( $video_title ) . '</span>';

							$player_embed_url = esc_url( $video['link'] ); // Get player URL
							$thumbnail        = esc_url( $video['pictures'] ); // Get thumbnail URL

							?>
							<div class="f-carousel__slide">
								<a href="<?php echo $player_embed_url; ?>" data-fancybox="gallery-ga-cr-videos"
								class="ga-fancybox-video ">
									<img class="video-thumbnail" alt="<?php echo esc_attr( $video_title ); ?>"
										src="<?php echo $thumbnail; ?>">
									<span class="video-icon">
										<div class="scale-animation">
											<img src="https://www.guardianangeldevices.com/wp-content/uploads/2024/09/play-button.png" alt="">
										</div>
									</span>
								</a>
								<p class="s2-title"><?php echo $video_title; ?></p>
							</div>
							<?php
						}
						?>
					</div>
				</div>

				<?php
			}
			?>
		</div>

		<div class="ga-cr-section-3">
			<?php
			$product_id_s3 = get_the_ID();
			$product_s3 = wc_get_product($product_id_s3);
			$review_prod_ids_s3 = [$product_id_s3]; // Default to the current product ID
		
			// If it's a composite product, get component product IDs
			if ($product_s3 && $product_s3->get_type() === 'composite') {
				$components_s3 = $product_s3->get_components();
				foreach ($components_s3 as $component) {
					$component_ids = $component->get_options();
					$review_prod_ids_s3 = array_merge($review_prod_ids_s3, $component_ids);
				}
			}
		
			// Prepare comment query
			$args = [
				'post__in'   => $review_prod_ids_s3, // Fetch reviews for main and component products
				'status'     => 'approve',
				'type'       => ['review', 'photo', 'video'],
				'meta_query' => [
					'relation' => 'OR',
					[
						'key'     => 'comment_images_ids',
						'value'   => '',
						'compare' => '!=', // Ensures non-empty values
					],
					[
						'key'     => 'new_comment_images_ids',
						'value'   => '',
						'compare' => '!=', // Ensures non-empty values
					]
				],
			];

			$comments = get_comments($args);

			if (!empty($comments)) {
				?>
				<div class="ga-cr-carousel-wrapper">
					<h4><?php esc_html_e('Reviews With Images', 'guardian-angel'); ?></h4>
					<div class="ga-cr-carousel" id="ga_cr_reviews_carousel">
						<?php
						foreach ($comments as $comment) {
							$image_ids = get_comment_meta($comment->comment_ID, 'comment_images_ids', true);
							$new_comment_images_ids = get_comment_meta($comment->comment_ID, 'new_comment_images_ids', true);

							// Convert string to array if needed
							if (!empty($image_ids) && !is_array($image_ids)) {
								$image_ids = explode(',', $image_ids);
							}

							// Convert string to array if needed
							if (!empty($new_comment_images_ids) && !is_array($new_comment_images_ids)) {
								$new_comment_images_ids = explode(',', $new_comment_images_ids);
							}

							// Ensure valid numeric image IDs
							if (!empty($image_ids) && is_array($image_ids)) {
								$image_ids = array_filter(array_map('trim', $image_ids), 'is_numeric');

								foreach ($image_ids as $image_id) {
									// Check for an old image from the previous site
									$old_image_url = ga_get_old_review_photo($image_id);
									if ($old_image_url) {
										echo '<img class="ga-cr-carousel-img f-carousel__slide" data-fancybox="gallery-cr-reviews" src="' . esc_url($old_image_url) . '" alt="Review Image" />';
									}
								}
							}

							// Ensure valid numeric image IDs
							if (!empty($new_comment_images_ids) && is_array($new_comment_images_ids)) {
								$new_comment_images_ids = array_filter(array_map('trim', $new_comment_images_ids), 'is_numeric');

								foreach ($new_comment_images_ids as $image_id) {
									$image_url = wp_get_attachment_image_url($image_id, 'full');
									if ($image_url) {
										echo '<img class="ga-cr-carousel-img f-carousel__slide" data-fancybox="gallery-cr-reviews" src="' . esc_url($image_url) . '" alt="Review Image" />';
									}
								}
							}
						}
						?>
					</div>
				</div>
				<?php
			}
			?>
		</div>

		<div class="ga-cr-section-4">
			<div class="reviews-mention-filters">
				<h4>Customer Reviews</h4>

					<?php
					$mentions = get_field( 'mentions' );
					if ( ! empty( $mentions ) ) {
						?>
							<h6><?php esc_html_e( 'Read reviews that mention', 'guardian-angel' ); ?></h6>
							<div class="reviews-mentions">
						<?php
						foreach ( $mentions as $mention ) {
							echo '<span class="reviews-mention">' . esc_html( $mention['mention'] ) . '</span>';
						}
						?>
							</div>
						<?php
					}
					?>
				<div class="mentioned-reviews">
					<p class="count-matched-reviews"><span class="count"></span></p>
					<div class="filter-wrapper">
						<p class="mentioned-filter"></p>
						<span class="clear-mention-filter" style="display: none;">
							Clear Filter
							<span class="cross-icon">
								<svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M1.49316 1.90527L13.3227 13.7348" stroke="#636466" stroke-width="2" stroke-linecap="round"/>
									<path d="M1 13.7349L12.8296 1.9053" stroke="#636466" stroke-width="2" stroke-linecap="round"/>
								</svg>
							</span>
						</span>
					</div>
				</div>
			</div>
			<div id="ga_cr_reviews_content">
				<span>Loading Reviews <svg viewBox="-25 -25 50 50" width="18"><circle r="20" fill="none" stroke="#000" stroke-width="5" stroke-dasharray="31 31"><animateTransform attributeName="transform" type="rotate" by="360" dur=".8s" repeatCount="indefinite"></animateTransform></circle></svg></span>
			</div>
			<div class="btn-block">
				<?php
					$no_of_reviews_product = get_option( 'ga_no_of_reviews_product' );
				?>
				<button id="ga_cr_load_more_reviews" class="load-more" data-offset="<?php echo $no_of_reviews_product; ?>">
					<?php _e( 'Read More Reviews', 'guardian-angel' ); ?>
					<span class="right-icon">
						<svg width="16" height="16" viewBox="0 0 23 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<mask id="path-1-inside-1_2102_9684" fill="white">
							<path d="M11.6865 0.506836L23.0002 11.8205L11.6865 23.1343L0.372815 11.8205L11.6865 0.506836Z"/>
							</mask>
							<path d="M23.0002 11.8205L24.4144 13.2348L25.8287 11.8205L24.4144 10.4063L23.0002 11.8205ZM10.2723 1.92105L21.586 13.2348L24.4144 10.4063L13.1007 -0.907378L10.2723 1.92105ZM21.586 10.4063L10.2723 21.72L13.1007 24.5485L24.4144 13.2348L21.586 10.4063Z" fill="#231F20" mask="url(#path-1-inside-1_2102_9684)"/>
						</svg>
					</span>
					<span class="load-more-loader" style="display: none;">
						<svg viewBox="-25 -25 50 50" width="18"><circle r="20" fill="none" stroke="#000" stroke-width="5" stroke-dasharray="31 31"><animateTransform attributeName="transform" type="rotate" by="360" dur=".8s" repeatCount="indefinite"></animateTransform></circle></svg>
					</span>
				</button>
			</div>
		</div>
	</div>
	<?php
}


function guardian_angel_scripts_cr_ajax() {

	if ( is_product() ) {

		/**
		 * Custom reviews AJAX
		 */
		wp_enqueue_script( 'ga_cr_custom_reviews', get_template_directory_uri() . '/assets/js/ga-single-custom-reviews.js', array( 'jquery' ), GUARDIAN_ANGEL_VERSION, true );

		wp_enqueue_style( 'ga_cr_custom_reviews_css', get_template_directory_uri() . '/assets/css/ga-single-custom-reviews.css', array(), GUARDIAN_ANGEL_VERSION );

		wp_localize_script(
			'ga_cr_custom_reviews',
			'ga_cr_ajax',
			array(
				'ajax_url'        => admin_url( 'admin-ajax.php' ),
				'product_id'      => get_the_ID(),
				'nonce'           => wp_create_nonce( 'ga_cr_nonce' ),
				'reviews_per_page' => get_option( 'ga_no_of_reviews_product', 10 ), // Add the reviews per page value
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'guardian_angel_scripts_cr_ajax', 15 );

use Vimeo\Vimeo;

// Add AJAX actions
add_action( 'wp_ajax_ga_cr_submit_review', 'ga_cr_submit_review' );
add_action( 'wp_ajax_nopriv_ga_cr_submit_review', 'ga_cr_submit_review' );

function ga_cr_submit_review() {
	try {
		// Include WordPress media handling libraries
		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';

		// Validate nonce
		check_ajax_referer( 'ga_cr_nonce', 'nonce' );

		$submission_stage = sanitize_text_field( $_POST['submission_stage'] ?? 'initial' );
		$submission_key   = sanitize_text_field( $_POST['submission_key'] ?? '' );

		switch ( $submission_stage ) {
			case 'initial':
				handle_initial_submission();
				break;
			case 'upload_video':
				handle_video_upload( $submission_key );
				break;
			case 'upload_photos':
				handle_photo_upload( $submission_key );
				break;
			case 'final_submit':
				handle_final_submission( $submission_key );
				break;
			default:
				throw new Exception( 'Invalid submission stage.' );
		}
	} catch ( Exception $e ) {
		wp_send_json_error( array( 'message' => $e->getMessage() ) );
	}
	wp_die();
}

function handle_initial_submission() {
	// Collect and validate review data
	$review_data = array(
		'product_id'  => filter_input( INPUT_POST, 'product_id', FILTER_VALIDATE_INT ),
		'name'        => sanitize_text_field( $_POST['name'] ?? '' ),
		'email'       => sanitize_email( $_POST['email'] ?? '' ),
		'review_text' => sanitize_textarea_field( $_POST['review'] ?? '' ),
		'headline'    => sanitize_text_field( $_POST['headline'] ?? '' ),
		'ratings'     => json_decode( stripslashes( $_POST['ratings'] ?? '{}' ), true ),
	);

	validate_review_data( $review_data );

	// Generate submission key and store data
	$submission_key = 'review_submission_' . wp_generate_password( 12, false );
	set_transient( $submission_key, $review_data, HOUR_IN_SECONDS );

	// Initialize progress tracking
	set_transient(
		$submission_key . '_progress',
		array(
			'progress'    => 10,
			'message'     => 'Initial submission stored. Ready for media upload.',
			'total_files' => 0,
		),
		HOUR_IN_SECONDS
	);

	wp_send_json_success(
		array(
			'submission_key' => $submission_key,
			'progress'       => 10,
			'message'        => 'Initial submission stored successfully.',
		)
	);
}

function handle_video_upload( $submission_key ) {
	$review_data = get_transient( $submission_key );
	if ( ! $review_data ) {
		throw new Exception( 'Submission data expired or not found.' );
	}


	if ( empty( $_FILES['ga_video_review'] ) ) {
		wp_send_json_success(
			array(
				'submission_key' => $submission_key,
				'progress'       => 90,
				'message'        => 'No video uploaded.',
			)
		);
		return;
	}

	validate_video_file( $_FILES['ga_video_review'] );
	$video_id = upload_to_vimeo( $_FILES['ga_video_review'], $submission_key );

	// Update review data with video ID
	$review_data['video_id'] = $video_id;
	set_transient( $submission_key, $review_data, HOUR_IN_SECONDS );

	update_upload_progress( $submission_key, 90, 'Video uploaded successfully.' );

	wp_send_json_success(
		array(
			'submission_key' => $submission_key,
			'video_id'       => $video_id,
			'progress'       => 90,
			'message'        => 'Video uploaded successfully.',
		)
	);
}

function handle_photo_upload( $submission_key ) {
	$review_data = get_transient( $submission_key );
	if ( ! $review_data ) {
		throw new Exception( 'Submission data expired or not found.' );
	}

	if ( empty( $_FILES['ga_review_photos'] ) ) {
		wp_send_json_success(
			array(
				'submission_key' => $submission_key,
				'progress'       => 90,
				'message'        => 'No photos uploaded.',
			)
		);
		return;
	}

	$uploaded_photos = process_photo_uploads( $_FILES['ga_review_photos'], $submission_key );

	// Update review data with photo IDs
	$review_data['uploaded_photos'] = $uploaded_photos;
	set_transient( $submission_key, $review_data, HOUR_IN_SECONDS );

	wp_send_json_success(
		array(
			'submission_key' => $submission_key,
			'progress'       => 90,
			'message'        => 'Photos uploaded successfully.',
		)
	);
}

function handle_final_submission( $submission_key ) {
	$review_data = get_transient( $submission_key );
	if ( ! $review_data ) {
		throw new Exception( 'Submission data expired or not found.' );
	}

	// Calculate ratings
	$ratings_summary = calculate_ratings( $review_data['ratings'] );

	// Determine review type
	$review_type = determine_review_type( $review_data );

	// Check if user is verified purchaser
	$verified_user = is_user_logged_in() ?
		wc_customer_bought_product( wp_get_current_user()->user_email, get_current_user_id(), $review_data['product_id'] ) :
		false;

	// Create comment
	$comment_id = create_review_comment( $review_data, $review_type );

	// Save review metadata
	save_review_metadata( $comment_id, $review_data, $ratings_summary, $verified_user );

	// Cleanup
	delete_transient( $submission_key );
	delete_transient( $submission_key . '_progress' );

	wp_send_json_success(
		array(
			'progress'   => 100,
			'message'    => __( 'Review submitted successfully!', 'guardian-angel' ),
			'comment_id' => $comment_id,
		)
	);
}

// Helper functions
function validate_review_data( $data ) {
	$errors = array();

	if ( empty( $data['product_id'] ) ) {
		$errors[] = 'Invalid Product ID';
	}
	if ( empty( $data['name'] ) ) {
		$errors[] = 'Name is required';
	}
	if ( empty( $data['email'] ) ) {
		$errors[] = 'Email is required';
	}
	if ( empty( $data['review_text'] ) ) {
		$errors[] = 'Review text is required';
	}

	if ( ! empty( $data['ratings'] ) ) {
		$has_rating = false;
		foreach ( $data['ratings'] as $rating ) {
			if ( intval( $rating ) > 0 ) {
				$has_rating = true;
				break;
			}
		}
		if ( ! $has_rating ) {
			$errors[] = 'At least one rating is required';
		}
	}

	if ( ! empty( $errors ) ) {
		throw new Exception( implode( ', ', $errors ) );
	}
}

function validate_video_file( $file ) {
	$allowed_types = array( 'video/mp4', 'video/quicktime', 'video/x-msvideo', 'video/avi', 'video/mpeg', 'video/webm', 'video/ogg', 'video/3gpp', 'video/3gpp2', 'video/x-flv', 'video/x-matroska' );
	$max_size      = 256 * 1024 * 1024; // 256MB

	if ( ! in_array( $file['type'], $allowed_types ) ) {
		throw new Exception( 'Invalid video format. Please upload MP4, MOV, or AVI files.' );
	}

	if ( $file['size'] > $max_size ) {
		throw new Exception( 'Video file is too large. Maximum size is 100MB.' );
	}
}

function upload_to_vimeo( $file, $submission_key ) {

	$vimeo_credentials = ga_get_vimeo_credentials();
	$client_id         = isset( $vimeo_credentials['client_id'] ) ? $vimeo_credentials['client_id'] : '';
	$client_secret     = isset( $vimeo_credentials['client_secret'] ) ? $vimeo_credentials['client_secret'] : '';
	$access_token      = isset( $vimeo_credentials['access_token'] ) ? $vimeo_credentials['access_token'] : '';
	$album_id          = '';
	$review_data       = get_transient( $submission_key );
	if ( ! $review_data ) {
		throw new Exception( 'Submission data expired or not found.' );
	}

	$product_id = $review_data['product_id'];

	$vimeo_showcases = get_post_meta( $product_id, 'select_reviews_with_videos', true );

	if ( ! empty( $vimeo_showcases ) ) {
		//explode the string to get the album id
		$album_id = explode( '/', $vimeo_showcases );
		$album_id = end( $album_id );

	} else {
		return;
	}

	require_once get_template_directory() . '/inc/vendor/autoload.php';

	if ( empty( $client_id ) || empty( $client_secret ) || empty( $access_token ) ) {
		throw new Exception( 'Vimeo credentials not configured.' );
	}

	$client = new Vimeo( $client_id, $client_secret, $access_token );

	$location = '';
	if (is_user_logged_in()) {
		$location = ga_get_user_location();
		//get his firstname if exits other wise get from his
	} elseif (!empty($review_data['email'])) {
		// Try to find user by email
		$user = get_user_by('email', $review_data['email']);
		$location = $user ? ga_get_user_location($user) : '';
	}

	//explode review data name to get first name
	$first_name = explode(' ', $review_data['name']);
	$first_name = $first_name[0];
	
	$video_name = sprintf(
		'%s / %s%s',
		$review_data['headline'],
		$first_name,
		!empty($location) ? ' - ' . $location : ''
	);
	$description = $review_data['review_text'];

	$uri = $client->upload(
		$file['tmp_name'],
		array(
			'name'        => $video_name,
			'description' => $description,
			'privacy'     => array( 'view' => 'nobody' ),
		)
	);

	if ( ! $uri ) {
		throw new Exception( 'Video upload to Vimeo failed.' );
	}

	$video_id = str_replace( '/videos/', '', $uri );

	if ( ! empty( $album_id ) ) {
		$response = $client->request( "/me/albums/{$album_id}/videos/{$video_id}", array(), 'PUT' );
		
		// Clear the transient when adding a new video
		$transient_key = 'ga_showcase_videos_' . $album_id;
		delete_transient( $transient_key );

		if ( $response['status'] !== 204 ) {
			throw new Exception( 'Failed to add video to album.' );
		}
	}

	return $video_id;
}

function process_photo_uploads( $files, $submission_key ) {
	$allowed_types   = array( 'png', 'jpg', 'jpeg', 'gif', 'webp' );
	$uploaded_photos = array();
	$file_count      = count( $files['name'] );

	update_upload_progress( $submission_key, 10, "Preparing to upload {$file_count} files" );

	for ( $i = 0; $i < $file_count; $i++ ) {
		if ( empty( $files['name'][ $i ] ) ) {
			continue;
		}

		$file = array(
			'name'     => $files['name'][ $i ],
			'type'     => $files['type'][ $i ],
			'tmp_name' => $files['tmp_name'][ $i ],
			'error'    => $files['error'][ $i ],
			'size'     => $files['size'][ $i ],
		);

		$file_extension = strtolower( pathinfo( $file['name'], PATHINFO_EXTENSION ) );
		if ( ! in_array( $file_extension, $allowed_types ) ) {
			continue;
		}

		$upload = wp_handle_upload( $file, array( 'test_form' => false ) );

		if ( ! isset( $upload['error'] ) && isset( $upload['file'] ) ) {
			$attachment_id = create_attachment( $upload, $file );
			if ( ! is_wp_error( $attachment_id ) ) {
				$uploaded_photos[] = $attachment_id;
				update_upload_progress(
					$submission_key,
					10 + round(
						( ( count( $uploaded_photos ) / $file_count ) * 80 )
					),
					'Uploaded ' . count( $uploaded_photos ) . "/{$file_count} files",
					'HOUR_IN_SECONDS'
				);
			}
		}
	}

	return $uploaded_photos;
}

function create_attachment( $upload, $file ) {
	$attachment_id = wp_insert_attachment(
		array(
			'guid'           => $upload['url'],
			'post_mime_type' => $upload['type'],
			'post_title'     => sanitize_file_name( $file['name'] ),
			'post_content'   => '',
			'post_status'    => 'inherit',
		),
		$upload['file']
	);

	if ( ! is_wp_error( $attachment_id ) ) {
		wp_update_attachment_metadata(
			$attachment_id,
			wp_generate_attachment_metadata( $attachment_id, $upload['file'] )
		);
	}

	return $attachment_id;
}

function update_upload_progress( $submission_key, $progress, $message ) {
	set_transient(
		$submission_key . '_progress',
		array(
			'progress' => $progress,
			'message'  => $message,
		),
		HOUR_IN_SECONDS
	);
}

function calculate_ratings( $ratings ) {
	$total       = 0;
	$valid_count = 0;

	foreach ( $ratings as $rating ) {
		$rating = intval( $rating );
		if ( $rating > 0 ) {
			$total += $rating;
			++$valid_count;
		}
	}

	return array(
		'average_float' => $valid_count ? round( $total / $valid_count, 2 ) : 0,
		'average_round' => $valid_count ? round( $total / $valid_count ) : 0,
	);
}

function determine_review_type( $review_data ) {
	if ( ! empty( $review_data['uploaded_photos'] ) ) {
		return 'photo';
	}
	if ( ! empty( $review_data['video_id'] ) ) {
		return 'video';
	}
	return 'review';
}

function create_review_comment( $review_data, $review_type ) {
	$comment_id = wp_insert_comment(
		array(
			'comment_post_ID'      => $review_data['product_id'],
			'comment_author'       => $review_data['name'],
			'comment_author_email' => $review_data['email'],
			'comment_content'      => $review_data['review_text'],
			'comment_type'         => $review_type,
			'comment_approved'     => 0,
		)
	);

	if ( ! $comment_id ) {
		throw new Exception( 'Failed to create review comment.' );
	}

	return $comment_id;
}

function save_review_metadata( $comment_id, $review_data, $ratings_summary, $verified_user ) {
	add_comment_meta( $comment_id, 'title', $review_data['headline'] );
	add_comment_meta( $comment_id, 'average_rating', $ratings_summary['average_float'] );
	add_comment_meta( $comment_id, 'rating_by_features', $review_data['ratings'] );
	add_comment_meta( $comment_id, 'rating', $ratings_summary['average_round'] );
	add_comment_meta( $comment_id, 'verified', $verified_user );

	if ( ! empty( $review_data['uploaded_photos'] ) ) {
		add_comment_meta( $comment_id, 'new_comment_images_ids', $review_data['uploaded_photos'] );
	}

	if ( ! empty( $review_data['video_id'] ) ) {
		add_comment_meta( $comment_id, 'video_id', $review_data['video_id'] );
		add_comment_meta( $comment_id, 'video_link', 'https://vimeo.com/manage/videos/' . $review_data['video_id'] );
	}
}



/**
 * Handle AJAX request to submit a product question as a comment.
 */
function guardian_angel_handle_product_question() {

	// Check nonce for security.
	check_ajax_referer( 'ga_cr_nonce', 'nonce' );

	// Validate required fields.
	$product_id = isset( $_POST['product_id'] ) ? intval( $_POST['product_id'] ) : 0;
	$question   = sanitize_textarea_field( $_POST['question'] );
	$name       = sanitize_text_field( $_POST['name'] );
	$email      = sanitize_email( $_POST['email'] );

	if ( empty( $product_id ) || empty( $question ) || empty( $name ) || empty( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'All fields are required.', 'guardian-angel' ) ) );
	}

	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Invalid email address.', 'guardian-angel' ) ) );
	}

	// Prepare comment data.
	$comment_data = array(
		'comment_post_ID'      => $product_id,
		'comment_author'       => $name,
		'comment_author_email' => $email,
		'comment_content'      => $question,
		'comment_type'         => 'question',
		'comment_approved'     => 0, // Set to 0 for moderation.
	);

	// Insert the comment.
	$comment_id = wp_insert_comment( $comment_data );

	if ( $comment_id ) {
		wp_send_json_success( array( 'message' => __( 'Your question has been submitted for review.', 'guardian-angel' ) ) );
	} else {
		wp_send_json_error( array( 'message' => __( 'Failed to submit your question. Please try again.', 'guardian-angel' ) ) );
	}
}
add_action( 'wp_ajax_guardian_angel_submit_question', 'guardian_angel_handle_product_question' );
add_action( 'wp_ajax_nopriv_guardian_angel_submit_question', 'guardian_angel_handle_product_question' );



function ga_cr_load_more_reviews() {
	check_ajax_referer( 'ga_cr_nonce', 'nonce' );

	if ( ! isset( $_POST['product_id'] ) ) {
		wp_send_json_error();
	}

	$no_of_reviews_product = intval(get_option( 'ga_no_of_reviews_product', 10 ));

	$product_id = intval( $_POST['product_id'] );
	$offset     = intval( $_POST['offset'] ); // Ensure offset is an integer
	$mentions   = isset( $_POST['mentions'] ) && is_array( $_POST['mentions'] )
		? array_map( 'sanitize_text_field', $_POST['mentions'] )
		: array();

	$product = wc_get_product($product_id);
	$post_ids = array();
	$components = array();
	
	// First, get all comments without pagination to properly handle mentions filtering
	$all_args = array(
		'status'  => 'approve',
		'type'    => array('review', 'photo', 'video')
	);
	
	if ($product && $product->get_type() === 'composite') {
		$components = $product->get_components();
		if (!empty($components)) {
			// Get first component's options
			$component = reset($components);
			$component_ids = $component->get_options();
			
			if (!empty($component_ids)) {
				// Include both composite product ID and component IDs
				$post_ids = array_merge([$product->get_id()], $component_ids);
				$all_args['post_type'] = 'product';
				$all_args['post__in'] = $post_ids;
			}
		}
	} else {
		$all_args['post_id'] = $product_id;
	}
	
	// Get all comments first (without pagination)
	$all_comments = get_comments($all_args);
	
	// Filter by mentions if needed
	if (!empty($mentions)) {
		$all_comments = array_filter(
			$all_comments,
			function ($comment) use ($mentions) {
				foreach ($mentions as $mention) {
					if (stripos($comment->comment_content, $mention) !== false) {
						return true;
					}
				}
				return false;
			}
		);
		
		// Re-index array after filtering
		$all_comments = array_values($all_comments);
	}
	
	// Get total count after filtering
	$total_comments_count = count($all_comments);
	
	// If there are no reviews at all, return early
	if ($total_comments_count === 0) {
		wp_send_json_success(
			array(
				'html'     => '<p>' . __( 'No reviews found.', 'guardian-angel' ) . '</p>',
				'has_more' => false,
				'count'    => 0,
				'next_offset' => $offset,
			)
		);
		return;
	}
	
	// Get the paginated subset of comments
	$paginated_comments = array_slice($all_comments, $offset, $no_of_reviews_product);
	$comments_count = count($paginated_comments);
	
	// If no comments found after pagination, return appropriate message
	if ($comments_count === 0) {
		wp_send_json_success(
			array(
				'html'     => '<p>' . __( 'No more reviews found.', 'guardian-angel' ) . '</p>',
				'has_more' => false,
				'count'    => $total_comments_count,
				'next_offset' => $offset,
			)
		);
		return;
	}

	// Use output buffering more efficiently
	ob_start();

	foreach ($paginated_comments as $comment) {
		// Fetch metadata in bulk to reduce database queries
		$comment_meta = get_comment_meta( $comment->comment_ID );

		$comment_title = ! empty( $comment_meta['title'][0] )
			? esc_html( $comment_meta['title'][0] )
			: '';

		$review_count = ! empty( $comment_meta['rating'][0] )
			? intval( $comment_meta['rating'][0] )
			: 0;

		$is_verified = ! empty( $comment_meta['verified'][0] );

		$star_rating_html = $review_count > 0 ? wc_get_rating_html( $review_count ) : '';
		$verified_label   = $is_verified && 'yes' === get_option( 'woocommerce_review_rating_verification_label' )
			? __( '(Verified Owner)', 'guardian-angel' )
			: null;

		$listing_comment_date = gmdate( 'F j, Y', strtotime( $comment->comment_date ) );

		$author_first_name = get_comment_author( $comment->comment_ID );
		//extract the first name from the full name
		$author_first_name = explode(' ', $author_first_name);
		$author_first_name = $author_first_name[0];

		// author final output will be Firstname - State, Country
		//check if user is registered
		$user = get_user_by('email', $comment->comment_author_email);
		if ($user) {
			$state = get_user_meta($user->ID, 'billing_state', true);
			$country = get_user_meta($user->ID, 'billing_country', true);
			$location = !empty($state) && !empty($country) ? $state . ', ' . $country : '';
			$author_first_name = $author_first_name . (!empty($location) ? ' - ' . $location : '');
		}

		?>
		<div class="ga_cr_review">
			<h5 class="ga_cr_review_title"><?php echo esc_html($comment_title); ?></h5>
			<?php echo $star_rating_html; ?>
			<p class="ga_cr_review_description font-demi"><?php echo make_clickable(esc_html($comment->comment_content)); ?></p>
			<p class="ga_cr_review_author"><?php echo esc_html($author_first_name); ?></p>
			<p class="ga_cr_review_date copy-sm"><?php echo esc_html($verified_label) . ' ' . esc_html($listing_comment_date); ?></p>

			<?php
			// Fetch image IDs from comment meta
			$image_ids = get_comment_meta($comment->comment_ID, 'comment_images_ids', true);
			$new_comment_images_ids = get_comment_meta($comment->comment_ID, 'new_comment_images_ids', true);

			// Convert string to array if needed
			if (!empty($image_ids) && !is_array($image_ids)) {
				$image_ids = explode(',', $image_ids);
			}

			//convert the new_comment_images_ids to array
			if (!empty($new_comment_images_ids) && !is_array($new_comment_images_ids)) {
				$new_comment_images_ids = explode(',', $new_comment_images_ids);
			}

			?>
			<div class="ga_cr_review_images">
				<?php
			// Ensure valid numeric image IDs
			if (!empty($image_ids) && is_array($image_ids)) {
				$image_ids = array_filter(array_map('trim', $image_ids), 'is_numeric');

				if (!empty($image_ids)) {
					 foreach ($image_ids as $image_id) :
							// Check for an old image from the previous site
							$old_image_url = ga_get_old_review_photo($image_id);
							if ($old_image_url) :
								?>
								<a href="<?php echo esc_url($old_image_url); ?>" data-fancybox="gallery-photo-review-listing-<?php echo $image_id; ?>" data-caption="Review Image">
									<img width="150" height="150" src="<?php echo esc_url($old_image_url); ?>" alt="Review Image">
								</a>
								<?php
							endif;
						endforeach;
						
				}
			}

			// Ensure valid numeric image IDs
			if (!empty($new_comment_images_ids) && is_array($new_comment_images_ids)) {
				$new_comment_images_ids = array_filter(array_map('trim', $new_comment_images_ids), 'is_numeric');

				if (!empty($new_comment_images_ids)) {
					foreach ($new_comment_images_ids as $image_id) :
						$image_url = wp_get_attachment_image_url($image_id, 'thumbnail');
						if ($image_url) :
							?>
							<a href="<?php echo esc_url($image_url); ?>" data-fancybox="gallery-photo-review-listing-<?php echo $image_id; ?>" data-caption="Review Image">
								<img width="150" height="150" src="<?php echo esc_url($image_url); ?>" alt="Review Image">
							</a>
							<?php
						endif;
					endforeach;
				}
			}

			?>
			</div>
			<?php

			// Video Handling
			$video_id   = !empty($comment_meta['video_id'][0]) ? esc_html($comment_meta['video_id'][0]) : '';
			$video_data = ga_fetch_single_video_data($video_id);

			if (!empty($video_data)) {
				$video_url       = esc_url($video_data['link']);
				$video_thumbnail = esc_url($video_data['pictures'][2]['link']);
				?>
				<div class="ga_cr_review_video">
					<a href="<?php echo esc_url($video_url); ?>" data-fancybox="gallery-video-<?php echo $comment->comment_ID; ?>">
						<img src="<?php echo esc_url($video_thumbnail); ?>" alt="Review Video">
						<span class="video-icon">
							<div class="scale-animation">
								<img src="https://www.guardianangeldevices.com/wp-content/uploads/2024/09/play-button.png" alt="">
							</div>
						</span>
					</a>
				</div>
				<?php
			}
			?>
		</div>

		<?php
	}

	$html = ob_get_clean();
	
	// Calculate next offset (ensure it's an integer)
	$next_offset = $offset + $comments_count;
	
	// Check if there are more reviews to load
	$has_more = $next_offset < $total_comments_count;

	wp_send_json_success(
		array(
			'html'     => $html,
			'has_more' => $has_more,
			'count'    => $total_comments_count,
			'next_offset' => $next_offset, // Send the next offset to the client
		)
	);
}
add_action( 'wp_ajax_ga_cr_load_more_reviews', 'ga_cr_load_more_reviews' );
add_action( 'wp_ajax_nopriv_ga_cr_load_more_reviews', 'ga_cr_load_more_reviews' );



function ga_display_nested_qa_comments( $post_id , $questions_count = 1 ) {
    // Get the product object
    $product = wc_get_product( $post_id );
    
    // Base arguments for comments query
    $args = array(
        'status' => 'approve',
        'type' => 'question',
        'orderby' => 'comment_date',
        'order' => 'ASC',
    );

    // Handle composite products differently
    if ( $product && $product->get_type() === 'composite' ) {
        $components = $product->get_components();
        if ( !empty( $components ) ) {
            // Get first component's options
            $component = reset( $components );
            $component_ids = $component->get_options();
            
            if ( !empty( $component_ids ) ) {
                // Include both composite product ID and component IDs
                $post_ids = array_merge([$product->get_id()], $component_ids);
                $args['post__in'] = $post_ids;
                $args['post_type'] = 'product';
            }
        }
    } else {
        $args['post_id'] = $post_id;
    }

    // Fetch all questions
    $comments = get_comments( $args );

    // Organize comments into questions and replies
    $questions = array();
    $replies = array();

    // Fetch replies for each question
    foreach ( $comments as $question ) {
        // Fetch replies specifically for this question
        $question_replies = get_comments(
            array(
                'post_id' => $question->comment_post_ID, // Use the question's post ID
                'status' => 'approve',
                'parent' => $question->comment_ID,
                'type' => '', // Fetch standard comments as replies
                'orderby' => 'comment_date',
                'order' => 'ASC',
            )
        );

        // Only add question if it has replies
        if ( !empty( $question_replies ) ) {
            $questions[] = $question;
            $replies[$question->comment_ID] = $question_replies;
        }
    }

    // Display questions with their replies
    if ( !empty( $questions ) ) {

		//slice the array if we want to display only 1 question
		if ( $questions_count == 1 ) {
			$questions = array_slice($questions, 0, 1);
		}

        foreach ( $questions as $questio ) {
            $reply_content = wp_kses_post( $replies[$questio->comment_ID][0]->comment_content );
            $reply_date = human_time_diff( strtotime( $replies[$questio->comment_ID][0]->comment_date ) ) . ' ago';
            $question_content = wp_kses_post( $questio->comment_content );
            $question_author = get_comment_author( $questio->comment_ID );
            $question_date = human_time_diff( strtotime( $questio->comment_date ) ) . ' ago';
            
            // Get the product title if it's a composite product
            $product_title = '';
            if ( $product && $product->get_type() === 'composite' ) {
                $question_product = wc_get_product( $questio->comment_post_ID );
                if ( $question_product ) {
                    $product_title = ' - ' . $question_product->get_title();
                }
            }
            ?>
            <div class="ga-question">
                <p class="ga-question-content">Q: <?php echo $question_content; ?><?php echo esc_html( $product_title ); ?></p>
                <p class="ga-question-reply">A: <?php echo $reply_content; ?></p>
                <p class="ga-question-author">
                <?php
                printf(
                    __( '%1$s | %2$s', 'guardian-angel' ),
                    '<span>' . esc_html( $question_author ) . '</span>',
                    '<span>' . esc_html( $question_date ) . '</span>'
                );
                ?>
                </p>
            </div>
            <?php
        }

    }
}


/**
 * AJAX handler for searching questions
 */
function ga_search_questions_ajax_handler() {
    // Verify nonce for security
    check_ajax_referer('ga_cr_nonce', 'nonce');

    // Sanitize input
    $search_term = sanitize_text_field($_POST['search_term']);
    $product_id = intval($_POST['product_id']);
    
    // Get the product object
    $product = wc_get_product($product_id);

    // Base arguments for comments query
    $args = array(
        'status' => 'approve',
        'type' => 'question',
    );

    // Handle composite products differently
    if ($product && $product->get_type() === 'composite') {
        $components = $product->get_components();
        if (!empty($components)) {
            // Get first component's options
            $component = reset($components);
            $component_ids = $component->get_options();
            
            if (!empty($component_ids)) {
                // Include both composite product ID and component IDs
                $post_ids = array_merge([$product_id], $component_ids);
                $args['post__in'] = $post_ids;
                $args['post_type'] = 'product';
            }
        }
    } else {
        $args['post_id'] = $product_id;
    }

    // If search term is empty, return all questions
    if (empty($search_term)) {
        ob_start();
        ga_display_nested_qa_comments($product_id , 0);
        $questions_html = ob_get_clean();

        wp_send_json_success($questions_html);
        wp_die();
    }

    // Fetch all matching questions
    $comments = get_comments($args);
    $matching_questions = array();

    // Check each question against search term and its replies
    foreach ($comments as $question) {
        // Check if the question content matches the search term
        $content_match = stripos($question->comment_content, $search_term) !== false;
        $title_match = stripos($question->comment_title, $search_term) !== false;

        // If no match in question, check replies
        if (!$content_match && !$title_match) {
            // Fetch replies for this question
            $replies = get_comments(array(
                'post_id' => $question->comment_post_ID, // Use question's post ID
                'status' => 'approve',
                'parent' => $question->comment_ID,
                'type' => '', // Standard comments as replies
            ));

            // Check if any reply matches the search term
            $reply_match = false;
            foreach ($replies as $reply) {
                if (stripos($reply->comment_content, $search_term) !== false) {
                    $reply_match = true;
                    break;
                }
            }

            // Skip this question if no match found
            if (!$reply_match) {
                continue;
            }
        }

        // Fetch replies for matched question
        $replies = get_comments(array(
            'post_id' => $question->comment_post_ID, // Use question's post ID
            'status' => 'approve',
            'parent' => $question->comment_ID,
            'type' => '', // Standard comments as replies
        ));

        // If replies exist, add to matching questions
        if (!empty($replies)) {
            $matching_questions[] = $question;
        }
    }

    // Capture the output of displaying questions
    ob_start();

    // Display matching questions
    if (!empty($matching_questions)) {
        foreach ($matching_questions as $questio) {
            $replies = get_comments(array(
                'post_id' => $questio->comment_post_ID, // Use question's post ID
                'status' => 'approve',
                'parent' => $questio->comment_ID,
                'type' => '', // Standard comments as replies
            ));

            $reply_content = wp_kses_post($replies[0]->comment_content);
            $reply_date = human_time_diff(strtotime($replies[0]->comment_date)) . ' ago';
            $question_content = wp_kses_post($questio->comment_content);
            $question_author = get_comment_author($questio->comment_ID);
            $question_date = human_time_diff(strtotime($questio->comment_date)) . ' ago';

            // Get the product title if it's a composite product
            $product_title = '';
            if ($product && $product->get_type() === 'composite') {
                $question_product = wc_get_product($questio->comment_post_ID);
                if ($question_product) {
                    $product_title = ' - ' . $question_product->get_title();
                }
            }
            ?>
            <div class="ga-question">
                <p class="ga-question-content">Q: <?php echo $question_content; ?><?php echo esc_html($product_title); ?></p>
                <p class="ga-question-reply">A: <?php echo $reply_content; ?></p>
                <p class="ga-question-author">
                    <?php
                    printf(
                        __('%1$s | %2$s', 'guardian-angel'),
                        '<span>' . esc_html($question_author) . '</span>',
                        '<span>' . esc_html($question_date) . '</span>'
                    );
                    ?>
                </p>
            </div>
            <?php
        }
    }

    $questions_html = ob_get_clean();

    // Send response
    wp_send_json_success($questions_html);
    wp_die();
}
add_action( 'wp_ajax_ga_search_questions', 'ga_search_questions_ajax_handler' );
add_action( 'wp_ajax_nopriv_ga_search_questions', 'ga_search_questions_ajax_handler' );

/**
 * Get user location from billing details
 * 
 * @param int|WP_User|null $user User ID, WP_User object, or null for current user
 * @return string Formatted location string or empty string if not found
 */
function ga_get_user_location($user = null) {
    // Handle different user input types
    if (is_null($user)) {
        $user = wp_get_current_user();
    } elseif (is_numeric($user)) {
        $user = get_user_by('id', $user);
    }

    if (!$user || !$user instanceof WP_User) {
        return '';
    }

    // Get location data
    $state = get_user_meta($user->ID, 'billing_state', true);
    $country = get_user_meta($user->ID, 'billing_country', true);

    // Get country name from code if available
    if (!empty($country)) {
        $countries = WC()->countries->get_countries();
        $country = isset($countries[$country]) ? $countries[$country] : $country;
    }

    // Get state name from code if available
    if (!empty($state) && !empty($country)) {
        $states = WC()->countries->get_states($country);
        if (is_array($states) && isset($states[$state])) {
            $state = $states[$state];
        }
    }

    // Format location string
    if (!empty($state) && !empty($country)) {
        return sprintf('%s, %s', trim($state), trim($country));
    }

    return '';
}
