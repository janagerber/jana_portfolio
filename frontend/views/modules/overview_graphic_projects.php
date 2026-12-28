<?php
// Daten aus $args['data'] holen (so wie sie render_modules() übergibt)
$module     = $args['data'] ?? [];
$side_title = !empty($module['side_title']) ? $module['side_title'] : 'GRAPHIC';
$projects   = !empty($module['projects']) ? $module['projects'] : [];
?>

<!-- Haupt-Sektion für die Grafikprojekt-Übersicht -->
<section data-module="overview_graphic_projects">
    <!-- Vertikaler Schriftzug links -->
    <h2 class="side-title"><?= esc_html($side_title); ?></h2>

    <?php if (!empty($projects)) : ?>
        <div class="graphic-slider">
            <?php foreach ($projects as $index => $project) :
                // Nur der erste Slide (Index 0) ist beim Laden sichtbar
                $is_active = ($index === 0) ? ' is-active' : '';
                $image_id  = !empty($project['image']) ? $project['image'] : 0;
                $title     = !empty($project['title']) ? $project['title'] : '';

                // Permalink der verknüpften Unterseite holen (falls vorhanden)
                $linked    = !empty($project['linked_project'][0]['id']) ? get_permalink($project['linked_project'][0]['id']) : '';

                // Wenn ein Link vorhanden ist, wird ein <a>-Tag verwendet, sonst ein <div>
                $tag       = $linked ? 'a' : 'div';
                $link_attr = $linked ? 'href="' . esc_url($linked) . '"' : '';
            ?>
                <!-- Einzelner Slide -->
                <div class="graphic-slide<?= $is_active; ?>">
                    <!-- Gelber Rahmen um das Vorschaubild (klickbar, falls verknüpft) -->
                    <<?= $tag; ?> <?= $link_attr; ?> class="graphic-frame-wrap">
                        <?php if ($image_id) : ?>
                            <?= wp_get_attachment_image($image_id, 'large', false, [
                                'class' => 'image',
                                'alt'   => esc_attr($title),
                            ]); ?>
                        <?php endif; ?>
                    </<?= $tag; ?>>
                </div>
            <?php endforeach; ?>

            <!-- Navigationspfeile nur anzeigen, wenn es mehr als ein Projekt gibt -->
            <?php if (count($projects) > 1) : ?>
                <button type="button" class="slider-prev" aria-label="Vorheriges Grafikprojekt">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="square" stroke-linejoin="miter">
                        <path d="M19 12H5M12 19l-7-7 7-7"/>
                    </svg>
                </button>
                <button type="button" class="slider-next" aria-label="Nächstes Grafikprojekt">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="square" stroke-linejoin="miter">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </button>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>