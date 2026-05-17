<?php
$shortcode = trim(astral_cuisine_option('form_shortcode', ''));
$public_email = astral_cuisine_public_email();
?>
<section id="contact" class="contact-section content-shell">
    <div class="contact-layout">
        <div class="contact-copy">
            <p class="section-label"><?php echo esc_html(astral_cuisine_landing('contact_label')); ?></p>
            <h2><?php echo esc_html(astral_cuisine_landing('contact_title')); ?></h2>
            <p><?php echo esc_html(astral_cuisine_landing('contact_text')); ?></p>
            <div class="contact-mini">
                <a href="mailto:<?php echo esc_attr($public_email); ?>"><?php echo esc_html($public_email); ?></a>
                <a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', astral_cuisine_option('contact_phone', '+33 1 84 80 00 00'))); ?>"><?php echo esc_html(astral_cuisine_option('contact_phone', '+33 1 84 80 00 00')); ?></a>
            </div>
        </div>
        <div class="contact-form-wrap">
            <?php if ($shortcode !== '') : ?>
                <?php echo do_shortcode($shortcode); ?>
            <?php else : ?>
                <form class="astral-form" action="<?php echo esc_url(home_url('/#contact')); ?>" method="post">
                    <?php wp_nonce_field('astral_contact_form', 'astral_contact_nonce'); ?>
                    <?php if (isset($_GET['devis']) && 'envoye' === sanitize_text_field(wp_unslash($_GET['devis']))) : ?>
                        <p class="form-success full"><?php echo esc_html(astral_cuisine_landing('contact_success')); ?></p>
                    <?php endif; ?>
                    <div class="form-row">
                        <label for="astral-name"><?php echo esc_html(astral_cuisine_landing('form_name_label')); ?></label>
                        <input id="astral-name" name="astral_name" type="text" autocomplete="name">
                    </div>
                    <div class="form-row">
                        <label for="astral-email"><?php echo esc_html(astral_cuisine_landing('form_email_label')); ?></label>
                        <input id="astral-email" name="astral_email" type="email" autocomplete="email">
                    </div>
                    <div class="form-row">
                        <label for="astral-phone"><?php echo esc_html(astral_cuisine_landing('form_phone_label')); ?></label>
                        <input id="astral-phone" name="astral_phone" type="tel" autocomplete="tel">
                    </div>
                    <div class="form-row">
                        <label for="astral-city"><?php echo esc_html(astral_cuisine_landing('form_city_label')); ?></label>
                        <input id="astral-city" name="astral_city" type="text" autocomplete="address-level2">
                    </div>
                    <div class="form-row full">
                        <label for="astral-project"><?php echo esc_html(astral_cuisine_landing('form_project_label')); ?></label>
                        <select id="astral-project" name="astral_project">
                            <option><?php echo esc_html(astral_cuisine_landing('form_project_1')); ?></option>
                            <option><?php echo esc_html(astral_cuisine_landing('form_project_2')); ?></option>
                            <option><?php echo esc_html(astral_cuisine_landing('form_project_3')); ?></option>
                            <option><?php echo esc_html(astral_cuisine_landing('form_project_4')); ?></option>
                            <option><?php echo esc_html(astral_cuisine_landing('form_project_5')); ?></option>
                            <option><?php echo esc_html(astral_cuisine_landing('form_project_6')); ?></option>
                        </select>
                    </div>
                    <div class="form-row full">
                        <label for="astral-message"><?php echo esc_html(astral_cuisine_landing('form_message_label')); ?></label>
                        <textarea id="astral-message" name="astral_message" rows="5"></textarea>
                    </div>
                    <button class="btn btn-primary" type="submit"><?php echo esc_html(astral_cuisine_option('cta_text', 'Demander un devis')); ?></button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>
