<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
require_login();

$user = current_user();
$repo = repository();
$stats = $repo->getStats($user);
$announcements = array_slice($repo->getAnnouncements(), 0, 3);
$assignments = array_slice($repo->getAssignments(), 0, 3);
$materials = array_slice($repo->getMaterials(), 0, 4);

page_start('Dashboard', 'dashboard');
?>
<section class="page-title-row">
    <div>
        <h2>Dashboard</h2>
        <p><?= e($user['program'] ?? 'Student Course Assistance System') ?></p>
    </div>
</section>

<section class="stats-grid">
    <article class="stat-card">
        <span>Modules</span>
        <strong><?= e($stats['modules']) ?></strong>
        <small>Active modules</small>
    </article>
    <article class="stat-card">
        <span>Assignments</span>
        <strong><?= e($stats['assignments']) ?></strong>
        <small>Assignments listed</small>
    </article>
    <article class="stat-card">
        <span>Study Materials</span>
        <strong><?= e($stats['materials']) ?></strong>
        <small>Files available</small>
    </article>
    <article class="stat-card">
        <span>Average Score</span>
        <strong><?= e($stats['average']) ?>%</strong>
        <small>Current performance</small>
    </article>
</section>

<section class="dashboard-grid">
    <article class="panel">
        <div class="panel-heading">
            <h2>Upcoming Assignments</h2>
            <a href="assignments.php">View all</a>
        </div>
        <div class="list-stack">
            <?php foreach ($assignments as $assignment): ?>
                <a class="list-item" href="assignments.php?search=<?= e(urlencode($assignment['title'])) ?>">
                    <span>
                        <strong><?= e($assignment['title']) ?></strong>
                        <small><?= e($assignment['module_name']) ?> - <?= e($assignment['submission_type']) ?></small>
                    </span>
                    <span class="pill"><?= e(date('d M', strtotime($assignment['deadline']))) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </article>

    <article class="panel">
        <div class="panel-heading">
            <h2>Recent Materials</h2>
            <a href="study-materials.php">View all</a>
        </div>
        <div class="list-stack">
            <?php foreach ($materials as $material): ?>
                <a class="list-item" href="study-materials.php?search=<?= e(urlencode($material['file_name'])) ?>">
                    <span>
                        <strong><?= e($material['file_name']) ?></strong>
                        <small><?= e($material['module_name']) ?> - <?= e($material['date_uploaded']) ?></small>
                    </span>
                    <span class="pill soft"><?= e($material['file_type']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </article>
</section>

<section class="panel">
    <div class="panel-heading">
        <h2>Announcements</h2>
        <a href="announcements.php">Open board</a>
    </div>
    <div class="announcement-grid">
        <?php foreach ($announcements as $announcement): ?>
            <article class="announcement-card">
                <span><?= e(date('d M Y', strtotime($announcement['date_posted']))) ?></span>
                <h3><?= e($announcement['title']) ?></h3>
                <p><?= e($announcement['body']) ?></p>
                <small><?= e($announcement['author']) ?></small>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php
page_end();
