<?php
/**
 * CFASA: Senior Ace Summer Respite — hardcoded child page of Summer Programming.
 * This page is intentionally NOT a custom post type or ACF page.
 */
$sr_css = '/css/cfasa-summer-detail.css';
wp_enqueue_style('cfasa-summer-detail', get_stylesheet_directory_uri() . $sr_css,
    array('centre-autism-style'),
    file_exists(get_stylesheet_directory() . $sr_css) ? (string)filemtime(get_stylesheet_directory() . $sr_css) : '1.0.0');
get_header();
?>
<main id="cfasa-summer-detail" class="cfasa-summer-detail" data-program="senior-ace-summer-respite">
  <header class="sr-hero" style="--sr-image:url('<?php echo esc_url( get_stylesheet_directory_uri() . '/img/iStock-671260408-e1619208651567-1841x800.jpg' ); ?>')">
    <div class="sr-shell sr-hero-inner">
      <nav class="sr-crumbs" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span aria-hidden="true">›</span>
        <a href="<?php echo esc_url(home_url('/programs-services/')); ?>">Programs &amp; Services</a><span aria-hidden="true">›</span>
        <a href="<?php echo esc_url(home_url('/programs-services/summer-programming/')); ?>">Summer Programming</a><span aria-hidden="true">›</span>
        <span aria-current="page">Senior Ace Summer Respite</span>
      </nav>
      <div><h1>Senior Ace Summer Respite</h1><p class="sr-age">Ages 9 to 12</p></div>
    </div>
  </header>

  <section class="sr-shell sr-body" aria-labelledby="sr-details-title">
    <h2 class="sr-section-title" id="sr-details-title">Program details</h2>
    <div class="sr-grid">
      <article class="sr-card sr-about">
        <p class="sr-overline">About the programme</p>
        <h3>It&#x27;s time for an adventure!</h3>
        <p>Our Senior Ace Summer Respite is all about fun your child will love. Each day is packed with art, science, and movement activities inspired by their interests. In a safe, inclusive space, kids build skills, make friends, and have a great time doing it.</p>
        <h4>2026 summer activities</h4><p>Creative projects, movement, outdoor activities, group games, and opportunities to build friendships in a supportive environment.</p>
      </article>
      <aside class="sr-card" aria-label="Registration information">
        <div class="sr-side-head">
          <p class="sr-overline">Take the next step</p>
          <h3>Registration</h3>
          <p>Senior Ace Summer Respite · Ages 9 to 12</p>
          <span class="sr-status">Check current availability</span>
        </div>
        <div class="sr-side-body">
          <div class="sr-reminder">The dates below are from the Summer 2026 reference. Please confirm the next session with CFASA.</div>
          <a class="sr-cta" href="mailto:summerrespite@centreforautismab.ca?subject=senior%20ace%20summer%20respite">Ask About Upcoming Registration →</a>
          <a class="sr-cta sr-cta-sub" href="tel:+17804886600">Registration Help · 780-488-6600</a>
          <p>No active online enrolment link was supplied. Do not interpret this page as confirmation that registration is open.</p>
        </div>
      </aside>
    </div>

    <div class="sr-information" aria-label="2026 program at a glance">
      <article class="sr-fact"><span class="sr-fact-icon teal" aria-hidden="true">▦</span><div><h3>Dates</h3><p><strong>Summer 2026</strong><br>June 29 – July 3*; July 6–10; July 13–17; July 20–24; July 27–31; August 4–7*; August 10–14</p><p class="sr-desc">*Short weeks count for 28 respite hours.</p></div></article>
      <article class="sr-fact"><span class="sr-fact-icon teal" aria-hidden="true">◷</span><div><h3>Times</h3><p><strong>Monday–Friday<br>8:30 a.m. – 3:30 p.m.</strong></p></div></article>
      <article class="sr-fact"><span class="sr-fact-icon rose" aria-hidden="true">$</span><div><h3 class="rose">Cost / funding</h3><p>With FSCD: $100 parent registration fee; 35 respite hours per week (28 on a short week).<br>Without FSCD: $650 per week.</p></div></article>
      <article class="sr-fact"><span class="sr-fact-icon gold" aria-hidden="true">⌖</span><div><h3 class="gold">Location</h3><p>Fulton Place School<br>10310 56 Street NW, Edmonton, AB</p></div></article>
    </div>

    <div class="sr-extras">
      <section class="sr-info-panel"><h3>Summer Respite General Info</h3><ul><li>7-hour daytime sessions for 5 days (4 days after the Canada Day and August long weekends).</li>
<li>Parents are asked to keep children home if they have cold or flu-like symptoms.</li>
<li>Please bring a snack, lunch, a full water bottle, and weather-appropriate clothing.</li>
<li>Please bring a swimsuit, towel, and change of clothes daily.</li></ul></section>
      <section class="sr-info-panel alt"><h3>2026 funding information</h3><p>Senior Ace Summer Respite is an approved use of FSCD respite hours. Under the 2026 terms, a parent registration fee of $100 applied with an FSCD agreement in place; without FSCD the cost was $650 per week.</p><p class="sr-smallnote">Fees, eligibility, and the registration process may change for future sessions.</p></section>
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
