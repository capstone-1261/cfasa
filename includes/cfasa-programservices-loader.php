<?php
/**
 * CFASA | Consolidated Programs & Services stylesheet loader.
 * Reuses the existing theme CSS and enables the existing Social Programs helpers.
 * Does not create or modify any WordPress pages, CPTs, or ACF data.
 *
 * Keep this existing line once in functions.php:
 * require_once get_stylesheet_directory() . '/includes/cfasa-programservices-loader.php';
 */
if (!defined('ABSPATH')) { exit; }

// The original functions.php from cfasa(4).zip does not include this core file.
// It provides cfasa_social_program_card_link(), the social detail ACF fields,
// the page body class, and Professional Services' intake form handler.
$core_file = __DIR__ . '/cfasa-ps-core.php';
if (is_file($core_file)) {
    require_once $core_file;
}

if (!function_exists('cfasa_enqueue_unified_programservices_css')) {
    function cfasa_enqueue_unified_programservices_css() {
        $page_slugs = array(
            'programs-services',
            'early-childhood-services',
            'professional-services',
            'diagnostic-services',
            'community-social-recreation-programs',
            'independent-living-skills-employment',
            'inclusive-post-secondary-education-services',
            'summer-programming',
            'rent-our-kitchen-space',
            'start-program',
            'specialized-services',
            'behavioural-developmental-supports',
            'quest-for-independence',
            'supported-independent-living',
            'employmentworks',
            'ready-willing-able',
            'little-aces-summer-respite',
            'junior-ace-summer-respite',
            'senior-ace-summer-respite',
            'teen-summer-programming-respite',
        );
        $is_program_services = is_singular('program') || is_page($page_slugs);
        if (!$is_program_services && is_page()) {
            $root = get_page_by_path('programs-services');
            if ($root instanceof WP_Post) {
                $id = get_queried_object_id();
                $ancestors = get_post_ancestors($id);
                $is_program_services = (int) $id === (int) $root->ID
                    || in_array((int) $root->ID, array_map('intval', $ancestors), true);
            }
        }
        if (!$is_program_services) { return; }

        // Prefer the consolidated filename; safely support the previously
        // misnamed combined CSS if the user has not copied the new file yet.
        $rel = '/css/programservices.css';
        $absolute = get_stylesheet_directory() . $rel;
        if (!is_file($absolute)) {
            $rel = '/css/program-services.css';
            $absolute = get_stylesheet_directory() . $rel;
        }
        if (!is_file($absolute)) { return; }

        // Existing templates still enqueue their old per-page stylesheet handles.
        // Remove those requests, then load exactly one file for this section.
        foreach (array(
            'cfasa-programs-services',
            'cfasa-program-services',
            'cfasa-social-program-detail',
            'cfasa-professional-detail',
            'cfasa-living-detail',
            'cfasa-summer-detail',
        ) as $old_handle) {
            wp_dequeue_style($old_handle);
        }

        wp_enqueue_style(
            'cfasa-programservices-unified',
            get_stylesheet_directory_uri() . $rel,
            array('centre-autism-style'),
            (string) filemtime($absolute)
        );
    }
    add_action('wp_enqueue_scripts', 'cfasa_enqueue_unified_programservices_css', 1000);
}
