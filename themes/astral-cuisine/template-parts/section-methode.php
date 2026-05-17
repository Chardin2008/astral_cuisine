<?php
$steps = array(
    astral_cuisine_landing('methode_step_1'),
    astral_cuisine_landing('methode_step_2'),
    astral_cuisine_landing('methode_step_3'),
    astral_cuisine_landing('methode_step_4'),
    astral_cuisine_landing('methode_step_5'),
);
?>
<section id="methode" class="method-section content-shell">
    <div class="method-layout">
        <figure class="image-panel method-image">
            <img src="<?php echo esc_url(astral_cuisine_landing('methode_image')); ?>" width="1536" height="1024" loading="lazy" alt="<?php echo esc_attr(astral_cuisine_landing('methode_title')); ?>">
        </figure>
        <div class="method-copy">
            <p class="section-label"><?php echo esc_html(astral_cuisine_landing('methode_label')); ?></p>
            <h2><?php echo esc_html(astral_cuisine_landing('methode_title')); ?></h2>
            <div class="constellation-steps">
                <?php foreach ($steps as $index => $step) : ?>
                    <article>
                        <span><?php echo esc_html(sprintf('%02d', $index + 1)); ?></span>
                        <h3><?php echo esc_html($step); ?></h3>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
