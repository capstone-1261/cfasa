<?php get_header(); ?>



<main class="home-page">
    <section class="hero-section">
        <div class="hero-content flex-row">
            <div>
                <h1 class="tiny-hint eyebrow">Centre for Autism Services Alberta</h1>
                <h2>Offering Programs and Services in Edmonton and Calgary</h2>
            </div>
            
            <a href="/programs-services" class="primary-btn primary-btn-light">Explore All Programs</a>
        </div>
    </section>

    <section class="featured-programs">
        <div class="section-heading">
            <span>Featured Programs</span>
        </div>

        <div id="cfasa-ps" class="ps-service-grid">
            <article class="ps-service-card">
                <a class="ps-service-image" href="http://localhost:10016/programs-services/early-childhood-services/">
                <img alt="" loading="lazy" src="http://localhost:10016/wp-content/themes/cfasab-theme/img/iStock-671260408-e1619208651567-480x220.jpg"/>
                </a>
                <div class="ps-service-body">
                    <h3>Early Childhood Services</h3>
                    <p>CFASA offers early childhood education for children with developmental disabilities in Edmonton and Calgary.</p>
                    <a href="http://localhost:10016/programs-services/early-childhood-services/">
                    Learn More
                    <span aria-hidden="true">
                    →
                    </span>
                    </a>
                </div>
            </article>

            <article class="ps-service-card">
                <a class="ps-service-image" href="http://localhost:10016/programs-services/professional-services/">
                <img alt="" loading="lazy" src="http://localhost:10016/wp-content/themes/cfasab-theme/img/BCBM-Image-e1756150081945-480x220.png"/>
                </a>
                <div class="ps-service-body">
                <h3>
                Professional Services
                </h3>
                <p>
                Support across behaviour, communication, social skills, physical and cognitive abilities, and daily living.
                </p>
                <a href="http://localhost:10016/programs-services/professional-services/">
                Learn More
                <span aria-hidden="true">
                →
                </span>
                </a>
                </div>
            </article>

            <article class="ps-service-card">
                <a class="ps-service-image" href="http://localhost:10016/programs-services/diagnostic-services/">
                <img height="150" alt="" loading="lazy" src="http://localhost:10016/wp-content/themes/cfasab-theme/img/resources.png"/>
                </a>
                <div class="ps-service-body">
                <h3>
                Diagnostic Services
                </h3>
                <p>
                Comprehensive, multidisciplinary autism assessments for children aged 2 to 8 years old.
                </p>
                <a href="http://localhost:10016/programs-services/diagnostic-services/">
                Learn More
                <span aria-hidden="true">
                →
                </span>
                </a>
                </div>
            </article>
        </div>
    </section>

    <section class="featured-events">
        <div class="section-heading">
            <span>Featured Events & Workshops</span>
        </div>

        <?php
            $today = current_time( 'Y-m-d' );

            $args = array(
                'post_type'      => 'etn',
                'post_status'    => 'publish',
                'posts_per_page' => 3, // Show only 3 on home page
                'meta_key'       => 'etn_start_date',
                'orderby'        => 'meta_value',
                'order'          => 'ASC',
                'meta_query'     => array(
                    array(
                        'key'     => 'etn_end_date',
                        'value'   => $today,
                        'compare' => '>=', // Only show upcoming or ongoing events
                        'type'    => 'DATE',
                    ),
                ),
            );

            $events_query = new WP_Query( $args );

            if ( $events_query->have_posts() ) : ?>
                <div class="events-grid">
                    <?php
                    while ( $events_query->have_posts() ) :
                        $events_query->the_post();
                        get_template_part( 'parts/card-event' );
                    endwhile;
                    ?>
                </div>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <p>No upcoming events scheduled at this time.</p>
            <?php endif; ?>
        </div>
    </section>

    <section class="stay-connected">
        <div class="section-heading"><span>Stay Connected</span></div>
        <!-- Social links and newsletter signup -->
         <div class="stay-connected-container">
            <div class="social-media">
                <h2>Follow Our Social Media</h2>
                <div class="social-links">
                    <!-- FACEBOOK -->
                    <a href="https://www.facebook.com/CentreforAutismServicesAlberta/" target="_blank" rel="noopener noreferrer" class="social-link">
                        Facebook
                        <svg fill="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48"><g clip-path="url(#a)"><path d="M48 24C48 10.745 37.255 0 24 0S0 10.745 0 24c0 11.255 7.75 20.7 18.203 23.293V31.334h-4.95V24h4.95v-3.16c0-8.169 3.697-11.955 11.716-11.955 1.521 0 4.145.298 5.218.596v6.648c-.566-.06-1.55-.09-2.773-.09-3.935 0-5.455 1.492-5.455 5.367V24h7.84L33.4 31.334h-6.49v16.49C38.793 46.39 48 36.271 48 24" fill="#0866ff"/><path d="M33.401 31.334 34.748 24h-7.84v-2.594c0-3.875 1.522-5.366 5.457-5.366 1.222 0 2.206.03 2.772.089V9.48c-1.073-.299-3.697-.596-5.218-.596-8.02 0-11.716 3.786-11.716 11.955V24h-4.95v7.334h4.95v15.96a24 24 0 0 0 8.705.53v-16.49z" fill="#fff"/></g><defs><clipPath id="a"><path fill="#fff" d="M0 0h48v48H0z"/></clipPath></defs>
                        </svg>
                    </a>

                    <!-- INSTAGRAM -->
                    <a href="https://www.instagram.com/AutismCentreAB/" target="_blank" rel="noopener noreferrer" class="social-link">
                        Instagram
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 48 48"><g clip-path="url(#a)"><mask id="b" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="48" height="48"><path d="M48 0H0v48h48z" fill="#fff"/></mask><g mask="url(#b)" fill="#000100"><path d="M24 4.3219c6.4125 0 7.1719.0281 9.6938.1406 2.3437.1031 3.6093.4969 4.4531.825 1.1156.4313 1.9219.9563 2.7562 1.7906.8438.8438 1.3594 1.6407 1.7907 2.7563.3281.8437.7218 2.1187.825 4.4531.1125 2.5312.1406 3.2906.1406 9.6938 0 6.4125-.0281 7.1718-.1406 9.6937-.1032 2.3438-.4969 3.6094-.825 4.4531-.4313 1.1157-.9563 1.9219-1.7907 2.7563-.8437.8437-1.6406 1.3594-2.7562 1.7906-.8438.3281-2.1188.7219-4.4531.825-2.5313.1125-3.2907.1406-9.6938.1406-6.4125 0-7.1719-.0281-9.6937-.1406-2.3438-.1031-3.6094-.4969-4.4532-.825-1.1156-.4312-1.9218-.9562-2.7562-1.7906-.8438-.8438-1.3594-1.6406-1.7906-2.7563-.3282-.8437-.722-2.1187-.825-4.4531-.1125-2.5312-.1407-3.2906-.1407-9.6937 0-6.4125.0282-7.1719.1406-9.6938.1032-2.3438.497-3.6094.825-4.4531.4313-1.1157.9563-1.9219 1.7907-2.7563.8437-.8437 1.6406-1.3593 2.7562-1.7906.8438-.3281 2.1188-.7219 4.4532-.825C16.8281 4.35 17.5875 4.3219 24 4.3219M24 0c-6.5156 0-7.3312.0281-9.8906.1406-2.55.1125-4.3032.525-5.8219 1.1157-1.5844.6187-2.925 1.4343-4.2562 2.775C2.6906 5.3625 1.875 6.703 1.2563 8.278.6656 9.8063.253 11.55.1406 14.1.0281 16.6687 0 17.4844 0 24s.0281 7.3312.1406 9.8906c.1125 2.55.525 4.3032 1.1157 5.8219.6187 1.5844 1.4343 2.925 2.775 4.2563C5.3625 45.3 6.703 46.125 8.278 46.7344c1.5283.5906 3.272 1.0031 5.822 1.1156 2.5594.1125 3.375.1406 9.8906.1406 6.5157 0 7.3313-.0281 9.8907-.1406 2.55-.1125 4.3031-.525 5.8218-1.1156 1.575-.6094 2.9157-1.4344 4.2469-2.7656s2.1563-2.6719 2.7656-4.2469c.5907-1.5281 1.0032-3.2719 1.1157-5.8219.1125-2.5594.1406-3.375.1406-9.8906s-.0281-7.3313-.1406-9.8906c-.1125-2.55-.525-4.3032-1.1157-5.822-.5906-1.5937-1.4062-2.9343-2.7468-4.2655C42.6375 2.7 41.2969 1.875 39.7219 1.2656 38.1938.675 36.45.2625 33.9.15 31.3313.0281 30.5156 0 24 0"/><path d="M24 11.6719c-6.8062 0-12.3281 5.5219-12.3281 12.3281S17.1938 36.3281 24 36.3281 36.3281 30.8062 36.3281 24 30.8062 11.6719 24 11.6719m0 20.325c-4.4156 0-7.9969-3.5813-7.9969-7.9969S19.5844 16.0031 24 16.0031 31.9969 19.5844 31.9969 24 28.4156 31.9969 24 31.9969m15.6937-20.8126c0 1.5938-1.2937 2.8781-2.8781 2.8781-1.5937 0-2.8781-1.2937-2.8781-2.8781 0-1.5938 1.2938-2.8781 2.8781-2.8781 1.5844 0 2.8781 1.2937 2.8781 2.8781"/></g></g><defs><clipPath id="a"><path fill="#fff" d="M0 0h48v48H0z"/></clipPath></defs></svg>
                    </a>

                    <!-- LINKEDIN -->
                      <a href="https://www.linkedin.com/company/centre-for-autism-services-alberta/" target="_blank" rel="noopener noreferrer" class="social-link">
                        LinkedIn
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 48 48"><g clip-path="url(#a)"><mask id="b" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="48" height="48"><path d="M48 0H0v48h48z" fill="#fff"/></mask><g mask="url(#b)"><path d="M44.46 0H3.54A3.54 3.54 0 0 0 0 3.54v40.92A3.54 3.54 0 0 0 3.54 48h40.92A3.54 3.54 0 0 0 48 44.46V3.54A3.54 3.54 0 0 0 44.46 0M14.3 40.89H7.09V17.97h7.22zm-3.62-26.1a4.14 4.14 0 1 1 3.87-2.54 4.1 4.1 0 0 1-3.87 2.54M40.9 40.91h-7.22V28.39c0-3.7-1.57-4.84-3.6-4.84-2.13 0-4.23 1.62-4.23 4.93v12.43h-7.22V17.98h6.94v3.18h.1c.69-1.41 3.13-3.82 6.85-3.82 4.03 0 8.38 2.39 8.38 9.39z" fill="#0a66c2"/></g></g><defs><clipPath id="a"><path fill="#fff" d="M0 0h48v48H0z"/></clipPath></defs></svg>
                    </a>
                </div>
            </div>
            <div class="newsletter">
                <h2>Sign Up for Our Newsletter</h2>
                <p>Stay up to date with the latest news and events from the Centre for Autism Services Alberta.</p>
                <?php echo do_shortcode( '[forminator_form id="526"]' ); ?>
            </div>
         </div>
        
         <div id="contact-us" >
            <span class="section-heading">Contact Form</span></div>
         <div class="small-contact-form">
            <h2>Contact Us</h2>
            <p>Have questions or want to learn more? Fill out the form below and we'll get back to you as soon as possible.</p>
            <?php echo do_shortcode( '[forminator_form id="529"]' ); ?>
        </div>
    </section>

    </section>
    <!-- promo banner -->
     <?php get_template_part( 'parts/promo-banner' ); ?>


<?php get_footer(); ?>