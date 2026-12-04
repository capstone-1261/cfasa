<?php
/** CFASA About Us dynamic content: reuses ACF-registered our-people, our-story, supporter and partner CPTs. */
if (!defined('ABSPATH')) exit;

add_action('init', function () {
    if (post_type_exists('cfasa-report')) return;
    register_post_type('cfasa-report', array(
        'labels' => array('name'=>'CFASA Reports', 'singular_name'=>'CFASA Report',
            'add_new_item'=>'Add CFASA Report', 'edit_item'=>'Edit CFASA Report'),
        'public'=>false, 'show_ui'=>true, 'show_in_menu'=>true, 'show_in_rest'=>true,
        'menu_icon'=>'dashicons-media-document', 'supports'=>array('title','revisions'),
        'capability_type'=>'post', 'map_meta_cap'=>true,
    ));
}, 20);

add_action('acf/init', function () {
    if (!function_exists('acf_add_local_field_group')) return;
    acf_add_local_field_group(array(
        'key'=>'group_cfasa_reports_extra', 'title'=>'Report Document',
        'fields'=>array(
            array('key'=>'field_cfasa_report_year','label'=>'Report Year','name'=>'cfasa_report_year','type'=>'number','required'=>1,'min'=>2000,'max'=>2100,'step'=>1,'instructions'=>'Fiscal/reporting year shown on the Reports page.'),
            array('key'=>'field_cfasa_report_kind','label'=>'Document Category','name'=>'cfasa_report_kind','type'=>'select','choices'=>array('impact'=>'Impact Report','annual'=>'Annual Report','financial'=>'Financial Statement','strategic'=>'Strategic Plan'),'required'=>1,'default_value'=>'impact'),
            array('key'=>'field_cfasa_report_file','label'=>'PDF from Media Library','name'=>'cfasa_report_file','type'=>'file','return_format'=>'id','mime_types'=>'pdf','instructions'=>'Optional: uploaded PDF takes priority over the URL below.'),
            array('key'=>'field_cfasa_report_url','label'=>'External PDF URL','name'=>'cfasa_report_url','type'=>'url','instructions'=>'Used when no Media Library PDF is selected.'),
            array('key'=>'field_cfasa_report_note','label'=>'Editorial Note (optional)','name'=>'cfasa_report_note','type'=>'text'),
        ),
        'location'=>array(array(array('param'=>'post_type','operator'=>'==','value'=>'cfasa-report'))),
        'position'=>'normal', 'style'=>'default', 'label_placement'=>'top',
    ));
    acf_add_local_field_group(array(
        'key'=>'group_cfasa_story_extra','title'=>'Story Publishing Details',
        'fields'=>array(
            array('key'=>'field_cfasa_story_source_url','label'=>'Original Article URL (optional)','name'=>'cfasa_story_source_url','type'=>'url',
                'instructions'=>'Link to the existing full story while the full article is being migrated.'),
            array('key'=>'field_cfasa_story_teaser','label'=>'Card Summary (optional)','name'=>'cfasa_story_teaser','type'=>'textarea','rows'=>3),
        ),
        'location'=>array(array(array('param'=>'post_type','operator'=>'==','value'=>'our-story'))),
        'position'=>'normal', 'style'=>'default',
    ));
});

if (!function_exists('cfasa_report_document_url')) {
    function cfasa_report_document_url($post_id) {
        if (function_exists('get_field')) {
            $file = get_field('cfasa_report_file', $post_id);
            if (is_array($file) && !empty($file['url'])) return esc_url_raw($file['url']);
            if (is_numeric($file) && $file) { $url = wp_get_attachment_url((int)$file); if ($url) return esc_url_raw($url); }
            $url = get_field('cfasa_report_url', $post_id);
            if (is_string($url) && $url) return esc_url_raw($url);
        }
        return esc_url_raw(get_post_meta($post_id, 'cfasa_report_url', true));
    }
}

