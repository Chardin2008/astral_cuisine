<?php
/**
 * Astral Cuisine theme functions.
 *
 * @package AstralCuisine
 */

if (!defined('ABSPATH')) {
    exit;
}

define('ASTRAL_CUISINE_VERSION', '1.0.0');

function astral_cuisine_asset(string $path): string
{
    return esc_url(get_theme_file_uri('assets/' . ltrim($path, '/')));
}

function astral_cuisine_setup(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('responsive-embeds');
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor.css');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('custom-logo', array(
        'height' => 72,
        'width' => 220,
        'flex-height' => true,
        'flex-width' => true,
    ));

    register_nav_menus(array(
        'primary' => __('Menu principal', 'astral-cuisine'),
        'footer' => __('Menu footer', 'astral-cuisine'),
    ));
}
add_action('after_setup_theme', 'astral_cuisine_setup');

function astral_cuisine_enqueue_assets(): void
{
    wp_enqueue_style(
        'astral-cuisine-main',
        get_theme_file_uri('assets/css/main.css'),
        array(),
        ASTRAL_CUISINE_VERSION
    );

    wp_enqueue_script(
        'astral-cuisine-main',
        get_theme_file_uri('assets/js/main.js'),
        array(),
        ASTRAL_CUISINE_VERSION,
        true
    );
}
add_action('wp_enqueue_scripts', 'astral_cuisine_enqueue_assets');

function astral_cuisine_customizer($wp_customize): void
{
    $wp_customize->add_section('astral_cuisine_contact', array(
        'title' => __('Astral Cuisine - Coordonnees', 'astral-cuisine'),
        'priority' => 35,
    ));

    $settings = array(
        'contact_email' => array('Email de reception formulaire', 'integration@top-one-position.fr', 'sanitize_email'),
        'public_email' => array('Email affiche sur le site', 'contact@astral.fr', 'sanitize_email'),
        'contact_phone' => array('Telephone', '+33 1 84 80 00 00', 'sanitize_text_field'),
        'contact_city' => array('Ville', 'France', 'sanitize_text_field'),
        'instagram_url' => array('Instagram', '#', 'esc_url_raw'),
        'pinterest_url' => array('Pinterest', '#', 'esc_url_raw'),
        'form_shortcode' => array('Shortcode formulaire', '', 'sanitize_text_field'),
        'cta_text' => array('Texte CTA', 'Demander un devis', 'sanitize_text_field'),
    );

    foreach ($settings as $key => $config) {
        $wp_customize->add_setting('astral_cuisine_' . $key, array(
            'default' => $config[1],
            'sanitize_callback' => $config[2],
        ));

        $wp_customize->add_control('astral_cuisine_' . $key, array(
            'label' => esc_html($config[0]),
            'section' => 'astral_cuisine_contact',
            'type' => str_contains($key, 'url') ? 'url' : 'text',
        ));
    }

    $wp_customize->add_section('astral_cuisine_landing', array(
        'title' => __('Astral Cuisine - Landing page', 'astral-cuisine'),
        'priority' => 36,
    ));

    foreach (astral_cuisine_landing_defaults() as $key => $default) {
        $is_image = str_ends_with($key, '_image');
        $is_long = strlen($default) > 90 || str_contains($key, '_text') || str_contains($key, '_excerpt') || str_contains($key, '_quote') || str_contains($key, '_body');

        $wp_customize->add_setting('astral_cuisine_' . $key, array(
            'default' => $default,
            'sanitize_callback' => $is_image ? 'esc_url_raw' : 'sanitize_textarea_field',
        ));

        if ($is_image && class_exists('WP_Customize_Image_Control')) {
            $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'astral_cuisine_' . $key, array(
                'label' => esc_html(ucwords(str_replace('_', ' ', $key))),
                'section' => 'astral_cuisine_landing',
                'settings' => 'astral_cuisine_' . $key,
            )));
            continue;
        }

        $wp_customize->add_control('astral_cuisine_' . $key, array(
            'label' => esc_html(ucwords(str_replace('_', ' ', $key))),
            'section' => 'astral_cuisine_landing',
            'type' => $is_long ? 'textarea' : 'text',
        ));
    }
}
add_action('customize_register', 'astral_cuisine_customizer');

function astral_cuisine_option(string $key, string $fallback = ''): string
{
    return (string) get_theme_mod('astral_cuisine_' . $key, $fallback);
}

function astral_cuisine_public_email(): string
{
    return sanitize_email(astral_cuisine_option('public_email', 'contact@astral.fr'));
}

