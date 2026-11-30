<?php
/** Hardcoded Professional Services child page: Behavioural & Developmental Supports. */
$psd_css = '/css/cfasa-professional-detail.css';
wp_enqueue_style('cfasa-professional-detail', get_stylesheet_directory_uri() . $psd_css, array('centre-autism-style'), file_exists(get_stylesheet_directory() . $psd_css) ? (string)filemtime(get_stylesheet_directory() . $psd_css) : '1.0');
get_header();
?>
<main id="cfasa-professional-detail" class="psd-page psd-page--bds">
    <div class="psd-shell psd-bds-header">
        <nav class="psd-crumbs psd-crumbs--dark" aria-label="Breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span>›</span><a href="<?php echo esc_url(home_url('/programs-services/')); ?>">Programs &amp; Services</a><span>›</span><a href="<?php echo esc_url(home_url('/programs-services/professional-services/')); ?>">Professional Services</a><span>›</span><span aria-current="page">Behavioural &amp; Developmental Supports</span></nav>
        <h1>Behavioural &amp;<br> Developmental Supports</h1>
        <div class="psd-readable">
            <p><strong>Behaviour and Developmental Support (BDS) agreements are available in Edmonton and Calgary</strong> and are funded by FSCD (Family Supports for Children with Disabilities). BDS contracts support children under the age of 17 years 11 months. CFASA is an FSCD-approved service provider in Alberta.</p>
            <p>Alberta's FSCD program works with eligible families to provide support and services tailored to each child and family's specific needs.</p>
            <p><strong>BDS agreements are typically six-month contracts with one (or two) disciplines</strong> (Occupational Therapy, Speech-Language Pathology, Psychology or Behaviour), focused on two or three achievable objectives within one behavioural or developmental area.</p>
        </div>
    </div>
    <section class="psd-shell psd-section psd-bds-content" aria-labelledby="psd-bds-model">
        <h2 id="psd-bds-model">A BDS agreement is a consultation<br class="psd-desktop-break"> model that includes:</h2>
        <div class="psd-feature-grid">
            <article class="psd-feature psd-feature--mint"><span class="psd-feature-icon psd-teal" aria-hidden="true">▤</span><div><h3>Assessment</h3><p>We begin by getting to know your child and family through conversations and observations. This helps us understand your child's strengths, areas for growth, and what matters most to them.</p></div></article>
            <article class="psd-feature psd-feature--cream"><span class="psd-feature-icon psd-gold" aria-hidden="true">♧</span><div><h3>Setting Priorities Together</h3><p>You know your child best. Together, we set meaningful priorities that support your child's learning, development, and participation at home, school, and in the community.</p></div></article>
            <article class="psd-feature psd-feature--pink"><span class="psd-feature-icon psd-rose" aria-hidden="true">♥</span><div><h3>Family Coaching and Support</h3><p>Our team works directly with your child while also supporting you as caregivers. We provide guidance, model strategies, and coach you so you feel confident helping your child grow and thrive in daily life.</p></div></article>
            <article class="psd-feature psd-feature--mint"><span class="psd-feature-icon psd-teal" aria-hidden="true">▤</span><div><h3>Written Service Plan</h3><p>We create an individualized plan with clear goals and strategies, so you know what supports will look like and how progress will be measured.</p></div></article>
            <article class="psd-feature psd-feature--cream"><span class="psd-feature-icon psd-gold" aria-hidden="true">◇</span><div><h3>Coordination with Other Supports</h3><p>When appropriate, we collaborate with your child's school, health providers, and community supports. This ensures everyone is working together and your child receives consistent, connected care.</p></div></article>
            <article class="psd-feature psd-feature--pink"><span class="psd-feature-icon psd-rose" aria-hidden="true">♧</span><div><h3>Neurodiversity-Affirming Approach</h3><p>We celebrate your child's unique strengths and promote inclusion. Our work is grounded in honouring voice, choice, assent, and meaningful participation at every step.</p></div></article>
            <article class="psd-feature psd-feature--mint psd-feature--wide"><span class="psd-feature-icon psd-teal" aria-hidden="true">◎</span><div><h3>Culturally Respectful Services</h3><p>We honour and integrate your family's culture, language, and values into every part of service delivery.</p></div></article>
        </div>
    </section>
    <?php get_template_part('parts/cfasa-professional-intake-form', null, array('service'=>'Behavioural & Developmental Supports')); ?>
    <section class="psd-promo"><div class="psd-shell"><h2>Explore more CFASA programs</h2><p>Find services and activities that fit your needs.</p><a href="<?php echo esc_url(home_url('/programs-services/')); ?>">View Programs &amp; Services <span aria-hidden="true">→</span></a></div></section>
    <div class="psd-shell psd-back"><a href="#cfasa-professional-detail">Back to top ↑</a></div>
<?php
// footer.php closes the main element.
get_footer();
