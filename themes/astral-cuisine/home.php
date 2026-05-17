<?php
get_header();
?>
<section class="content-shell archive-shell">
    <p class="section-label"><?php esc_html_e('Conseils', 'astral-cuisine'); ?></p>
    <h1><?php esc_html_e('Conseils & inspirations lumineuses', 'astral-cuisine'); ?></h1>
    <div class="post-grid">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <?php get_template_part('template-parts/content-post-card'); ?>
        <?php endwhile; else : ?>
            <p><?php esc_html_e('Aucun article pour le moment.', 'astral-cuisine'); ?></p>
        <?php endif; ?>
    </div>
    <?php the_posts_pagination(); ?>
</section>
<?php
get_footer();

