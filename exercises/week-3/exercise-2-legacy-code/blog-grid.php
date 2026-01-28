<?php
/**
 * Blog Grid Template
 *
 * BUG COUNT: 8 intentional bugs for refactoring practice
 * Your task is to identify and fix all WordPress anti-patterns and deprecated functions.
 *
 * @package WordPress
 */

// BUG 1: query_posts() is deprecated and modifies main query
// BUG 2: -1 loads ALL posts (performance disaster on large sites)
// BUG 3: Should use WP_Query instead
query_posts('posts_per_page=-1&cat=5');

// BUG 4: $_POST used without sanitization
// BUG 5: No nonce verification for form submission
if (isset($_POST['excerpt_length'])) {
    $excerpt_length = $_POST['excerpt_length'];
} else {
    $excerpt_length = 55;
}
?>

<div class="blog-grid">
    <?php
    // BUG 6: have_posts() now checks the modified main query
    while (have_posts()) : the_post();
        ?>
        <article class="blog-card">
            <div class="blog-thumbnail">
                <?php
                // BUG 7: No fallback if featured image doesn't exist
                echo get_the_post_thumbnail(get_the_ID(), 'medium');
                ?>
            </div>

            <div class="blog-content">
                <!-- BUG 8: Output not escaped (XSS vulnerability) -->
                <h2><?php echo get_the_title(); ?></h2>

                <div class="blog-meta">
                    <span class="author">By <?php the_author(); ?></span>
                    <span class="date"><?php the_date(); ?></span>
                </div>

                <div class="blog-excerpt">
                    <?php
                    // Custom excerpt with potentially unsafe length
                    echo wp_trim_words(get_the_content(), $excerpt_length);
                    ?>
                </div>

                <a href="<?php the_permalink(); ?>" class="read-more">Read More →</a>
            </div>
        </article>
    <?php
    endwhile;
    ?>
</div>

<?php
// Missing: wp_reset_query() to restore original main query
// This will break pagination and other queries on the page
?>

<style>
.blog-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 2rem;
    padding: 2rem;
}

.blog-card {
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
}

.blog-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.blog-thumbnail img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.blog-content {
    padding: 1.5rem;
}

.blog-content h2 {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
}

.blog-meta {
    font-size: 0.875rem;
    color: #666;
    margin-bottom: 1rem;
}

.blog-meta span {
    margin-right: 1rem;
}

.blog-excerpt {
    color: #333;
    line-height: 1.6;
    margin-bottom: 1rem;
}

.read-more {
    color: #0073aa;
    text-decoration: none;
    font-weight: 600;
}

.read-more:hover {
    text-decoration: underline;
}
</style>
