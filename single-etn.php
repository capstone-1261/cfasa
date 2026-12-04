<?php
get_header();

while ( have_posts() ) :
    the_post();

    if ( post_password_required() ) {
        echo get_the_password_form();
        continue;
    }

    if ( class_exists( 'WooCommerce' ) ) {
        wc_print_notices();
    }

    $event_id      = get_the_ID();
    $location_meta = get_post_meta( $event_id, 'etn_event_location', true );
    $location_text = '';

    if ( is_array( $location_meta ) && ! empty( $location_meta['address'] ) ) {
        $location_text = $location_meta['address'];
    } elseif ( is_string( $location_meta ) ) {
        $location_text = $location_meta;
    }

    $event_template_markup = <<<'HTML'
    <!-- wp:group {"align":"wide","layout":{"type":"constrained"}} -->
    <div class="wp-block-group alignwide"><!-- wp:cover {"useFeaturedImage":true,"dimRatio":70,"overlayColor":"navy-blue-cfasa","isUserOverlayColor":true,"focalPoint":{"x":0.71,"y":0.5},"minHeight":253,"minHeightUnit":"px","align":"full","style":{"@tablet":{"layout":{"contentSize":"100%","selfStretch":"fixedNoShrink","flexSize":"385px"},"dimensions":{"minHeight":"385px"}},"color":{"duotone":"unset"},"elements":{"heading":{"color":{"text":"var:preset|color|white"}}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
    <div class="wp-block-cover alignfull" style="min-height:253px"><span aria-hidden="true" class="wp-block-cover__background has-navy-blue-cfasa-background-color has-background-dim-70 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"metadata":{"name":"Inner Container"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"@mobile":{"spacing":{"blockGap":"var:preset|spacing|80"}}},"textColor":"white","layout":{"type":"flex","orientation":"vertical"}} -->
    <div class="wp-block-group has-white-color has-text-color has-link-color"><!-- wp:group {"metadata":{"name":"Inner Container"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0","left":"var:preset|spacing|0","right":"var:preset|spacing|0"},"margin":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0"},"blockGap":"var:preset|spacing|0"},"layout":{"selfStretch":"fit","flexSize":null},"dimensions":{"minHeight":"300px","minWidth":"0px"},"@tablet":{"layout":{"selfStretch":"fit","flexSize":null},"dimensions":{"minHeight":"207px"}},"@mobile":{"dimensions":{"minHeight":"86px"},"spacing":{"blockGap":"var:preset|spacing|0"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"left","flexWrap":"wrap","verticalAlignment":"bottom"}} -->
    <div class="wp-block-group" style="min-height:300px;min-width:0px;margin-top:var(--wp--preset--spacing--0);margin-bottom:var(--wp--preset--spacing--0);padding-top:var(--wp--preset--spacing--0);padding-right:var(--wp--preset--spacing--0);padding-bottom:var(--wp--preset--spacing--0);padding-left:var(--wp--preset--spacing--0)"><!-- wp:eventin-pro/event-title {"blockId":"6cc08b49-7964-4329-a1fc-54ceb8cb92aa","containerClassName":"event-title-6cc08b49-7964-4329-a1fc-54ceb8cb92aa","eventId":"{\u0022456\u0022:442,\u0022459\u0022:477}","styles":{"Desktop":{".eventin-block-container":{"margin":"5px 5px 5px 5px","padding":"5px 5px 5px 5px","width":"100%","position":"relative","zIndex":0,"left":"0px","right":"auto","top":"0px","bottom":"auto","borderColor":"transparent","borderStyle":"solid","borderWidth":"0px","borderRadius":"0px 0px 0px 0px","boxShadow":"none"},".eventin-block-container:hover":{"borderColor":"transparent","borderStyle":"solid","borderWidth":"0px","borderRadius":"0px 0px 0px 0px","boxShadow":"none"},".etn-event-entry-title":{"fontSize":"42px","fontWeight":"900","color":"rgb(255,255,255)","lineHeight":1,"marginBottom":"0px","fontFamily":"\u0022Montserrat\u0022, sans-serif","textTransform":"uppercase","letterSpacing":"2px"}},"Tablet":{".etn-event-entry-title":{"fontSize":"18px"}},"Mobile":{".etn-event-entry-title":{"fontSize":"16px"}}}} /--></div>
    <!-- /wp:group --></div>
    <!-- /wp:group --></div></div>
    <!-- /wp:cover -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"3rem","padding":{"right":"var:preset|spacing|base","left":"var:preset|spacing|base"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
    <div class="wp-block-group" style="padding-right:var(--wp--preset--spacing--base);padding-left:var(--wp--preset--spacing--base)"><!-- wp:group {"metadata":{"name":"Event Description"},"style":{"spacing":{"blockGap":"0rem"}},"layout":{"type":"constrained","justifyContent":"left"}} -->
    <div class="wp-block-group"><!-- wp:heading {"level":1} -->
    <h1 class="wp-block-heading">About the Event</h1>
    <!-- /wp:heading -->

    <!-- wp:eventin-pro/event-description {"blockId":"f208d19d-cb30-46b6-8163-f9a281755007","containerClassName":"event-description-f208d19d-cb30-46b6-8163-f9a281755007","eventId":"{\u0022456\u0022:442,\u0022459\u0022:477}"} /--></div>
    <!-- /wp:group -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|large"}},"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|large","bottom":"var:preset|spacing|large"}}},"layout":{"type":"constrained"}} -->
    <div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--large);padding-bottom:var(--wp--preset--spacing--large)"><!-- wp:eventin-pro/buy-ticket {"blockId":"b82e3f90-6eab-42bd-88a2-fa1a917c3498","containerClassName":"buy-ticket-b82e3f90-6eab-42bd-88a2-fa1a917c3498","eventId":"{u002275u0022:13,u0022237u0022:87,u0022260u0022:85}","styleVariant":"style-3"} /--></div>
    <!-- /wp:group -->

    <!-- wp:group {"metadata":{"name":"Location"},"style":{"spacing":{"blockGap":"var:preset|spacing|0","margin":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0"},"padding":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0"}}},"layout":{"type":"constrained"}} -->
    <div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--0);margin-bottom:var(--wp--preset--spacing--0);padding-top:var(--wp--preset--spacing--0);padding-bottom:var(--wp--preset--spacing--0)"><!-- wp:heading -->
    <h2 class="wp-block-heading">Location</h2>
    <!-- /wp:heading -->

    <!-- wp:eventin-pro/event-info {"contentSettings":{"titleSettings":{"htmlTag":"span","padding":"0px 0px 0px 0px","titleText":"{{event_location}}","color":"#11111"},"eventInfoFields":"","labelSettings":{"padding":"5px 5px 5px 5px","label":"Event Location:","color":"#11111","showLabel":false,"orientation":"vertical"},"borderSettings":{"borderColor":"#020617","borderWidth":"0px 0px 0px 0px","borderRadius":"0px 0px 0px 0px"},"attendeeInfoFields":"{{event_location}}"},"metadata":{"name":"Event Location"}} -->
    <div style="left:;top:;position:default;text-align:left;width:100%;z-index:1;margin:5px 5px 5px 5px;padding:5px 5px 5px 5px;border-radius:0px 0px 0px 0px;display:flex;background-color:;box-shadow:px px px px #808080;gap:10px;flex-direction:column;border-color:#020617;border-width:0px 0px 0px 0px"><span placeholder="Type Event Info Text ..." style="font-family:Arial, sans-serif;font-weight:normal;font-size:16px;line-height:1.5;letter-spacing:0px;word-spacing:0px;text-transform:capitalize;text-decoration:none;color:#020617;padding:0px 0px 0px 0px;margin:0px 0px 0px 0px">{{event_location}}</span></div>
    <!-- /wp:eventin-pro/event-info --></div>
    <!-- /wp:group -->

    <!-- wp:group {"metadata":{"name":"Event FAQ"},"style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
    <h2 class="wp-block-heading">FAQ</h2>
    <!-- /wp:heading -->

    <!-- wp:eventin-pro/event-faq {"blockId":"b3b15f60-d1ce-4053-a1cd-6cbe29924169","styleVariant":"style-2","containerClassName":"event-faq-b3b15f60-d1ce-4053-a1cd-6cbe29924169","eventId":"{\u0022456\u0022:442,\u0022459\u0022:477}","styles":{"Desktop":{".eventin-block-container":{"margin":"0px 0px 0px 0px","padding":"0px 0px 0px 0px","width":"100%","position":"relative","zIndex":0,"left":"0px","right":"auto","top":"0px","bottom":"auto","borderColor":"transparent","borderStyle":"solid","borderWidth":"0px","borderRadius":"0px 0px 0px 0px","boxShadow":"none"},".eventin-block-container:hover":{},".etn-faq-item .etn-faq-title":{"fontSize":"18px","fontWeight":"600","color":"#111111","margin":"0","padding":"0","lineHeight":1.5,"fontFamily":"\u0022Montserrat\u0022, sans-serif"},".etn-faq-content-text":{"fontSize":"16px","fontWeight":"400","color":"#8c8c8c","margin":"0","padding":"0","lineHeight":1.6}},"Tablet":{".etn-faq-item .etn-faq-title":{"fontSize":"18px"},".etn-faq-content-text":{"fontSize":"14px"}},"Mobile":{".etn-faq-item .etn-faq-title":{"fontSize":"16px"},".etn-faq-content-text":{"fontSize":"14px"}}}} /--></div>
    <!-- /wp:group -->

    <!-- wp:eventin-pro/event-add-calender {"blockId":"506995e9-d3cd-4cc8-ac5a-02b50606f85c","containerClassName":"event-add-calender-506995e9-d3cd-4cc8-ac5a-02b50606f85c","eventId":"{\u0022456\u0022:442,\u0022459\u0022:477}","styles":{"Desktop":{".eventin-block-container":{"margin":"0px 0px 0px 0px","padding":"0px 0px 0px 0px","width":"400px","position":"relative","zIndex":0,"left":"0px","right":"auto","top":"0px","bottom":"auto","borderColor":"transparent","borderStyle":"solid","borderWidth":"0px","borderRadius":"0px 0px 0px 0px","boxShadow":"none"},".eventin-block-container:hover":{"borderColor":"transparent","borderStyle":"solid","borderWidth":"0px","borderRadius":"0px 0px 0px 0px","boxShadow":"none"},".etn-add-calender":{"boxShadow":"0 0 30px rgba(0, 0, 0, .03)","margin":"20px 0","padding":"30px"},".etn-add-to-calender-title .etn-title":{"margin":"0 0 20px 0","fontSize":"1rem","fontWeight":"700","fontFamily":"\u0022Montserrat\u0022, sans-serif"}},"Tablet":{},"Mobile":{}}} /--></div>
    <!-- /wp:group --></div>
    <!-- /wp:group --></div>
    <!-- /wp:group -->
    HTML;

    $event_template_markup = str_replace(
        '{{event_location}}',
        esc_html( $location_text ),
        $event_template_markup
    );

    echo do_blocks( $event_template_markup );

endwhile;

get_footer();
