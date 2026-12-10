<?php

function centre_autism_theme_setup() {

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('menus');

    // Register navigation menu locations
    register_nav_menus(array(
        'main-nav' => 'Main Navigation',
        'about-nav' => 'About Us Navigation',
        'involved-nav' => 'Get Involved Navigation',
        'programs-nav' => 'Programs & Services Navigation',
        'footer-nav' => 'Footer Navigation'
    ));
}

add_action('after_setup_theme', 'centre_autism_theme_setup');


function centre_autism_theme_styles() {

    wp_enqueue_style(
        'centre-autism-style',
        get_stylesheet_uri()
    );
}
function centre_autism_acf_json_save_point($path) {
    return get_stylesheet_directory() . '/acf-json';
}

add_filter('acf/settings/save_json', 'centre_autism_acf_json_save_point');


function centre_autism_acf_json_load_point($paths) {
    $paths[] = get_stylesheet_directory() . '/acf-json';

    return $paths;
}

add_filter('acf/settings/load_json', 'centre_autism_acf_json_load_point');

add_action('wp_enqueue_scripts', 'centre_autism_theme_styles');

function cfasa_enable_page_features() {
    add_post_type_support( 'page', 'excerpt' );
}
add_action( 'init', 'cfasa_enable_page_features' );




/*  Programs & Services CSS  */

function cfasa_programs_services_styles() {

    if ( is_page( array(
        'programs-services',
        'early-childhood-services',
        'professional-services',
        'diagnostic-services',
        'community-social-recreation-programs',
        'independent-living-skills-employment',
        'inclusive-post-secondary-education-services',
        'summer-programming',
        'rent-our-kitchen-space'
    ) ) ) {

        wp_enqueue_style(
            'cfasa-programs-services',
            get_theme_file_uri('/css/program-services.css'),
            array('centre-autism-style'),
            '1.0.0'
        );

    }
}

require_once get_stylesheet_directory() . '/includes/cfasa-programservices-loader.php';






add_action('wp_enqueue_scripts', 'cfasa_programs_services_styles');


/* End of Programs & Services CSS  */

/* Get Involved CSS */

function cfasa_get_involved_styles() {

    if ( is_page(array(
        'volunteer',
        'get-involved',
        'fundraisers',
        'sponsorships',
        'donate',
        'careers',
        'council'
    ) ) || is_singular('volunteer') ) {

        wp_enqueue_style(
            'cfasa-get-involved',
            get_theme_file_uri('/css/get-involved.css'),
            array('centre-autism-style'),
            '1.0.0'
        );

    }
}

add_action('wp_enqueue_scripts', 'cfasa_get_involved_styles');

/* End of Get Involved CSS */

/* Resources CSS */

function cfasa_resources_styles() {

    if ( is_page(array(
        'resources',
        'news-media',
        'research-opportunities',
    ) ) ) {

        wp_enqueue_style(
            'cfasa-resources',
            get_theme_file_uri('/css/resources.css'),
            array('centre-autism-style'),
            '1.0.0'
        );

    }
}

add_action('wp_enqueue_scripts', 'cfasa_resources_styles');


function cfasa_enqueue_content_filters() {
    wp_enqueue_script(
        'cfasa-content-filters',
        get_theme_file_uri( '/js/content-filters.js' ),
        array(),
        '1.0.0',
        true
    );
}

add_action( 'wp_enqueue_scripts', 'cfasa_enqueue_content_filters' );


// Enque the JavaScript file for navigation functionality
function theme_enqueue_scripts() {
  wp_enqueue_script(
    'theme-navigation',
    get_template_directory_uri() . '/js/navigation.js',
    array(),
    '1.0',
    true
  );
}
add_action( 'wp_enqueue_scripts', 'theme_enqueue_scripts' );

function cfasa_register_fundraising_event() {
    register_post_type('fundraising-event', array(
        'labels' => array(
            'name' => 'Fundraising Events',
            'singular_name' => 'Fundraising Event',
        ),
        'public' => true,
        'has_archive' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-calendar-alt',
        'supports' => array('title', 'editor', 'thumbnail'),
    ));
}

add_action('init', 'cfasa_register_fundraising_event');



/* CFASA About Us */
$about_core = get_stylesheet_directory() . '/includes/cfasa-about-core.php';

if (file_exists($about_core)) {
    require_once $about_core;
}

function cfasab_get_involved_styles() {

    if (is_post_type_archive('career') || is_singular('career')) {

        wp_enqueue_style(
            'get-involved-css',
            get_template_directory_uri() . '/css/get-involved.css',
            array(),
            filemtime(get_template_directory() . '/css/get-involved.css')
        );

    }

}

add_action('wp_enqueue_scripts', 'cfasab_get_involved_styles');



