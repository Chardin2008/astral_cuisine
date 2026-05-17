<?php
$fallback_images = array(
    astral_cuisine_landing('blog_1_image'),
    astral_cuisine_landing('blog_2_image'),
    astral_cuisine_landing('blog_3_image'),
);
$index = isset($args['index']) ? (int) $args['index'] : 0;
$fallback = $fallback_images[$index % count($fallback_images)];
?>
<article <?php post_class('post-card image-card'); ?>>
    <a href="<?php the_permalink(); ?>" class="post-card-image" aria-label="<?php the_title_attribute(); ?>">
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('medium_large', array('loading' => 'lazy')); ?>
        <?php else : ?>
            <img src="<?php echo esc_url($fallback); ?>" width="960" height="640" loading="lazy" alt="<?php echo esc_attr(get_the_title()); ?>">
        <?php endif; ?>
    </a>
    <div>
        <span><?php echo esc_html(get_the_category_list(', ') ?: 'Conseil'); ?></span>
        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <p><?php echo astral_cuisine_excerpt(get_the_excerpt() ?: get_the_content(), 20); ?></p>
    </div>
</article>
