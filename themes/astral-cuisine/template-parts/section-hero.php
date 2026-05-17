<section id="accueil" class="hero-section section-bleed">
    <div class="hero-glow" aria-hidden="true"></div>
    <figure class="hero-visual" aria-hidden="true">
        <img src="<?php echo esc_url(astral_cuisine_landing('hero_image')); ?>" width="1536" height="1024" alt="" fetchpriority="high">
    </figure>
    <div class="hero-inner">
        <div class="hero-copy">
            <p class="section-label"><?php echo esc_html(astral_cuisine_landing('hero_label')); ?></p>
            <h1><?php echo esc_html(astral_cuisine_landing('hero_title')); ?></h1>
            <p class="hero-text"><?php echo esc_html(astral_cuisine_landing('hero_text')); ?></p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="#univers"><?php echo esc_html(astral_cuisine_landing('hero_primary_button')); ?></a>
                <a class="btn btn-secondary" href="#contact"><?php echo esc_html(astral_cuisine_landing('hero_secondary_button')); ?></a>
            </div>
            <div class="hero-badges" aria-label="<?php esc_attr_e('Atouts Astral Cuisine', 'astral-cuisine'); ?>">
                <span><?php echo esc_html(astral_cuisine_landing('hero_badge_1')); ?></span>
                <span><?php echo esc_html(astral_cuisine_landing('hero_badge_2')); ?></span>
                <span><?php echo esc_html(astral_cuisine_landing('hero_badge_3')); ?></span>
            </div>
        </div>
    </div>
</section>
