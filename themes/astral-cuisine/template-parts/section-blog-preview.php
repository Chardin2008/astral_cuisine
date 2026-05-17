<?php
$latest_posts = new WP_Query(array(
    'posts_per_page' => 3,
    'post_status' => 'publish',
    'ignore_sticky_posts' => true,
));
$fallback_posts = array(
    array(astral_cuisine_landing('blog_1_category'), astral_cuisine_landing('blog_1_title'), astral_cuisine_landing('blog_1_excerpt'), astral_cuisine_landing('blog_1_image')),
    array(astral_cuisine_landing('blog_2_category'), astral_cuisine_landing('blog_2_title'), astral_cuisine_landing('blog_2_excerpt'), astral_cuisine_landing('blog_2_image')),
    array(astral_cuisine_landing('blog_3_category'), astral_cuisine_landing('blog_3_title'), astral_cuisine_landing('blog_3_excerpt'), astral_cuisine_landing('blog_3_image')),
);
?>
<section id="conseils" class="blog-preview-section content-shell">
    <div class="section-heading compact">
        <p class="section-label"><?php echo esc_html(astral_cuisine_landing('blog_label')); ?></p>
        <h2><?php echo esc_html(astral_cuisine_landing('blog_title')); ?></h2>
    </div>
    <div class="post-grid">
        <?php if ($latest_posts->have_posts()) : ?>
            <?php $index = 0; while ($latest_posts->have_posts()) : $latest_posts->the_post(); ?>
                <?php get_template_part('template-parts/content-post-card', null, array('index' => $index)); ?>
            <?php $index++; endwhile; wp_reset_postdata(); ?>
        <?php else : ?>
            <?php foreach ($fallback_posts as $post) : ?>
                <article class="post-card image-card">
                    <img src="<?php echo esc_url($post[3]); ?>" width="960" height="640" loading="lazy" alt="<?php echo esc_attr($post[1]); ?>">
                    <div>
                        <span><?php echo esc_html($post[0]); ?></span>
                        <h3><?php echo esc_html($post[1]); ?></h3>
                        <p><?php echo esc_html($post[2]); ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
