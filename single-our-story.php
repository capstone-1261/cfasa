<?php
require_once get_stylesheet_directory() . '/includes/cfasa-story-display.php';
get_header();
?>
<main id="cfasa-about">
<?php while (have_posts()) : the_post();
    $story_id = get_the_ID();
    $name = function_exists('get_field') ? (get_field('name') ?: get_the_title()) : get_the_title();
    $photo = cfasa_story_photo_url($story_id);
    $body = trim((string)get_post_field('post_content', $story_id));
    $acf_story = function_exists('get_field') ? trim((string)get_field('story')) : '';
    if ($body !== '') {
        $article_html = apply_filters('the_content', $body);
    } elseif ($acf_story !== '' && $acf_story !== 'Enter the story here') {
        $article_html = wpautop(esc_html($acf_story));
    } else {
        $article_html = '<p>This story is being prepared. Please check back soon.</p>';
    }
    $article_html = cfasa_story_clean_display_html($article_html, (string)$name);
    get_template_part('parts/cfasa-about-heading', null, array(
        'title'=>$name, 'subtitle'=>'Stories from our community', 'active'=>'our-stories', 'hero'=>'our-stories.jpg'
    ));
?>
    <div class="cau-shell cau-space cau-story-reading-shell">
        <a class="cau-return-link" href="<?php echo esc_url(cfasa_about_url('our-stories')); ?>">← Back to Our Stories</a>
        <?php if ($photo) : ?>
          <figure class="cau-story-lead-figure">
            <img src="<?php echo esc_url($photo); ?>" alt="<?php echo esc_attr('Photo for ' . $name); ?>" loading="eager" decoding="async">
          </figure>
        <?php endif; ?>
        <article class="cau-prose cau-story-reading-body">
            <?php echo wp_kses_post($article_html); ?>
        </article>
    </div>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
