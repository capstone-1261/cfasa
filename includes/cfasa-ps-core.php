<?php
/**
 * CFASA Programs & Services integration for Brew & Build.
 *
 * The nine section pages are hardcoded in their own page-*.php templates.
 * The existing theme functions.php already enqueues css/program-services.css
 * on these pages. Do NOT dequeue it or enqueue a nonexistent CSS filename.
 *
 * The social program entry template (single-program.php) uses functions
 * defined in includes/cfasa-social-programs.php and its own separate CSS.
 *
 * Loaded once from the active theme's functions.php:
 * require_once get_stylesheet_directory() . '/includes/cfasa-ps-core.php';
 */
if (!defined('ABSPATH')) { exit; }

function cfasa_ps_hardcoded_pages() {
    return array(
        'programs-services',
        'early-childhood-services',
        'professional-services',
        'diagnostic-services',
        'community-social-recreation-programs',
        'independent-living-skills-employment',
        'inclusive-post-secondary-education-services',
        'summer-programming',
        'rent-our-kitchen-space',
    );
}

function cfasa_ps_body_class($classes) {
    if (is_page(cfasa_ps_hardcoded_pages())) {
        $classes[] = 'cfasa-ps-page';
    }
    return $classes;
}
add_filter('body_class', 'cfasa_ps_body_class');

// Required for cfasa_social_program_card_link() on the hardcoded listing
// and cfasa_social_program_meta() inside single-program.php.
// This file also registers ACF fields and loads the optional admin importer.
require_once __DIR__ . '/cfasa-social-programs.php';

// Two professional-service enquiry forms. No new CPT or ACF fields.
require_once __DIR__ . '/cfasa-professional-forms.php';
