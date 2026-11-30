<?php
/**
 * OPTIONAL one-time admin setup. Creates four WordPress pages for hardcoded
 * page-*.php templates. Does not create a CPT or alter any existing page.
 *
 * Temporarily add to the active theme functions.php:
 * require_once get_stylesheet_directory() . '/includes/cfasa-create-living-pages-once.php';
 * Remove the require_once line and delete this file after using the tool.
 */
if (!defined('ABSPATH')) { exit; }

add_action('admin_menu', function () {
    add_management_page(
        'Create Living Skills Pages',
        'Create Living Skills Pages',
        'manage_options',
        'cfasa-create-living-pages',
        'cfasa_living_create_pages_screen'
    );
});

function cfasa_living_create_pages_screen() {
    if (!current_user_can('manage_options')) { wp_die('You do not have permission.'); }

    $parent_path = 'programs-services/independent-living-skills-employment';
    $parent = get_page_by_path($parent_path, OBJECT, 'page');
    $pages = array(
        'quest-for-independence'       => 'Quest for Independence',
        'supported-independent-living' => 'Supported Independent Living',
        'employmentworks'              => 'EmploymentWorks',
        'ready-willing-able'           => 'Ready, Willing & Able (RWA)',
    );

    echo '<div class="wrap"><h1>Create Living Skills Pages</h1>';
    echo '<p>Creates four <strong>regular WordPress pages</strong> as children of Independent Living Skills &amp; Employment. Their content is hardcoded in the matching PHP templates. Nothing here creates a Custom Post Type.</p>';

    if (!$parent) {
        echo '<div class="notice notice-error"><p>Parent page not found: <code>/programs-services/independent-living-skills-employment/</code>. Please create/publish that page with the correct parent and slug first.</p></div></div>';
        return;
    }

    if (isset($_POST['cfasa_living_create_submit'])) {
        check_admin_referer('cfasa_living_create_nonce');
        $created = 0;
        $skipped = 0;
        $conflicts = array();
        global $wpdb;

        foreach ($pages as $slug => $title) {
            if (get_page_by_path($parent_path . '/' . $slug, OBJECT, 'page')) {
                $skipped++;
                continue;
            }
            // Never create another page if the same slug exists elsewhere.
            $other_id = $wpdb->get_var($wpdb->prepare(
                "SELECT ID FROM {$wpdb->posts} WHERE post_type='page' AND post_name=%s AND post_status NOT IN ('trash','auto-draft') LIMIT 1",
                $slug
            ));
            if ($other_id) {
                $conflicts[] = $title . ' (already exists elsewhere; check its parent)';
                continue;
            }
            $result = wp_insert_post(array(
                'post_type' => 'page',
                'post_title' => $title,
                'post_name' => $slug,
                'post_status' => 'publish',
                'post_parent' => (int) $parent->ID,
            ), true);
            if (is_wp_error($result) || !$result) {
                $conflicts[] = $title . ' (WordPress could not create this page)';
            } else {
                $created++;
            }
        }

        echo '<div class="notice notice-success"><p>' . esc_html("Created: {$created}. Already existing: {$skipped}. Need review: " . count($conflicts)) . '</p></div>';
        if ($conflicts) {
            echo '<p><strong>Review manually:</strong></p><ul>';
            foreach ($conflicts as $item) { echo '<li>' . esc_html($item) . '</li>'; }
            echo '</ul>';
        }
    }

    echo '<form method="post">';
    wp_nonce_field('cfasa_living_create_nonce');
    submit_button('Create four missing Living Skills pages', 'primary', 'cfasa_living_create_submit');
    echo '</form>';
    echo '<p>After creating the pages, verify links on the Independent Living Skills &amp; Employment landing page, then remove the temporary <code>require_once</code> line from functions.php and delete this setup PHP file.</p></div>';
}
