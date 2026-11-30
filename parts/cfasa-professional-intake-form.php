<?php
/** Shared hardcoded inquiry form for two Professional Services child pages. */
$selected = isset($args['service']) ? $args['service'] : 'Specialized Services';
$status = isset($_GET['cfasa_intake']) ? sanitize_key(wp_unslash($_GET['cfasa_intake'])) : '';
?>
<section class="psd-intake psd-shell" id="psd-intake" aria-labelledby="psd-intake-heading">
    <div class="psd-form-card">
        <h2 id="psd-intake-heading">Are you ready to start services at the Centre?</h2>
        <p>Please complete the few short questions below, and someone will contact you soon.</p>
        <?php if ($status === 'sent') : ?>
            <p class="psd-form-message psd-form-message--success" role="status">Thank you. Your enquiry was submitted. If you do not hear back, please call CFASA.</p>
        <?php elseif ($status === 'error') : ?>
            <p class="psd-form-message psd-form-message--error" role="alert">We couldn't send your enquiry. Please check the fields or email <a href="mailto:info@centreforautismab.ca">info@centreforautismab.ca</a>.</p>
        <?php endif; ?>
        <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" class="psd-intake-form">
            <input type="hidden" name="action" value="cfasa_professional_enquiry">
            <?php wp_nonce_field('cfasa_professional_enquiry','cfasa_professional_nonce'); ?>
            <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off" aria-hidden="true" class="psd-honeypot">
            <div class="psd-form-fields">
                <div class="psd-field-column">
                    <label>Full Name <input required name="full_name" type="text" autocomplete="name" maxlength="120" placeholder="Your full name"></label>
                    <label>Phone Number <input required name="phone" type="tel" autocomplete="tel" maxlength="40" placeholder="Your phone number"></label>
                    <label>Email Address <input required name="email" type="email" autocomplete="email" maxlength="150" placeholder="you@example.com"></label>
                    <label>Where are you located?
                        <select required name="location"><option value="">Please choose an option</option><option>Edmonton</option><option>Calgary</option><option>Other Alberta location</option></select>
                    </label>
                </div>
                <div class="psd-field-column">
                    <label>What program are you looking to register for?
                        <select required name="service">
                            <option value="Specialized Services" <?php selected($selected,'Specialized Services'); ?>>Specialized Services</option>
                            <option value="Behavioural &amp; Developmental Supports" <?php selected($selected,'Behavioural & Developmental Supports'); ?>>Behavioural &amp; Developmental Supports</option>
                        </select>
                    </label>
                    <label>Are you approved by FSCD for SS or BDS?
                        <select required name="fscd"><option value="">Please choose an option</option><option>Yes</option><option>No</option><option>Not sure</option><option>Prefer not to say</option></select>
                    </label>
                    <label>How old is your child? (optional) <input name="child_age" type="text" maxlength="30" placeholder="Age in years"></label>
                    <label>Are you currently with another service provider?
                        <select required name="other_provider"><option value="">Please choose an option</option><option>Yes</option><option>No</option><option>Not sure</option><option>Prefer not to say</option></select>
                    </label>
                </div>
            </div>
            <p class="psd-form-privacy">This form sends an enquiry to the website administrator by email. Please do not enter medical details or sensitive documents. For urgent or private concerns, call <a href="tel:+17804886600">780-488-6600</a>.</p>
            <button type="submit" class="psd-submit">Send Enquiry <span aria-hidden="true">→</span></button>
        </form>
    </div>
</section>
