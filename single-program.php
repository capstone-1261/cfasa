<?php
/**
 * WordPress automatically uses single-program.php for the existing `program` CPT.
 * ONE editable template for every internal social program. The 9 section pages remain hardcoded.
 */
get_header();
if (have_posts()) : while (have_posts()) : the_post();
  $pid = get_the_ID();
  $age = cfasa_social_program_meta('age_range', $pid);
  $intro = cfasa_social_program_meta('social_program_intro', $pid);
  $subheading = cfasa_social_program_meta('social_program_subheading', $pid);
  $items = cfasa_social_program_meta('social_program_items', $pid);
  $extra = cfasa_social_program_meta('social_program_extra', $pid);
  $dates = cfasa_social_program_meta('social_program_dates', $pid);
  $times = cfasa_social_program_meta('social_program_times', $pid);
  $cost = cfasa_social_program_meta('social_program_cost', $pid);
  $venue = cfasa_social_program_meta('social_program_venue', $pid);
  $notes = cfasa_social_program_meta('social_program_notes', $pid);
  $status = cfasa_social_program_meta('social_program_status', $pid) ?: 'check';
  $registration = cfasa_social_program_meta('registration_link', $pid);
  $waitlist = cfasa_social_program_meta('social_program_waitlist_url', $pid);
  $phone = cfasa_social_program_meta('contact_phone_number', $pid) ?: '780-488-6600';
  $email = cfasa_social_program_meta('contact_email', $pid) ?: 'info@centreforautismab.ca';
  $banner = get_the_post_thumbnail_url($pid, 'full');
  if (!$banner) {
      $acf_img = cfasa_social_program_meta('program_image', $pid);
      if (is_array($acf_img)) $banner = isset($acf_img['url']) ? $acf_img['url'] : '';
      elseif (is_numeric($acf_img)) $banner = wp_get_attachment_image_url((int) $acf_img, 'full');
      elseif (is_string($acf_img) && filter_var($acf_img, FILTER_VALIDATE_URL)) $banner = $acf_img;
  }
  if (!$banner) {
      $filename = cfasa_social_program_meta('social_program_image_filename', $pid);
      if ($filename) $banner = get_stylesheet_directory_uri() . '/img/' . rawurlencode(basename($filename));
  }
  if (!$intro && get_the_content()) $intro = get_the_content();
  $state_text = array('check'=>'Check availability','open'=>'Open','sold_out'=>'Sold Out','waitlist'=>'Waitlist');
  $status = isset($state_text[$status]) ? $status : 'check';
  $can_register = ($status==='open' && $registration);
  $can_waitlist = ($status==='waitlist' || $status==='sold_out') && $waitlist;
  $primary_url = $can_register ? $registration : ($can_waitlist ? $waitlist : 'mailto:' . sanitize_email($email) . '?subject=' . rawurlencode('Program enquiry: ' . get_the_title()));
  $primary_label = $can_register ? 'Register Now' : ($can_waitlist ? 'Join Waitlist' : 'Ask About Registration');
  $show_banner = $banner ? ' style="--cfasa-social-hero-image:url(\'' . esc_url($banner) . '\')"' : '';
