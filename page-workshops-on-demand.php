<?php get_header(); ?>
<?php get_template_part('parts/hero-banner-minimal'); ?>
<main class="workshops-on-demand">

<section class="has-filter-options workshops-on-demand" data-filter-group="workshop-year">
  <p>We have compiled a list of links for previous CFASA and AIDE Canada workshops hosted by the Centre for Autism Services Alberta.</p>
  <p>Simply click the linked images to access workshop recordings through the AIDE Canada platform or on our YouTube channel.</p>

  <!-- Filter options -->
  <div class="filter-options-container">
    <span class="h3">Browse Workshops</span>
    <p>Explore past recordings by year</p>
    <div class="filter-options">
      <!-- Filter options go here -->
       <button class="filter-option">All Years</button>
       <button class="filter-option">2027</button>
       <button class="filter-option">2026</button>
       <button class="filter-option">2025</button>
       <button class="filter-option">2024</button>
       <button class="filter-option">2023</button>
       <button class="filter-option">2022</button>
       <button class="filter-option">2021</button>
       <button class="filter-option">2020</button>
    </div>
  </div>
  <!-- Workshop cards -->
  <div class="workshop-on-demand-container">
    <?php
    $workshops = new WP_Query(
      array(
        'post_type'      => 'workshop',
        'posts_per_page' => -1,
        'orderby'        => 'date',
        'order'          => 'DESC',
      )
    );

    if ( $workshops->have_posts() ) :
      while ( $workshops->have_posts() ) :
        $workshops->the_post();
        get_template_part( 'parts/workshop-on-demand-card' );
      endwhile;
    endif;

    wp_reset_postdata();
    ?>
  </div>
</section>

<!-- Component: Promo banner -->
<?php echo do_blocks( '<!-- wp:pattern {"slug":"cfasab-theme/promo-banner"} /-->' ); ?>

 <?php get_footer(); ?>