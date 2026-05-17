<?php
/**
 * Front page landing.
 *
 * @package AstralCuisine
 */

get_header();

if (have_posts()) {
    while (have_posts()) {
        the_post();
        the_content();
    }
} else {
    get_template_part('template-parts/section-hero');
    get_template_part('template-parts/section-concept');
    get_template_part('template-parts/section-univers');
    get_template_part('template-parts/section-inspirations');
    get_template_part('template-parts/section-methode');
    get_template_part('template-parts/section-realisations');
    get_template_part('template-parts/section-blog-preview');
    get_template_part('template-parts/section-testimonials');
    get_template_part('template-parts/section-contact');
    get_template_part('template-parts/section-final-cta');
}

get_footer();
