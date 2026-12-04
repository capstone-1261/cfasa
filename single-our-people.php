<?php get_header(); ?>
<main id="cfasa-about">
<?php while (have_posts()): the_post();
  $name = function_exists('get_field') ? (get_field('name') ?: get_the_title()) : get_the_title();
  $position = function_exists('get_field') ? get_field('position') : '';
  $education = function_exists('get_field') ? get_field('education') : '';
  $bio = function_exists('get_field') ? get_field('biography') : '';
  $image = cfasa_about_field_image_url('picture', get_the_ID());
?>
<?php get_template_part('parts/cfasa-about-heading',null,array('title'=>$name,'subtitle'=>$position,'active'=>'our-people','hero'=>'our-people-banner.jpg')); ?>
<div class="cau-shell cau-space cau-profile-single">
  <div class="cau-prose"><a class="cau-return-link" href="<?php echo esc_url(cfasa_about_url('our-people')); ?>">← Back to Our People</a><h2><?php echo esc_html($name); ?></h2>
    <?php if ($education): ?><p class="cau-muted"><?php echo esc_html($education); ?></p><?php endif; ?>
    <?php if($position): ?><h3><?php echo esc_html($position); ?></h3><?php endif; ?>
    <?php if ($bio): echo wp_kses_post($bio); else: the_content(); endif; ?>
  </div>
  <?php if($image): ?><img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($name); ?>" loading="lazy"><?php endif; ?>
</div>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
