<?php
/** Hardcoded Professional Services child page: START Program. */
$psd_css = '/css/cfasa-professional-detail.css';
wp_enqueue_style('cfasa-professional-detail', get_stylesheet_directory_uri() . $psd_css, array('centre-autism-style'), file_exists(get_stylesheet_directory() . $psd_css) ? (string)filemtime(get_stylesheet_directory() . $psd_css) : '1.0');
get_header();
?>
<main id="cfasa-professional-detail" class="psd-page psd-page--start">
    <header class="psd-hero psd-hero--photo" style="--psd-image: url('<?php echo esc_url(get_stylesheet_directory_uri() . '/img/start-program-header.jpg'); ?>')">
        <div class="psd-shell psd-hero-content">
            <nav class="psd-crumbs" aria-label="Breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span>›</span>
                <a href="<?php echo esc_url(home_url('/programs-services/')); ?>">Programs &amp; Services</a><span>›</span>
                <a href="<?php echo esc_url(home_url('/programs-services/professional-services/')); ?>">Professional Services</a><span>›</span>
                <span aria-current="page">START Program</span>
            </nav>
            <div><h1>START Program</h1><p>Ages 2 to 12 · Caregiver communication group</p></div>
        </div>
    </header>
    <section class="psd-shell psd-section psd-section--start" aria-labelledby="psd-program-title">
        <h2 id="psd-program-title" class="psd-section-title">Program details</h2>
        <div class="psd-top-grid">
            <div class="psd-white-card psd-about-card">
                <p class="psd-eyebrow">About the programme</p>
                <h3>Supporting Trust, Autonomy, Relationships, Together</h3>
                <p><strong>START at CFASA</strong> is a group for caregivers of Autistic children aged 2 to 12. Caregivers learn practical strategies to support their young communicator through everyday routines and play.</p>
                <p>The group is designed for caregivers who want to support communication using speech-generating devices, picture symbols, signs, gestures, and spoken language.</p>
                <p>The approach draws on naturalistic developmental behavioural interventions and neurodiversity-affirming supports. It is delivered by a Speech-Language Pathologist (SLP).</p>
                <h4>What the program includes</h4>
                <ul class="psd-chip-list">
                    <li>Weekly online group coaching</li>
                    <li>Eleven weeks with an SLP</li>
                    <li>Practical communication strategies</li>
                    <li>One personal coaching session</li>
                </ul>
            </div>
            <aside class="psd-registration" aria-label="How to apply for START">
                <div class="psd-registration-heading">
                    <p class="psd-eyebrow">Take the next step</p>
                    <div class="psd-registration-row"><h3>Registration</h3><span class="psd-status">Enquire</span></div>
                    <p>START Program · Ages 2 to 12</p>
                </div>
                <div class="psd-registration-content">
                    <p class="psd-info-confirm">Contact the START team to confirm the next session and application process.</p>
                    <a class="psd-primary-cta" href="mailto:swiebe@centreforautismab.ca?subject=START%20Program%20Enquiry">Ask About Registration <span aria-hidden="true">→</span></a>
                    <a class="psd-secondary-cta" href="tel:+18252109284">Call 825-210-9284</a>
                    <p class="psd-help-note">The supplied design includes Fall 2026 dates. Please confirm availability before registering.</p>
                </div>
            </aside>
        </div>
        <div class="psd-fact-stack" aria-label="START program information">
            <article class="psd-fact"><div class="psd-fact-icon psd-teal" aria-hidden="true">▦</div><div><h3>Dates</h3><p><strong>Fall 2026</strong><br>October 8 to December 17, 2026.</p></div></article>
            <article class="psd-fact"><div class="psd-fact-icon psd-teal" aria-hidden="true">◷</div><div><h3>Times</h3><p><strong>Thursdays</strong><br>5:00 p.m. to 6:30 p.m.</p></div></article>
            <article class="psd-fact"><div class="psd-fact-icon psd-rose" aria-hidden="true">$</div><div><h3>Cost</h3><p>May be funded through Family Support for Children with Disabilities (FSCD).<br>Fee-for-service (out-of-pocket) is also listed.</p></div></article>
            <article class="psd-fact"><div class="psd-fact-icon psd-gold" aria-hidden="true">⌖</div><div><h3>Location</h3><p><strong>Online</strong> · Program design lists Teams for the meeting location. Contact staff to confirm the platform.</p></div></article>
        </div>
        <div class="psd-support-panel">
            <h3>Participation details</h3>
            <ul class="psd-check-list">
                <li>Caregivers share experiences, practise strategies, and learn from one another in weekly group sessions.</li>
                <li>Each caregiver receives one personal online coaching session.</li>
                <li>Caregivers may share short recordings of practice at home for ongoing coaching.</li>
                <li>Each session is designed to be positive, practical and interactive.</li>
            </ul>
        </div>
        <aside class="psd-notes"><strong>Questions about START?</strong><p>Contact <a href="mailto:swiebe@centreforautismab.ca">swiebe@centreforautismab.ca</a> or call <a href="tel:+18252109284">825-210-9284</a>.</p></aside>
    </section>
    <section class="psd-promo"><div class="psd-shell"><h2>Explore more CFASA programs</h2><p>Find services and activities that fit your needs.</p><a href="<?php echo esc_url(home_url('/programs-services/')); ?>">View Programs &amp; Services <span aria-hidden="true">→</span></a></div></section>
    <div class="psd-shell psd-back"><a href="#cfasa-professional-detail">Back to top ↑</a></div>
<?php
// footer.php closes the main element in this team's theme.
get_footer();
