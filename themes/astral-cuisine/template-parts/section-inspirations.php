<?php
$inspirations = array(
    array(astral_cuisine_landing('inspiration_1_title'), astral_cuisine_landing('inspiration_1_text'), astral_cuisine_landing('inspiration_1_image')),
    array(astral_cuisine_landing('inspiration_2_title'), astral_cuisine_landing('inspiration_2_text'), astral_cuisine_landing('inspiration_2_image')),
    array(astral_cuisine_landing('inspiration_3_title'), astral_cuisine_landing('inspiration_3_text'), astral_cuisine_landing('inspiration_3_image')),
);
?>
<section id="inspirations" class="inspiration-section content-shell">
    <div class="section-heading compact">
        <p class="section-label"><?php echo esc_html(astral_cuisine_landing('inspirations_label')); ?></p>
        <h2><?php echo esc_html(astral_cuisine_landing('inspirations_title')); ?></h2>
    </div>
    <div class="inspiration-grid">
        <?php foreach ($inspirations as $index => $item) : ?>
            <article class="image-card inspiration-card">
                <img src="<?php echo esc_url($item[2]); ?>" width="1200" height="820" loading="lazy" alt="<?php echo esc_attr($item[0]); ?>">
                <div>
                    <span><?php echo esc_html('0' . ($index + 1)); ?></span>
                    <h3><?php echo esc_html($item[0]); ?></h3>
                    <p><?php echo esc_html($item[1]); ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
