<?php
/** One-time admin tool. Creates four WordPress child pages so WordPress can load the hardcoded templates.
 * Run via Tools -> Create Summer Program Pages, then remove this require and delete this file.
 * Idempotent, never changes existing pages or content.
 */
if (!defined('ABSPATH')) { exit; }
add_action('admin_menu', function () {
    add_management_page('Create Summer Program Pages','Create Summer Program Pages','manage_options','cfasa-summer-pages','cfasa_summer_setup_screen');
});
function cfasa_summer_setup_screen() {
    if (!current_user_can('manage_options')) { wp_die('You do not have permission to run this setup.'); }
    echo '<div class="wrap"><h1>Create Summer Program Pages</h1><p>This creates only the four missing Summer Programming child pages. It does not change other content or register CPTs.</p>';
    if (isset($_POST['cfasa_create_summer_pages'])) {
        check_admin_referer('cfasa_create_summer_pages');
        $root = get_page_by_path('programs-services', OBJECT, 'page');
        $parent = get_page_by_path('programs-services/summer-programming', OBJECT, 'page');
        if (!$root || !$parent || (int)$parent->post_parent !== (int)$root->ID) {
            echo '<div class="notice notice-error"><p>First make sure Programs &amp; Services and its child Summer Programming exist and have the correct parent relationship. Nothing was created.</p></div>';
        } else {
            $pages = array(
              'little-aces-summer-respite' => 'Little Aces Summer Respite',
              'junior-ace-summer-respite' => 'Junior Ace Summer Respite',
              'senior-ace-summer-respite' => 'Senior Ace Summer Respite',
              'teen-summer-programming-respite' => 'Teen Summer Programming (Respite)',
            );
            $created=0; $skipped=0; $warnings=array();
            foreach ($pages as $slug=>$title) {
                $full_path='programs-services/summer-programming/'.$slug;
                if (get_page_by_path($full_path, OBJECT, 'page')) { $skipped++; continue; }
                // Do not duplicate an existing page with the exact slug elsewhere.
                $existing=get_posts(array('post_type'=>'page','post_status'=>'any','name'=>$slug,'posts_per_page'=>1));
                if ($existing) { $warnings[]=$title.' already exists at a different location; set its parent to Summer Programming manually.'; continue; }
                $id=wp_insert_post(array('post_type'=>'page','post_title'=>$title,'post_name'=>$slug,'post_parent'=>$parent->ID,'post_status'=>'publish','post_content'=>''),true);
                if (is_wp_error($id)) $warnings[]=$title.': '.$id->get_error_message();
                elseif (!$id) $warnings[]=$title.': WordPress returned no page ID.';
                else $created++;
            }
            echo '<div class="notice notice-success"><p>'.esc_html("Created {$created} page(s). Skipped {$skipped} already existing.").'</p></div>';
            foreach ($warnings as $message) echo '<div class="notice notice-warning"><p>'.esc_html($message).'</p></div>';
        }
    }
    echo '<form method="post">'; wp_nonce_field('cfasa_create_summer_pages');
    submit_button('Create four missing Summer Program Pages', 'primary', 'cfasa_create_summer_pages');
    echo '</form><p>After the pages are created, remove the temporary require_once line and delete this importer file. Your normal PHP and CSS pages will continue to work.</p></div>';
}
