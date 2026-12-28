<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;

// -> Konfiguration der verschiedenen Module
Container::make('post_meta', 'Module')
    ->where('post_type', '=', 'page')
    ->add_fields([
        Field::make('complex', 'modules', 'Module')
            // -> example
            ->add_fields('example', 'Beispiel', [
                Field::make('text', 'title', 'Titel')->set_required(),
                Field::make('image', 'image', 'Bild')->set_required(),
            ])
            // -> hero_default
            ->add_fields('hero_default', 'Hero Standard', [
                Field::make('text', 'title', 'Titel')->set_required(),
                Field::make('textarea', 'intro_text', 'Intro Text'),
                Field::make('image', 'image', 'Hintergrundbild'),
            ])
            // -> plot_navigation
            ->add_fields('plot_navigation', 'Plot Navigation', [
                Field::make('text', 'side_title', 'Vertikaler Seitentitel')->set_default_value('INTRO'),
                Field::make('text', 'link_1_text', 'Link 1 Text')->set_default_value('PLOT'),
                Field::make('text', 'link_1_url', 'Link 1 URL')->set_default_value('#plot'),
                Field::make('text', 'link_2_text', 'Link 2 Text')->set_default_value("DIRECTOR'S NOTE"),
                Field::make('text', 'link_2_url', 'Link 2 URL')->set_default_value('#directors-note'),
                Field::make('text', 'link_3_text', 'Link 3 Text')->set_default_value('OUTRO'),
                Field::make('text', 'link_3_url', 'Link 3 URL')->set_default_value('#outro'),
            ])
            // -> overview_film_projects
            ->add_fields('overview_film_projects', 'Übersicht Filmprojekte', [
                Field::make('text', 'title', 'Titel (Marquee-Wort)')
                    ->set_default_value('FILM')
                    ->set_required(),
                Field::make('complex', 'projects', 'Filmprojekte')
                    ->set_layout('tabbed-horizontal')
                    ->add_fields([
                        Field::make('association', 'project', 'Verknüpftes Projekt (für den Link)')
                            ->set_max(1)
                            ->set_types([
                                [
                                    'type' => 'post',
                                    'post_type' => 'project',
                                ]
                            ]),
                        Field::make('image', 'image', 'Vorschaubild')->set_required(),
                        Field::make('text', 'info_1', 'Box 1 (Projekttitel, z. B. Nachhall)')->set_required(),
                        Field::make('text', 'info_2', 'Box 2 (Kategorie, z. B. Interactive Film)')->set_required(),
                        Field::make('text', 'info_3', 'Box 3 (Rolle, z. B. Role: Camera)')->set_required(),
                    ])
            ])
            // -> overview_photo_projects
            ->add_fields('overview_photo_projects', 'Übersicht Fotoprojekte', [
                Field::make('text', 'title', 'Vertikaler Seitentitel')
                    ->set_default_value('PHOTO')
                    ->set_required(),
                Field::make('complex', 'projects', 'Fotoprojekte')
                    ->set_layout('tabbed-horizontal')
                    ->add_fields([
                        Field::make('association', 'project', 'Verknüpftes Projekt (für den Link)')
                            ->set_max(1)
                            ->set_types([
                                [
                                    'type' => 'post',
                                    'post_type' => 'project',
                                ]
                            ]),
                        Field::make('image', 'image_left', 'Linkes Foto (Hochformat)')->set_required(),
                        Field::make('text', 'caption_left', 'Beschriftung links (z. B. Portrait Sophie)')->set_required(),
                        Field::make('image', 'image_right', 'Rechtes Foto (Querformat)')->set_required(),
                        Field::make('text', 'caption_right', 'Beschriftung rechts (z. B. Role: Photographer)')->set_required(),
                    ])
                    ->set_header_template('<%- caption_left || "Fotoprojekt" %>')
            ])
            // -> overview_graphic_projects
            ->add_fields('overview_graphic_projects', 'Übersicht Grafikprojekte', [
                Field::make('text', 'side_title', 'Seitlicher Titel')
                    ->set_default_value('GRAPHIC'),
                Field::make('complex', 'projects', 'Grafikprojekte')
                    ->set_layout('tabbed-horizontal')
                    ->add_fields([
                        Field::make('image', 'image', 'Vorschaubild')
                            ->set_value_type('id')
                            ->set_required(true),
                        Field::make('text', 'title', 'Titel / Alt-Text'),
                        Field::make('association', 'linked_project', 'Verknüpftes Projekt (Unterseite)')
                            ->set_types([
                                [
                                    'type'      => 'post',
                                    'post_type' => 'project',
                                ]
                            ])
                            ->set_max(1),
                    ])
            ])
            // -> about_badge (ABOUT ME Sektion auf Director's Note)
            ->add_fields('about_badge', 'About Me (Ausweis)', [
                Field::make('text', 'side_title', 'Vertikaler Seitentitel')
                    ->set_default_value('ABOUT ME'),
                Field::make('image', 'image', 'Portraitfoto im Ausweis')
                    ->set_required(true),
                Field::make('rich_text', 'text', 'Beschreibungstext (rechts)')
                    ->set_required(true),
            ])
            // -> video_embed (Bewerbungsvideo – Director's Note 3/3)
            ->add_fields('video_embed', 'Bewerbungsvideo (YouTube)', [
                Field::make('text', 'youtube_url', 'YouTube Link')
                    ->set_help_text('Einfach den normalen YouTube-Link einfügen (z. B. https://www.youtube.com/watch?v=... oder https://youtu.be/...).')
                    ->set_required(true),
                Field::make('text', 'title', 'Titel / Barrierefreiheit (optional)')
                    ->set_default_value('Bewerbungsvideo'),
            ])
            // -> contact_form (Outro 2/2 – Fragezeichen-Kontaktformular)
            ->add_fields('contact_form', 'Kontaktformular (Outro)', [
                Field::make('text', 'side_title', 'Vertikaler Seitentitel')
                    ->set_default_value('CONTACT'),
                Field::make('text', 'form_shortcode', 'Contact Form 7 Shortcode')
                    ->set_help_text('Den Shortcode aus Contact Form 7 hier einfügen, z. B. [contact-form-7 id="123" title="Kontakt"]')
                    ->set_required(true),
            ])
            // -> text_content (Fließtext für Impressum, Datenschutz etc.)
            ->add_fields('text_content', 'Fließtext (Impressum / Datenschutz)', [
                Field::make('text', 'side_title', 'Vertikaler Seitentitel (optional)')
                    ->set_help_text('Z. B. LEGAL oder INFO – leer lassen, wenn keiner angezeigt werden soll.'),
                Field::make('rich_text', 'content', 'Textinhalt')
                    ->set_required(true),
            ])
            // todo: add new modules here
            // -> SETTINGS
            ->set_layout('tabbed-vertical')
    ]);

