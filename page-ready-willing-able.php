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
<main id="cfasa-living-detail" class="ild-page ild-page--ready-willing-able">
  <header class="ild-hero ild-hero--plain">
    <div class="ild-shell ild-hero-inner">
      <nav class="ild-crumbs" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span aria-hidden="true">›</span>
        <a href="<?php echo esc_url(home_url('/programs-services/')); ?>">Programs &amp; Services</a><span aria-hidden="true">›</span>
        <a href="<?php echo esc_url(home_url('/programs-services/independent-living-skills-employment/')); ?>">Independent Living Skills &amp; Employment</a><span aria-hidden="true">›</span>
        <span class="ild-current" aria-current="page">Ready, Willing &amp; Able (RWA)</span>
      </nav>
      <div>
        <h1>Ready, Willing &amp; Able (RWA)</h1>
        <p class="ild-subtitle">Inclusive employment resources for workers and employers</p>
      </div>
    </div>
  </header>

  <section class="ild-shell ild-service-intro" aria-labelledby="rwa-intro">
    <p class="ild-eyebrow">Independent Living Skills &amp; Employment</p>
    <h2 id="rwa-intro">What is Ready, Willing &amp; Able?</h2>
    <div class="ild-lede"><p>CFASA partners with RWA to provide and connect resources for employees and employers.</p>
      <p>Ready, Willing and Able (RWA) is a national partnership of Inclusion Canada (formerly the Canadian Association for Community Living), Autism Alliance of Canada (formerly Canadian Autism Spectrum Disorders Alliance (CASDA)), and their member organizations. Funded by the Government of Canada, RWA is designed to increase the labour force participation of people with an intellectual disability or autism.</p>
    </div>
  </section>
  <section class="ild-shell ild-content" aria-label="Ready, Willing and Able service information">
    <div class="ild-service-grid">
      <article class="ild-service-card"><p class="ild-badge">National strategy</p><h3>What RWA Works To Do</h3>
        <ul><li>Connect and support employers, persons with an intellectual disability and/or on the autism spectrum, and local, provincial and national community agencies.</li>
        <li>Promote understanding and awareness among employers and the general public of the business value of hiring people with an intellectual disability and/or on the autism spectrum.</li>
        <li>Complement and enhance the capacity of community employment service delivery organizations by connecting them to new employer demand.</li></ul></article>
      <article class="ild-service-card"><p class="ild-badge">For employers &amp; employees</p><h3>RWA Provides</h3>
        <ul><li>Information about why hiring a person with an intellectual disability and/or on the autism spectrum is good for business.</li>
        <li>Individualized assistance to help you become a more inclusive employer.</li>
        <li>Assistance in identifying suitable candidates to address hiring needs in your company.</li>
        <li>Disability awareness information and training for your current employees.</li>
        <li>Direct connections to community agencies who provide employment-related services and supports to job seekers.</li>
        <li>Individual on-the-job support for the employee, including disability-related accommodations as necessary.</li>
        <li>Connections to other employers who have hired individuals with an intellectual disability and/or on the autism spectrum.</li>
        <li>Connections to available research, best practice and expertise in the field of inclusive labour markets.</li></ul></article>
    </div>
    <aside class="ild-callout"><h3>Learn more about Ready, Willing &amp; Able</h3><p>Contact CFASA at <a href="mailto:info@centreforautismab.ca">info@centreforautismab.ca</a> or <a href="tel:+17804886600">780-488-6600</a>.</p></aside>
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
