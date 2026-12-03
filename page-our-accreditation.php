<?php get_header(); ?>
<main id="cfasa-about">
    <?php get_template_part('parts/cfasa-about-heading', null, array('title'=>'Our Accreditation','subtitle'=>'CFASA is proud to be accredited by CARF International','active'=>'our-accreditation','hero'=>'cfasa.jpg')); ?>
    <div class="cau-shell cau-accreditation-grid cau-space">
        <div class="cau-prose">
            <h2 class="cau-visually-hidden">Our Accreditation</h2>
            <p>CFASA is proud to be accredited by CARF International (Commission on Accreditation of Rehabilitation Facilities). This accreditation represents a significant achievement and demonstrates our ongoing commitment to the highest standards of quality, accountability, and person-centred care.</p>
            <p>CARF accreditation consists of ongoing consultation and in-depth on-site reviews to help our organization achieve the highest quality of care for the individuals and families we serve. It demonstrates that CFASA has opened its service delivery and business processes to outside scrutiny to improve the quality of our programs.</p>
            <p>This accreditation decision represents the highest level of recognition that can be given to an organization and shows CFASA’s substantial conformance to CARF standards. Earning a Three-Year Accreditation means CFASA has successfully completed a rigorous peer-review process and demonstrated our commitment to measurable, accountable, high-quality programs.</p>
            <h3>A CARF International Three-Year Accreditation was awarded to CFASA for our programs:</h3>
            <ul><li>Specialized Services (Edmonton)</li><li>Specialized Services (Calgary)</li><li>Teen and Adult Services (Edmonton)</li></ul>
        </div>
        <aside class="cau-carf-figure"><img src="<?php echo esc_url(cfasa_about_asset('Logos/CARF-Logo-gold.png')); ?>" alt="CARF Canada accredited seal" loading="lazy"><p>Committed to accountable, person-centred service.</p></aside>
    </div>

</main>
<?php get_footer(); ?>