// -> Funktion, um die Module und die entsprechenden Templates auf der Seite zu laden
function render_modules (): void {
    $modules = carbon_get_the_post_meta('modules');
    if (empty($modules)) {
        return;
    }
    foreach ($modules as $module) {
        // -> Modifiziere die Daten des Moduls, falls nötig, basierend auf dem Modultyp
        switch ($module['_type']) {
            case 'example':
                $module['image'] = get_media_by_id($module['image']);
                break;
            case 'hero_default':
                $module['image'] = !empty($module['image'])
                    ? get_media_by_id($module['image'])
                    : null;
                break;
            case 'plot_navigation':
                // Keine Bildverarbeitung nötig
                break;
            case 'overview_film_projects':
                if (!empty($module['projects'])) {
                    foreach ($module['projects'] as &$project) {
                        $project['image'] = get_media_by_id($project['image']);
                        $project['permalink'] = !empty($project['project'][0]['id'])
                            ? get_permalink($project['project'][0]['id'])
                            : '#';
                    }
                    unset($project);
                }
                break;
            case 'overview_photo_projects':
                if (!empty($module['projects'])) {
                    foreach ($module['projects'] as &$project) {
                        $project['image_left'] = get_media_by_id($project['image_left']);
                        $project['image_right'] = get_media_by_id($project['image_right']);
                        $project['permalink'] = !empty($project['project'][0]['id'])
                            ? get_permalink($project['project'][0]['id'])
                            : '#';
                    }
                    unset($project);
                }
                break;
            case 'overview_graphic_projects':
                if (!empty($module['projects'])) {
                    foreach ($module['projects'] as &$project) {
                        $project['permalink'] = !empty($project['linked_project'][0]['id'])
                            ? get_permalink($project['linked_project'][0]['id'])
                            : '';
                    }
                    unset($project);
                }
                break;
            case 'about_badge':
                $module['image'] = get_media_by_id($module['image']);
                break;
            case 'video_embed':
                // Keine Bildverarbeitung nötig – YouTube-ID wird im Template extrahiert
                break;
            case 'contact_form':
                // Shortcode wird direkt im Template gerendert
                break;
            case 'text_content':
                // Keine Bildverarbeitung nötig – Rich-Text wird direkt im Template ausgegeben
                break;
            // todo: add data modifications for modules here as a new case
        }

        // -> Laden des Templates basierend auf dem Modultyp und weitergeben der Daten
        get_template_part(
            'frontend/views/modules/' . $module['_type'],
            null,
            [
                'data' => $module
            ]
        );
    }
}