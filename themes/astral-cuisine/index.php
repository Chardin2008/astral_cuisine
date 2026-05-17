<?php
get_header();
?>
<section class="content-shell archive-shell">
    <h1><?php bloginfo('name'); ?></h1>
    <div class="post-grid">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <?php get_template_part('template-parts/content-post-card'); ?>
        <?php endwhile; endif; ?>
    </div>
</section>
<?php
get_footer();

