<?php
// 1. Fetch and escape native WordPress data
$subtitle = has_excerpt() ? esc_html( get_the_excerpt() ) : '';
$minimal_bg_image_url = get_the_post_thumbnail_url( get_the_ID(), 'full' );
$minimal_bg_image_id = get_post_thumbnail_id( get_the_ID() );

if ( $minimal_bg_image_url ) {
    $safe_url = esc_url( $minimal_bg_image_url );
    $cover_image_attributes = '"url":' . wp_json_encode( esc_url_raw( $minimal_bg_image_url ) ) . ',"id":' . absint( $minimal_bg_image_id ) . ',';
    $cover_image_markup = '<div class="wp-block-cover__image-background wp-image-' . absint( $minimal_bg_image_id ) . ' has-parallax" style="' . esc_attr( 'background-position:50% 50%;background-size:cover;background-image:url("' . $safe_url . '")' ) . '"></div>';
    $cover_fallback_style = '';
} else {
    $cover_image_attributes = '';
    $cover_image_markup = '';
    $cover_fallback_style = 'background-image: radial-gradient(circle at 88% 26%, rgba(98, 198, 198, .21), transparent 36%), linear-gradient(110deg, #0b213b, #173d5a);';
}

// 3. Only render Subtitle and Intro blocks if they have content
$subtitle_block = $subtitle
    ? '<!-- wp:paragraph {"metadata":{"name":"Hero Subtitle"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|cyan-cfasa-dark"}}},"typography":{"fontSize":"21px"},"@mobile":{"layout":{"selfStretch":"fit","flexSize":null}}},"textColor":"cyan-cfasa-dark"} --><p class="has-cyan-cfasa-dark-color has-text-color has-link-color" style="font-size:21px">' . $subtitle . '</p><!-- /wp:paragraph -->'
    : '';

$hero_markup = <<<HTML
<!-- wp:cover {{$cover_image_attributes}"hasParallax":true,"dimRatio":70,"overlayColor":"navy-blue-cfasa","isUserOverlayColor":true,"minHeight":200,"minHeightUnit":"px","style":{"color":{"duotone":"unset"},"spacing":{"padding":{"right":"var:preset|spacing|0","left":"var:preset|spacing|0"}},"dimensions":{"minWidth":"100%"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover has-parallax" style="min-width:100%;padding-right:var(--wp--preset--spacing--0);padding-left:var(--wp--preset--spacing--0);min-height:200px;{$cover_fallback_style}">{$cover_image_markup}<span aria-hidden="true" class="wp-block-cover__background has-navy-blue-cfasa-background-color has-background-dim-70 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"metadata":{"name":"Inner Container"},"align":"wide","style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"@mobile":{"spacing":{"blockGap":"var:preset|spacing|0","margin":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0"}}},"spacing":{"padding":{"right":"var:preset|spacing|small","left":"var:preset|spacing|small","top":"var:preset|spacing|0","bottom":"var:preset|spacing|0"},"blockGap":{"top":"var:preset|spacing|0","left":"var:preset|spacing|0"},"margin":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0"}}},"textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide has-white-color has-text-color has-link-color" style="margin-top:var(--wp--preset--spacing--0);margin-bottom:var(--wp--preset--spacing--0);padding-top:var(--wp--preset--spacing--0);padding-right:var(--wp--preset--spacing--small);padding-bottom:var(--wp--preset--spacing--0);padding-left:var(--wp--preset--spacing--small)"><!-- wp:group {"metadata":{"name":"Breadcrumbs and Home Link"},"style":{"layout":{"selfStretch":"fit","flexSize":null},"dimensions":{"minWidth":"100%","minHeight":"0px"},"@tablet":{"layout":{"flexWrap":"wrap"}}},"layout":{"type":"flex","orientation":"horizontal","verticalAlignment":"top","justifyContent":"left","flexWrap":"nowrap"}} -->
<div class="wp-block-group" style="min-height:0px;min-width:100%"><!-- wp:breadcrumbs {"separator":"›","style":{"typography":{"fontStyle":"normal","fontWeight":"600","lineHeight":"1.1"},"layout":{"selfStretch":"fill","flexSize":null},"@mobile":{"typography":{"fontSize":"var:preset|font-size|small-condensed"}}},"fontSize":"small-condensed"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Inner Container"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0","left":"var:preset|spacing|0","right":"var:preset|spacing|0"},"margin":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0"},"blockGap":"var:preset|spacing|0"},"layout":{"selfStretch":"fit","flexSize":null},"dimensions":{"minHeight":"200px","minWidth":"100%"},"@tablet":{"layout":{"selfStretch":"fit","flexSize":null},"dimensions":{"minHeight":"207px"}},"@mobile":{"spacing":{"blockGap":"var:preset|spacing|0"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"left","flexWrap":"wrap","verticalAlignment":"bottom"}} -->
<div class="wp-block-group" style="min-height:200px;min-width:100%;margin-top:var(--wp--preset--spacing--0);margin-bottom:var(--wp--preset--spacing--0);padding-top:var(--wp--preset--spacing--0);padding-right:var(--wp--preset--spacing--0);padding-bottom:var(--wp--preset--spacing--0);padding-left:var(--wp--preset--spacing--0)"><!-- wp:post-title {"style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"typography":{"lineHeight":"1.1","textTransform":"uppercase","fontStyle":"normal","fontWeight":"900","letterSpacing":"6%"},"@mobile":{"typography":{"fontSize":"var:preset|font-size|display-mobile","lineHeight":"1.2"}},"spacing":{"padding":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0","left":"var:preset|spacing|0","right":"var:preset|spacing|0"},"margin":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0","left":"var:preset|spacing|0","right":"var:preset|spacing|0"}}},"textColor":"white","fontSize":"display"} /-->

<!-- wp:post-excerpt {"showMoreOnNewLine":false,"metadata":{"name":"Hero subtitle"},"style":{"typography":{"fontStyle":"normal","fontWeight":"400","fontSize":"21px","lineHeight":"1.3"},"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"layout":{"selfStretch":"fit","flexSize":null},"spacing":{"margin":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0","left":"var:preset|spacing|0","right":"var:preset|spacing|0"},"padding":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0"}},"@mobile":{"typography":{"fontSize":"var:preset|font-size|paragraph"}}},"textColor":"white","fontFamily":"montserrat"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
HTML;


$blocks = parse_blocks( $hero_markup );
$context = [
    'postId'   => get_the_ID(),
    'postType' => get_post_type(),
];

foreach ( $blocks as $block ) {
    if ( ! empty( $block['blockName'] ) ) {
        echo ( new WP_Block( $block, $context ) )->render();
    }
}

?>