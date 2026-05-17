<?php
/**
 * Site header.
 *
 * @package AstralCuisine
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="manifest" href="<?php echo esc_url(get_theme_file_uri('site.webmanifest')); ?>">
    <link rel="icon" type="image/svg+xml" href="<?php echo esc_url(get_theme_file_uri('assets/img/favicon.svg')); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="orbital-loader" aria-hidden="true">
    <div class="loader-mark">
        <svg viewBox="0 0 180 180" role="img" focusable="false">
            <circle class="loader-dot dot-1" cx="54" cy="52" r="4" />
            <circle class="loader-dot dot-2" cx="125" cy="45" r="3" />
            <circle class="loader-dot dot-3" cx="144" cy="101" r="4" />
            <circle class="loader-dot dot-4" cx="76" cy="138" r="3" />
            <ellipse class="loader-orbit" cx="90" cy="92" rx="58" ry="30" />
            <rect class="loader-island" x="55" y="76" width="70" height="30" rx="15" />
            <path class="loader-light" d="M48 92h84" />
            <text class="loader-monogram" x="90" y="99" text-anchor="middle">AC</text>
        </svg>
        <strong><?php echo esc_html(astral_cuisine_landing('loader_brand')); ?></strong>
        <span><?php echo esc_html(astral_cuisine_landing('loader_subtitle')); ?></span>
    </div>
</div>
<header class="site-header" data-site-header>
    <a class="skip-link" href="#main"><?php esc_html_e('Aller au contenu', 'astral-cuisine'); ?></a>
    <div class="header-inner">
        <?php get_template_part('template-parts/site-logo'); ?>
        <nav class="primary-nav" aria-label="<?php esc_attr_e('Navigation principale', 'astral-cuisine'); ?>" data-menu>
            <?php
            if (has_nav_menu('primary')) {
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container' => false,
                    'menu_class' => 'nav-list',
                    'fallback_cb' => 'astral_cuisine_anchor_menu',
                ));
            } else {
                astral_cuisine_anchor_menu();
            }
            ?>
        </nav>
        <a class="header-cta" href="<?php echo esc_url(home_url('/#contact')); ?>"><?php echo esc_html(astral_cuisine_option('cta_text', 'Demander un devis')); ?></a>
        <button class="menu-toggle" type="button" aria-label="<?php esc_attr_e('Ouvrir le menu', 'astral-cuisine'); ?>" aria-expanded="false" data-menu-toggle>
            <span></span><span></span>
        </button>
    </div>
</header>
<main id="main" class="site-main">
