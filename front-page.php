<?php
/**
 * The front page template file
 * 
 * This template is used for the static front page when set in Settings > Reading.
 * It displays the complete landing page with all sections.
 * 
 * @package Modern_Real_Estate_Landing
 */

get_header(); ?>

<!-- Hero Section -->
<section id="hero" class="hero" style="background-image: url('<?php echo esc_url(mrl_get_hero_bg_url()); ?>');">
    <div class="container">
        <div class="hero-content">
            <div class="badge">
                <?php bloginfo('name'); ?> • <?php esc_html_e('Local Experts', 'modern-real-estate-landing'); ?>
            </div>
            
            <h1><?php echo esc_html(get_theme_mod('mrl_hero_title', 'Find Your Dream Home Today')); ?></h1>
            
            <p class="lead">
                <?php echo esc_html(get_theme_mod('mrl_hero_sub', 'Discover premium properties with our expert team. We make buying and selling homes simple, fast, and stress-free.')); ?>
            </p>
            
            <div class="hero-actions">
                <a href="<?php echo esc_url(get_theme_mod('mrl_cta_link', '#lead-form')); ?>" class="btn btn-primary">
                    <?php echo esc_html(get_theme_mod('mrl_cta_text', 'Get Started Today')); ?>
                </a>
                <a href="#listings" class="btn btn-outline">
                    <?php esc_html_e('See Featured Listings', 'modern-real-estate-landing'); ?>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="section">
    <div class="container">
        <div class="section-header">
            <h2><?php esc_html_e('Why Choose Us', 'modern-real-estate-landing'); ?></h2>
            <p class="lead"><?php esc_html_e('We provide exceptional service with cutting-edge technology to make your real estate journey seamless.', 'modern-real-estate-landing'); ?></p>
        </div>
        
        <div class="grid grid-3">
            <div class="card">
                <h3><?php esc_html_e('Curated Listings', 'modern-real-estate-landing'); ?></h3>
                <p><?php esc_html_e('Hand-picked properties that match your exact needs and budget. No time wasted on irrelevant options.', 'modern-real-estate-landing'); ?></p>
            </div>
            
            <div class="card">
                <h3><?php esc_html_e('Instant Tours', 'modern-real-estate-landing'); ?></h3>
                <p><?php esc_html_e('Schedule virtual or in-person tours instantly. See your potential new home within 24 hours.', 'modern-real-estate-landing'); ?></p>
            </div>
            
            <div class="card">
                <h3><?php esc_html_e('Smart Valuations', 'modern-real-estate-landing'); ?></h3>
                <p><?php esc_html_e('Get accurate property valuations using advanced market analysis and local expertise.', 'modern-real-estate-landing'); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- KPIs Section -->
<section class="section" style="background-color: var(--mrl-light);">
    <div class="container">
        <div class="grid grid-3">
            <div class="kpi">
                <span class="kpi-number">250+</span>
                <span class="kpi-label"><?php esc_html_e('Homes Sold Last Year', 'modern-real-estate-landing'); ?></span>
            </div>
            
            <div class="kpi">
                <span class="kpi-number">98%</span>
                <span class="kpi-label"><?php esc_html_e('List-to-Sale Ratio', 'modern-real-estate-landing'); ?></span>
            </div>
            
            <div class="kpi">
                <span class="kpi-number">4.9★</span>
                <span class="kpi-label"><?php esc_html_e('Average Rating', 'modern-real-estate-landing'); ?></span>
            </div>
        </div>
    </div>
</section>

<!-- Featured Listings Section -->
<section id="listings" class="section">
    <div class="container">
        <div class="section-header">
            <h2><?php esc_html_e('Featured Listings', 'modern-real-estate-landing'); ?></h2>
            <p class="lead"><?php esc_html_e('Discover our hand-picked selection of premium properties available now.', 'modern-real-estate-landing'); ?></p>
        </div>
        
        <?php 
        $listings = mrl_get_featured_listings(3);
        if ($listings->have_posts()) : 
        ?>
            <div class="listings-grid">
                <?php while ($listings->have_posts()) : $listings->the_post(); ?>
                    <div class="listing-card">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('large', array('class' => 'listing-image', 'alt' => get_the_title())); ?>
                        <?php endif; ?>
                        
                        <div class="listing-content">
                            <h3 class="listing-title"><?php the_title(); ?></h3>
                            
                            <div class="listing-excerpt">
                                <?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?>
                            </div>
                            
                            <div class="listing-meta">
                                <span class="listing-date"><?php echo get_the_date(); ?></span>
                                <a href="#lead-form" class="btn btn-primary">
                                    <?php esc_html_e('Book a Tour', 'modern-real-estate-landing'); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            <?php wp_reset_postdata(); ?>
        <?php else : ?>
            <div class="section-header">
                <p class="lead"><?php esc_html_e('No listings available at the moment. Please check back soon or contact us directly.', 'modern-real-estate-landing'); ?></p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Lead Form Section -->
<section id="lead-form" class="section" style="background-color: var(--mrl-light);">
    <div class="container">
        <div class="section-header">
            <h2><?php esc_html_e('Ready to Get Started?', 'modern-real-estate-landing'); ?></h2>
            <p class="lead"><?php esc_html_e('Contact us today and let our experts help you find your perfect home or sell your property for the best price.', 'modern-real-estate-landing'); ?></p>
        </div>
        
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
    </div>
</section>

<?php get_footer(); ?>