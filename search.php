<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package Guardian_Angel
 */

get_header();
?>

<main id="primary" class="site-main">
	<div class="search-signup py-64">
		<div class="container">
			<h1 class="h4"><?php esc_html_e('Search Results You Didn’t Even Need a Light to Find', 'guardian-angel'); ?></h1>
			<form role="search" method="get" action="<?php esc_url( home_url( '/' ) ); ?>">
				<div class="form-container">
					<label>
						<span class="screen-reader-text">Search for:</span>
						<input type="search" class="search-field" placeholder="Search Topic" value="<?php echo get_search_query(); ?>" name="s" />
					</label>
					<button type="submit" class="search-submit">
						Search
					</button>
				</div>
			</form>
		</div>
	</div>
	<div class="bg-white">

		<div class="ga-search-page-tabs">
			<div class="container">
				<div class="ga-search-page-tabs__inner">
					<div class="ga-search-page-tabs__tab">
						<!-- on click on anchor tag disply the ga-all-products-tab -->
						<a href="#" class="ga-search-page-tabs__tab-link ga-search-page-tabs__tab-link--active">Products</a>
					</div>
					<div class="ga-search-page-tabs__tab">
						<a href="#" class="ga-search-page-tabs__tab-link">Blogs & Articles</a>
					</div>
				</div>
			</div>
		</div>

		<div class="ga-all-products-tab">
			<?php
					echo do_blocks('<!-- wp:acf/gaallproducts {"name":"acf/gaallproducts","data":{"product_categories":["29","96","86","40","127","111","270"],"_product_categories":"field_66f199bdf3c95","device_types":["312","340","424","302","369","341"],"_device_types":"field_66f29132d2821","device_colors_device_plus_color_0_device_color":"305","_device_colors_device_plus_color_0_device_color":"field_66f29165d2822","device_colors_device_plus_color_0_color_picker":"#2471ec","_device_colors_device_plus_color_0_color_picker":"field_66f29223d2825","device_colors_device_plus_color_1_device_color":"339","_device_colors_device_plus_color_1_device_color":"field_66f29165d2822","device_colors_device_plus_color_1_color_picker":"#0cb759","_device_colors_device_plus_color_1_color_picker":"field_66f29223d2825","device_colors_device_plus_color_2_device_color":"371","_device_colors_device_plus_color_2_device_color":"field_66f29165d2822","device_colors_device_plus_color_2_color_picker":"#000000","_device_colors_device_plus_color_2_color_picker":"field_66f29223d2825","device_colors_device_plus_color_3_device_color":"380","_device_colors_device_plus_color_3_device_color":"field_66f29165d2822","device_colors_device_plus_color_3_color_picker":"#ff7912","_device_colors_device_plus_color_3_color_picker":"field_66f29223d2825","device_colors_device_plus_color_4_device_color":"310","_device_colors_device_plus_color_4_device_color":"field_66f29165d2822","device_colors_device_plus_color_4_color_picker":"#cc2027","_device_colors_device_plus_color_4_color_picker":"field_66f29223d2825","device_colors_device_plus_color_5_device_color":"314","_device_colors_device_plus_color_5_device_color":"field_66f29165d2822","device_colors_device_plus_color_5_color_picker":"#ffffff","_device_colors_device_plus_color_5_color_picker":"field_66f29223d2825","device_colors_device_plus_color_6_device_color":"315","_device_colors_device_plus_color_6_device_color":"field_66f29165d2822","device_colors_device_plus_color_6_color_picker":"#ffbb00","_device_colors_device_plus_color_6_color_picker":"field_66f29223d2825","device_colors_device_plus_color":7,"_device_colors_device_plus_color":"field_66f291f7d2824","device_colors":"","_device_colors":"field_66f29195d2823"},"mode":"edit","className":"py-64"} /-->');
				
			?>
		</div>
		<div class="py-64 ga-blogs-tab" style="display: none;">
			<div class="container">
					<?php if (have_posts()): ?>

						<header class="page-header">
							<h4 class="page-title pb-32">
								<?php
								/* translators: %s: search query. */
								printf(esc_html__('Results for %s', 'guardian-angel'), '<span>&#8220;' . get_search_query() . '&#8221;</span>');
								?>
							</h4>
						</header><!-- .page-header -->

						<?php
						/* Start the Loop */
						while (have_posts()):
							the_post();

							/**
							 * Run the loop for the search to output the results.
							 * If you want to overload this in a child theme then include a file
							 * called content-search.php and that will be used instead.
							 */
							get_template_part('template-parts/content', 'search');

						endwhile;

						the_posts_navigation(
							array(
								'prev_text' => __('Next', ''),
								'next_text' => __('Preious', ''),
								'screen_reader_text' => __('Posts navigation', '')
							)
						);

					else:

						get_template_part('template-parts/content', 'none');

					endif;
					?>
			</div>
		</div>
	</div>
</main><!-- #main -->

<?php
get_footer();
