<?php

$workshop_link = get_field( 'workshop_link' );
$workshop_title = get_field( 'workshop_title' );
$workshop_image = get_field( 'workshop_image' );
$workshop_year = get_field( 'workshop_year' );
?>


<article class="workshop-on-demand-card">

  <div class="workshop-card-image">
      <?php if ( $workshop_image ) : ?>
        <img width="280" height="210" src="<?php echo ( $workshop_image );?>">
      <?php endif; ?>
  </div>

  <div class="workshop-card-body">
    <span class="eyebrow tiny-hint">Aide Canada</span>
    <h3 class="workshop-card-title"><?php echo esc_html( $workshop_title ); ?></h3>
    <?php if ( $workshop_link ) : ?>
      <a href="<?php echo esc_url( $workshop_link ); ?>" class="small-condensed" target="_blank" rel="noopener noreferrer">Workshop Link: <?php echo esc_url( $workshop_link ); ?></a>
    <?php endif; ?>
    <a href="<?php echo esc_url( $workshop_link ); ?>" class="workshop-card-link">View Workshop</a>
  </div>


</article>

