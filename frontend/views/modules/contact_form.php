<?php
$data = $args['data'] ?? [];
$side_title = !empty($data['side_title']) ? $data['side_title'] : 'CONTACT';
$shortcode  = $data['form_shortcode'] ?? '';
?>

<section data-module="contact_form">
    <h2 class="side-title"><?= esc_html($side_title); ?></h2>

    <div class="contact-stage">
        <!-- Großes weißes Fragezeichen im Hintergrund (funktioniert ohne externe Datei) -->
        <img class="questionmark-bg"
     src="<?= esc_url(get_template_directory_uri() . '/frontend/assets/questionmark.svg'); ?>"
     alt=""
     aria-hidden="true">

        <div class="contact-form-wrap">
            <?php if (!empty($shortcode)) : ?>
                <?= do_shortcode($shortcode); ?>
            <?php else : ?>
                <p>Bitte Contact Form 7 Shortcode im Backend eintragen.</p>
            <?php endif; ?>
        </div>
    </div>
</section>