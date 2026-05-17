<?php
get_header();
?>
<section class="content-shell page-shell">
    <?php while (have_posts()) : the_post(); ?>
        <article <?php post_class('entry-content'); ?>>
            <p class="section-label"><?php esc_html_e('Astral Cuisine', 'astral-cuisine'); ?></p>
            <h1><?php the_title(); ?></h1>
            <?php the_content(); ?>
        </article>
    <?php endwhile; ?>
</section>
<?php
get_footer();

