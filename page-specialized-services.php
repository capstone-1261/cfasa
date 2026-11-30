<?php
/** Hardcoded Professional Services child page: Specialized Services. */
$psd_css = '/css/cfasa-professional-detail.css';
wp_enqueue_style('cfasa-professional-detail', get_stylesheet_directory_uri() . $psd_css, array('centre-autism-style'), file_exists(get_stylesheet_directory() . $psd_css) ? (string)filemtime(get_stylesheet_directory() . $psd_css) : '1.0');
get_header();
?>
<main id="cfasa-professional-detail" class="psd-page psd-page--specialized">
    <div class="psd-service-nav"><div class="psd-shell">
        <a class="psd-service-home" href="<?php echo esc_url(home_url('/programs-services/professional-services/')); ?>">Professional Services</a>
        <div class="psd-service-links"><a href="<?php echo esc_url(home_url('/programs-services/professional-services/')); ?>">Overview</a><a aria-current="page" href="<?php echo esc_url(home_url('/programs-services/professional-services/specialized-services/')); ?>">Specialized Services</a><a href="<?php echo esc_url(home_url('/programs-services/professional-services/behavioural-developmental-supports/')); ?>">BDS</a><a href="<?php echo esc_url(home_url('/programs-services/professional-services/start-program/')); ?>">START Program</a></div>
    </div></div>
    <header class="psd-hero psd-hero--photo" style="--psd-image: url('<?php echo esc_url(get_stylesheet_directory_uri() . '/img/Interventionist.png'); ?>')">
        <div class="psd-shell psd-hero-content">
            <nav class="psd-crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span>›</span><a href="<?php echo esc_url(home_url('/programs-services/')); ?>">Programs &amp; Services</a><span>›</span><a href="<?php echo esc_url(home_url('/programs-services/professional-services/')); ?>">Professional Services</a><span>›</span><span aria-current="page">Specialized Services</span></nav>
            <div><h1>Specialized Services</h1><p>Family-centred support for children and caregivers</p></div>
        </div>
    </header>
    <section class="psd-shell psd-section psd-longform" aria-labelledby="psd-special-about">
        <div class="psd-readable">
            <h2 id="psd-special-about">About</h2>
            <p>Specialized Services (SS) are available in Edmonton and Calgary and are funded by FSCD (Family Supports for Children with Disabilities). CFASA is an FSCD-approved service provider in the province of Alberta.</p>
            <p>Alberta's FSCD program works with eligible families to provide support and services tailored to each child and family's specific needs.</p>
            <p><em>To apply for Specialized Services, your child must qualify under FSCD criteria, have approved FSCD funding, a documented diagnosis of autism or a query of autism, and provide their birth certificate at the time of application.</em></p>
            <h2>What is Specialized Services?</h2>
            <p>Funded by FSCD, children needing support in two or more areas across behaviour, communication and social skills, physical abilities, cognitive abilities, self-help skills and adaptive functioning work with a multidisciplinary team to support their strengths and learning goals.</p>
            <p>At CFASA, Specialized Services are designed to support your child's growth and your family's goals in ways that are flexible, practical, and affirming. We come to you—whether at home, in the community, or online—so supports fit naturally into everyday life.</p>
        </div>
        <h2>What Specialized Services Look Like</h2>
        <ul class="psd-icon-list psd-icon-list--gold">
            <li><strong>Goal-Oriented:</strong> Together, we set meaningful goals that focus on your child's strengths, participation, and learning. Goals are reviewed and updated regularly.</li>
            <li><strong>Tailored to Your Family:</strong> Services are individualized and flexible, based on your priorities and your child's unique needs.</li>
            <li><strong>Neurodiversity-Affirming:</strong> We focus on strengths, inclusion, and celebrating differences.</li>
            <li><strong>Culturally Respectful:</strong> Supports are delivered with respect for your family's culture, language, and values.</li>
            <li><strong>Home and Community Support:</strong> Services take place where they matter most—at home, in school, or in the community.</li>
        </ul>
        <h2>What You Can Expect</h2>
        <ul class="psd-icon-list psd-icon-list--teal">
            <li>A team of professionals—such as a speech-language pathologist, occupational therapist, and behavioural specialist or analyst—working together to support your child.</li>
            <li>A personalized service plan developed each year to reflect your child's needs and your family's priorities.</li>
            <li>A Learning Support Specialist, when needed, to provide hands-on teaching and practice opportunities under the guidance of your professional team.</li>
            <li>Collaboration with schools and health providers to keep supports consistent across environments.</li>
            <li>Regular updates and reports so you know how your child is progressing and what's next.</li>
            <li>Flexible delivery options, including in-person sessions and secure video-link meetings.</li>
            <li>No hidden fees—CFASA manages all financial aspects of Specialized Services directly with the government.</li>
        </ul>
    </section>
    <?php get_template_part('parts/cfasa-professional-intake-form', null, array('service'=>'Specialized Services')); ?>
    <section class="psd-promo"><div class="psd-shell"><h2>Explore more CFASA programs</h2><p>Find services and activities that fit your needs.</p><a href="<?php echo esc_url(home_url('/programs-services/')); ?>">View Programs &amp; Services <span aria-hidden="true">→</span></a></div></section>
    <div class="psd-shell psd-back"><a href="#cfasa-professional-detail">Back to top ↑</a></div>
<?php
// footer.php closes the main element.
get_footer();
