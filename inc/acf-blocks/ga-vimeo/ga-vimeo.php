<?php
// use Vimeo\Vimeo;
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

$vimeo_showcases = get_field('vimeo_showcases'); ///users/226279886/albums/11350508

$vimeo_credentials = ga_get_vimeo_credentials();
$client_id = isset($vimeo_credentials['client_id']) ? $vimeo_credentials['client_id'] : '';
$client_secret = isset($vimeo_credentials['client_secret']) ? $vimeo_credentials['client_secret'] : '';
$access_token = isset($vimeo_credentials['access_token']) ? $vimeo_credentials['access_token'] : '';

if (empty($client_id) || empty($client_secret) || empty($access_token)) {
	return 'Vimeo credentials not set.';
}

if (!empty($vimeo_showcases)) {
	//explode the string to get the album id
	$album_id = explode('/', $vimeo_showcases);
	$album_id = end($album_id);

} else {
	return 'Vimeo showcase not set.';
}

// Fetch videos from the album
$videos = ga_fetch_videos_by_showcase($album_id, $client_id, $client_secret, $access_token);


if (!$videos) {
	echo '<p>No videos found.</p>';
} else {
	// Generate a unique ID for the video gallery (this helps differentiate if multiple galleries exist on a page)
	$unique_gallery_id = uniqid('ga_video_gallery_');

	?>
	<div class="ga-vimeo-block <?php echo esc_attr($class_name); ?>" <?php echo $anchor; ?>>
		<div class="ga-vimeo-slider">
			<?php

			foreach ($videos as $video) {
				// Extract relevant video information
				$video_title = esc_html($video['name']);
				$video_title = explode('/', $video_title);
				$video_title = implode('</span><span>', $video_title);
				$video_title = '<span>' . trim($video_title) . '</span>';

				$player_embed_url = esc_url($video['link']); // Get player URL
				$thumbnail = esc_url($video['pictures']); // Get thumbnail URL
		
				?>
				<div class="slider-block">
					<a href="<?php echo $player_embed_url; ?>" data-fancybox="<?php echo esc_attr($unique_gallery_id); ?>"
						class="ga-fancybox-video">
						<img class="video-thumbnail" alt="<?php echo esc_attr($video_title); ?>" width="218"
							src="<?php echo $thumbnail; ?>">
						<span class="video-icon">
							<div class="scale-animation">
								<img src="https://www.guardianangeldevices.com/wp-content/uploads/2024/09/play-button.png" alt="">
							</div>
						</span>
					</a>
					<p class=""><?php echo $video_title; ?></p>
				</div>
				<?php
			}

			?>
		</div>
		<div class="slider-counter">
			<span class="custom-prev-arrow slick-arrow">
				<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
					<mask id="path-1-inside-1_1_737" fill="white">
						<path d="M5.65674 11.6567L-0.000116348 5.99988L5.65674 0.34303L11.3136 5.99988L5.65674 11.6567Z">
						</path>
					</mask>
					<path
						d="M-0.000116348 5.99988L-1.41433 4.58567L-2.82854 5.99988L-1.41433 7.4141L-0.000116348 5.99988ZM7.07095 10.2425L1.4141 4.58567L-1.41433 7.4141L4.24252 13.071L7.07095 10.2425ZM1.4141 7.4141L7.07095 1.75724L4.24252 -1.07118L-1.41433 4.58567L1.4141 7.4141Z"
						fill="#231F20" mask="url(#path-1-inside-1_1_737)"></path>
				</svg>
			</span>
			<span class="current-slide">1</span> / <span class="total-slides">4</span>
			<span class="custom-next-arrow slick-arrow">
				<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
					<mask id="path-1-inside-1_1_739" fill="white">
						<path d="M5.97046 0.343262L11.6273 6.00012L5.97046 11.657L0.313605 6.00012L5.97046 0.343262Z">
						</path>
					</mask>
					<path
						d="M11.6273 6.00012L13.0415 7.41433L14.4557 6.00012L13.0415 4.5859L11.6273 6.00012ZM4.55625 1.75748L10.2131 7.41433L13.0415 4.5859L7.38467 -1.07095L4.55625 1.75748ZM10.2131 4.5859L4.55625 10.2428L7.38467 13.0712L13.0415 7.41433L10.2131 4.5859Z"
						fill="#231F20" mask="url(#path-1-inside-1_1_739)"></path>
				</svg>
			</span>
		</div>

	</div>
	<?php
}
?>