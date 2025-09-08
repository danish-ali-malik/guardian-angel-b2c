<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package Guardian_Angel
 */

get_header();
?>

	<main id="primary" class="site-main">

		<?php
		while ( have_posts() ) :
			the_post();

			get_template_part( 'template-parts/content', get_post_type() );

		endwhile; // End of the loop.
		?>
		
		<?php //Boone Added 12-20; ?>
		<div id="profession-newsletter" class="wp-block-group profession-newsletter has-ga-white-background-color has-background">
			<div class="wp-block-group__inner-container is-layout-constrained wp-block-group-is-layout-constrained">
				<div class="wp-block-group container is-vertical is-content-justification-center is-layout-flex wp-container-core-group-is-layout-9 wp-block-group-is-layout-flex">
					<h4 class="wp-block-heading h4">The Latest Products, Promos &amp; Stories – Tailored to You</h4>
					<?php echo do_shortcode('[gravityform id="2"]'); ?>
				</div>
            </div>
        </div>

		<div class="ga-single-realated-posts py-64">
			<div class="container">
				<?php
				$related = get_posts(
					array(
						'category__in' => wp_get_post_categories( $post->ID ),
						'numberposts'  => 3,
						'post__not_in' => array( $post->ID ),
					)
				);

				if ( $related ) {
					?>
                        </form>
                        </div>
					
					<div class="ga-single-header">
						<h4 class="h4">Related Articles You May Like</h4>
						<a class="btn btn-white-border" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>">See all Stories</a>
					</div>
					
					<div class="related-wrapper">
					<?php
					//only show two related posts
					$related = array_slice( $related, 0, 2 );
					foreach ( $related as $post ) {
						setup_postdata( $post );
						$background_image = get_the_post_thumbnail_url( $post->ID, 'full' );
						?>
						<div class="ga-single-related-post-item" style="background-image: url(<?php echo esc_url( $background_image ); ?>);">
							<p>
								<a href="<?php the_permalink(); ?>" rel="bookmark" title="<?php the_title(); ?>">
									<?php the_title(); ?>
								</a>
							</p>
							<a class="underline" href="<?php the_permalink(); ?>">Read More</a>
						</div>
						<?php
					}
					?>
					</div>
					<?php
				}
				
				wp_reset_postdata();
				?>
			</div>
		</div>
	</main><!-- #main -->
<?php
get_footer();
