<?php
$data = $args['data'] ?? [];
$url = trim($data['youtube_url'] ?? '');
$title = !empty($data['title']) ? $data['title'] : 'Bewerbungsvideo';

// YouTube-Video-ID aus jedem gängigen Link-Format auslesen
$video_id = '';
if (!empty($url)) {
    if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match)) {
        $video_id = $match[1];
    }
}
?>

<section data-module="video_embed">
    <div class="video-wrapper">
        <?php if (!empty($video_id)) : ?>
            <iframe
                src="https://www.youtube-nocookie.com/embed/<?= esc_attr($video_id); ?>?rel=0"
                title="<?= esc_attr($title); ?>"
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                allowfullscreen
                loading="lazy">
            </iframe>
        <?php else : ?>
            <div class="video-placeholder">
                <p>Bitte gültigen YouTube-Link im Backend eintragen.</p>
            </div>
        <?php endif; ?>
    </div>
</section>