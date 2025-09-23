<?php
/**
 * Modern Real Estate Landing Theme Functions
 * 
 * @package Modern_Real_Estate_Landing
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme Setup
 */
function mrl_theme_setup() {
    // Add theme support for title tag
    add_theme_support('title-tag');
    
    // Add theme support for post thumbnails
    add_theme_support('post-thumbnails');
    
    // Add theme support for HTML5 markup
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ));
    
    // Register navigation menu
    register_nav_menus(array(
        'primary' => esc_html__('Primary Menu', 'modern-real-estate-landing'),
    ));
    
    // Add support for custom logo
    add_theme_support('custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ));
}
add_action('after_setup_theme', 'mrl_theme_setup');

/**
 * Enqueue Scripts and Styles
 */
function mrl_enqueue_assets() {
    // Enqueue main stylesheet
    wp_enqueue_style(
        'mrl-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'mrl_enqueue_assets');

/**
 * Customizer Settings
 */
function mrl_customize_register($wp_customize) {
    // Add Landing Page section
    $wp_customize->add_section('mrl_landing_page', array(
        'title'    => esc_html__('Landing Page', 'modern-real-estate-landing'),
        'priority' => 30,
    ));
    
    // Primary Color Setting
    $wp_customize->add_setting('mrl_primary_color', array(
        'default'           => '#1f6feb',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'mrl_primary_color', array(
        'label'    => esc_html__('Primary Color', 'modern-real-estate-landing'),
        'section'  => 'mrl_landing_page',
        'settings' => 'mrl_primary_color',
    )));
    
    // Phone Number Setting
    $wp_customize->add_setting('mrl_phone', array(
        'default'           => '(555) 123-4567',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('mrl_phone', array(
        'label'    => esc_html__('Phone Number', 'modern-real-estate-landing'),
        'section'  => 'mrl_landing_page',
        'type'     => 'text',
    ));
    
    // Hero Title Setting
    $wp_customize->add_setting('mrl_hero_title', array(
        'default'           => 'Find Your Dream Home Today',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('mrl_hero_title', array(
        'label'    => esc_html__('Hero Title', 'modern-real-estate-landing'),
        'section'  => 'mrl_landing_page',
        'type'     => 'text',
    ));
    
    // Hero Subtitle Setting
    $wp_customize->add_setting('mrl_hero_sub', array(
        'default'           => 'Discover premium properties with our expert team. We make buying and selling homes simple, fast, and stress-free.',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('mrl_hero_sub', array(
        'label'    => esc_html__('Hero Subtitle', 'modern-real-estate-landing'),
        'section'  => 'mrl_landing_page',
        'type'     => 'textarea',
    ));
    
    // Hero Background Image Setting
    $wp_customize->add_setting('mrl_hero_bg', array(
        'default'           => '',
        'sanitize_callback' => 'absint',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'mrl_hero_bg', array(
        'label'     => esc_html__('Hero Background Image', 'modern-real-estate-landing'),
        'section'   => 'mrl_landing_page',
        'mime_type' => 'image',
    )));
    
    // CTA Text Setting
    $wp_customize->add_setting('mrl_cta_text', array(
        'default'           => 'Get Started Today',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('mrl_cta_text', array(
        'label'    => esc_html__('CTA Button Text', 'modern-real-estate-landing'),
        'section'  => 'mrl_landing_page',
        'type'     => 'text',
    ));
    
    // CTA Link Setting
    $wp_customize->add_setting('mrl_cta_link', array(
        'default'           => '#lead-form',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('mrl_cta_link', array(
        'label'    => esc_html__('CTA Button Link', 'modern-real-estate-landing'),
        'section'  => 'mrl_landing_page',
        'type'     => 'url',
    ));
}
add_action('customize_register', 'mrl_customize_register');

/**
 * Output Custom CSS for Primary Color
 */
function mrl_custom_css() {
    $primary_color = get_theme_mod('mrl_primary_color', '#1f6feb');
    
    if ($primary_color !== '#1f6feb') {
        echo '<style type="text/css">';
        echo ':root { --mrl-primary: ' . esc_attr($primary_color) . '; }';
        echo '</style>';
    }
}
add_action('wp_head', 'mrl_custom_css');

/**
 * Lead Form Handler - For logged in users
 */
function mrl_handle_lead_submit() {
    // Verify nonce
    if (!isset($_POST['mrl_nonce']) || !wp_verify_nonce($_POST['mrl_nonce'], 'mrl_lead')) {
        wp_die(esc_html__('Security check failed. Please try again.', 'modern-real-estate-landing'));
    }
    
    // Sanitize form data
    $name = sanitize_text_field($_POST['name'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');
    $phone = sanitize_text_field($_POST['phone'] ?? '');
    $interest = sanitize_text_field($_POST['interest'] ?? '');
    $message = sanitize_textarea_field($_POST['message'] ?? '');
    
    // Validate required fields
    $errors = array();
    
    if (empty($name)) {
        $errors[] = 'Name is required.';
    }
    
    if (empty($email) || !is_email($email)) {
        $errors[] = 'Valid email is required.';
    }
    
    if (!empty($errors)) {
        wp_die(esc_html(implode(' ', $errors)));
    }
    
    // Prepare email content
    $admin_email = get_option('admin_email');
    $site_name = get_bloginfo('name');
    $subject = sprintf('[%s] New Lead Submission', $site_name);
    
    $email_content = "New lead submission from {$site_name}\n\n";
    $email_content .= "Name: {$name}\n";
    $email_content .= "Email: {$email}\n";
    $email_content .= "Phone: {$phone}\n";
    $email_content .= "Interest: {$interest}\n";
    $email_content .= "Message: {$message}\n\n";
    $email_content .= "Submitted on: " . current_time('mysql') . "\n";
    $email_content .= "IP Address: " . $_SERVER['REMOTE_ADDR'] . "\n";
    
    // Send email
    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $name . ' <' . $email . '>'
    );
    
    wp_mail($admin_email, $subject, $email_content, $headers);
    
    // Redirect with success message
    $redirect_url = wp_get_referer() ?: home_url();
    $redirect_url = add_query_arg('mrl', 'thanks', $redirect_url);
    $redirect_url .= '#thanks';
    
    wp_safe_redirect($redirect_url);
    exit;
}
add_action('admin_post_mrl_lead_submit', 'mrl_handle_lead_submit');
add_action('admin_post_nopriv_mrl_lead_submit', 'mrl_handle_lead_submit');

/**
 * Get Hero Background Image URL
 */
function mrl_get_hero_bg_url() {
    $hero_bg_id = get_theme_mod('mrl_hero_bg');
    if ($hero_bg_id) {
        return wp_get_attachment_image_url($hero_bg_id, 'full');
    }
    return '';
}

/**
 * Display Primary Navigation Menu
 */
function mrl_primary_nav() {
    if (has_nav_menu('primary')) {
        wp_nav_menu(array(
            'theme_location' => 'primary',
            'container'      => 'nav',
            'container_class' => 'primary-nav',
            'menu_class'     => '',
            'depth'          => 1,
            'fallback_cb'    => false,
        ));
    } else {
        // Fallback menu for demo purposes
        echo '<nav class="primary-nav">';
        echo '<ul>';
        echo '<li><a href="#hero">Home</a></li>';
        echo '<li><a href="#features">Features</a></li>';
        echo '<li><a href="#listings">Listings</a></li>';
        echo '<li><a href="#lead-form">Contact</a></li>';
        echo '</ul>';
        echo '</nav>';
    }
}

/**
 * Get Featured Listings (using Posts as placeholder)
 * 
 * Note: In a production environment, replace this with a custom post type
 * for listings or integrate with an IDX feed.
 */
function mrl_get_featured_listings($limit = 3) {
    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => $limit,
        'post_status'    => 'publish',
        'meta_query'     => array(
            array(
                'key'     => '_thumbnail_id',
                'compare' => 'EXISTS'
            )
        )
    );
    
    return new WP_Query($args);
}

/**
 * Display Success Message
 */
function mrl_show_success_message() {
    if (isset($_GET['mrl']) && $_GET['mrl'] === 'thanks') {
        echo '<div id="thanks" class="success-message">';
        echo '<h3>' . esc_html__('Thank You!', 'modern-real-estate-landing') . '</h3>';
        echo '<p>' . esc_html__('Your message has been sent successfully. We\'ll get back to you within 24 hours.', 'modern-real-estate-landing') . '</p>';
        echo '</div>';
    }
}

/**
 * Add custom body classes
 */
function mrl_body_classes($classes) {
    if (is_front_page()) {
        $classes[] = 'landing-page';
    }
    return $classes;
}
add_filter('body_class', 'mrl_body_classes');

/**
 * Disable WordPress admin bar for non-admin users on frontend
 */
function mrl_disable_admin_bar() {
    if (!current_user_can('administrator') && !is_admin()) {
        show_admin_bar(false);
    }
}
add_action('after_setup_theme', 'mrl_disable_admin_bar');

/**
 * Add theme support for Gutenberg wide alignment
 */
function mrl_gutenberg_support() {
    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');
}
add_action('after_setup_theme', 'mrl_gutenberg_support');

/**
 * Enqueue Google Fonts (optional - using system fonts by default)
 */
function mrl_google_fonts() {
    // Uncomment to add Google Fonts
    // wp_enqueue_style('mrl-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap', array(), null);
}
// add_action('wp_enqueue_scripts', 'mrl_google_fonts');