<?php
get_header();
?>
<section class="content-shell archive-shell">
    <p class="section-label"><?php esc_html_e('Archives', 'astral-cuisine'); ?></p>
    <h1><?php the_archive_title(); ?></h1>
    <div class="post-grid">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <?php get_template_part('template-parts/content-post-card'); ?>
        <?php endwhile; endif; ?>
    </div>
    <?php the_posts_pagination(); ?>
</section>
<?php
get_footer();

