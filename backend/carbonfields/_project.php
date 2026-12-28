<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;

Container::make('post_meta', 'Projekt')
    ->where('post_type', '=', 'project')
    ->add_fields([
        // 1. Hero / Header Bereich
        Field::make('image', 'project_hero_image', 'Hero Hintergrundbild')
            ->set_required(true),

        Field::make('text', 'project_hero_title', 'Projekttitel')
            ->set_required(true),

        // 2. Intro Sektion (Grüner Bereich oben)
        Field::make('textarea', 'project_intro_text', 'Intro Text')
            ->set_rows(3)
            ->set_default_value("Get to know\nthe project")
            ->set_required(true),

        // 3. Plot / Inhalt Sektion (Rosaroter Bereich)
        Field::make('image', 'project_plot_image', 'Plot Bild (links)')
            ->set_required(true),

        Field::make('rich_text', 'project_plot_text', 'Plot Beschreibungstext (rechts)')
            ->set_required(true),

        // 4. Galerie Sektion (Swiper – beliebig viele Bilder)
        Field::make('media_gallery', 'project_gallery', 'Galerie Bilder (Swiper)')
            ->set_type(['image'])
            ->set_help_text('Beliebig viele Bilder auswählen und per Drag & Drop sortieren.'),
    ]);