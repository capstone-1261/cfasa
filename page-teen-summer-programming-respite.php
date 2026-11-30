<?php
/**
 * CFASA: Teen Summer Programming (Respite) — hardcoded child page of Summer Programming.
 * This page is intentionally NOT a custom post type or ACF page.
 */
$sr_css = '/css/cfasa-summer-detail.css';
wp_enqueue_style('cfasa-summer-detail', get_stylesheet_directory_uri() . $sr_css,
    array('centre-autism-style'),
    file_exists(get_stylesheet_directory() . $sr_css) ? (string)filemtime(get_stylesheet_directory() . $sr_css) : '1.0.0');
get_header();
?>
<main id="cfasa-summer-detail" class="cfasa-summer-detail" data-program="teen-summer-programming-respite">
  <header class="sr-hero" style="--sr-image:url('<?php echo esc_url( get_stylesheet_directory_uri() . '/img/just-4-teens-iStock-501861979-1920x800.jpg' ); ?>')">
    <div class="sr-shell sr-hero-inner">
      <nav class="sr-crumbs" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span aria-hidden="true">›</span>
        <a href="<?php echo esc_url(home_url('/programs-services/')); ?>">Programs &amp; Services</a><span aria-hidden="true">›</span>
        <a href="<?php echo esc_url(home_url('/programs-services/summer-programming/')); ?>">Summer Programming</a><span aria-hidden="true">›</span>
        <span aria-current="page">Teen Summer Programming (Respite)</span>
      </nav>
      <div><h1>Teen Summer Programming (Respite)</h1><p class="sr-age">Ages 13 to 17</p></div>
    </div>
  </header>

  <section class="sr-shell sr-body" aria-labelledby="sr-details-title">
    <h2 class="sr-section-title" id="sr-details-title">Program details</h2>
    <div class="sr-grid">
      <article class="sr-card sr-about">
        <p class="sr-overline">About the programme</p>
        <h3>Adventure, creativity, and connection</h3>
        <p>Interest-based summer programming (respite) for Autistic teens ages 13 to 17. Teens should be motivated and interested in the activities. Imagination, physical activity, skill development, and social interaction are essential parts of the experience. Each week creates opportunities to discover new interests, build essential skills, and make new friends.</p>
        <h4>2026 weekly themes</h4><ul class="sr-theme-list"><li><strong>1:1 Teen Respite at ACT</strong><em>June 29 – July 3*, July 20–24, August 10–14</em><span>Individualized 1:1 support weeks for teens who need this level of assistance.</span></li><li><strong>Urban Adventure</strong><em>July 13–17 and July 27–31</em><span>Hop on the LRT to discover new neighbourhoods, parks, and attractions such as K-Days, the zoo, and the Street Performers Festival.</span></li><li><strong>Girls Empowered</strong><em>July 6–10</em><span>A confidence-building week for girls and those comfortable in a girls-centred space, with fun interest-led activities and opportunities to connect with like-minded peers.</span></li><li><strong>Explore the Arts</strong><em>August 4–7*</em><span>A half-day acting workshop at the Citadel Theatre and visual arts at the Nina Haggerty Centre for the Arts.</span></li></ul>
      </article>
      <aside class="sr-card" aria-label="Registration information">
        <div class="sr-side-head">
          <p class="sr-overline">Take the next step</p>
          <h3>Registration</h3>
          <p>Teen Summer Programming (Respite) · Ages 13 to 17</p>
          <span class="sr-status">Check current availability</span>
        </div>
        <div class="sr-side-body">
          <div class="sr-reminder">The dates below are from the Summer 2026 reference. Please confirm the next session with CFASA.</div>
          <a class="sr-cta" href="mailto:summerrespite@centreforautismab.ca?subject=teen%20summer%20programming%20respite">Ask About Upcoming Registration →</a>
          <a class="sr-cta sr-cta-sub" href="tel:+17804886600">Registration Help · 780-488-6600</a>
          <p>No active online enrolment link was supplied. Do not interpret this page as confirmation that registration is open.</p>
        </div>
      </aside>
    </div>

    <div class="sr-information" aria-label="2026 program at a glance">
      <article class="sr-fact"><span class="sr-fact-icon teal" aria-hidden="true">▦</span><div><h3>Dates</h3><p><strong>Summer 2026</strong><br>June 29 – July 3* (1:1 at ACT); July 6–10 (Girls Empowered); July 13–17 (Urban Adventure); July 20–24 (1:1 at ACT); July 27–31 (Urban Adventure); August 4–7* (Explore the Arts); August 10–14 (1:1 at ACT)</p><p class="sr-desc">*Short weeks count for 28 respite hours.</p></div></article>
      <article class="sr-fact"><span class="sr-fact-icon teal" aria-hidden="true">◷</span><div><h3>Times</h3><p><strong>Monday–Friday<br>9:00 a.m. – 4:00 p.m.</strong></p></div></article>
      <article class="sr-fact"><span class="sr-fact-icon rose" aria-hidden="true">$</span><div><h3 class="rose">Cost / funding</h3><p>With FSCD: $100 parent registration fee; 35 respite hours per full week (28 on a short week).<br>Without FSCD: $650 per week.</p></div></article>
      <article class="sr-fact"><span class="sr-fact-icon gold" aria-hidden="true">⌖</span><div><h3 class="gold">Location</h3><p>Locations vary by week: ACT Centre (1:1 teen respite); around Edmonton via LRT (Urban Adventure); Citadel Theatre and Nina Haggerty Centre for the Arts (Explore the Arts). Girls Empowered location: to be confirmed.</p></div></article>
    </div>

    <div class="sr-extras">
      <section class="sr-info-panel"><h3>Summer Respite General Info</h3><ul><li>7-hour daytime sessions for 5 days (4 days for weeks following the Canada Day and August long weekends).</li>
