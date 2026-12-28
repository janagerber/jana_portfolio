<?php
$menu = get_menu_by_slug('main');
$logo = get_globals_logo();

// Aktuelle Seiten-URL (ohne Query-Parameter und abschließenden Slash normalisiert)
$current_path = untrailingslashit(wp_parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
?>

<header data-layout="header">

    <a href="/" class="logo">
        <?= esc_html($logo ?: 'JANA GERBER') ?>
    </a>

    <nav class="nav-container">
        <ul class="nav">
            <?php foreach ($menu as $item) :
                $item_path = untrailingslashit(wp_parse_url($item['url'], PHP_URL_PATH) ?: '/');
                $is_active = ($item_path === $current_path);
            ?>
                <li class="nav-item<?= $is_active ? ' is-active' : '' ?>">
                    <a target="<?= esc_attr($item['target']) ?>"
                       href="<?= esc_url($item['url']) ?>"
                       <?= $is_active ? 'aria-current="page"' : '' ?>>
                        <?= esc_html($item['title']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>

</header>