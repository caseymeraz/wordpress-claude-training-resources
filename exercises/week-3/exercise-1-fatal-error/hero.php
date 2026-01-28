<?php
/**
 * Hero Section Template Part
 *
 * BUG: This file has a fatal error that will crash the site.
 * Your task is to debug and fix it using Claude Code.
 *
 * @package WordPress
 */

// BUG: No check if ACF is active before calling get_field()
// This will cause: Fatal error: Call to undefined function get_field()
$hero_title = get_field('hero_title');
$hero_subtitle = get_field('hero_subtitle');
$hero_image = get_field('hero_background_image');
$hero_button_text = get_field('hero_button_text');
$hero_button_url = get_field('hero_button_url');
?>

<section class="hero-section" style="background-image: url('<?php echo $hero_image; ?>');">
    <div class="hero-content">
        <h1 class="hero-title"><?php echo $hero_title; ?></h1>
        <p class="hero-subtitle"><?php echo $hero_subtitle; ?></p>

        <?php if ($hero_button_text && $hero_button_url): ?>
            <a href="<?php echo $hero_button_url; ?>" class="hero-button">
                <?php echo $hero_button_text; ?>
            </a>
        <?php endif; ?>
    </div>
</section>

<style>
.hero-section {
    min-height: 500px;
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: white;
}

.hero-content {
    max-width: 800px;
    padding: 2rem;
}

.hero-title {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.hero-subtitle {
    font-size: 1.5rem;
    margin-bottom: 2rem;
}

.hero-button {
    display: inline-block;
    padding: 1rem 2rem;
    background: #0073aa;
    color: white;
    text-decoration: none;
    border-radius: 4px;
    transition: background 0.3s;
}

.hero-button:hover {
    background: #005177;
}
</style>
