<?php
/** CFASA About Us section integration. Does not alter other theme pages. */
if (!defined('ABSPATH')) { exit; }

if (!function_exists('cfasa_about_parent_page')) {
    function cfasa_about_parent_page() {
        foreach (array('about', 'about-us') as $slug) {
            $page = get_page_by_path($slug, OBJECT, 'page');
            if ($page instanceof WP_Post) return $page;
        }
        return null;
    }
}
if (!function_exists('cfasa_about_page')) {
    function cfasa_about_page($slug = '') {
        if ($slug === '') return cfasa_about_parent_page();
        $parent = cfasa_about_parent_page();
        if ($parent) {
            $p = get_page_by_path($parent->post_name . '/' . $slug, OBJECT, 'page');
            if ($p instanceof WP_Post) return $p;
        }
        return get_page_by_path($slug, OBJECT, 'page');
    }
}
if (!function_exists('cfasa_about_url')) {
    function cfasa_about_url($slug = '') {
        $p = cfasa_about_page($slug);
        if ($p instanceof WP_Post) return get_permalink($p);
        $parent = cfasa_about_parent_page();
        $prefix = $parent ? get_permalink($parent) : home_url('/about/');
        return $slug === '' ? $prefix : trailingslashit($prefix) . trailingslashit($slug);
    }
}
if (!function_exists('cfasa_about_asset')) {
    function cfasa_about_asset($filename) {
        return get_stylesheet_directory_uri() . '/img/' . implode('/', array_map('rawurlencode', explode('/', $filename)));
    }
}
if (!function_exists('cfasa_about_field_image_url')) {
    function cfasa_about_field_image_url($field, $post_id = false) {
        if (!function_exists('get_field')) return '';
        $image = get_field($field, $post_id);
        if (is_array($image)) return !empty($image['url']) ? $image['url'] : '';
        if (is_numeric($image)) return wp_get_attachment_image_url((int)$image, 'large') ?: '';
        return is_string($image) ? $image : '';
    }
}
add_action('wp_enqueue_scripts', function () {
    $slugs = array('about','about-us','our-accreditation','our-commitments','our-people','our-supporters','our-stories','reports','meet-sam');
    if (!is_page($slugs) && !is_singular(array('our-story','our-people'))) return;
    $relative = '/css/cfasa-about.css';
    $file = get_stylesheet_directory() . $relative;
    if (!file_exists($file)) return;
    wp_enqueue_style('cfasa-about', get_stylesheet_directory_uri() . $relative, array('centre-autism-style'), (string)filemtime($file));
}, 30);

// Dynamic Reports and additional Story fields. Safe to include on all requests.
$about_dynamic = __DIR__ . '/cfasa-about-dynamic.php';
if (file_exists($about_dynamic)) require_once $about_dynamic;
