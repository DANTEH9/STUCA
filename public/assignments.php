<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
require_login();

$repo = repository();
$moduleOptions = array_unique(array_column($repo->getModules(), 'module_name'));
$filters = [
    'module_name' => request_value('module_name'),
    'semester' => request_value('semester'),
    'submission_type' => request_value('submission_type'),
    'status' => request_value('status'),
    'search' => request_value('search'),
];
$assignments = $repo->getAssignments($filters);
$pagination = paginate($assignments, (int) request_value('page', '1'), app_config('items_per_page'));

page_start('Assignments', 'assignments');
?>
<section class="page-title-row">
    <h2>Assignments</h2>
</section>

<section class="page-toolbar">
    <form method="get" class="filter-bar">
        <select name="module_name" aria-label="Module name">
            <option value="">Module Name</option>
            <?php foreach ($moduleOptions as $moduleName): ?>
                <option value="<?= e($moduleName) ?>" <?= selected($filters['module_name'], $moduleName) ?>><?= e($moduleName) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="semester" aria-label="Semester">
            <option value="">Semester</option>
            <option value="Semester 1" <?= selected($filters['semester'], 'Semester 1') ?>>Semester 1</option>
            <option value="Semester 2" <?= selected($filters['semester'], 'Semester 2') ?>>Semester 2</option>
        </select>
        <select name="submission_type" aria-label="Submission type">
            <option value="">Submission Type</option>
            <option value="Hard Copy" <?= selected($filters['submission_type'], 'Hard Copy') ?>>Hard Copy</option>
            <option value="Online / Email" <?= selected($filters['submission_type'], 'Online / Email') ?>>Online / Email</option>
        </select>
        <select name="status" aria-label="Status">
            <option value="">Status</option>
            <option value="Open" <?= selected($filters['status'], 'Open') ?>>Open</option>
            <option value="Submitted" <?= selected($filters['status'], 'Submitted') ?>>Submitted</option>
            <option value="Closed" <?= selected($filters['status'], 'Closed') ?>>Closed</option>
        </select>
        <input type="search" name="search" value="<?= e($filters['search']) ?>" placeholder="Search">
        <button class="button yellow" type="submit">Search</button>
    </form>
</section>

<section class="panel table-panel">
    <div class="table-actions">
        <span><?= e($pagination['total']) ?> assignments</span>
    </div>
    <div class="responsive-table">
        <table>
            <thead>
                <tr>
                    <th>Assignment Title</th>
                    <th>Module</th>
                    <th>Lecturer</th>
                    <th>Deadline</th>
                    <th>Submission Type</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pagination['items'] as $assignment): ?>
                    <tr>
                        <td>
                            <strong><?= e($assignment['title']) ?></strong>
                            <span><?= e($assignment['module_name']) ?></span>
                        </td>
                        <td>
                            <strong><?= e($assignment['module_name']) ?></strong>
                            <span><?= e($assignment['module_code']) ?></span>
                        </td>
                        <td><?= e($assignment['lecturer']) ?></td>
                        <td><?= e(date('d M Y', strtotime($assignment['deadline']))) ?></td>
                        <td><span class="pill <?= str_contains($assignment['submission_type'], 'Online') ? 'success' : 'warning' ?>"><?= e($assignment['submission_type']) ?></span></td>
                        <td><a class="button primary" href="assignments.php?search=<?= e(urlencode($assignment['title'])) ?>">View</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php
pagination_controls($pagination);
page_end();
