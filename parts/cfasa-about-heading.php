<?php
/** Shared compact About Us section bar + full-width hero. Reuses current theme URLs. */
if (!defined('ABSPATH')) exit;
$args = wp_parse_args($args ?? array(), array('active'=>'', 'title'=>'', 'subtitle'=>'', 'hero'=>'', 'landing'=>false));
$links = array(
    ''=>'About Us', 'our-accreditation'=>'Our Accreditation',
    'our-commitments'=>'Our Commitments', 'our-people'=>'Our People',
    'our-supporters'=>'Our Supporters', 'our-stories'=>'Our Stories', 'reports'=>'Reports'
);
?>
<div class="cau-header">
  <div class="cau-shell cau-header-inner">
    <div class="cau-section-heading-group">
      <h2>About Us</h2><span class="cau-jump-label">Jump to page</span>
    </div>
    <nav class="cau-nav" aria-label="About Us pages">
      <?php foreach ($links as $slug=>$label): ?>
        <a class="<?php echo $args['active'] === $slug ? 'is-active' : ''; ?>"
           <?php if ($args['active'] === $slug) echo 'aria-current="page"'; ?>
           href="<?php echo esc_url(cfasa_about_url($slug)); ?>"><?php echo esc_html($label); ?></a>
      <?php endforeach; ?>
    </nav>
  </div>
</div>
<?php if (!$args['landing']): ?>
<?php
// All individual stories deliberately share the same existing photo hero.
$hero_file = is_singular('our-story') ? 'our-stories.jpg' : ($args['hero'] ?: 'hero.png');
?>
<section class="cau-hero" style="--cau-hero-image:url('<?php echo esc_url(cfasa_about_asset($hero_file)); ?>')">
  <div class="cau-shell cau-hero-inner">
    <nav class="cau-hero-crumbs" aria-label="Breadcrumb">
      <a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span aria-hidden="true">›</span>
      <a href="<?php echo esc_url(cfasa_about_url()); ?>">About Us</a><span aria-hidden="true">›</span>
      <?php if (is_singular('our-story')): ?>
        <a href="<?php echo esc_url(cfasa_about_url('our-stories')); ?>">Our Stories</a><span aria-hidden="true">›</span>
      <?php endif; ?>
      <span aria-current="page"><?php echo esc_html($args['title']); ?></span>
    </nav>
    <div class="cau-hero-caption">
      <h1><?php echo esc_html($args['title']); ?></h1>
      <?php if ($args['subtitle']): ?><p><?php echo esc_html($args['subtitle']); ?></p><?php endif; ?>
    </div>
  </div>
</section>
<?php endif; ?>
