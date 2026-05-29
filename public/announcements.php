<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
require_login();

$repo = repository();
$filters = [
    'class_group' => request_value('class_group'),
    'search' => request_value('search'),
];
$announcements = $repo->getAnnouncements($filters);
$pagination = paginate($announcements, (int) request_value('page', '1'), app_config('items_per_page'));

page_start('Announcements', 'announcements');
?>
<section class="page-title-row">
    <h2>Announcements</h2>
</section>

<section class="page-toolbar">
    <form method="get" class="filter-bar">
        <select name="class_group" aria-label="Class group">
            <option value="">Class Group</option>
            <option value="OD23IT" <?= selected($filters['class_group'], 'OD23IT') ?>>OD23IT</option>
            <option value="OD23COE" <?= selected($filters['class_group'], 'OD23COE') ?>>OD23COE</option>
        </select>
        <input type="search" name="search" value="<?= e($filters['search']) ?>" placeholder="Search announcements">
        <button class="button yellow" type="submit">Search</button>
    </form>
</section>

<section class="announcement-grid full">
    <?php foreach ($pagination['items'] as $announcement): ?>
        <article class="announcement-card panel">
            <span><?= e(date('d M Y', strtotime($announcement['date_posted']))) ?> - <?= e($announcement['class_group']) ?></span>
            <h2><?= e($announcement['title']) ?></h2>
            <p><?= e($announcement['body']) ?></p>
            <small><?= e($announcement['author']) ?></small>
        </article>
    <?php endforeach; ?>
</section>
<?php
pagination_controls($pagination);
page_end();
