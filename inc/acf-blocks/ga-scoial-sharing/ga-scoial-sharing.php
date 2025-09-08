<?php
if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

$new_instace = $block;
$anchor = '';
if (!empty($new_instace['anchor'])) {
	$anchor = 'id="' . esc_attr($new_instace['anchor']) . '" ';
}

// Create class attribute allowing for custom "className" and "align" values.
$class_name = '';
if (!empty($new_instace['className'])) {
	$class_name .= ' ' . $new_instace['className'];
}

$id = $new_instace['id'];

// Get the current post/page URL.
$current_url = get_permalink();

// Social sharing URLs for different platforms.
function get_social_share_link($social_name, $current_url) {
    switch ($social_name) {
        case 'facebook':
            return 'https://www.facebook.com/sharer/sharer.php?u=' . urlencode($current_url);
        case 'x':
			return 'http://twitter.com/home?status=' . urlencode(get_the_title()) . '+' . urlencode($current_url);
		case 'whatsapp':
            return 'https://api.whatsapp.com/send?text=' . urlencode($current_url);
        case 'linkedin':
            return 'https://www.linkedin.com/shareArticle?url=' . urlencode($current_url);
        case 'pinterest':
            return 'https://pinterest.com/pin/create/button/?url=' . urlencode($current_url);
        default:
            return '#';
    }
}

// Check if the repeater field 'social_links' exists.
if (have_rows('social_links', $id)) : ?>

	<div <?php echo $anchor; ?> class="social-links<?php echo esc_attr($class_name); ?>">
		<p class="font-demi pb-16">Share this article:</p>
		<ul>
			<?php
			// Loop through each row of the 'social_links' repeater field.
			while (have_rows('social_links', $id)) : the_row();
				// Get the 'name' select box field and 'icon' media field (which returns an array).
				$social_name = get_sub_field('name');
				$social_icon = get_sub_field('icon'); // This returns an array, so we need to retrieve 'url'.
				$icon_url = !empty($social_icon) ? $social_icon['url'] : '';

				// Get the sharing URL for the current social platform.
				$share_link = get_social_share_link($social_name, $current_url);

				// Optional: create custom class for each social platform based on name.
				$social_class = strtolower($social_name);
			?>
				<li class="social-item <?php echo esc_attr($social_class); ?>">
					<a href="<?php echo esc_url($share_link); ?>" target="_blank" rel="noopener noreferrer">
						<?php if (!empty($icon_url)) : ?>
							<img width="50px" height="50px" src="<?php echo esc_url($icon_url); ?>" alt="<?php echo esc_attr($social_name); ?> icon" />
						<?php endif; ?>
					</a>
				</li>
			<?php endwhile; ?>
		</ul>
	</div>

<?php endif; ?>
