<?php
/**
 * Template part for displaying a single Eventin event card.
 */

$event_id     = get_the_ID();
$start_date   = get_post_meta( $event_id, 'etn_start_date', true );
$end_date     = get_post_meta( $event_id, 'etn_end_date', true );
$event_status = get_post_meta( $event_id, 'etn_event_status', true );
$tickets      = get_post_meta( $event_id, 'etn_ticket_variations', true );
$event_tags   = get_the_terms( $event_id, 'etn_tags' );

// 1. Status fallback based on end date
if ( empty( $event_status ) && ! empty( $end_date ) ) {
    $event_status = ( strtotime( $end_date ) < current_time( 'timestamp' ) ) ? 'expired' : 'upcoming';
}

// 2. Calculate starting ticket price
$price_display = 'Free';
if ( ! empty( $tickets ) && is_array( $tickets ) ) {
    $prices = array();
    foreach ( $tickets as $ticket ) {
        if ( isset( $ticket['etn_ticket_price'] ) && $ticket['etn_ticket_price'] !== '' ) {
            $prices[] = (float) $ticket['etn_ticket_price'];
        }
    }
    if ( ! empty( $prices ) ) {
        $min_price = min( $prices );
        if ( $min_price > 0 ) {
            $prefix        = ( count( $prices ) > 1 ) ? 'From ' : '';
            $price_display = $prefix . ( function_exists( 'wc_price' ) ? wc_price( $min_price ) : '$' . number_format( $min_price, 2 ) );
        }
    }
}
?>

<article id="event-<?php echo esc_attr( $event_id ); ?>" <?php post_class( 'event-card' ); ?>>
    <div class="event-card__media">
        <a href="<?php the_permalink(); ?>">
            <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'medium_large', array( 'class' => 'event-card__img' ) ); ?>
            <?php else : ?>
                <div class="event-card__placeholder">No Image</div>
            <?php endif; ?>
        </a>

        <?php if ( ! empty( $event_status ) ) : ?>
            <span class="event-card__status status-<?php echo esc_attr( sanitize_title( $event_status ) ); ?>">
                <?php echo esc_html( ucfirst( $event_status ) ); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="event-card__body">
        <?php if ( ! empty( $start_date ) ) : ?>
            <time class="event-card__date" datetime="<?php echo esc_attr( $start_date ); ?>">
                <?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $start_date ) ) ); ?>
            </time>
        <?php endif; ?>

        <h3 class="event-card__title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>

        <?php if ( ! empty( $event_tags ) && ! is_wp_error( $event_tags ) ) : ?>
            <div class="event-card__tags">
                <?php foreach ( $event_tags as $tag ) : ?>
                    <span class="event-card__tag"><?php echo esc_html( $tag->name ); ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="event-card__footer">
            <span class="event-card__price"><?php echo wp_kses_post( $price_display ); ?></span>
            <a href="<?php the_permalink(); ?>" class="event-card__btn">View Details</a>
        </div>
    </div>
</article>