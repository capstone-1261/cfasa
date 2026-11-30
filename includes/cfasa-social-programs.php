<?php
/**
 * Social program single-page integration for CFASA's EXISTING ACF post type "program".
 * No duplicate register_post_type() calls; never modifies the team's Events CPT.
 * Loaded through includes/cfasa-ps-core.php (already required by functions.php).
 */
if (!defined('ABSPATH')) { exit; }

function cfasa_social_program_fields() {
    if (!function_exists('acf_add_local_field_group')) { return; }
    $specs = array(
        array('social_program_subheading', 'About section heading', 'text'),
        array('social_program_intro', 'About the programme', 'textarea'),
        array('social_program_items', 'Activities / projects (one per line)', 'textarea'),
        array('social_program_extra', 'Additional information', 'textarea'),
        array('social_program_dates', 'Dates (one line per row)', 'textarea'),
        array('social_program_times', 'Times (one line per row)', 'textarea'),
        array('social_program_cost', 'Cost', 'textarea'),
        array('social_program_venue', 'Location / venue', 'textarea'),
        array('social_program_notes', 'Important notes', 'textarea'),
        array('social_program_image_filename', 'Existing img/ filename (fallback hero)', 'text'),
        array('social_program_status', 'Registration status', 'select'),
        array('social_program_waitlist_url', 'Waitlist URL (optional)', 'url'),
    );
    $fields = array();
    foreach ($specs as $n => $spec) {
        $field = array(
            'key' => 'field_cfasa_social_' . $n,
            'label' => $spec[1],
            'name' => $spec[0],
            'type' => $spec[2],
            'required' => 0,
        );
        if ($spec[2] === 'textarea') {
            $field['rows'] = ($spec[0] === 'social_program_intro') ? 7 : 4;
            $field['new_lines'] = '';
        }
        if ($spec[0] === 'social_program_status') {
            $field['choices'] = array(
                'check' => 'Check availability',
                'open' => 'Open (requires valid registration link)',
                'sold_out' => 'Sold out',
                'waitlist' => 'Waitlist',
            );
            $field['default_value'] = 'check';
        }
        if ($spec[0] === 'social_program_image_filename') {
            $field['instructions'] = 'Uses the EXACT file name in theme/img/. If you choose Program Image in the existing field group, that image takes priority.';
        }
        $fields[] = $field;
    }
    acf_add_local_field_group(array(
        'key' => 'group_cfasa_social_program_details',
        'title' => 'Social Program — Detail Page',
        'fields' => $fields,
        'location' => array(array(array('param'=>'post_type','operator'=>'==','value'=>'program'))),
        'position' => 'normal',
        'style' => 'default',
        'active' => true,
    ));
}
add_action('acf/init', 'cfasa_social_program_fields');

function cfasa_social_program_meta($field, $post_id = 0) {
    $id = $post_id ?: get_the_ID();
    if (function_exists('get_field')) {
        $value = get_field($field, $id);
        if ($value !== false && $value !== null && $value !== '') { return $value; }
    }
    return get_post_meta($id, $field, true);
}

function cfasa_social_program_card_link($slug, $name) {
    $post = get_page_by_path($slug, OBJECT, 'program');
    if ($post && $post->post_status === 'publish') {
        return array('url'=>get_permalink($post), 'label'=>'View Program');
    }
    return array(
        'url'=>'mailto:info@centreforautismab.ca?subject=' . rawurlencode('Program enquiry: ' . $name),
        'label'=>'Ask About Program',
    );
}

function cfasa_social_detail_styles() {
    if (!is_singular('program')) { return; }
    $rel = '/css/cfasa-social-program-detail.css';
    $abs = get_stylesheet_directory() . $rel;
    wp_enqueue_style(
        'cfasa-social-program-detail',
        get_stylesheet_directory_uri() . $rel,
        array('centre-autism-style'),
        file_exists($abs) ? (string) filemtime($abs) : '1.0.0'
    );
}
add_action('wp_enqueue_scripts', 'cfasa_social_detail_styles', 25);

// The importer appears only while the optional PHP/JSON files remain on disk.
if (is_admin() && file_exists(__DIR__ . '/cfasa-social-importer.php')) {
    require_once __DIR__ . '/cfasa-social-importer.php';
}
