<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$new_instace = $block;
$anchor      = '';
if ( ! empty( $new_instace['anchor'] ) ) {
	$anchor = 'id="' . esc_attr( $new_instace['anchor'] ) . '" ';
}

$class_name = '';
if ( ! empty( $new_instace['className'] ) ) {
	$class_name .= ' ' . $new_instace['className'];
}

$block_id = $new_instace['id'];

$block_heading     = get_field( 'block_heading' );
$block_description = get_field( 'block_description' );
$group             = get_field( 'group' );
?>

<div class="ga-resource-videos py-64 <?php echo esc_attr( $class_name ); ?> <?php echo esc_attr( $block_id ); ?>" <?php echo $anchor; ?>>
	<div class="container">
		<div class="videos-wrapper">
			<div class="list-block">
				<div class="title-top">
					<?php if ( ! empty( $block_heading ) ) : ?>
						<h4 class="ga-resource-videos__heading h4"><?php echo esc_html( $block_heading ); ?></h4>
					<?php endif; ?>
					<?php if ( ! empty( $block_description ) ) : ?>
						<p class="ga-resource-videos__description"><?php echo esc_html( $block_description ); ?></p>
					<?php endif; ?>
				</div>
				<div class="ga-video-list">
					<?php if ( ! empty( $group ) ) : ?>
						<?php foreach ( $group as $grp ) : ?>
							<p class="ga-video-group-name copy-md"><?php echo esc_html( $grp['group_name'] ); ?></p>
							<ul class="ga-video-list-items">
								<?php foreach ( $grp['video_title_and_link'] as $index => $item ) : ?>
									<li>
										<a href="#" class="ga-video-title <?php echo $index === 0 ? 'active-title' : ''; ?>"data-video-id="<?php echo esc_attr( $item['video_titlelink']['vimeo_link'] );
											?>"><?php echo esc_html( $item['video_titlelink']['title'] ); ?>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
			</div>
			<div class="ga-video-player">
				<iframe id="ga-video-iframe" width="100%" height="400" src="https://player.vimeo.com/video/<?php echo esc_attr( $group[0]['video_title_and_link'][0]['video_titlelink']['vimeo_link'] ); ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
			</div>
		</div>
	</div>
</div>
