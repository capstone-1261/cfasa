<?php get_header(); ?>
<? get_template_part('parts/hero-banner-minimal'); ?>

<main>

<section class="involved-nav-container">
    <div>
        <div class="involved-nav">
            <h2 class="involved-nav-sub">JUMP TO SECTION</h2>
            <nav class="get-involved-navigation" aria-label="Get Involved navigation">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'involved-nav',
                'container' => false,
                'menu_class' => 'get-involved-nav',
                'fallback_cb' => false
            ));
            ?>
            </nav>
        </div>
    </div>
</section>

<section class="fundraising-container">

    <section class="fundraiser-hero">
        <div class="fundraiser-hero-text">
            <h2>Fundraisers</h2>
            <p>Learn about our fundraising events and how you can participate, sponsor, or host an event</p>
        </div>
        <div class="fundraiser-head-image">
            <img src="<?php echo get_template_directory_uri(); ?>/img/team-fundraiser.png" alt="An image of someone giving a gift">
        </div> 
    </section>

    <section class="fundraiser-gallery">
        <h2>OUR FUNDRAISING EVENTS</h2>
       
    <?php
    $args = array(
        'post_type'      => 'fundraising-event',
        'posts_per_page' => -1,
        'post_status'    => 'publish'
    );

    $fundraising_events = new WP_Query($args);

    if ($fundraising_events->have_posts()) :
    ?>

        <div class="fundraising-event-cards">

            <?php
            while ($fundraising_events->have_posts()) :
                $fundraising_events->the_post();

                $title = get_field('title');
                $description = get_field('description');
                $call_to_action_text = get_field('call_to_action_text');
                $event_image = get_field('event_image');
                $bottom_banner_image = get_field('bottom_banner_image');
            ?>

                <article class="fundraising-event-card">

                    <div class="fundraising-event-card-main">

                        <div class="fundraising-event-card-content">

                            <h2 class="fundraising-event-card-title">
                                <?php echo esc_html($title); ?>
                            </h2>

                            <div class="fundraising-event-card-description">
                                <?php echo wp_kses_post($description); ?>
                            </div>

                            <p class="fundraising-event-card-cta">
                                <?php echo esc_html($call_to_action_text); ?>
                            </p>

                        </div>

                        <?php if ($event_image) : ?>
                            <div class="fundraising-event-card-image">
                                <img
                                    src="<?php echo esc_url(is_array($event_image) ? $event_image['url'] : $event_image); ?>"
                                    alt="<?php echo esc_attr(is_array($event_image) && !empty($event_image['alt']) ? $event_image['alt'] : $title); ?>"
                                >
                            </div>
                        <?php endif; ?>

                    </div>

                    <?php if ($bottom_banner_image) : ?>
                        <div class="fundraising-event-card-banner">
                            <img
                                src="<?php echo esc_url(is_array($bottom_banner_image) ? $bottom_banner_image['url'] : $bottom_banner_image); ?>"
                                alt="<?php echo esc_attr(is_array($bottom_banner_image) && !empty($bottom_banner_image['alt']) ? $bottom_banner_image['alt'] : $title); ?>"
                            >
                        </div>
                    <?php endif; ?>

                </article>

            <?php endwhile; ?>

        </div>

    <?php
        wp_reset_postdata();

    else :
        echo '<p class="fundraising-event-empty">No fundraising events found.</p>';
    endif;
    ?>
    
    <section class="fundraising-cta-section">
        <h2>FUNDRAISE FOR THE CENTRE</h2>
        <div class="fundraising-cta">
            <div class="decorative-circles">
    
            </div>
            <div class="fundraising-cta-text">
                <div class="fundraising-cta-intro">  
                    <h3>Did you know you can host your very own fundraiser for the Centre?</h3>
                </div>
                <div class="fundraising-cta-flex">
                    <div class="fundraising-cta-text-info">
                        <svg xmlns="http://www.w3.org/2000/svg" width="75" height="75" viewBox="0 0 75 75" fill="none">
                            <rect width="75" height="75" rx="37.5" fill="#62C6C6"/>
                            <path d="M21 32.5051V45.3751C21 46.5686 21.4967 47.7132 22.3808 48.5571C23.2649 49.401 24.464 49.8751 25.7143 49.8751H49.2857C50.536 49.8751 51.7351 49.401 52.6192 48.5571C53.5033 47.7132 54 46.5686 54 45.3751V32.5051L39.9703 40.7446C39.2274 41.1809 38.3722 41.4119 37.5 41.4119C36.6278 41.4119 35.7726 41.1809 35.0297 40.7446L21 32.5051Z" fill="#FCFDFE"/>
                            <path d="M54 29.862V29.625C54 28.4315 53.5033 27.2869 52.6192 26.443C51.7351 25.5991 50.536 25.125 49.2857 25.125H25.7143C24.464 25.125 23.2649 25.5991 22.3808 26.443C21.4967 27.2869 21 28.4315 21 29.625V29.862L36.2649 38.829C36.6363 39.0471 37.0639 39.1626 37.5 39.1626C37.9361 39.1626 38.3637 39.0471 38.7351 38.829L54 29.862Z" fill="#FCFDFE"/>
                        </svg>
                        <div class="fundraising-cta-contact">
                            <div class="fundraising-cta-contact-spec">
                                <p>Bake sales, bottle drives, art sales, and more—your imagination is the limit! Contact the Centre’s Development Officer for more information and to arrange your event.</p>
                                <p>Email: <span>lrothman@centreforautismab.ca</span></p>
                            </div>
                        </div>
                    </div>
                    <button href="#">Apply Online</button>
                </div>
            </div>
        </div>
        
            <div class="fundraising-cta">
                <div class="decorative-circles">
    
            </div>
                <div class="fundraising-cta-flex">
                    <div class="fundraising-cta-text-info">
                        <svg xmlns="http://www.w3.org/2000/svg" width="75" height="75" viewBox="0 0 75 75" fill="none">
                        <circle cx="37.5" cy="37.5" r="35.5" stroke-width="4" stroke="#FFD02D"/>
                        </svg>
                            <div class="fundraising-cta-contact">
                                <div class="fundraising-cta-contact-spec">
                                    <h3>You can also start fundraising now through CanadaHelps.org </h3>
                                    <p>Visit: <span>www.canadahelps.org/en/charities/centre-for-autism-services-alberta/</span></p>
                                </div>
                            </div>
                        </div>
                        <button href="#">Apply Online</button>
                </div>
            </div>
    </section>
</section>




<?php get_footer(); ?>