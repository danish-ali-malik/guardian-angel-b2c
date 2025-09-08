<?php
// Ensure WordPress functions are available
if (!defined('ABSPATH')) exit;

get_header(); // Include the header.php file

// Start the WordPress Loop
if (have_posts()) :
    // Retrieve the author details
    $author_id = get_the_author_meta('ID');
    $author_name = get_the_author_meta('display_name', $author_id);
    $author_description = get_the_author_meta('description', $author_id);
    $author_avatar = get_avatar($author_id, 120); // 120 is the avatar size
    $author_url = get_author_posts_url($author_id);
?>
<div class="author-main-section">
    <div class="py-64">
        <div class="container">
            <div class="author-posts">
                <h2>Posts by <?php echo esc_html($author_name); ?></h2>

                <?php
                // Loop through author's posts
                while (have_posts()) : the_post(); ?>
                    <div class="post-item">
                        <h3>
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>
                        <p><?php the_excerpt(); ?></p>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<?php
else :
    // If no posts by this author
    echo '<p>This author has not published any posts yet.</p>';
endif;

get_footer(); // Include the footer.php file
