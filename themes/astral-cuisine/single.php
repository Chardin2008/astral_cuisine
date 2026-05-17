<?php
get_header();
?>
<?php while (have_posts()) : the_post(); ?>
    <article <?php post_class('content-shell single-shell'); ?>>
        <p class="section-label"><?php echo esc_html(get_the_category_list(', ') ?: 'Conseil'); ?></p>
        <h1><?php the_title(); ?></h1>
        <div class="single-meta"><?php echo esc_html(get_the_date()); ?></div>
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('large', array('class' => 'single-cover')); ?>
        <?php endif; ?>
        <div class="entry-content"><?php the_content(); ?></div>
    </article>
<?php endwhile; ?>
<?php
get_footer();

