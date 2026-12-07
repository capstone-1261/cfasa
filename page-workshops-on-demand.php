<?php get_header(); ?>
<?php get_template_part('parts/hero-banner-minimal'); ?>
<?php
$workshops = new WP_Query(
  array(
    'post_type'      => 'workshop',
    'posts_per_page' => -1,
    'meta_key'       => 'workshop_year',
    'orderby'        => array(
      'meta_value_num' => 'DESC',
      'date'           => 'DESC',
    ),
  )
);

$workshop_year_anchors = array();
foreach ( $workshops->posts as $workshop ) {
  $year = (string) get_field( 'workshop_year', $workshop->ID );
  if ( '' !== $year ) {
    $workshop_year_anchors[$year] = 'workshop-year-' . sanitize_title( $year );
  }
}
?>
<main class="workshops-on-demand">

<section class="has-filter-options workshops-on-demand" data-filter-group="workshop-year">
  <p>We have compiled a list of links for previous CFASA and AIDE Canada workshops hosted by the Centre for Autism Services Alberta.</p>
  <p>Simply click the linked images to access workshop recordings through the AIDE Canada platform or on our YouTube channel.</p>

  <!-- Filter options -->
  <div class="filter-options-container">
    <span class="h3">Browse Workshops</span>
    <p>Explore past recordings by year</p>
    <div class="filter-options">
      <?php foreach ( $workshop_year_anchors as $year => $anchor ) : ?>
        <a class="filter-option" href="#<?php echo esc_attr( $anchor ); ?>"><?php echo esc_html( $year ); ?></a>
      <?php endforeach; ?>
    </div>
  </div>
  <!-- Workshop cards -->
  <div class="workshops-by-year">
    <?php
    $current_year = '';

    if ( $workshops->have_posts() ) :
      while ( $workshops->have_posts() ) :
        $workshops->the_post();
        $workshop_year = (string) get_field( 'workshop_year' );

        if ( '' === $workshop_year ) {
          continue;
        }

        if ( $workshop_year !== $current_year ) :
          if ( '' !== $current_year ) :
            ?>
            </div>
          </section>
          <?php
          endif;

          $current_year = $workshop_year;
          ?>
          <section class="workshop-year-section">
            <div id="<?php echo esc_attr( $workshop_year_anchors[$current_year] ); ?>" class="section-heading"><span><?php echo esc_html( $current_year ); ?></span></div>
            <div class="workshop-on-demand-container">
          <?php
        endif;
        ?>
        <div class="workshop-on-demand-card-wrapper" data-filter="<?php echo esc_attr( $workshop_year ); ?>">
          <?php get_template_part( 'parts/workshop-on-demand-card' ); ?>
        </div>
        <?php
      endwhile;

      if ( '' !== $current_year ) :
        ?>
        </div>
      </section>
      <?php
      endif;
    endif;

    wp_reset_postdata();
    ?>
  </div>

</section>


 <?php get_footer(); ?>