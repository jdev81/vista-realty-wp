</main><!-- #main -->

<footer class="footer" role="contentinfo">
    <div class="container">
        <div class="footer-content">
            <div class="footer-info">
                <p>&copy; <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?>. <?php esc_html_e('All rights reserved.', 'modern-real-estate-landing'); ?></p>
            </div>
            
            <?php 
            $phone = get_theme_mod('mrl_phone', '(555) 123-4567');
            if ($phone) : 
            ?>
                <div class="footer-contact">
                    <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>" class="footer-phone">
                        <?php echo esc_html($phone); ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>