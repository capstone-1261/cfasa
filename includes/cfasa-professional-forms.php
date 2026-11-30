<?php
/**
 * Enquiry intake only — Specialized Services + Behavioural & Developmental Supports.
 * No database storage of personal information. Sends email via WordPress wp_mail().
 * For public launch, CFASA must configure reliable email delivery, privacy notices,
 * spam protection, and review the questions/consent language with their team.
 */
if (!defined('ABSPATH')) { exit; }

function cfasa_professional_form_submit() {
    $fallback = home_url('/programs-services/professional-services/');
    $back = wp_validate_redirect(wp_get_referer(), $fallback);
    $redirect = function ($status) use ($back) {
        wp_safe_redirect(add_query_arg('cfasa_intake', $status, remove_query_arg('cfasa_intake', $back)) . '#psd-intake');
        exit;
    };

    if (strtoupper($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { $redirect('error'); }
    if (!isset($_POST['cfasa_professional_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['cfasa_professional_nonce'])), 'cfasa_professional_enquiry')) {
        $redirect('error');
    }
    // Honeypot, left empty by humans and screen readers (hidden field).
    if (!empty($_POST['website_url'])) { $redirect('error'); }

    $fields = array();
    foreach (array('full_name','phone','email','location','service','fscd','child_age','other_provider') as $key) {
        $fields[$key] = sanitize_text_field(wp_unslash($_POST[$key] ?? ''));
    }
    $fields['email'] = sanitize_email($fields['email']);
    $valid_location = array('Edmonton','Calgary','Other Alberta location');
    $valid_service  = array('Specialized Services','Behavioural & Developmental Supports');
    $valid_answer   = array('Yes','No','Not sure','Prefer not to say');
    if (!$fields['full_name'] || !$fields['phone'] || !is_email($fields['email']) ||
        !in_array($fields['service'],$valid_service,true) ||
        !in_array($fields['location'],$valid_location,true) ||
        !in_array($fields['fscd'],$valid_answer,true) ||
        !in_array($fields['other_provider'],$valid_answer,true)) {
        $redirect('error');
    }
    // Intentionally avoid child names, diagnoses, medical records or detailed stories by email.
    $message = "New Professional Services website enquiry\n\n";
    foreach (array('full_name'=>'Full name','phone'=>'Phone','email'=>'Email','location'=>'Location','service'=>'Requested service','fscd'=>'FSCD approved','child_age'=>'Child age','other_provider'=>'Other provider') as $key=>$label) {
        $message .= $label . ': ' . $fields[$key] . "\n";
    }
    $subject = 'CFASA Website Enquiry: ' . $fields['service'];
    // Use this WordPress installation's administration email (safe for local testing).
    // CFASA can configure the approved intake inbox before launch.
    $recipient = sanitize_email(get_option('admin_email'));
    $sent = is_email($recipient) ? wp_mail($recipient, $subject, $message,
        array('Reply-To: ' . $fields['email'], 'Content-Type: text/plain; charset=UTF-8')) : false;
    $redirect($sent ? 'sent' : 'error');
}
add_action('admin_post_cfasa_professional_enquiry','cfasa_professional_form_submit');
add_action('admin_post_nopriv_cfasa_professional_enquiry','cfasa_professional_form_submit');
