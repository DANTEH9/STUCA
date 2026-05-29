<?php

declare(strict_types=1);

function nav_items(): array
{
    return [
        ['key' => 'dashboard', 'label' => 'Dashboard', 'href' => 'dashboard.php', 'icon' => 'dashboard'],
        ['key' => 'timetable', 'label' => 'Timetable', 'href' => 'timetable.php', 'icon' => 'calendar'],
        ['key' => 'modules', 'label' => 'Modules', 'href' => 'modules.php', 'icon' => 'book'],
        ['key' => 'study-materials', 'label' => 'Study Materials', 'href' => 'study-materials.php', 'icon' => 'folder'],
        ['key' => 'assignments', 'label' => 'Assignments', 'href' => 'assignments.php', 'icon' => 'clipboard'],
        ['key' => 'results', 'label' => 'Results', 'href' => 'results.php', 'icon' => 'chart'],
        ['key' => 'past-papers', 'label' => 'Past Papers', 'href' => 'past-papers.php', 'icon' => 'archive'],
        ['key' => 'announcements', 'label' => 'Announcements', 'href' => 'announcements.php', 'icon' => 'signal'],
    ];
}

function nav_icon(string $icon): string
{
    $paths = [
        'dashboard' => '<path d="M4 11.2 12 5l8 6.2v7.1a1.7 1.7 0 0 1-1.7 1.7H5.7A1.7 1.7 0 0 1 4 18.3v-7.1Z"/><path d="M9.5 20v-6h5v6"/>',
        'calendar' => '<path d="M6.5 4.5v3M17.5 4.5v3M4.5 9.5h15"/><path d="M6.5 6h11A2.5 2.5 0 0 1 20 8.5v9A2.5 2.5 0 0 1 17.5 20h-11A2.5 2.5 0 0 1 4 17.5v-9A2.5 2.5 0 0 1 6.5 6Z"/><path d="M8 13h2M12 13h2M16 13h.01M8 16h2M12 16h2"/>',
        'book' => '<path d="M5.5 5.5A2.5 2.5 0 0 1 8 3h11v15.5H8a2.5 2.5 0 0 0-2.5 2.5V5.5Z"/><path d="M5.5 18.5A2.5 2.5 0 0 1 8 16h11"/><path d="M9 7h6M9 10h4"/>',
        'folder' => '<path d="M4 7.5A2.5 2.5 0 0 1 6.5 5h4l2 2.5h5A2.5 2.5 0 0 1 20 10v6.5a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 16.5v-9Z"/><path d="M4 10h16"/>',
        'clipboard' => '<path d="M9 5.5A2.5 2.5 0 0 1 11.5 3h1A2.5 2.5 0 0 1 15 5.5V6H9v-.5Z"/><path d="M8 5H6.5A2.5 2.5 0 0 0 4 7.5v11A2.5 2.5 0 0 0 6.5 21h11a2.5 2.5 0 0 0 2.5-2.5v-11A2.5 2.5 0 0 0 17.5 5H16"/><path d="M8 12h8M8 16h5"/>',
        'chart' => '<path d="M5 19V9M12 19V5M19 19v-7"/><path d="M3.5 20.5h17"/>',
        'archive' => '<path d="M5 7h14v12.5A1.5 1.5 0 0 1 17.5 21h-11A1.5 1.5 0 0 1 5 19.5V7Z"/><path d="M4 3h16v4H4zM9 11h6"/>',
        'signal' => '<path d="M6 15.5a8 8 0 0 1 12 0"/><path d="M8.8 18.2a4.4 4.4 0 0 1 6.4 0"/><path d="M12 21h.01"/><path d="M4 12.5a11.5 11.5 0 0 1 16 0"/>',
        'logout' => '<path d="M9.5 5H6.8A1.8 1.8 0 0 0 5 6.8v10.4A1.8 1.8 0 0 0 6.8 19h2.7"/><path d="M14 8l4 4-4 4M18 12H9"/>',
    ];

    $path = $paths[$icon] ?? $paths['dashboard'];

    return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $path . '</svg>';
}

