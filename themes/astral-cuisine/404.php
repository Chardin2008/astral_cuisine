<?php
get_header();
?>
<section class="content-shell page-shell not-found">
    <p class="section-label"><?php esc_html_e('404', 'astral-cuisine'); ?></p>
    <h1><?php esc_html_e('Cette lumiere est introuvable', 'astral-cuisine'); ?></h1>
    <p><?php esc_html_e('La page demandee semble avoir change d orbite.', 'astral-cuisine'); ?></p>
    <a class="btn btn-primary" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Revenir a l accueil', 'astral-cuisine'); ?></a>
</section>
<?php
get_footer();