function astral_cuisine_landing_defaults(): array
{
    return array(
        'hero_label' => 'Cuisine design & lumiere interieure',
        'hero_title' => 'Une cuisine design lumineuse pensee comme un espace de lumiere.',
        'hero_text' => 'Astral Cuisine imagine des cuisines elegantes, lumineuses et harmonieuses, concues pour transformer votre interieur en veritable espace de vie.',
        'hero_primary_button' => "Decouvrir l'univers",
        'hero_secondary_button' => 'Demander un devis',
        'hero_badge_1' => 'Design lumineux',
        'hero_badge_2' => 'Ambiance sur mesure',
        'hero_badge_3' => 'Harmonie des matieres',
        'hero_image' => astral_cuisine_asset('img/hero-astral-cuisine.jpg'),
        'concept_label' => 'Concept',
        'concept_title' => 'Quand la lumiere redefinit la cuisine',
        'concept_text' => "Une cuisine ne se limite pas a ses meubles. Elle se construit avec la lumiere, les matieres, les lignes et l'equilibre de l'espace.",
        'concept_image' => astral_cuisine_asset('img/concept-lumiere-cuisine.jpg'),
        'concept_card_1_title' => 'Lumiere',
        'concept_card_1_text' => 'Des sources douces et precises sculptent les volumes sans eblouir.',
        'concept_card_2_title' => 'Matieres',
        'concept_card_2_text' => 'Opale, pierre, bois et metal dialoguent dans un equilibre tactile.',
        'concept_card_3_title' => 'Harmonie',
        'concept_card_3_text' => "Chaque ligne sert la circulation, le confort et la lecture de l'espace.",
        'univers_label' => 'Univers astral',
        'univers_title' => "Un univers pense autour de l'equilibre",
        'univers_text' => "Comme une orbite bien dessinee, chaque element trouve sa place : l'ilot, les rangements, les circulations, les eclairages et les finitions.",
        'univers_item_1' => 'Circulation fluide',
        'univers_item_2' => 'Eclairage juste',
        'univers_item_3' => 'Matieres coherentes',
        'univers_item_4' => 'Details raffines',
        'univers_image' => astral_cuisine_asset('img/univers-orbite-cuisine.jpg'),
        'inspirations_label' => 'Inspirations',
        'inspirations_title' => 'Trois atmospheres pour imaginer votre cuisine',
        'inspiration_1_title' => 'Inspiration lunaire',
        'inspiration_1_text' => 'Des tons clairs, une lumiere douce et une ambiance calme pour une cuisine apaisante.',
        'inspiration_1_image' => astral_cuisine_asset('img/inspiration-lunaire.jpg'),
        'inspiration_2_title' => 'Inspiration solaire',
        'inspiration_2_text' => 'Une cuisine chaleureuse, lumineuse et vivante portee par des reflets dores.',
        'inspiration_2_image' => astral_cuisine_asset('img/inspiration-solaire.jpg'),
        'inspiration_3_title' => 'Inspiration opaline',
        'inspiration_3_text' => 'Des matieres subtiles, des reflets doux et une elegance contemporaine.',
        'inspiration_3_image' => astral_cuisine_asset('img/inspiration-opaline.jpg'),
        'methode_label' => 'Methode',
        'methode_title' => "Une methode claire pour creer l'harmonie",
        'methode_image' => astral_cuisine_asset('img/methode-atelier-astral.jpg'),
        'methode_step_1' => 'Comprendre votre espace',
        'methode_step_2' => 'Definir l ambiance',
        'methode_step_3' => 'Choisir les matieres',
        'methode_step_4' => 'Structurer la lumiere',
        'methode_step_5' => 'Finaliser les details',
        'realisations_label' => 'Realisations',
        'realisations_title' => 'Inspirations de cuisines lumineuses',
        'realisation_1_title' => 'Cuisine lumineuse',
        'realisation_1_text' => 'Un ilot central clair, des lignes nettes et une lumiere naturelle amplifiee.',
        'realisation_1_image' => astral_cuisine_asset('img/realisation-cuisine-lumineuse.jpg'),
        'realisation_2_title' => 'Cuisine nuit douce',
        'realisation_2_text' => 'Des accents navy, des reflets chauds et une ambiance du soir profondement calme.',
        'realisation_2_image' => astral_cuisine_asset('img/realisation-cuisine-nuit-douce.jpg'),
        'realisation_3_title' => 'Cuisine opale',
        'realisation_3_text' => 'Des finitions pierre et opale pour une lecture douce, contemporaine et precise.',
        'realisation_3_image' => astral_cuisine_asset('img/realisation-cuisine-opale.jpg'),
        'realisation_button' => 'Explorer cette ambiance',
        'blog_label' => 'Conseils',
        'blog_title' => 'Conseils & inspirations lumineuses',
        'blog_1_category' => 'Lumiere',
        'blog_1_title' => 'Comment bien penser la lumiere dans une cuisine ?',
        'blog_1_excerpt' => "L'eclairage transforme l'ambiance, la perception des matieres et le confort au quotidien.",
        'blog_1_image' => astral_cuisine_asset('img/blog-lumiere-cuisine.jpg'),
        'blog_2_category' => 'Design',
        'blog_2_title' => 'Creer une cuisine plus harmonieuse',
        'blog_2_excerpt' => "L'equilibre entre couleurs, matieres et circulation donne une cuisine plus agreable a vivre.",
        'blog_2_image' => astral_cuisine_asset('img/blog-cuisine-harmonie.jpg'),
        'blog_3_category' => 'Tendances',
        'blog_3_title' => 'Les tendances cuisines lumineuses en 2026',
        'blog_3_excerpt' => 'Les cuisines premium misent sur la lumiere douce, les matieres calmes et les details raffines.',
        'blog_3_image' => astral_cuisine_asset('img/blog-tendance-cuisine-astrale.jpg'),
        'testimonials_label' => 'Avis clients',
        'testimonials_title' => 'Ils ont trouve leur equilibre',
        'testimonial_1_quote' => 'Une cuisine beaucoup plus lumineuse, elegante et agreable a vivre.',
        'testimonial_2_quote' => 'Les choix de matieres et de lumiere ont completement change l ambiance.',
        'testimonial_3_quote' => 'Le rendu est calme, premium et tres harmonieux.',
        'contact_label' => 'Devis',
        'contact_title' => 'Imaginons votre cuisine Astral',
        'contact_text' => "Decrivez votre espace, vos envies et l'ambiance que vous recherchez. Nous vous aidons a imaginer une cuisine plus lumineuse, equilibree et elegante.",
        'contact_success' => 'Votre demande a bien ete envoyee.',
        'final_cta_label' => 'Astral Cuisine',
        'final_cta_title' => 'Votre cuisine merite sa propre lumiere',
        'final_cta_text' => 'Un projet bien pense transforme la cuisine en un espace plus beau, plus fluide et plus vivant.',
        'footer_text' => 'Des cuisines lumineuses, elegantes et pensees comme de vrais espaces de vie.',
        'loader_brand' => 'Astral Cuisine',
        'loader_subtitle' => 'Lumiere. Harmonie. Design.',
        'form_name_label' => 'Nom',
        'form_email_label' => 'Email',
        'form_phone_label' => 'Telephone',
        'form_city_label' => 'Ville',
        'form_project_label' => 'Type de projet',
        'form_message_label' => 'Message',
        'form_project_1' => 'Cuisine complete',
        'form_project_2' => 'Renovation',
        'form_project_3' => 'Ambiance lumineuse',
        'form_project_4' => 'Choix des matieres',
        'form_project_5' => 'Conseil deco',
        'form_project_6' => 'Autre',
    );
}

