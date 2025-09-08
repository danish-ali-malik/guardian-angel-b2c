<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Guardian_Angel
 */


$locations = get_nav_menu_locations();

if (isset($locations['footerMenu'])) {

	$menu = wp_get_nav_menu_object($locations['footerMenu']);
	$menu_items = wp_get_nav_menu_items($menu->term_id);

} else {
	$menu_items = array();
}

$footer_menu = get_field('footer_menu', $menu);
$footer_logo_id = isset($footer_menu['footer_logo']) ? $footer_menu['footer_logo'] : '';
$sign_up_field_label = isset($footer_menu['sign_up_field_label']) ? $footer_menu['sign_up_field_label'] : '';

$gravity_form_id = isset($footer_menu['gravity_form_id']) ? $footer_menu['gravity_form_id'] : '';

$social_links_array = isset($footer_menu['social_links']) ? $footer_menu['social_links'] : array();

$facebook_link = isset($social_links_array['facebook']['url']) ? $social_links_array['facebook']['url'] : '';
$facebook_link_target = isset($social_links_array['facebook']['target']) ? $social_links_array['facebook']['target'] : '';

$twitter_link = isset($social_links_array['twitter']['url']) ? $social_links_array['twitter']['url'] : '';
$twitter_link_target = isset($social_links_array['twitter']['target']) ? $social_links_array['twitter']['target'] : '';

$instagram_link = isset($social_links_array['instagram']['url']) ? $social_links_array['instagram']['url'] : '';
$instagram_link_target = isset($social_links_array['instagram']['target']) ? $social_links_array['instagram']['target'] : '';

$youtube_link = isset($social_links_array['youtube']['url']) ? $social_links_array['youtube']['url'] : '';
$youtube_link_target = isset($social_links_array['youtube']['target']) ? $social_links_array['youtube']['target'] : '';

$vimeo_link = isset($social_links_array['vimeo']['url']) ? $social_links_array['vimeo']['url'] : '';
$vimeo_link_target = isset($social_links_array['vimeo']['target']) ? $social_links_array['vimeo']['target'] : '';

if (isset($footer_menu['footer_menu_heading'])) {
	$footer_menu_heading = $footer_menu['footer_menu_heading'];
} else {
	$footer_menu_heading = '';
}

if (isset($footer_menu['copyright'])) {
	$copyright = $footer_menu['copyright'];
	$copyright = apply_filters('the_content', $footer_menu['copyright']);
} else {
	$copyright = '';
}
?>

<footer class="site-footer">
	<div class="footer-border">
		<div class="container">
			<div class="footer-wrapper">
				<div class="left-col">
					<div class="logo-block">
						<a href="<?php echo esc_url(home_url('/')); ?>">
							<?php
							if ($footer_logo_id) {
								echo wp_get_attachment_image($footer_logo_id, 'full');
							}
							?>
						</a>
					</div>
					<div class="form-block">
						<h5 class="font-bold"><?php echo $sign_up_field_label; ?></h5>
						<?php

							echo do_shortcode('[gravityform id="' . $gravity_form_id . '" title="false" description="false" ajax="true"]');
						?>
						<div class="social-icons">

							<?php if ($facebook_link): ?>
								<a href="<?php echo $facebook_link; ?>" target="<?php echo $facebook_link_target; ?>">
									<img src="<?php echo get_template_directory_uri(); ?>/assets/icons/GA_Web_Icons__Facebook.svg"
										alt="Facebook">
								</a>
							<?php endif; ?>

							<?php if ($twitter_link): ?>
								<a href="<?php echo $twitter_link; ?>" target="<?php echo $twitter_link_target; ?>">
									<img src="<?php echo get_template_directory_uri(); ?>/assets/icons/GA_Web_Icons__X.svg"
										alt="Twitter">
								</a>
							<?php endif; ?>

							<?php if ($instagram_link): ?>
								<a href="<?php echo $instagram_link; ?>" target="<?php echo $instagram_link_target; ?>">
									<img src="<?php echo get_template_directory_uri(); ?>/assets/icons/GA_Web_Icons__Instagram.svg"
										alt="Instagram">
								</a>
							<?php endif; ?>

							<?php if ($youtube_link): ?>
								<a href="<?php echo $youtube_link; ?>" target="<?php echo $youtube_link_target; ?>">
									<img src="<?php echo get_template_directory_uri(); ?>/assets/icons/GA_Web_Icons__YouTube.svg"
										alt="Youtube">
								</a>
							<?php endif; ?>

							<?php if ($vimeo_link): ?>
								<a href="<?php echo $vimeo_link; ?>" target="<?php echo $vimeo_link_target; ?>">
									<img src="<?php echo get_template_directory_uri(); ?>/assets/icons/GA_Web_Icons__Vimeo.svg"
										alt="Vimeo">
								</a>
							<?php endif; ?>
						</div>
					</div>
				</div>
				<div class="right-col">
					<h3><?php echo $footer_menu_heading; ?></h3>
					<div class="list-block-wrapper">
						<?php
						$menu_items = wp_get_nav_menu_items($menu->term_id);
						foreach ($menu_items as $menu_item) {
							if ($menu_item->menu_item_parent == 0) {
								$parent_item = $menu_item;
								$child_items = array_filter(
									$menu_items,
									function ($item) use ($parent_item) {
										return $item->menu_item_parent == $parent_item->ID;
									}
								);
								?>
								<div class="list-block">
									<a class="parent-item" href="<?php echo esc_url($menu_item->url); ?>"
										target="<?php echo esc_attr($menu_item->target); ?>"
										rel="<?php echo esc_attr($menu_item->xfn); ?>"
										title="<?php echo esc_attr($menu_item->attr_title); ?>"
										class="<?php echo esc_attr(implode(' ', $menu_item->classes)); ?>"
									>
											<?php echo esc_html($menu_item->title); ?>
									</a>
									<ul>
										<?php foreach ($child_items as $child_item) { ?>
											<li>
												<a href="<?php echo esc_url($child_item->url); ?>"
													target="<?php echo esc_attr($child_item->target); ?>"
													rel="<?php echo esc_attr($child_item->xfn); ?>"
													title="<?php echo esc_attr($child_item->attr_title); ?>"
													class="<?php echo esc_attr(implode(' ', $child_item->classes)); ?>"
												>
													<?php echo esc_html($child_item->title); ?></a>
											</li>
										<?php } ?>
									</ul>
								</div>
								<?php
							}
						}
						?>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="copyright">
		<div class="container">
			<?php echo $copyright; ?>
		</div>
	</div>
</footer>

</div><!-- #page -->
<?php wp_footer(); ?>

<script>
// A/B Testing code - ERIK
jQuery(document).ready(function($){
  if (posthog.getFeatureFlag('product-page-upsells') === 'upsells-hidden') {
      jQuery(".ga-cross-sell").addClass("force-hide"); // hides Upsells on PDP's
  } else {
      // It's a good idea to let control variant always be the default behaviour,
      // so if something goes wrong with flag evaluation, you don't break your app.
  }
});
</script>
</body>

</html>
