<?php
$data = $args['data'];
?>

<section class="text-content-module" data-module="text_content">
    <?php if (!empty($data['side_title'])): ?>
        <h2 class="side-title"><?= esc_html($data['side_title']) ?></h2>
    <?php endif; ?>

    <div class="text-content-inner">
        <?php if (!empty($data['content'])): ?>
            <div class="rich-text">
                <?= wp_kses_post(wpautop($data['content'])) ?>
            </div>
        <?php endif; ?>
    </div>
</section>