function astral_cuisine_landing(string $key): string
{
    $defaults = astral_cuisine_landing_defaults();
    return astral_cuisine_option($key, $defaults[$key] ?? '');
}

function astral_cuisine_anchor_menu(): void
{
    $items = array(
        'accueil' => 'Accueil',
        'concept' => 'Concept',
        'univers' => 'Univers',
        'inspirations' => 'Inspirations',
        'methode' => 'Methode',
        'conseils' => 'Conseils',
        'contact' => 'Contact',
    );

    echo '<ul class="nav-list">';
    foreach ($items as $id => $label) {
        printf('<li><a href="%s">%s</a></li>', esc_url(home_url('/#' . $id)), esc_html($label));
    }
    echo '</ul>';
}

function astral_cuisine_register_patterns(): void
{
    if (function_exists('register_block_pattern_category')) {
        register_block_pattern_category('astral-cuisine', array(
            'label' => __('Astral Cuisine', 'astral-cuisine'),
        ));
    }
}
add_action('init', 'astral_cuisine_register_patterns');

function astral_cuisine_excerpt(string $text, int $words = 22): string
{
    return esc_html(wp_trim_words(wp_strip_all_tags($text), $words));
}

function astral_cuisine_handle_contact_form(): void
{
    if (
        'POST' !== ($_SERVER['REQUEST_METHOD'] ?? '') ||
        empty($_POST['astral_contact_nonce']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['astral_contact_nonce'])), 'astral_contact_form')
    ) {
        return;
    }

    $name = sanitize_text_field(wp_unslash($_POST['astral_name'] ?? ''));
    $email = sanitize_email(wp_unslash($_POST['astral_email'] ?? ''));
    $phone = sanitize_text_field(wp_unslash($_POST['astral_phone'] ?? ''));
    $city = sanitize_text_field(wp_unslash($_POST['astral_city'] ?? ''));
    $project = sanitize_text_field(wp_unslash($_POST['astral_project'] ?? ''));
    $message = sanitize_textarea_field(wp_unslash($_POST['astral_message'] ?? ''));

    $recipient = sanitize_email(astral_cuisine_option('contact_email', get_option('admin_email')));
    $subject = sprintf('Nouvelle demande Astral Cuisine - %s', $name ?: 'Site web');
    $body = implode("\n", array(
        'Nouvelle demande depuis Astral Cuisine',
        '',
        'Nom : ' . $name,
        'Email : ' . $email,
        'Telephone : ' . $phone,
        'Ville : ' . $city,
        'Type de projet : ' . $project,
        '',
        'Message :',
        $message,
    ));

    $headers = array('Content-Type: text/plain; charset=UTF-8');
    if ($email) {
        $headers[] = 'Reply-To: ' . ($name ? $name . ' ' : '') . '<' . $email . '>';
    }

    wp_mail($recipient, $subject, $body, $headers);
    wp_safe_redirect(add_query_arg('devis', 'envoye', home_url('/#contact')));
    exit;
}
add_action('init', 'astral_cuisine_handle_contact_form');

