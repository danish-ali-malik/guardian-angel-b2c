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

$block_name                    = get_field( 'block_name' );
$block_description             = get_field( 'block_description' );
$select_category_to_show_posts = get_field( 'select_category_to_show_posts' ); //array of term id of taxonomy category

$button_type = get_field( 'button_type' ); //archive, custombutton

if ( $button_type === 'archive' ) {
	$button_link   = get_term_link( $select_category_to_show_posts[0] );
	$button_target = get_field( 'button_target' );
	if ( $button_target == 'blank' ) {
		$button_target = '_blank';
	} else {
		$button_target = '_self';
	}
	$selected_term = get_term( $select_category_to_show_posts[0], 'category' );
	$button_title  = 'See All ' . $selected_term->name;
} else {
	$button_link   = get_field( 'add_button_label_plus_link' );
	$button_url    = $button_link['url'];
	$button_title  = $button_link['title'];
	$button_target = $button_link['target'];
}

$posts_per_page = 6;

$args = array(
	'post_type'      => 'post',
	'posts_per_page' => $posts_per_page,
	'tax_query'      => array(
		array(
			'taxonomy' => 'category',
			'field'    => 'term_id',
			'terms'    => $select_category_to_show_posts,
		),
	),
);

$custom_query = new WP_Query( $args );

?>

<section <?php echo $anchor; ?> class="ga-posts-by-category professional py-64 <?php echo esc_attr( $class_name ); ?>">
	<div class="container">
		<div class="title-top">
			<h4 class="h4"><?php echo esc_html( $block_name ); ?></h4>
			<p class=""><?php echo esc_html( $block_description ); ?></p>
		</div>
		<div class="posts-wrapper wp-block-columns">
			<?php
			$counter          = 1;
			$double_positions = array( 1, 6, 7, 12, 13, 18, 19, 24, 25, 30, 31, 36, 37, 42, 43, 48, 49, 54, 55, 60 );

			if ( $custom_query->have_posts() ) :
				while ( $custom_query->have_posts() ) :
					$custom_query->the_post();
					$is_double = in_array( $counter, $double_positions ) ? 'double' : '';
					?>
				<div class="post wp-block-column <?php echo esc_attr( $is_double ); ?>">
					<div class="post-thumbnail">
						<a href="<?php the_permalink(); ?>">
							<?php the_post_thumbnail( 'medium' ); ?>
						</a>
					</div>
					<div class="post-content wp-block-group is-vertical">
						<h4 class="post-title" href="<?php the_permalink(); ?>"><?php the_title(); ?></h4>
						<div class="post-excerpt">
							<?php //the_excerpt(); ?>
							<p>
								<a class="btn btn-white-border" href="<?php the_permalink(); ?>">Read more</a>
							</p>
						</div>
					</div>
				</div>
					<?php
					++$counter;
			endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
		<?php if ( ! empty( $button_link ) ) : ?>
			<div class="wp-block-ga-ga-buttons-link">
				<div class=" text-center">
					<a href="<?php echo esc_url( $button_type === 'archive' ? $button_link : $button_url ); ?>" class="btn btn-white-border" target="<?php echo esc_attr( $button_target ); ?>">
						<?php echo esc_html( $button_title ); ?>
					</a>
				</div>
			</div>
		<?php endif; ?>
	</div>
</div>
