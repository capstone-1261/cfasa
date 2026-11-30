<?php
/** One-time, admin-only, NON-DESTRUCTIVE draft importer.
 * Add missing posts to the already-registered "program" CPT, never overwrite any existing post.
 * File can be deleted after import. No scheduled/background imports.
 */
if (!defined('ABSPATH')) { exit; }
function cfasa_social_import_menu() {
    if (current_user_can('manage_options')) {
        add_management_page('CFASA Social Program Drafts','CFASA Social Program Drafts','manage_options','cfasa-social-drafts','cfasa_social_import_admin');
    }
}
add_action('admin_menu','cfasa_social_import_menu');

function cfasa_social_import_admin() {
    if (!current_user_can('manage_options')) wp_die('Permission denied');
    echo '<div class="wrap"><h1>CFASA Social Program Drafts</h1>';
    echo '<p>This tool only <strong>creates missing Draft programs</strong> using the uploaded 2026 design sheet. It will not edit existing records or publish anything. It will not register another Custom Post Type.</p>';
    if (!post_type_exists('program')) {
       echo '<div class="notice notice-error"><p>The existing Programs post type is unavailable. Enable/sync the ACF Programs post type first.</p></div></div>';
       return;
    }
    if (isset($_POST['cfasa_social_import'])) {
        check_admin_referer('cfasa_social_import_drafts');
        $json = file_get_contents(__DIR__.'/social-programs-seed.json');
        $rows = json_decode($json,true);
        if (!is_array($rows)) { echo '<div class="notice notice-error"><p>Could not read social-programs-seed.json.</p></div></div>';return; }
        $created=0; $skipped=0; $errors=0;
        global $wpdb;
        foreach ($rows as $r) {
            $slug = sanitize_title($r['slug']);
            // Check both exact slug and exact title to avoid duplicates with previously entered posts.
            $existing = $wpdb->get_var($wpdb->prepare(
              "SELECT ID FROM {$wpdb->posts} WHERE post_type = %s AND post_status != 'trash' AND (post_name = %s OR post_title = %s) LIMIT 1",
              'program',$slug,$r['title']
            ));
            if ($existing) { $skipped++; continue; }
            $id = wp_insert_post(array(
              'post_type'=>'program', 'post_status'=>'draft', 'post_title'=>sanitize_text_field($r['title']),
              'post_name'=>$slug, 'post_excerpt'=>sanitize_text_field(wp_trim_words($r['intro'],25)),
              'post_content'=>sanitize_textarea_field($r['intro'])
            ),true);
            if (is_wp_error($id) || !$id) { $errors++; continue; }
            $created++;
            // Existing ACF group owned by the rest of the theme.
            $base = array(
              'program_name'=>$r['title'], 'short_description'=>wp_trim_words($r['intro'],30),
              'age_range'=>$r['ages'], 'location'=>'Edmonton',
              'contact_email'=>'info@centreforautismab.ca', 'contact_phone_number'=>'780-488-6600'
            );
            // ACF's current field keys, from this theme's existing acf-json/group_6ac3e720141b7.json.
            $acfkeys = array('program_name'=>'field_6ac3e720dacfe','short_description'=>'field_6ac3e7c9dacff',
              'age_range'=>'field_6ac3e7f2dad01','location'=>'field_6ac3e7fedad02',
              'contact_email'=>'field_6ac3e860dad05','contact_phone_number'=>'field_6ac3e86ddad06');
            foreach ($base as $key=>$value) {
                if (function_exists('update_field')) update_field($acfkeys[$key],$value,$id);
                else update_post_meta($id,$key,$value);
            }
            $fields = array(
              'social_program_subheading'=>$r['subheading'],
              'social_program_intro'=>$r['intro'],
              'social_program_items'=>$r['items'],
              'social_program_extra'=>$r['extra'],
              'social_program_dates'=>$r['dates'],
              'social_program_times'=>$r['times'],
              'social_program_cost'=>$r['cost'],
              'social_program_venue'=>$r['venue'],
              'social_program_notes'=>$r['notes'],
              'social_program_image_filename'=>$r['image'],
              'social_program_status'=>'check',
            );
            foreach ($fields as $key=>$value) {
                if (function_exists('update_field')) {
                    $keys=array_keys($fields);
                    $idx=array_search($key,$keys,true);
                    update_field('field_cfasa_social_'.$idx,$value,$id);
                } else update_post_meta($id,$key,$value);
            }
        }
        echo '<div class="notice notice-success"><p>'.esc_html("Created {$created} draft(s). Skipped {$skipped} existing. Errors: {$errors}.").'</p></div>';
    }
    echo '<form method="post">'; wp_nonce_field('cfasa_social_import_drafts');
    submit_button('Create missing social program drafts', 'primary','cfasa_social_import');
    echo '</form><p>After import: <a href="'.esc_url(admin_url('edit.php?post_type=program')).'">Programs → All Programs</a>. Edit every draft, confirm dates/prices/availability, add a valid registration URL, and Publish. Drafts never appear publicly.</p>';
    echo '<p><strong>Spotlight Drama</strong> is intentionally not imported: the hardcoded listing links directly to Citadel Theatre. <strong>Shop, Cook &amp; Learn</strong> is included from CFASA’s official program description.</p></div>';
}