function page_start(string $title, string $active): void
{
    $user = current_user();
    if ($user && !empty($user['email'])) {
        $freshUser = repository()->findUserByEmail($user['email']);
        if ($freshUser) {
            unset($freshUser['password_hash']);
            $_SESSION['user'] = $freshUser;
            $user = $freshUser;
        }
    }
    $config = app_config();
    $displayName = $user['name'] ?? 'Guest';
    $role = isset($user['role']) ? ucfirst($user['role']) : 'Visitor';
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="STUCA academic portal for modules, assignments, study materials, results, and past papers.">
        <title><?= e($title) ?> | <?= e($config['app_name']) ?></title>
        <link rel="stylesheet" href="assets/css/styles.css?v=20260527-compact-type2">
    </head>
    <body class="page-<?= e($active) ?>">
        <a class="skip-link" href="#content">Skip to content</a>
        <aside class="sidebar" id="sidebar">
            <a class="brand" href="dashboard.php" aria-label="STUCA dashboard">
                <img src="assets/img/stuca-logo.png" alt="STUCA Student Course Assistance System">
            </a>

            <div class="profile-card">
                <img class="avatar" src="assets/img/john-avatar.png" alt="<?= e($displayName) ?>">
                <strong><?= e($displayName) ?></strong>
                <span><?= e($role) ?></span>
            </div>

            <nav class="nav-list" aria-label="Primary navigation">
                <?php foreach (nav_items() as $item): ?>
                    <a class="<?= e(active_class($active, $item['key'])) ?>" href="<?= e($item['href']) ?>">
                        <span class="nav-icon"><?= nav_icon($item['icon']) ?></span>
                        <span><?= e($item['label']) ?></span>
                    </a>
                <?php endforeach; ?>
                <a href="logout.php">
                    <span class="nav-icon accent"><?= nav_icon('logout') ?></span>
                    <span>Logout</span>
                </a>
            </nav>
        </aside>

        <div class="app-shell">
            <header class="topbar">
                <button class="icon-button" type="button" data-sidebar-toggle aria-label="Toggle navigation">
                    <span></span><span></span><span></span>
                </button>
                <h1><?= e($title) ?></h1>
                <div class="topbar-user">
                    <button class="notification-button" type="button" aria-label="Notifications">
                        <span class="bell" aria-hidden="true"></span>
                    </button>
                    <span class="topbar-name"><?= e($displayName) ?></span>
                    <span class="topbar-avatar-wrap">
                        <img class="avatar tiny" src="assets/img/john-avatar.png" alt="<?= e($displayName) ?>">
                        <span class="badge">3</span>
                    </span>
                </div>
            </header>

            <main class="content" id="content">
    <?php
}

function page_end(): void
{
    ?>
            </main>
        </div>
        <script src="assets/js/app.js?v=20260527-smaller-type"></script>
    </body>
    </html>
    <?php
}

function pagination_controls(array $pagination): void
{
    $page = $pagination['page'];
    $pages = $pagination['pages'];
    ?>
    <div class="pagination">
        <a class="home-link" href="dashboard.php">Home</a>
        <div class="page-links">
            <a class="<?= $page <= 1 ? 'disabled' : '' ?>" href="?<?= e(build_query(['page' => max(1, $page - 1)])) ?>">Prev</a>
            <?php for ($i = 1; $i <= $pages; $i++): ?>
                <a class="<?= $page === $i ? 'current' : '' ?>" href="?<?= e(build_query(['page' => $i])) ?>"><?= e($i) ?></a>
            <?php endfor; ?>
            <a class="<?= $page >= $pages ? 'disabled' : '' ?>" href="?<?= e(build_query(['page' => min($pages, $page + 1)])) ?>">Next</a>
        </div>
        <span><?= e(app_config('items_per_page')) ?> per page</span>
    </div>
    <?php
}