?>
<main id="cfasa-social-detail" class="cfasa-social-detail">
    <header class="csd-hero" <?php echo $show_banner; // escaped above ?>>
        <div class="csd-shell">
            <nav class="csd-crumbs" aria-label="Breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span aria-hidden="true">›</span>
                <a href="<?php echo esc_url(home_url('/programs-services/')); ?>">Programs &amp; Services</a><span
                    aria-hidden="true">›</span>
                <a href="<?php echo esc_url(home_url('/programs-services/community-social-recreation-programs/')); ?>">Community,
                    Social &amp; Recreation</a><span aria-hidden="true">›</span>
                <span aria-current="page"><?php echo esc_html(get_the_title()); ?></span>
            </nav>
            <div class="csd-hero-copy">
                <h1><?php echo esc_html(get_the_title()); ?></h1>
                <?php if ($age) : ?><p><?php echo esc_html($age); ?></p><?php endif; ?>
            </div>
        </div>
    </header>

    <div class="csd-shell csd-content">
        <h2 class="csd-section-title">Program details</h2>
        <div class="csd-top-grid">
            <section class="csd-about" aria-label="About this program">
                <p class="csd-eyebrow">About the programme</p>
                <?php if ($subheading) : ?><h3><?php echo esc_html($subheading); ?></h3><?php endif; ?>
                <?php if ($intro) : ?><div class="csd-copy"><?php echo wpautop(esc_html($intro)); ?></div>
                <?php endif; ?>
                <?php if ($items) : ?>
                <h4>Activities and highlights</h4>
                <ul class="csd-item-list">
                    <?php foreach (preg_split('/\r\n|\n|\r/', $items) as $item) : if (!trim($item)) continue; ?>
                    <li><?php echo esc_html(trim($item)); ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
                <?php if ($extra) : ?><div class="csd-copy csd-extra"><?php echo wpautop(esc_html($extra)); ?></div>
                <?php endif; ?>
            </section>
            <aside class="csd-register" aria-label="Registration details">
                <div class="csd-register-head">
                    <p class="csd-eyebrow">Take the next step</p>
                    <div class="csd-register-topline">
                        <h3>Registration</h3><span
                            class="csd-status csd-status--<?php echo esc_attr($status); ?>"><?php echo esc_html($state_text[$status]); ?></span>
                    </div>
                    <p><?php echo esc_html(get_the_title()); ?><?php if ($age) echo ' · ' . esc_html($age); ?></p>
                </div>
                <div class="csd-register-body">
                    <?php if ($can_register) : ?>
                    <p class="csd-availability">✓ Registration is currently marked open.</p>
                    <?php elseif ($status === 'sold_out') : ?>
                    <p class="csd-availability csd-availability--neutral">This program is marked sold out.</p>
                    <?php elseif ($status === 'waitlist') : ?>
                    <p class="csd-availability csd-availability--neutral">Waitlist information is available.</p>
                    <?php else : ?>
                    <p class="csd-availability csd-availability--neutral">Please contact CFASA to confirm registration
                        and availability.</p>
                    <?php endif; ?>
                    <a class="csd-primary-button" href="<?php echo esc_url($primary_url); ?>"
                        <?php echo ($can_register || $can_waitlist) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html($primary_label); ?>
                        <span aria-hidden="true">→</span></a>
                    <a class="csd-help-link"
                        href="mailto:<?php echo esc_attr(sanitize_email($email)); ?>?subject=<?php echo rawurlencode('Registration help: ' . get_the_title()); ?>">ⓘ
                        Registration Help</a>
                    <p class="csd-register-foot">Need help? Email <a
                            href="mailto:<?php echo esc_attr(sanitize_email($email)); ?>"><?php echo esc_html($email); ?></a>.
                    </p>
                </div>
            </aside>
        </div>

        <!-- The four cards are ALWAYS stacked one beneath another, even on desktop. -->
        <div class="csd-info-stack">
            <?php
      $facts = array(
        array('dates','Dates', $dates),
        array('times','Times', $times),
        array('cost','Cost', $cost),
        array('location','Location', $venue),
      );
      foreach ($facts as $fact) : if (!trim((string) $fact[2])) continue;
      ?>
            <section class="csd-fact csd-fact--<?php echo esc_attr($fact[0]); ?>"
                aria-label="<?php echo esc_attr($fact[1]); ?>">
                <div class="csd-fact-icon" aria-hidden="true">
                    <?php if ($fact[0]==='dates') : ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="5" width="18" height="16" rx="2" />
                        <path d="M7 3v4M17 3v4M3 10h18M7 14h4" />
                    </svg>
                    <?php elseif ($fact[0]==='times') : ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 6v6l4 2" />
                    </svg>
                    <?php elseif ($fact[0]==='cost') : ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M18 7c-2-2-9-2-10 1-2 5 9 3 9 7-1 4-8 4-11 1M12 3v18" />
                    </svg>
                    <?php else : ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z" />
                        <circle cx="12" cy="10" r="2.7" />
                    </svg>
                    <?php endif; ?>
                </div>
                <div class="csd-fact-text">
                    <h3><?php echo esc_html($fact[1]); ?></h3>
                    <p><?php echo nl2br(esc_html(trim((string) $fact[2]))); ?></p>
                </div>
            </section>
            <?php endforeach; ?>
        </div>
        <?php if ($notes) : ?>
        <aside class="csd-notes"><strong>Important Notes</strong>
            <p><?php echo nl2br(esc_html($notes)); ?></p>
        </aside>
        <?php endif; ?>
    </div>
    <div class="csd-promo">
        <div class="csd-shell">
            <h2>Explore more social programs</h2>
            <p>Discover art, sports, recreation, and community experiences.</p>
            <a href="<?php echo esc_url(home_url('/programs-services/community-social-recreation-programs/')); ?>">View
                All Programs <span aria-hidden="true">→</span></a>
        </div>
    </div>
    <div class="csd-shell csd-back"><a href="#cfasa-social-detail">Back to top ↑</a></div>
</main>
<?php endwhile; endif;
get_footer();