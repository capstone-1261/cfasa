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
<main id="cfasa-living-detail" class="ild-page ild-page--employmentworks">
  <header class="ild-hero" style="--ild-hero-image:url('<?php echo esc_url(get_stylesheet_directory_uri() . '/img/our-stories.jpg'); ?>')">
    <div class="ild-shell ild-hero-inner">
      <nav class="ild-crumbs" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span aria-hidden="true">›</span>
        <a href="<?php echo esc_url(home_url('/programs-services/')); ?>">Programs &amp; Services</a><span aria-hidden="true">›</span>
        <a href="<?php echo esc_url(home_url('/programs-services/independent-living-skills-employment/')); ?>">Independent Living Skills &amp; Employment</a><span aria-hidden="true">›</span>
        <span class="ild-current" aria-current="page">EmploymentWorks</span>
      </nav>
      <div>
        <h1>EmploymentWorks</h1>
        <p class="ild-subtitle">Ages 15 to 64 · Employment support and coaching</p>
      </div>
    </div>
  </header>

  <section class="ild-shell ild-content" aria-labelledby="ew-heading">
    <h2 id="ew-heading" class="ild-section-heading">Program details</h2>
    <div class="ild-top-grid">
      <div class="ild-card ild-about">
        <p class="ild-eyebrow">About the programme</p>
        <h3>Find work, enter the workforce, and build long-term employment success.</h3>
        <p>EmploymentWorks supports individuals with disabilities who are <strong>ready to work and actively looking for employment.</strong> Participants work closely with staff for up to <strong>12 months</strong> to build a clear plan focused on workforce participation and meaningful employment.</p>
        <h4>What the Service Offers</h4>
        <p>EmploymentWorks is designed to provide individualized support throughout the job-search and early employment journey.</p>
        <ul class="ild-chip-list">
          <li>Develop a structured employment plan with staff</li><li>Meet one-on-one with staff regularly</li>
          <li>Take part in active job-search activities</li><li>Get support navigating the hiring process</li>
          <li>Receive guidance when starting a job</li><li>Build confidence and workplace stability</li>
        </ul>
      </div>
      <aside class="ild-card" aria-label="EmploymentWorks application">
        <div class="ild-register-heading"><p class="ild-eyebrow">Take the next step</p>
          <div class="ild-register-title"><h3>Apply</h3><span class="ild-status">Intake pending</span></div>
          <p>EmploymentWorks · Ages 15–64</p>
        </div>
        <div class="ild-register-body">
          <p class="ild-note-success">Applications can be submitted. CFASA's reference page notes paused intakes for the 2026–2027 cohort while awaiting funding details for April 1, 2027 onward.</p>
          <a class="ild-cta ild-cta--main" href="<?php echo esc_url('https://forms.cloud.microsoft/Pages/ResponsePage.aspx?id=qTeNgv4yoku1-rw45RzT5Q1CXSfY-YZIrhbs98y7hbJUOUZGUDJRRjJFSzVTUk1OTDcxVzNONlNLQi4u'); ?>" target="_blank" rel="noopener noreferrer">Apply Now ↗</a>
          <a class="ild-cta ild-cta--alt" href="mailto:employmentworks@centreforautismab.ca">Email EmploymentWorks</a>
          <p class="ild-register-small">The application opens a Microsoft Forms page. CFASA will contact applicants when further intake information becomes available.</p>
        </div>
      </aside>
    </div>
    <div class="ild-facts">
      <article class="ild-fact"><span class="ild-fact-icon ild-fact-icon--teal" aria-hidden="true">▦</span><div><h3>Dates</h3><p>Applications accepted; confirm current intake timelines with CFASA.</p></div></article>
      <article class="ild-fact"><span class="ild-fact-icon ild-fact-icon--teal" aria-hidden="true">◷</span><div><h3>Duration</h3><p>Up to <strong>12 months</strong> of individualized employment support.</p></div></article>
      <article class="ild-fact"><span class="ild-fact-icon ild-fact-icon--rose" aria-hidden="true">$</span><div><h3>Funding</h3><p>Confirm eligibility and funding details with EmploymentWorks. Applicants must have a Social Insurance Number to access funding.</p></div></article>
      <article class="ild-fact"><span class="ild-fact-icon ild-fact-icon--gold" aria-hidden="true">⌖</span><div><h3>Location</h3><p>Edmonton and surrounding area (Parkland, Leduc, Strathcona, Sturgeon counties), or online delivery.</p></div></article>
    </div>
    <div class="ild-lower-grid">
      <section class="ild-panel"><h3>Ongoing Support After Employment</h3><p>Support doesn't end once a job is secured. EmploymentWorks continues to provide guidance and coaching to help participants:</p>
        <ul class="ild-check-list"><li>Adjust to a new role</li><li>Navigate workplace expectations</li><li>Build confidence in the workplace</li><li>Maintain long-term employment success</li></ul></section>
      <section class="ild-panel ild-panel--gold"><h3>Who This Service Is For</h3><p>EmploymentWorks is designed for adults who:</p>
        <ul class="ild-check-list"><li>Identify as Autistic or have a disability</li><li>Are ready, willing and capable of working</li><li>Are actively looking for employment</li><li>Want support navigating the job search process</li><li>Would benefit from individualized employment coaching</li></ul></section>
    </div>
    <section class="ild-panel ild-panel--white ild-full-panel"><h3>Eligibility Requirements</h3><ul class="ild-check-list">
      <li>Over the age of 15 years old</li><li>Self-identifies as Autistic or having a disability</li>
      <li>Not eligible for/receiving PDD</li><li>Legally entitled to work in Canada</li>
      <li>Requires and wants assistance to prepare for, obtain and keep employment or self-employment</li>
      <li>Has access to reliable transportation</li><li>Has a Social Insurance Number (to access funding)</li>
      <li><strong>Note:</strong> The service is best suited to individuals with conversational communication skills and basic reading, writing, and mathematical abilities (Grade 6 level).</li>
    </ul></section>
    <aside class="ild-callout"><h3>Questions about EmploymentWorks?</h3><p>Email <a href="mailto:employmentworks@centreforautismab.ca">employmentworks@centreforautismab.ca</a>. This project is funded in part by the Government of Canada's Opportunities Fund for Persons with Disabilities program.</p></aside>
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
