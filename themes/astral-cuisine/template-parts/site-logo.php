<?php
/**
 * Logo template.
 *
 * @package AstralCuisine
 */
?>
<a class="site-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('Astral Cuisine - Accueil', 'astral-cuisine'); ?>">
    <?php
    $custom_logo_id = get_theme_mod('custom_logo');
    if ($custom_logo_id) {
        echo wp_get_attachment_image($custom_logo_id, 'full', false, array(
            'alt' => get_bloginfo('name'),
        ));
    } else {
        ?>
        <img src="<?php echo astral_cuisine_asset('img/logo.svg'); ?>" width="310" height="74" alt="<?php esc_attr_e('Astral Cuisine', 'astral-cuisine'); ?>">
        <?php
    }
    ?>
</a>
