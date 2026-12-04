<?php get_header(); ?>
<main id="cfasa-about">
    <?php get_template_part('parts/cfasa-about-heading', null, array('landing'=>true,'active'=>'')); ?>
    <section class="cau-landing-hero"
        style="--cau-landing-image:url('<?php echo esc_url(cfasa_about_asset('hero.png')); ?>')">
        <div class="cau-shell cau-landing-grid">
            <div class="cau-intro-panel">
                <img class="cau-intro-logo"
                    src="<?php echo esc_url(cfasa_about_asset('Logos/png/CFASALogo-vertical-white.png')); ?>"
                    alt="Centre for Autism Services Alberta" loading="lazy">
                <p>The Centre for Autism Services Alberta (CFASA) is a non-profit organization that provides programs
                    and services that span every stage of life—from early childhood to adulthood—helping Autistic and
                    neurodivergent individuals build skills, connect with their communities, and achieve their goals.
                </p>
                <p>We partner with Autistic and neurodivergent individuals, families, schools, and community
                    organizations to create meaningful opportunities, break down barriers, and promote a society that
                    embraces neurodiversity.</p>
            </div>
            <div class="cau-pill-stack">
                <div class="cau-statement">
                    <h2>Purpose</h2>
                    <p>To empower Autistic people, neurodivergent people, families, and communities to thrive.</p>
                </div>
                <div class="cau-statement">
                    <h2>Mission</h2>
                    <p>To provide comprehensive and innovative supports and services across the lifespan.</p>
                </div>
                <div class="cau-statement">
                    <h2>Vision</h2>
                    <p>People across Alberta and beyond lead engaged, fulfilling lives with equitable opportunities for
                        participation.</p>
                </div>
            </div>
        </div>
    </section>
    <section class="cau-shell cau-space">
        <h2 class="cau-section-heading">Our Values</h2>
        <?php $values = array(
            array('Centring Lived and Living Experience', 'Autistic and neurodivergent perspectives shape everything we do.', 'Lived experience refers to knowledge gained through a person’s direct encounters. Living experience recognizes present feelings, perspectives, and identities. We seek guidance from individuals with lived and living experience to strengthen our services.'),
            array('Diversity, Equity, and Inclusion', 'Diversity makes us stronger.', 'We honour diversity and intersectionality in all its forms, including neurodiversity. We promote equitable access and welcome the identities, cultures, belonging, and unique experiences of the people we serve.'),
            array('Neurodiversity Affirming Services', 'Authenticity is embraced and celebrated.', 'We provide neurodiversity-affirming supports and services that promote belonging, connection, and what matters to Autistic and neurodivergent people.'),
            array('Partnership', 'Strong relationships are at the heart of our work.', 'We build authentic, interdependent, collaborative relationships with participants, families, communities, and people who work or volunteer with us.'),
            array('Safety', 'Everyone deserves to feel safe, seen, and supported.', 'We support psychological, physical, and emotional well-being through communication, respect for autonomy and boundaries, and environments adapted to each person.'),
            array('Continuous Improvement', 'If better is possible, we do it.', 'We are committed to learning, innovation, feedback, and quality improvement, reflecting evidence-based best practices, Autistic-led research, and evolving needs.')
        ); ?>
        <div class="cau-value-grid">
            <?php foreach ($values as $i=>$v): ?>
            <article class="cau-value-card">
                <h3 class="cau-tag cau-tag-<?php echo esc_attr($i%3); ?>"><?php echo esc_html($v[0]); ?></h3>
                <p class="cau-italic"><?php echo esc_html($v[1]); ?></p>
                <p><?php echo esc_html($v[2]); ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

</main>
<?php get_footer(); ?>