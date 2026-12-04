<?php
/**
 * Presentation-only helpers for CFASA's existing Our Stories custom post type.
 * No CPT, ACF fields, loader hooks, or database changes.
 */
if (!defined('ABSPATH')) { exit; }

if (!function_exists('cfasa_story_photo_url')) {
    function cfasa_story_photo_url($post_id) {
        $post_id = (int) $post_id;
        $slug = (string) get_post_field('post_name', $post_id);

        // These are intentionally unique, story-specific photographs. In
        // particular Paul and Lucas use the exact photos supplied by the team.
        $known = array(
            'pauls-story' => 'about-story-covers/paul-photo.jpg',
            'lucass-story' => 'about-story-covers/lucas-photo.jpg',
            'kikis-story' => 'about-story-covers/kiki-photo.jpg',
            'meet-jordan' => 'Jordan-Photo-300x300.png',
            'meet-sam' => 'sam.jpg',
            'remembering-sandra-montoya-logan' => 'sandra-montoya-logan.jpg',
            'chriss-story' => 'chris-participant-story.jpg',
            'adams-story' => 'adam-participant-story.jpg',
        );
        if (isset($known[$slug]) && is_file(get_stylesheet_directory() . '/img/' . $known[$slug])) {
            return get_stylesheet_directory_uri() . '/img/' . implode('/', array_map('rawurlencode', explode('/', $known[$slug])));
        }

        // These two historical entries were originally imported without an
        // accurate cover. Prefer their own article photo over a generic ACF
        // thumbnail that might have been reused for another story.
        if (in_array($slug, array('annies-story', 'conners-story', 'connors-story'), true)) {
            $content = (string)get_post_field('post_content', $post_id);
            if (preg_match('~<img\b[^>]*\bsrc=["\']([^"\']+)["\']~i', $content, $match)) {
                return esc_url_raw(html_entity_decode($match[1], ENT_QUOTES, 'UTF-8'));
            }
            $fallback = ($slug === 'annies-story') ? 'annies-story.png' : 'conners-story.png';
            if (is_file(get_stylesheet_directory() . '/img/about-story-covers/' . $fallback)) {
                return get_stylesheet_directory_uri() . '/img/about-story-covers/' . $fallback;
            }
        }
        // For future stories, admins can change the picture in ACF or by
        // setting the Featured Image. The first inline image is a last fallback.
        if (function_exists('get_field')) {
            foreach (array('story_cover_image', 'author_image') as $field) {
                $image = get_field($field, $post_id);
                if (is_array($image) && !empty($image['url'])) return esc_url_raw($image['url']);
                if (is_numeric($image) && wp_get_attachment_image_url((int)$image,'large')) {
                    return wp_get_attachment_image_url((int)$image, 'large');
                }
                if (is_string($image) && filter_var($image, FILTER_VALIDATE_URL)) return esc_url_raw($image);
            }
        }
        if (has_post_thumbnail($post_id)) {
            $url = get_the_post_thumbnail_url($post_id, 'large');
            if ($url) return $url;
        }
        $content = (string)get_post_field('post_content', $post_id);
        if (preg_match('~<img\b[^>]*\bsrc=["\']([^"\']+)["\']~i', $content, $match)) {
            return esc_url_raw(html_entity_decode($match[1], ENT_QUOTES, 'UTF-8'));
        }
        return '';
    }
}

if (!function_exists('cfasa_story_clean_display_html')) {
    function cfasa_story_clean_display_html($html, $story_title) {
        // Clean ONLY the rendered HTML; the full editable source remains in
        // WordPress. One featured image is handled by the shared template.
        if (!class_exists('DOMDocument')) {
            $html = preg_replace('~<figure\b[^>]*>.*?</figure>~is', '', $html);
            $html = preg_replace('~<img\b[^>]*>~i', '', $html);
            $html = preg_replace('~<p\b[^>]*>\s*</p>~i', '', $html);
            $html = preg_replace('~<h[12]\b[^>]*>\s*' . preg_quote($story_title, '~') . '\s*</h[12]>~iu', '', $html);
            return $html;
        }
        $doc = new DOMDocument('1.0', 'UTF-8');
        $old = libxml_use_internal_errors(true);
        $ok = $doc->loadHTML('<?xml encoding="utf-8"?><div id="cfasa-story-content-root">' . $html . '</div>', LIBXML_NONET | LIBXML_NOWARNING | LIBXML_NOERROR);
        libxml_clear_errors();
        libxml_use_internal_errors($old);
        if (!$ok) return $html;
        $xpath = new DOMXPath($doc);
        $root = $xpath->query('//*[@id="cfasa-story-content-root"]')->item(0);
        if (!$root) return $html;

        // Remove decorative / inline images, but keep every story paragraph,
        // subheading, quotation and link. No duplicate or tiled photos.
        $figures = array();
        foreach ($xpath->query('.//figure | .//*[contains(concat(" ",normalize-space(@class)," ")," wp-block-gallery ")]', $root) as $node) {
            $figures[] = $node;
        }
        foreach ($figures as $node) if ($node->parentNode) $node->parentNode->removeChild($node);
        $imgs = array();
        foreach ($xpath->query('.//img', $root) as $img) $imgs[] = $img;
        foreach ($imgs as $img) {
            if (!$img->parentNode) continue;
            $parent = $img->parentNode;
            if (strtolower($parent->nodeName)==='a' && trim($parent->textContent)==='') {
                $parent->parentNode->removeChild($parent);
            } else {
                $parent->removeChild($img);
            }
        }
        // Imported articles sometimes repeat the story title several times.
        // The shared hero already provides the accessible H1, so remove those
        // exact duplicate headings, including when they are in nested divs.
        $duplicates = array();
        foreach ($xpath->query('.//h1 | .//h2 | .//h3', $root) as $heading) {
            if (sanitize_title($heading->textContent) === sanitize_title($story_title)) {
                $duplicates[] = $heading;
            }
        }
        foreach ($duplicates as $heading) {
            if ($heading->parentNode) $heading->parentNode->removeChild($heading);
        }
        // Strip empty p and orphaned photo containers left by the importer.
        $empties=array();
        foreach ($xpath->query('.//p | .//figure | .//div[contains(@class,"wp-block-image")]', $root) as $node) {
            if (trim($node->textContent)==='' && !$node->getElementsByTagName('iframe')->length) $empties[]=$node;
        }
        foreach ($empties as $node) if ($node->parentNode) $node->parentNode->removeChild($node);
        $result='';
        foreach ($root->childNodes as $node) $result.=$doc->saveHTML($node);
        return $result;
    }
}
