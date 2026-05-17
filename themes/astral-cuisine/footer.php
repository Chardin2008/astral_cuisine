<?php
/**
 * Site footer.
 *
 * @package AstralCuisine
 */
$public_email = astral_cuisine_public_email();
?>
</main>
<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <?php get_template_part('template-parts/site-logo'); ?>
            <p><?php echo esc_html(astral_cuisine_landing('footer_text')); ?></p>
        </div>
        <nav class="footer-nav" aria-label="<?php esc_attr_e('Navigation footer', 'astral-cuisine'); ?>">
            <?php astral_cuisine_anchor_menu(); ?>
        </nav>
        <address class="footer-contact">
            <a href="mailto:<?php echo esc_attr($public_email); ?>"><?php echo esc_html($public_email); ?></a>
            <a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', astral_cuisine_option('contact_phone', '+33 1 84 80 00 00'))); ?>"><?php echo esc_html(astral_cuisine_option('contact_phone', '+33 1 84 80 00 00')); ?></a>
            <span><?php echo esc_html(astral_cuisine_option('contact_city', 'France')); ?></span>
        </address>
        <div class="footer-socials">
            <a href="<?php echo esc_url(astral_cuisine_option('instagram_url', '#')); ?>">Instagram</a>
            <a href="<?php echo esc_url(astral_cuisine_option('pinterest_url', '#')); ?>">Pinterest</a>
            <a href="<?php echo esc_url(home_url('/mentions-legales/')); ?>">Mentions legales</a>
        </div>
    </div>
    <div class="footer-bottom">
        <span>&copy; <?php echo esc_html(date_i18n('Y')); ?> Astral Cuisine. Tous droits reserves.</span>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