function astral_cuisine_contact_form_shortcode(): string
{
    ob_start();
    ?>
    <form class="astral-form" action="<?php echo esc_url(home_url('/#contact')); ?>" method="post">
        <?php wp_nonce_field('astral_contact_form', 'astral_contact_nonce'); ?>
        <?php if (isset($_GET['devis']) && 'envoye' === sanitize_text_field(wp_unslash($_GET['devis']))) : ?>
            <p class="form-success full"><?php echo esc_html(astral_cuisine_landing('contact_success')); ?></p>
        <?php endif; ?>
        <div class="form-row">
            <label for="astral-name"><?php echo esc_html(astral_cuisine_landing('form_name_label')); ?></label>
            <input id="astral-name" name="astral_name" type="text" autocomplete="name">
        </div>
        <div class="form-row">
            <label for="astral-email"><?php echo esc_html(astral_cuisine_landing('form_email_label')); ?></label>
            <input id="astral-email" name="astral_email" type="email" autocomplete="email">
        </div>
        <div class="form-row">
            <label for="astral-phone"><?php echo esc_html(astral_cuisine_landing('form_phone_label')); ?></label>
            <input id="astral-phone" name="astral_phone" type="tel" autocomplete="tel">
        </div>
        <div class="form-row">
            <label for="astral-city"><?php echo esc_html(astral_cuisine_landing('form_city_label')); ?></label>
            <input id="astral-city" name="astral_city" type="text" autocomplete="address-level2">
        </div>
        <div class="form-row full">
            <label for="astral-project"><?php echo esc_html(astral_cuisine_landing('form_project_label')); ?></label>
            <select id="astral-project" name="astral_project">
                <option><?php echo esc_html(astral_cuisine_landing('form_project_1')); ?></option>
                <option><?php echo esc_html(astral_cuisine_landing('form_project_2')); ?></option>
                <option><?php echo esc_html(astral_cuisine_landing('form_project_3')); ?></option>
                <option><?php echo esc_html(astral_cuisine_landing('form_project_4')); ?></option>
                <option><?php echo esc_html(astral_cuisine_landing('form_project_5')); ?></option>
                <option><?php echo esc_html(astral_cuisine_landing('form_project_6')); ?></option>
            </select>
        </div>
        <div class="form-row full">
            <label for="astral-message"><?php echo esc_html(astral_cuisine_landing('form_message_label')); ?></label>
            <textarea id="astral-message" name="astral_message" rows="5"></textarea>
        </div>
        <button class="btn btn-primary" type="submit"><?php echo esc_html(astral_cuisine_option('cta_text', 'Demander un devis')); ?></button>
    </form>
    <?php
    return (string) ob_get_clean();
}
add_shortcode('astral_contact_form', 'astral_cuisine_contact_form_shortcode');
