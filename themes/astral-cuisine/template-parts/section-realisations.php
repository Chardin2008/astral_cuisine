<?php
$projects = array(
    array(astral_cuisine_landing('realisation_1_title'), astral_cuisine_landing('realisation_1_text'), astral_cuisine_landing('realisation_1_image')),
    array(astral_cuisine_landing('realisation_2_title'), astral_cuisine_landing('realisation_2_text'), astral_cuisine_landing('realisation_2_image')),
    array(astral_cuisine_landing('realisation_3_title'), astral_cuisine_landing('realisation_3_text'), astral_cuisine_landing('realisation_3_image')),
);
?>
<section id="realisations" class="realisation-section section-bleed soft-blue-band">
    <div class="content-shell">
        <div class="section-heading compact">
            <p class="section-label"><?php echo esc_html(astral_cuisine_landing('realisations_label')); ?></p>
            <h2><?php echo esc_html(astral_cuisine_landing('realisations_title')); ?></h2>
        </div>
        <div class="project-grid">
            <?php foreach ($projects as $project) : ?>
                <article class="image-card project-card">
                    <img src="<?php echo esc_url($project[2]); ?>" width="1200" height="820" loading="lazy" alt="<?php echo esc_attr($project[0]); ?>">
                    <div>
                        <h3><?php echo esc_html($project[0]); ?></h3>
                        <p><?php echo esc_html($project[1]); ?></p>
                        <a href="#contact"><?php echo esc_html(astral_cuisine_landing('realisation_button')); ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
