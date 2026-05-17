<?php
$reviews = array(
    astral_cuisine_landing('testimonial_1_quote'),
    astral_cuisine_landing('testimonial_2_quote'),
    astral_cuisine_landing('testimonial_3_quote'),
);
?>
<section class="testimonial-section section-bleed navy-band">
    <div class="content-shell">
        <div class="section-heading compact">
            <p class="section-label"><?php echo esc_html(astral_cuisine_landing('testimonials_label')); ?></p>
            <h2><?php echo esc_html(astral_cuisine_landing('testimonials_title')); ?></h2>
        </div>
        <div class="testimonial-grid">
            <?php foreach ($reviews as $review) : ?>
                <blockquote>
                    <p><?php echo esc_html($review); ?></p>
                </blockquote>
            <?php endforeach; ?>
        </div>
    </div>
</section>
