<?php get_header(); ?>



<main class="home-page">

    <?php
    if (have_posts()) {

        while (have_posts()) {
            the_post();

            the_content();
        }

    }
    ?>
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


<?php get_footer(); ?>