<?php
$data = $args['data'] ?? [];
$side_title = !empty($data['side_title']) ? $data['side_title'] : 'ABOUT ME';
?>

<section data-module="about_badge">
    <h2 class="side-title"><?= esc_html($side_title); ?></h2>

    <div class="about-layout">
        <!-- Linke Spalte: Ausweis mit gelbem Umhängeband -->
        <div class="badge-wrap">
            <div class="lanyard" aria-hidden="true">
                <div class="lanyard-v"></div>
                <div class="lanyard-strap"></div>
                <div class="lanyard-clip"></div>
            </div>

            <div class="badge-card">
                <div class="badge-header" aria-hidden="true">
                    <span class="badge-hole"></span>
                    <span class="badge-slot"></span>
                    <span class="badge-hole"></span>
                </div>
                <div class="badge-lines" aria-hidden="true">
                    <span></span>
                    <span></span>
                </div>
                <div class="badge-photo">
                    <?php if (!empty($data['image']['src'])) : ?>
                        <img class="image"
                             src="<?= esc_url($data['image']['src']); ?>"
                             alt="<?= esc_attr($data['image']['alt'] ?? $side_title); ?>">
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Rechte Spalte: Beschreibungstext -->
        <div class="about-text">
            <?= wpautop($data['text'] ?? ''); ?>
        </div>
    </div>
</section>