<?php
require_once get_stylesheet_directory() . '/includes/cfasa-story-display.php';
get_header();
?>
<main id="cfasa-about">
<?php get_template_part('parts/cfasa-about-heading', null, array(
    'title'=>'Our Stories', 'subtitle'=>'Stories from our community',
    'active'=>'our-stories', 'hero'=>'our-stories.jpg'
)); ?>
<div class="cau-shell cau-space">
    <h2 class="cau-section-heading">Our Stories</h2>
    <p class="cau-stories-intro">Read the experiences of individuals and families in our community.</p>
    <div class="cau-story-grid">
    <?php
    $stories = new WP_Query(array(
      'post_type'=>'our-story', 'post_status'=>'publish', 'posts_per_page'=>100,
      'orderby'=>'date', 'order'=>'DESC'
    ));
    if ($stories->have_posts()) :
        while ($stories->have_posts()) : $stories->the_post();
          $id=get_the_ID();
          $name=function_exists('get_field') ? (get_field('name') ?: get_the_title()) : get_the_title();
          $summary=function_exists('get_field') ? (get_field('cfasa_story_teaser') ?: '') : '';
          if (!$summary) $summary=get_the_excerpt() ?: get_the_content();
          $image=cfasa_story_photo_url($id);
    ?>
      <article class="cau-story-card">
        <?php if ($image) : ?>
          <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr('Photo for ' . $name); ?>" loading="lazy" decoding="async">
        <?php else : ?>
          <div class="cau-story-graphic-fallback"><small>CFASA Community Story</small><strong><?php echo esc_html($name); ?></strong></div>
        <?php endif; ?>
        <div class="cau-story-card-main">
          <h3><?php echo esc_html($name); ?></h3>
          <p><?php echo esc_html(wp_trim_words(wp_strip_all_tags($summary), 32)); ?></p>
        </div>
        <a href="<?php echo esc_url(get_permalink($id)); ?>" aria-label="<?php echo esc_attr('Read ' . $name); ?>">Read the Full Story ›</a>
      </article>
    <?php endwhile; wp_reset_postdata(); else : ?>
      <p class="cau-empty">Stories will appear here once published. Add or edit them under WordPress → Our Stories.</p>
    <?php endif; ?>
    </div>
</div>
</main>
<?php get_footer(); ?>
