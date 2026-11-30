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
<main id="cfasa-living-detail" class="ild-page ild-page--supported-independent-living">
  <header class="ild-hero ild-hero--plain">
    <div class="ild-shell ild-hero-inner">
      <nav class="ild-crumbs" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span aria-hidden="true">›</span>
        <a href="<?php echo esc_url(home_url('/programs-services/')); ?>">Programs &amp; Services</a><span aria-hidden="true">›</span>
        <a href="<?php echo esc_url(home_url('/programs-services/independent-living-skills-employment/')); ?>">Independent Living Skills &amp; Employment</a><span aria-hidden="true">›</span>
        <span class="ild-current" aria-current="page">Supported Independent Living (SIL)</span>
      </nav>
      <div>
        <h1>Supported Independent Living (SIL)</h1>
        <p class="ild-subtitle">Personalized support at home and in the community</p>
      </div>
    </div>
  </header>

  <section class="ild-shell ild-service-intro" aria-labelledby="sil-intro">
    <p class="ild-eyebrow">Independent Living Skills &amp; Employment</p>
    <h2 id="sil-intro">What is Supported Independent Living?</h2>
    <div class="ild-lede"><p>Supported Independent Living (SIL) is designed for individuals who are motivated to build their skills for independence at home and in the community. SIL programs provide personalized support to help individuals achieve their goals and develop the skills needed to live independently in their living environment and community. This includes assistance with learning daily living activities and skills such as housekeeping, social skills, self-care, decision-making, and safety.</p></div>
  </section>
  <section class="ild-shell ild-content" aria-label="Supported Independent Living service details">
    <div class="ild-service-grid">
      <article class="ild-service-card"><p class="ild-badge">Support</p><h3>Services Provided</h3>
        <ul><li>Assistance with learning daily living activities such as cooking, cleaning and self-care.</li>
        <li>Guidance with attaining goals and learning independence skills like budgeting, shopping, and other financial management tasks.</li>
        <li>Support and guidance with accessing community resources and services.</li>
        <li>Training and skill development to increase independence.</li><li>Emotional and social support.</li></ul>
      </article>
      <article class="ild-service-card"><p class="ild-badge">Goals</p><h3>Expected Outcomes</h3><ul class="ild-check-list"><li>Increased community inclusion</li><li>Increased self-determination</li><li>Increased self-advocacy</li><li>Increased skills of independence</li></ul></article>
      <article class="ild-service-card"><p class="ild-badge">Eligibility</p><h3>Requirements</h3><ul><li>Participants must be 18+.</li><li>Have the ability and desire to live independently.</li><li>Be eligible for PDD funding and have home living support hours.</li></ul></article>
      <article class="ild-service-card"><p class="ild-badge">Next step</p><h3>Interested in SIL?</h3><p>Reach out to your PDD worker to apply.</p><p>If you have questions, contact Ewa at <a href="mailto:info@centreforautismab.ca">info@centreforautismab.ca</a> or call <a href="tel:+17804886600">780-488-6600</a>, extension 240.</p>
        <a class="ild-cta ild-cta--main" href="mailto:info@centreforautismab.ca?subject=Supported%20Independent%20Living%20Enquiry">Ask About SIL →</a></article>
    </div>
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
