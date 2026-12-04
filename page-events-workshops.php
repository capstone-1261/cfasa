<?php get_header(); ?>
<?php get_template_part('parts/hero-banner-minimal'); ?>

<main>

  <section class="upcoming-events">

    <div class="section-heading"><span>Upcoming Events & Workshops</span></div>
    <div class="upcoming-events-container">
      <?php
      $today = current_time( 'Y-m-d' );

      $args = array(
          'post_type'      => 'etn',
          'post_status'    => 'publish',
          'posts_per_page' => -1, //show all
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
                  get_template_part( 'parts/card-event');
              endwhile;
              ?>
          </div>
          <?php wp_reset_postdata(); ?>
      <?php else : ?>
          <p>No upcoming events scheduled at this time.</p>
      <?php endif; ?>
    </div>
  </section>

  <section class="eventin-monthly-calendar">
        <div class="section-heading">Event Calendar</div>
        <?php echo do_shortcode( '[etn_monthly_calendar months="1,2,3,4,5,6,7,8,9,10,11,12" style="style-2" views="month,week,day,agenda" default_view="agenda" show_month_dropdown="yes" event_cat_ids="" filter_with_status="" limit="3" show_desc="no" show_child_event="no" show_parent_event="no"]' ); ?>
    </section>

    <section class="flex-row">
      <div class="page-shoutout">

        <!-- arrow circle icon -->
        <svg xmlns="http://www.w3.org/2000/svg" width="81" height="81" viewBox="0 0 81 81" fill="none">
          <path d="M29.4781 56.0015L25.1496 51.673L43.4234 33.3811H29.6954L29.7317 27.477H53.656V51.4194H47.7157L47.7519 37.7096L29.4781 56.0015Z" fill="#62C6C6"/>
          <mask id="stroke0_1079_13247" maskUnits="userSpaceOnUse" x="0" y="0" width="81" height="81" fill="black">
            <rect fill="white" width="81" height="81"/>
            <path d="M78 40.5C78 61.2107 61.2107 78 40.5 78C19.7893 78 3 61.2107 3 40.5C3 19.7893 19.7893 3 40.5 3C61.2107 3 78 19.7893 78 40.5Z"/>
            <path d="M29.4781 56.0015L25.1496 51.673L43.4234 33.3811H29.6954L29.7317 27.477H53.656V51.4194H47.7157L47.7519 37.7096L29.4781 56.0015Z"/>
          </mask>
          <path d="M78 40.5C78 61.2107 61.2107 78 40.5 78C19.7893 78 3 61.2107 3 40.5C3 19.7893 19.7893 3 40.5 3C61.2107 3 78 19.7893 78 40.5ZM29.4781 56.0015L25.1496 51.673L43.4234 33.3811H29.6954L29.7317 27.477H53.656V51.4194H47.7157L47.7519 37.7096L29.4781 56.0015Z" stroke-width="6" stroke="#FFD02D" mask="url(#stroke0_1079_13247)"/>
        </svg>

        <div class="page-shoutout__content">
          <h2 class="">Personalized Workshops</h2>
          <div class="page-shoutout__text">
            <p class="page-shoutout__text">Check out our customizable Professional Development!</p>
            <a href="<?php echo esc_url( get_permalink( get_page_by_title( 'Personalized Workshops' ) ) ); ?>" class="link-text">Take Me There</a>
          </div>
          
        </div>
      </div>

      <div class="page-shoutout">

        <!-- arrow circle icon -->
        <svg xmlns="http://www.w3.org/2000/svg" width="81" height="81" viewBox="0 0 81 81" fill="none">
          <path d="M29.4781 56.0015L25.1496 51.673L43.4234 33.3811H29.6954L29.7317 27.477H53.656V51.4194H47.7157L47.7519 37.7096L29.4781 56.0015Z" fill="#62C6C6"/>
          <mask id="stroke0_1079_13247" maskUnits="userSpaceOnUse" x="0" y="0" width="81" height="81" fill="black">
            <rect fill="white" width="81" height="81"/>
            <path d="M78 40.5C78 61.2107 61.2107 78 40.5 78C19.7893 78 3 61.2107 3 40.5C3 19.7893 19.7893 3 40.5 3C61.2107 3 78 19.7893 78 40.5Z"/>
            <path d="M29.4781 56.0015L25.1496 51.673L43.4234 33.3811H29.6954L29.7317 27.477H53.656V51.4194H47.7157L47.7519 37.7096L29.4781 56.0015Z"/>
          </mask>
          <path d="M78 40.5C78 61.2107 61.2107 78 40.5 78C19.7893 78 3 61.2107 3 40.5C3 19.7893 19.7893 3 40.5 3C61.2107 3 78 19.7893 78 40.5ZM29.4781 56.0015L25.1496 51.673L43.4234 33.3811H29.6954L29.7317 27.477H53.656V51.4194H47.7157L47.7519 37.7096L29.4781 56.0015Z" stroke-width="6" stroke="#FFD02D" mask="url(#stroke0_1079_13247)"/>
        </svg>

        <div class="page-shoutout__content">
          <h2 class="">Missed a Workshop?</h2>
          <div class="page-shoutout__text">
            <p class="page-shoutout__text">Get caught up with our Workshops On Demand</p>
            <a href="<?php echo esc_url( get_permalink( get_page_by_title( 'Workshops On Demand' ) ) ); ?>" class="link-text">Take Me There</a>
          </div>
          
        </div>
      </div>
    </section>


</main>

<!-- Component: Promo banner -->
<?php get_template_part('parts/promo-banner'); ?>


<?php get_footer(); ?>