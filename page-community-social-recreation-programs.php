<?php

get_header();
?>

<main class="cfasa-ps" data-page="community-social-recreation-programs" id="cfasa-ps">
    <span id="ps-top">
    </span>
    <nav aria-label="Programs and Services section navigation" class="ps-jump">
        <div class="ps-shell">
            <div class="ps-jump-top">
                <a class="ps-jump-brand" href="<?php echo esc_url( home_url( '/programs-services/' ) ); ?>">
                    Programs &amp; Services
                </a>
                <span class="ps-jump-caption">
                    Jump to page
                </span>
            </div>
            <div class="ps-jump-links">
                <a href="<?php echo esc_url( home_url( '/programs-services/early-childhood-services/' ) ); ?>"
                    title="Early Childhood Services (Edmonton and Calgary)">
                    Early Childhood
                </a>
                <a href="<?php echo esc_url( home_url( '/programs-services/professional-services/' ) ); ?>"
                    title="Professional Services">
                    Professional
                </a>
                <a href="<?php echo esc_url( home_url( '/programs-services/diagnostic-services/' ) ); ?>"
                    title="Diagnostic Services">
                    Diagnostic
                </a>
                <a aria-current="page" class="is-active"
                    href="<?php echo esc_url( home_url( '/programs-services/community-social-recreation-programs/' ) ); ?>"
                    title="Community, Social, &amp; Recreation Programs">
                    Social Programs
                </a>
                <a href="<?php echo esc_url( home_url( '/programs-services/independent-living-skills-employment/' ) ); ?>"
                    title="Independent Living Skills &amp; Employment">
                    Living Skills
                </a>
                <a href="<?php echo esc_url( home_url( '/programs-services/inclusive-post-secondary-education-services/' ) ); ?>"
                    title="Inclusive Post-Secondary Education Services (IPSE)">
                    IPSE
                </a>
                <a href="<?php echo esc_url( home_url( '/programs-services/summer-programming/' ) ); ?>"
                    title="Summer Programming">
                    Summer Programs
                </a>
                <a href="<?php echo esc_url( home_url( '/programs-services/rent-our-kitchen-space/' ) ); ?>"
                    title="Rent Our Kitchen Space!">
                    Kitchen Rental
                </a>
            </div>
        </div>
    </nav>
    <header class="ps-hero"
        style="--ps-hero-image:url(<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/Creative-Expressions-4-480x220.jpg)">
        <div class="ps-shell ps-hero-inner">
            <div class="ps-breadcrumb">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    Home
                </a>
                <span aria-hidden="true">
                    ›
                </span>
                <a href="<?php echo esc_url( home_url( '/programs-services/' ) ); ?>">
                    Programs &amp; Services
                </a>
                <span aria-hidden="true">
                    ›
                </span>
                <span>
                    Community, Social &amp; Recreation Programs
                </span>
            </div>
            <div class="ps-hero-copy">
                <h1>
                    Community, Social &amp; Recreation Programs
                </h1>
                <p>
                    Art, cooking, social programs, sports, and more!
                </p>
            </div>
        </div>
    </header>
    <section class="ps-section ps-shell">
        <div class="ps-prose ps-narrow">
            <h2>
                About
            </h2>
            <p>
                CFASA offers a variety of art, cooking, social, sport, and recreation programs for children, teens, and
                adults. These programs offer opportunities to develop skills, build connections, and have fun.
            </p>
            <p>
                <strong>
                    All teen and adult social programs require pre-screening before registration.
                </strong>
            </p>
        </div>
        <nav aria-label="Program age categories" class="ps-anchor-tabs">
            <a href="#children">
                Children Programs
            </a>
            <a href="#teens">
                Tween &amp; Teen Programs
            </a>
            <a href="#adults">
                Youth &amp; Adult Programs
            </a>
        </nav>
        <div class="ps-section-heading" id="children">
            <span>
                Children Programs
            </span>
        </div>
        <div class="ps-program-grid">
            <article class="ps-program-card">
                <div class="ps-program-photo"
                    style="background-image:url('<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/fun-with-art-pexels-alexander-grey-1153895-1920x800.jpg')">
                </div>
                <div class="ps-program-card-body">
                    <div class="ps-program-meta">
                        <span>
                            Ages 6–12
                        </span>
                        <span>
                            Edmonton
                        </span>
                    </div>
                    <h3>
                        Fun With Art
                    </h3>
                    <?php $ps_card = cfasa_social_program_card_link('fun-with-art', 'Fun With Art'); ?>
                    <a href="<?php echo esc_url( $ps_card['url'] ); ?>"><?php echo esc_html( $ps_card['label'] ); ?>
                        <span aria-hidden="true">→</span></a>
                </div>
            </article>
            <article class="ps-program-card">
                <div class="ps-program-photo"
                    style="background-image:url('<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/basketballers-kylie-osullivan-BfaBLVCBTI8-unsplash-1920x800.jpg')">
                </div>
                <div class="ps-program-card-body">
                    <div class="ps-program-meta">
                        <span>
                            Ages 6–12
                        </span>
                        <span>
                            Edmonton
                        </span>
                    </div>
                    <h3>
                        Basketballers
                    </h3>
                    <?php $ps_card = cfasa_social_program_card_link('basketballers', 'Basketballers'); ?>
                    <a href="<?php echo esc_url( $ps_card['url'] ); ?>"><?php echo esc_html( $ps_card['label'] ); ?>
                        <span aria-hidden="true">→</span></a>
                </div>
            </article>
            <article class="ps-program-card">
                <div class="ps-program-photo"
                    style="background-image:url('<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/Kickstart-Soccer_Header.png')">
                </div>
                <div class="ps-program-card-body">
                    <div class="ps-program-meta">
                        <span>
                            Ages 6–12
                        </span>
                        <span>
                            Edmonton
                        </span>
                    </div>
                    <h3>
                        Kickstart Soccer
                    </h3>
                    <?php $ps_card = cfasa_social_program_card_link('kickstart-soccer', 'Kickstart Soccer'); ?>
                    <a href="<?php echo esc_url( $ps_card['url'] ); ?>"><?php echo esc_html( $ps_card['label'] ); ?>
                        <span aria-hidden="true">→</span></a>
                </div>
            </article>
            <article class="ps-program-card">
                <div class="ps-program-photo"
                    style="background-image:url('<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/community-programs-multisport.png')">
                </div>
                <div class="ps-program-card-body">
                    <div class="ps-program-meta">
                        <span>
                            Ages 6–12
                        </span>
                        <span>
                            Edmonton
                        </span>
                    </div>
                    <h3>
                        Multisport
                    </h3>
                    <?php $ps_card = cfasa_social_program_card_link('multisport', 'Multisport'); ?>
                    <a href="<?php echo esc_url( $ps_card['url'] ); ?>"><?php echo esc_html( $ps_card['label'] ); ?>
                        <span aria-hidden="true">→</span></a>
                </div>
            </article>
            <article class="ps-program-card">
                <div class="ps-program-photo"
                    style="background-image:url('<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/community-programs-multisport.png')">
                </div>
                <div class="ps-program-card-body">
                    <div class="ps-program-meta">
                        <span>
                            Ages 3–5
                        </span>
                        <span>
                            Edmonton
                        </span>
                    </div>
                    <h3>
                        Mini Multisport
                    </h3>
                    <?php $ps_card = cfasa_social_program_card_link('mini-multisport', 'Mini Multisport'); ?>
                    <a href="<?php echo esc_url( $ps_card['url'] ); ?>"><?php echo esc_html( $ps_card['label'] ); ?>
                        <span aria-hidden="true">→</span></a>
                </div>
            </article>
            <article class="ps-program-card">
                <div class="ps-program-photo"
                    style="background-image:url('<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/skating-1800x800.jpg')">
                </div>
                <div class="ps-program-card-body">
                    <div class="ps-program-meta">
                        <span>
                            Ages 4–13
                        </span>
                        <span>
                            Edmonton
                        </span>
                    </div>
                    <h3>
                        Skating
                    </h3>
                    <?php $ps_card = cfasa_social_program_card_link('skating', 'Skating'); ?>
                    <a href="<?php echo esc_url( $ps_card['url'] ); ?>"><?php echo esc_html( $ps_card['label'] ); ?>
                        <span aria-hidden="true">→</span></a>
                </div>
            </article>
        </div>
        <div class="ps-section-heading" id="teens">
            <span>
                Tween &amp; Teen Programs
            </span>
        </div>
        <div class="ps-program-grid">
            <article class="ps-program-card">
                <div class="ps-program-photo"
                    style="background-image:url('<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/youth-basketball-jason-leung-nM2WEy42Npg-unsplash-scaled-e1659721249184-1920x800.jpg')">
                </div>
                <div class="ps-program-card-body">
                    <div class="ps-program-meta">
                        <span>
                            Ages 12–17
                        </span>
                        <span>
                            Edmonton
                        </span>
                    </div>
                    <h3>
                        Youth Basketball
                    </h3>
                    <?php $ps_card = cfasa_social_program_card_link('youth-basketball', 'Youth Basketball'); ?>
                    <a href="<?php echo esc_url( $ps_card['url'] ); ?>"><?php echo esc_html( $ps_card['label'] ); ?>
                        <span aria-hidden="true">→</span></a>
                </div>
            </article>
            <article class="ps-program-card">
                <div class="ps-program-photo"
                    style="background-image:url('<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/Visual%20Arts%20for%20children%2C%20teens%2C%20and%20young%20adults.jpg')">
                </div>
                <div class="ps-program-card-body">
                    <div class="ps-program-meta">
                        <span>
                            Ages 8–11 and 12–17
                        </span>
                        <span>
                            Edmonton
                        </span>
                    </div>
                    <h3>
                        Spotlight Drama Program
                    </h3>
                    <a href="https://citadeltheatre.com/theatre-education/spotlight-program/" target="_blank"
                        rel="noopener noreferrer">View at Citadel Theatre <span aria-hidden="true">↗</span></a>
                </div>
            </article>
            <article class="ps-program-card">
                <div class="ps-program-photo"
                    style="background-image:url('<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/skating-1800x800.jpg')">
                </div>
                <div class="ps-program-card-body">
                    <div class="ps-program-meta">
                        <span>
                            Ages 4–13
                        </span>
                        <span>
                            Edmonton
                        </span>
                    </div>
                    <h3>
                        Skating
                    </h3>
                    <?php $ps_card = cfasa_social_program_card_link('skating', 'Skating'); ?>
                    <a href="<?php echo esc_url( $ps_card['url'] ); ?>"><?php echo esc_html( $ps_card['label'] ); ?>
                        <span aria-hidden="true">→</span></a>
                </div>
            </article>
            <article class="ps-program-card">
                <div class="ps-program-photo"
                    style="background-image:url('<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/Teen-Social.png')">
                </div>
                <div class="ps-program-card-body">
                    <div class="ps-program-meta">
                        <span>
                            Ages 9–12
                        </span>
                        <span>
                            Edmonton
                        </span>
                    </div>
                    <h3>
                        Tween Social Night
                    </h3>
                    <?php $ps_card = cfasa_social_program_card_link('tween-social-night', 'Tween Social Night'); ?>
                    <a href="<?php echo esc_url( $ps_card['url'] ); ?>"><?php echo esc_html( $ps_card['label'] ); ?>
                        <span aria-hidden="true">→</span></a>
                </div>
            </article>
            <article class="ps-program-card">
                <div class="ps-program-photo"
                    style="background-image:url('<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/just-4-teens-iStock-501861979-1920x800.jpg')">
                </div>
                <div class="ps-program-card-body">
                    <div class="ps-program-meta">
                        <span>
                            Ages 13–17
                        </span>
                        <span>
                            Edmonton
                        </span>
                    </div>
                    <h3>
                        Just 4 Teens
                    </h3>
                    <?php $ps_card = cfasa_social_program_card_link('just-4-teens', 'Just 4 Teens'); ?>
                    <a href="<?php echo esc_url( $ps_card['url'] ); ?>"><?php echo esc_html( $ps_card['label'] ); ?>
                        <span aria-hidden="true">→</span></a>
                </div>
            </article>
            <article class="ps-program-card">
                <div class="ps-program-photo"
                    style="background-image:url('<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/Teen-Social.png')">
                </div>
                <div class="ps-program-card-body">
                    <div class="ps-program-meta">
                        <span>
                            Ages 13–17
                        </span>
                        <span>
                            Edmonton
                        </span>
                    </div>
                    <h3>
                        Teen Social Night
                    </h3>
                    <?php $ps_card = cfasa_social_program_card_link('teen-social-night', 'Teen Social Night'); ?>
                    <a href="<?php echo esc_url( $ps_card['url'] ); ?>"><?php echo esc_html( $ps_card['label'] ); ?>
                        <span aria-hidden="true">→</span></a>
                </div>
            </article>
            <article class="ps-program-card">
                <div class="ps-program-photo"
                    style="background-image:url('<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/Exploring-Art-pexels-miguel-a-padrinan-19680-1920x800.jpg')">
                </div>
                <div class="ps-program-card-body">
                    <div class="ps-program-meta">
                        <span>
                            Ages 13–17
                        </span>
                        <span>
                            Edmonton
                        </span>
                    </div>
                    <h3>
                        Exploring Art
                    </h3>
                    <?php $ps_card = cfasa_social_program_card_link('exploring-art', 'Exploring Art'); ?>
                    <a href="<?php echo esc_url( $ps_card['url'] ); ?>"><?php echo esc_html( $ps_card['label'] ); ?>
                        <span aria-hidden="true">→</span></a>
                </div>
            </article>
            <article class="ps-program-card">
                <div class="ps-program-photo"
                    style="background-image:url('<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/Shop-Cook-and-Learn.png')">
                </div>
                <div class="ps-program-card-body">
                    <div class="ps-program-meta">
                        <span>
                            Ages 13–17
                        </span>
                        <span>
                            Edmonton
                        </span>
                    </div>
                    <h3>
                        Shop, Cook &amp; Learn
                    </h3>
                    <?php $ps_card = cfasa_social_program_card_link('shop-cook-learn', 'Shop, Cook & Learn'); ?>
                    <a href="<?php echo esc_url( $ps_card['url'] ); ?>"><?php echo esc_html( $ps_card['label'] ); ?>
                        <span aria-hidden="true">→</span></a>
                </div>
            </article>
        </div>
        <div class="ps-section-heading" id="adults">
            <span>
                Youth &amp; Adult Programs
            </span>
        </div>
        <div class="ps-program-grid">
            <article class="ps-program-card">
                <div class="ps-program-photo"
                    style="background-image:url('<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/Young-Adult-Social-Night-YASN-1920x800.png')">
                </div>
                <div class="ps-program-card-body">
                    <div class="ps-program-meta">
                        <span>
                            Ages 18–29
                        </span>
                        <span>
                            Edmonton
                        </span>
                    </div>
                    <h3>
                        Young Adult Social Night
                    </h3>
                    <?php $ps_card = cfasa_social_program_card_link('young-adult-social-night', 'Young Adult Social Night'); ?>
                    <a href="<?php echo esc_url( $ps_card['url'] ); ?>"><?php echo esc_html( $ps_card['label'] ); ?>
                        <span aria-hidden="true">→</span></a>
                </div>
            </article>
            <article class="ps-program-card">
                <div class="ps-program-photo"
                    style="background-image:url('<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/Creative-Expressions-4-480x220.jpg')">
                </div>
                <div class="ps-program-card-body">
                    <div class="ps-program-meta">
                        <span>
                            Ages 18–29
                        </span>
                        <span>
                            Edmonton
                        </span>
                    </div>
                    <h3>
                        Creative Expression
                    </h3>
                    <?php $ps_card = cfasa_social_program_card_link('creative-expression', 'Creative Expression'); ?>
                    <a href="<?php echo esc_url( $ps_card['url'] ); ?>"><?php echo esc_html( $ps_card['label'] ); ?>
                        <span aria-hidden="true">→</span></a>
                </div>
            </article>
            <article class="ps-program-card">
                <div class="ps-program-photo"
                    style="background-image:url('<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/Active-for-life-DSC_0286-Enhanced-NR-1920x800.jpg')">
                </div>
                <div class="ps-program-card-body">
                    <div class="ps-program-meta">
                        <span>
                            Ages 16–29
                        </span>
                        <span>
                            Edmonton
                        </span>
                    </div>
                    <h3>
                        Active For Life
                    </h3>
                    <?php $ps_card = cfasa_social_program_card_link('active-for-life', 'Active For Life'); ?>
                    <a href="<?php echo esc_url( $ps_card['url'] ); ?>"><?php echo esc_html( $ps_card['label'] ); ?>
                        <span aria-hidden="true">→</span></a>
                </div>
            </article>
        </div>
    </section>
    <section aria-label="How to contact CFASA" class="ps-contact" id="ps-contact">
        <div>
            <h2>
                Questions about social programs?
            </h2>
            <p>
                For program details, screening, and registration information, contact CFASA.
            </p>
        </div>
        <div class="ps-contact-items">
            <div class="ps-contact-item">
                <span>
                    Email
                </span>
                <a href="mailto:info@centreforautismab.ca">
                    info@centreforautismab.ca
                </a>
            </div>
            <div class="ps-contact-item">
                <span>
                    Phone
                </span>
                <a href="tel:+17804886600">
                    780-488-6600
                </a>
            </div>
        </div>
    </section>
    <section class="ps-promo">
        <div class="ps-shell">
            <div>
                <h2>
                    Discover What’s Possible
                </h2>
                <p>
                    Meet new friends, build skills, and explore something new.
                </p>
                <a class="ps-button-light" href="<?php echo esc_url( home_url( '/programs-services/' ) ); ?>">
                    Explore Programs
                </a>
            </div>
        </div>
    </section>
    <div class="ps-back ps-shell">
        <a href="#ps-top">
            Back to top
            <span aria-hidden="true">
                ↑
            </span>
        </a>
    </div>


    <?php
// The active theme's footer.php closes the <main> element.
get_footer();