<li>Parents are asked to keep teens home if they have cold or flu-like symptoms.</li>
<li>Bring a snack, lunch, a full water bottle, and weather-appropriate clothing.</li>
<li>General teen programming provides 2.5:1 support. Those requiring 1:1 support should request designated 1:1 respite weeks; level 2 funding is required.</li></ul></section>
      <section class="sr-info-panel alt"><h3>2026 funding information</h3><p>Teen Summer Programming (Respite) was an approved use of FSCD respite hours. Under the 2026 terms, a parent registration fee of $100 applied with an FSCD agreement in place; without FSCD the cost was $650 per week.</p><p class="sr-smallnote">Fees, eligibility, and the registration process may change for future sessions.</p></section>
    </div>
    <aside class="sr-notes" aria-labelledby="sr-notes-heading">
      <h3 id="sr-notes-heading">Important Notes · 2026 reference</h3>
      <ul>
        <li>Registration was not confirmed until the CFASA team contacted the family after online registration and payment.</li>
        <li>The 2026 registration rules limited initial booking to two weeks per child until May 19, 2026. The original policy included a possible $50 administration fee for excess early bookings. <strong>These dates and policies are historical.</strong></li>
        <li>The original registration instructions recommended Google Chrome. Confirm whether that requirement still applies.</li>
        <li>Bursaries may be available for qualifying families; call <a href="tel:+17804886600">780-488-6600</a> if finances present a barrier.</li>
        <li>For summer respite questions, email <a href="mailto:summerrespite@centreforautismab.ca">summerrespite@centreforautismab.ca</a>.</li>
      </ul>
    </aside>
  </section>
  <section class="sr-promo"><div class="sr-shell"><h2>Explore Summer Programming</h2><p>Discover activities, support, and more ways to participate.</p><a href="<?php echo esc_url(home_url('/programs-services/summer-programming/')); ?>">See all summer programs →</a></div></section>
  <div class="sr-shell sr-back"><a href="#cfasa-summer-detail">Back to top ↑</a></div>
<?php
// The team theme's footer.php closes the <main> element.
get_footer();
