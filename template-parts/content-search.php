<?php
/**
 * Template part for displaying results in search pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Guardian_Angel
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	
	<div class="search-post-thumbnail">
		<?php if (has_post_thumbnail()) : ?>
			<a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
				<?php the_post_thumbnail('thumbnail', ['class' => 'search-thumbnail']); ?>
			</a>
		<?php else : ?>
			<a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
				<img src="https://via.placeholder.com/250" alt="<?php the_title_attribute(); ?>" class="search-thumbnail">
			</a>
		<?php endif; ?>
	</div>
	<div class="block">
		<header class="entry-header">
			<?php the_title(sprintf('<p class="entry-title pb-16"><a href="%s" rel="bookmark">', esc_url(get_permalink())), '</a></p>'); ?>
		</header><!-- .entry-header -->

		<div class="entry-summary">
			<?php the_excerpt(); ?>
		</div><!-- .entry-summary -->
	</div>

</article><!-- #post-<?php the_ID(); ?> -->