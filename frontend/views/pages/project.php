<?php
$project = get_project_by_id(get_the_ID());

// Neues media_gallery-Feld auslesen (beliebig viele Bilder)
$gallery_images = carbon_get_the_post_meta('project_gallery');

// Fallback auf die alten 3 Einzelfelder, falls im neuen Feld noch nichts liegt
if (empty($gallery_images)) {
    $gallery_images = array_values(array_filter([
        carbon_get_the_post_meta('project_gallery_image_1'),
        carbon_get_the_post_meta('project_gallery_image_2'),
        carbon_get_the_post_meta('project_gallery_image_3'),
    ]));
}
?>

<main data-page="project">
    <!-- Erste Bildschirmseite: Hero + Intro -->
    <div class="hero-intro-wrapper">
        <div class="hero">
            <h1 class="title"><?= esc_html($project['hero_title']) ?></h1>
            <?php if (!empty($project['hero_image']['src'])): ?>
                <img class="image" src="<?= esc_url($project['hero_image']['src']) ?>" alt="<?= esc_attr($project['hero_image']['alt']) ?>">
            <?php endif; ?>
        </div>

        <div class="intro">
            <?php if (!empty($project['project_categories'])) : ?>
                <p class="category">
                    <?php foreach ($project['project_categories'] as $category) : ?>
                        <span class="category-item"><?= esc_html($category) ?></span>
                    <?php endforeach; ?>
                </p>
            <?php endif; ?>

            <p class="intro-text"><?= nl2br(esc_html($project['intro_text'])) ?></p>
        </div>
    </div>

    <!-- Zweite Bildschirmseite: Plot (Pink) -->
    <div class="plot">
        <?php if (!empty($project['plot_image']['src'])): ?>
            <div class="image-wrapper">
                <img class="image" src="<?= esc_url($project['plot_image']['src']) ?>" alt="<?= esc_attr($project['plot_image']['alt']) ?>">
            </div>
        <?php endif; ?>

        <div class="text">
            <?= wpautop($project['plot_text']) ?>
        </div>
    </div>

    <!-- Dritte Bildschirmseite: Galerie (Blau/Grün) als Swiper -->
    <?php if (!empty($gallery_images)) : ?>
        <section class="gallery" aria-label="Projektgalerie">
            <div class="gallery-swiper">
                <div class="gallery-track">
                    <?php foreach ($gallery_images as $index => $img) : ?>
                        <div class="gallery-slide<?= $index === 0 ? ' is-active' : ''; ?>">
                            <?php if (is_numeric($img)) : ?>
                                <?= wp_get_attachment_image((int) $img, 'large', false, [
                                    'class'   => 'image',
                                    'loading' => 'lazy',
                                ]); ?>
                            <?php elseif (is_array($img) && !empty($img['src'])) : ?>
                                <img class="image" src="<?= esc_url($img['src']); ?>" alt="<?= esc_attr($img['alt'] ?? ''); ?>" loading="lazy">
                            <?php elseif (is_string($img)) : ?>
                                <img class="image" src="<?= esc_url($img); ?>" alt="" loading="lazy">
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <button type="button" class="gallery-prev" aria-label="Vorheriges Bild">
                    <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="square" stroke-linejoin="miter">
                        <path d="M19 12H5M12 19l-7-7 7-7"/>
                    </svg>
                </button>
                <button type="button" class="gallery-next" aria-label="Nächstes Bild">
                    <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="square" stroke-linejoin="miter">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
        </section>
    <?php endif; ?>
</main>