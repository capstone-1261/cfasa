<?php
/**
 * Optional one-time dashboard tool to make 3 WordPress pages as CHILDREN
 * of the existing /programs-services/professional-services/ page.
 * Does not edit any existing page or CPT, and does not import program posts.
 * Temporarily add to functions.php:
 * require_once get_stylesheet_directory() . '/includes/cfasa-create-professional-pages-once.php';
 * Remove that line and delete this file when completed.
 */
if (!defined('ABSPATH')) { exit; }
add_action('admin_menu', function() {
    add_management_page('Create Professional Service Pages', 'Create Professional Service Pages', 'manage_options', 'cfasa-create-professional-pages', 'cfasa_professional_page_setup_screen');
});
function cfasa_professional_page_setup_screen() {
    if (!current_user_can('manage_options')) { wp_die('Not allowed'); }
    $parent = get_page_by_path('programs-services/professional-services', OBJECT, 'page');
    echo '<div class="wrap"><h1>Create Professional Service Pages</h1><p>Creates 3 published hardcoded pages under the existing Professional Services parent. Does not overwrite pages or change Programs CPT entries.</p>';
    if (!$parent) {
        echo '<div class="notice notice-error"><p>Could not find the published parent page <code>/programs-services/professional-services/</code>. Check that the nine main pages were created with the correct parent slugs.</p></div></div>';
        return;
    }
    if (isset($_POST['cfasa_professional_make_pages'])) {
        check_admin_referer('cfasa_professional_make_pages_nonce');
        $pages = array(
            'start-program'=>'START Program',
            'specialized-services'=>'Specialized Services',
            'behavioural-developmental-supports'=>'Behavioural & Developmental Supports',
        );
        $created=0; $skipped=0; $conflicts=array();
        global $wpdb;
        foreach ($pages as $slug=>$title) {
            $existing = get_page_by_path('programs-services/professional-services/'.$slug, OBJECT, 'page');
            if ($existing) { $skipped++; continue; }
            // Avoid duplicating a page previously made under a different parent.
            $other = $wpdb->get_var($wpdb->prepare("SELECT ID FROM {$wpdb->posts} WHERE post_type='page' AND post_status NOT IN ('trash','auto-draft') AND post_name=%s LIMIT 1",$slug));
            if ($other) { $conflicts[] = $title; continue; }
            $id = wp_insert_post(array('post_type'=>'page','post_title'=>$title,'post_name'=>$slug,'post_status'=>'publish','post_parent'=>$parent->ID), true);
            if (is_wp_error($id)) { $conflicts[] = $title; } else { $created++; }
        }
        echo '<div class="notice notice-info"><p>'.esc_html("Created {$created}; already existing {$skipped}; needs review ".count($conflicts)).'.</p></div>';
        if ($conflicts) { echo '<p>Check manually: '.esc_html(implode(', ',$conflicts)).'</p>'; }
    }
    echo '<form method="post">'; wp_nonce_field('cfasa_professional_make_pages_nonce'); submit_button('Create missing Professional Services pages','primary','cfasa_professional_make_pages'); echo '</form></div>';
}
