<?php
/**
 * Lead Form Template Part
 * 
 * This template part can be included anywhere you need the lead capture form.
 * Usage: get_template_part('template-parts/lead-form');
 * 
 * @package Modern_Real_Estate_Landing
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}
?>

<?php mrl_show_success_message(); ?>

<form class="form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
    <?php wp_nonce_field('mrl_lead', 'mrl_nonce'); ?>
    <input type="hidden" name="action" value="mrl_lead_submit">
    
    <div class="form-row">
        <div class="form-group">
            <label for="name" class="form-label">
                <?php esc_html_e('Full Name', 'modern-real-estate-landing'); ?> <span style="color: var(--mrl-primary);">*</span>
            </label>
            <input type="text" id="name" name="name" class="form-input" required 
                   placeholder="<?php esc_attr_e('Enter your full name', 'modern-real-estate-landing'); ?>">
        </div>
        
        <div class="form-group">
            <label for="email" class="form-label">
                <?php esc_html_e('Email Address', 'modern-real-estate-landing'); ?> <span style="color: var(--mrl-primary);">*</span>
            </label>
            <input type="email" id="email" name="email" class="form-input" required 
                   placeholder="<?php esc_attr_e('Enter your email address', 'modern-real-estate-landing'); ?>">
        </div>
    </div>
    
    <div class="form-row">
        <div class="form-group">
            <label for="phone" class="form-label">
                <?php esc_html_e('Phone Number', 'modern-real-estate-landing'); ?>
            </label>
            <input type="tel" id="phone" name="phone" class="form-input" 
                   placeholder="<?php esc_attr_e('Enter your phone number', 'modern-real-estate-landing'); ?>">
        </div>
        
        <div class="form-group">
            <label for="interest" class="form-label">
                <?php esc_html_e('I\'m Interested In', 'modern-real-estate-landing'); ?>
            </label>
            <select id="interest" name="interest" class="form-select">
                <option value=""><?php esc_html_e('Select an option', 'modern-real-estate-landing'); ?></option>
                <option value="buying"><?php esc_html_e('Buying a Home', 'modern-real-estate-landing'); ?></option>
                <option value="selling"><?php esc_html_e('Selling a Home', 'modern-real-estate-landing'); ?></option>
                <option value="both"><?php esc_html_e('Both Buying & Selling', 'modern-real-estate-landing'); ?></option>
            </select>
        </div>
    </div>
    
    <div class="form-group">
        <label for="message" class="form-label">
            <?php esc_html_e('Message', 'modern-real-estate-landing'); ?>
        </label>
        <textarea id="message" name="message" class="form-textarea" rows="4" 
                  placeholder="<?php esc_attr_e('Tell us about your needs, timeline, or any questions you have...', 'modern-real-estate-landing'); ?>"></textarea>
    </div>
    
    <div class="form-group">
        <button type="submit" class="btn btn-primary" style="width: 100%;">
            <?php esc_html_e('Send Message', 'modern-real-estate-landing'); ?>
        </button>
    </div>
    
    <p class="small" style="text-align: center; margin-top: 1rem;">
        <?php esc_html_e('By submitting this form, you agree to be contacted by our team. We respect your privacy and will never share your information.', 'modern-real-estate-landing'); ?>
    </p>
</form>