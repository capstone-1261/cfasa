<?php
/** CFASA | Independent Living Skills & Employment child page. Hardcoded like the team's other page-*.php templates. */
$ild_style = '/css/cfasa-living-detail.css';
wp_enqueue_style(
    'cfasa-living-detail',
    get_stylesheet_directory_uri() . $ild_style,
    array('centre-autism-style'),
    file_exists(get_stylesheet_directory() . $ild_style) ? (string) filemtime(get_stylesheet_directory() . $ild_style) : '1.0.0'
);
get_header();
?>
<main id="cfasa-living-detail" class="ild-page ild-page--quest-for-independence">
  <header class="ild-hero" style="--ild-hero-image:url('<?php echo esc_url(get_stylesheet_directory_uri() . '/img/Active-for-life-DSC_0286-Enhanced-NR-1920x800.jpg'); ?>')">
    <div class="ild-shell ild-hero-inner">
      <nav class="ild-crumbs" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span aria-hidden="true">›</span>
        <a href="<?php echo esc_url(home_url('/programs-services/')); ?>">Programs &amp; Services</a><span aria-hidden="true">›</span>
        <a href="<?php echo esc_url(home_url('/programs-services/independent-living-skills-employment/')); ?>">Independent Living Skills &amp; Employment</a><span aria-hidden="true">›</span>
        <span class="ild-current" aria-current="page">Quest for Independence</span>
      </nav>
      <div>
        <h1>Quest for Independence</h1>
        <p class="ild-subtitle">Ages 18 to 29 · Community access program</p>
      </div>
    </div>
  </header>

  <section class="ild-shell ild-content" aria-labelledby="quest-heading">
    <h2 id="quest-heading" class="ild-section-heading">Program details</h2>
    <div class="ild-top-grid">
      <div class="ild-card ild-about">
        <p class="ild-eyebrow">About the programme</p>
        <h3>Creating revolutionary change for young adults with autism.</h3>
        <p>Quest is an innovative post-secondary program that helps build skills of independence for living and integrating into the community. Questers learn how to prepare meals, keep house, manage money and social engagements, develop vocational skills through job sampling, and explore their communities through social, leisure and recreational activities.</p>
        <p>Participants work together and learn together at either the Quest model apartment at the Centre or at the Centre's apartment in Old Strathcona.</p>
        <h4>Watch Quest for Independence</h4>
        <div class="ild-video-wrap">
          <iframe src="https://www.youtube-nocookie.com/embed/A_ReaHRK7wM" title="Quest for Independence - Centre for Autism Services Alberta" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
        <p class="ild-video-link"><a href="https://www.youtube.com/watch?v=A_ReaHRK7wM" target="_blank" rel="noopener noreferrer">Watch this video on YouTube ↗</a></p>
      </div>
      <aside class="ild-card" aria-label="Quest program registration">
        <div class="ild-register-heading"><p class="ild-eyebrow">Take the next step</p>
          <div class="ild-register-title"><h3>Join Quest</h3><span class="ild-status">Contact PDD worker</span></div>
          <p>Quest for Independence · Ages 18–29</p>
        </div>
        <div class="ild-register-body">
          <p class="ild-note-success">Interested in joining Quest? Reach out to your PDD worker to apply.</p>
          <a class="ild-cta ild-cta--main" href="mailto:info@centreforautismab.ca?subject=Quest%20for%20Independence%20Enquiry">Ask a Question →</a>
          <a class="ild-cta ild-cta--alt" href="tel:+17804886600">Call 780-488-6600</a>
          <p class="ild-register-small">For Quest inquiries, ask for extension 240. Confirm intake and funding with CFASA before applying.</p>
        </div>
      </aside>
    </div>
    <div class="ild-facts" aria-label="Quest program at a glance">
      <article class="ild-fact"><span class="ild-fact-icon ild-fact-icon--teal" aria-hidden="true">▦</span><div><h3>Dates</h3><p><strong>Ongoing</strong><br>Monday – Friday</p></div></article>
      <article class="ild-fact"><span class="ild-fact-icon ild-fact-icon--teal" aria-hidden="true">◷</span><div><h3>Times</h3><p><strong>9:30 a.m. – 3:30 p.m.</strong></p></div></article>
      <article class="ild-fact"><span class="ild-fact-icon ild-fact-icon--rose" aria-hidden="true">$</span><div><h3>Funding</h3><p>Participants must be eligible for PDD funding and have community access hours.</p></div></article>
      <article class="ild-fact"><span class="ild-fact-icon ild-fact-icon--gold" aria-hidden="true">⌖</span><div><h3>Location</h3><p>Quest model apartment at the Centre or the Centre's apartment in Old Strathcona, Edmonton.</p></div></article>
    </div>
    <div class="ild-lower-grid">
      <section class="ild-panel"><h3>Expected Outcomes</h3><ul class="ild-check-list">
        <li>Increased community inclusion</li><li>Increased self-determination</li><li>Increased self-advocacy</li><li>Increased skills of independence</li><li>Increased engagement in recreation and leisure opportunities</li>
      </ul></section>
      <section class="ild-panel ild-panel--gold"><h3>Requirements</h3><ul class="ild-check-list">
        <li>Participants must be 18+.</li><li>No longer attending high school.</li><li>Learn in a 2:1 participant-to-staff ratio.</li><li>Be eligible for PDD funding and have community access hours.</li><li>Have a family committed to increasing their independence.</li>
      </ul></section>
    </div>
    <aside class="ild-callout"><h3>Questions?</h3><p>Contact Ewa at <a href="mailto:info@centreforautismab.ca">info@centreforautismab.ca</a> or <a href="tel:+17804886600">780-488-6600</a>, extension 240.</p></aside>
  </section>

  <section class="ild-promo" aria-label="More programs and services">
    <div class="ild-shell">
      <h2>Discover What's Possible</h2>
      <p>Learn, build skills, and explore more CFASA services.</p>
      <a href="<?php echo esc_url(home_url('/programs-services/independent-living-skills-employment/')); ?>">View Living Skills &amp; Employment →</a>
    </div>
  </section>
  <div class="ild-shell ild-back"><a href="#cfasa-living-detail">Back to top ↑</a></div>
<?php
// Important: this team's footer.php closes the <main> element.
get_footer();
