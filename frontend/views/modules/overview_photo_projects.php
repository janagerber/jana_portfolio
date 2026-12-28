<?php
$data = $args['data'] ?? [];
$side_title = !empty($data['title']) ? $data['title'] : 'PHOTO';
$projects = $data['projects'] ?? [];
?>

<section data-module="overview_photo_projects">
    <h2 class="side-title"><?= esc_html($side_title) ?></h2>

    <?php if (!empty($projects)) : ?>
        <div class="photo-slider">
            <?php foreach ($projects as $index => $project) :
                $permalink = !empty($project['permalink']) ? $project['permalink'] : '';
                $tag = $permalink ? 'a' : 'div';
                $link_attr = $permalink ? 'href="' . esc_url($permalink) . '"' : '';
            ?>
                <article class="photo-slide <?= $index === 0 ? 'is-active' : '' ?>">
                    <<?= $tag ?> <?= $link_attr ?> class="photo-grid">
                        <!-- Linkes Polaroid (Hochformat) -->
                        <div class="polaroid-card polaroid-left">
                            <div class="polaroid-image-wrap">
                                <?php if (!empty($project['image_left']['src'])) : ?>
                                    <img
                                        class="image"
                                        src="<?= esc_url($project['image_left']['src']) ?>"
                                        alt="<?= esc_attr($project['image_left']['alt'] ?? $project['caption_left'] ?? '') ?>"
                                    >
                                <?php endif; ?>
                            </div>
                            <p class="polaroid-caption"><?= esc_html($project['caption_left'] ?? '') ?></p>
                        </div>

                        <!-- Rechtes Polaroid (Querformat) -->
                        <div class="polaroid-card polaroid-right">
                            <div class="polaroid-image-wrap">
                                <?php if (!empty($project['image_right']['src'])) : ?>
                                    <img
                                        class="image"
                                        src="<?= esc_url($project['image_right']['src']) ?>"
                                        alt="<?= esc_attr($project['image_right']['alt'] ?? $project['caption_right'] ?? '') ?>"
                                    >
                                <?php endif; ?>
                            </div>
                            <p class="polaroid-caption"><?= esc_html($project['caption_right'] ?? '') ?></p>
                        </div>
                    </<?= $tag ?>>
                </article>
            <?php endforeach; ?>

            <button type="button" class="slider-prev" aria-label="Vorheriges Fotoprojekt">
                <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M54 32H12M12 32L30 14M12 32L30 50" stroke="currentColor" stroke-width="5" stroke-linecap="square"/>
                </svg>
            </button>

            <button type="button" class="slider-next" aria-label="Nächstes Fotoprojekt">
                <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 32H52M52 32L34 14M52 32L34 50" stroke="currentColor" stroke-width="5" stroke-linecap="square"/>
                </svg>
            </button>
        </div>
    <?php endif; ?>
</section>