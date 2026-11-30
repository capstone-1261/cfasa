<?php
get_header();
?>

<main class="cfasa-ps" data-page="summer-programming" id="cfasa-ps">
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
                <a href="<?php echo esc_url( home_url( '/programs-services/community-social-recreation-programs/' ) ); ?>"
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
                <a aria-current="page" class="is-active"
                    href="<?php echo esc_url( home_url( '/programs-services/summer-programming/' ) ); ?>"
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
        style="--ps-hero-image:url(<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/just-4-teens-iStock-501861979-1920x800.jpg)">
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
                    Summer Programming
                </span>
            </div>
            <div class="ps-hero-copy">
                <h1>
                    Summer Programming
                </h1>
                <p>
                    Join us for a season of fun, friendship, and new experiences!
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
                Our summer programming (respite) is designed for children and teens to stay active, engaged, and
                creative while school is out. With indoor and outdoor activities, hands-on projects, and group games,
                each day offers something new to explore in a safe and supportive environment.
            </p>
            <p>
                All CFASA summer programs are supervised by Centre-trained aides and have a high staff-to-participant
                ratio.
            </p>
        </div>
        <div class="ps-section-heading">
            <span>
                Summer Programs
            </span>
        </div>
        <div class="ps-program-list">
            <article class="ps-program-row">
                <div class="ps-program-row-copy">
                    <div class="ps-program-meta">
                        <span>
                            Ages 3–5
                        </span>
                        <span>
                            Edmonton
                        </span>
                    </div>
                    <h3>
                        Little Aces Summer Respite
                    </h3>
                    <p>
                        A structured summer program with physical and creative activities designed to support growth and
                        fun for Autistic children ages 3 to 5.
                    </p>
                </div>
                <a class="ps-pill"
                    href="<?php echo esc_url( home_url( '/programs-services/summer-programming/little-aces-summer-respite/' ) ); ?>">
                    View Program
                </a>
            </article>
            <article class="ps-program-row">
                <div class="ps-program-row-copy">
                    <div class="ps-program-meta">
                        <span>
                            Ages 6–8
                        </span>
                        <span>
                            Edmonton
                        </span>
                    </div>
                    <h3>
                        Junior Ace Summer Respite
                    </h3>
                    <p>
                        Build skills through play, fun, and social interaction in a safe and supportive environment.
                    </p>
                </div>
                <a class="ps-pill"
                    href="<?php echo esc_url( home_url( '/programs-services/summer-programming/junior-ace-summer-respite/' ) ); ?>">
                    View Program
                </a>
            </article>
            <article class="ps-program-row">
                <div class="ps-program-row-copy">
                    <div class="ps-program-meta">
                        <span>
                            Ages 9–12
                        </span>
                        <span>
                            Edmonton
                        </span>
                    </div>
                    <h3>
                        Senior Ace Summer Respite
                    </h3>
                    <p>
                        Art, science, and movement activities inspired by children’s interests, with chances to build
                        skills and friendships.
                    </p>
                </div>
                <a class="ps-pill"
                    href="<?php echo esc_url( home_url( '/programs-services/summer-programming/senior-ace-summer-respite/' ) ); ?>">
                    View Program
                </a>
            </article>
            <article class="ps-program-row">
                <div class="ps-program-row-copy">
                    <div class="ps-program-meta">
                        <span>
                            Ages 13–17
                        </span>
                        <span>
                            Edmonton
                        </span>
                    </div>
                    <h3>
                        Teen Summer Programming (Respite)
                    </h3>
                    <p>
                        Summer adventures with physical activity, skill development, imagination, and social
                        interaction.
                    </p>
                </div>
                <a class="ps-pill"
                    href="<?php echo esc_url( home_url( '/programs-services/summer-programming/teen-summer-programming-respite/' ) ); ?>">
                    View Program
                </a>
            </article>
        </div>
    </section>
    <section aria-label="How to contact CFASA" class="ps-contact" id="ps-contact">
        <div>
            <h2>
                Interested in Summer Programming?
            </h2>
            <p>
                Contact us for program dates, availability, and registration information.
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

get_footer();