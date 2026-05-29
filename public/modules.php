<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
require_login();

$repo = repository();
$filters = [
    'semester' => request_value('semester'),
    'search' => request_value('search'),
];
$modules = $repo->getModules($filters);
$pagination = paginate($modules, (int) request_value('page', '1'), app_config('items_per_page'));

page_start('Modules', 'modules');
?>
<section class="page-title-row">
    <h2>Modules</h2>
</section>

<section class="page-toolbar">
    <form method="get" class="filter-bar">
        <select name="semester" aria-label="Semester">
            <option value="">Semester</option>
            <option value="Semester 1" <?= selected($filters['semester'], 'Semester 1') ?>>Semester 1</option>
            <option value="Semester 2" <?= selected($filters['semester'], 'Semester 2') ?>>Semester 2</option>
        </select>
        <input type="search" name="search" value="<?= e($filters['search']) ?>" placeholder="Search modules">
        <button class="button yellow" type="submit">Search</button>
    </form>
</section>

<section class="panel table-panel">
    <div class="table-actions">
        <span class="chip">All Modules</span>
        <span><?= e($pagination['total']) ?> records</span>
    </div>
    <div class="responsive-table">
        <table>
            <thead>
                <tr>
                    <th>Module Name</th>
                    <th>Lecturer</th>
                    <th>CA (60)</th>
                    <th>UE (40)</th>
                    <th>Credits</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pagination['items'] as $module): ?>
                    <tr>
                        <td>
                            <strong><?= e($module['module_name']) ?> <small>(<?= e($module['code']) ?>)</small></strong>
                            <span><?= e($module['description']) ?></span>
                        </td>
                        <td>
                            <strong><?= e($module['lecturer']) ?></strong>
                            <span><?= e($module['semester']) ?></span>
                            <a class="button subtle inline-action" href="assignments.php?module_name=<?= e(urlencode($module['module_name'])) ?>">View Assignments</a>
                        </td>
                        <td>
                            <strong><?= e($module['ca_score']) ?></strong>
                            <div class="meter"><span style="width: <?= e((string) min(100, (int) $module['ca_score'] * 1.67)) ?>%"></span></div>
                        </td>
                        <td>
                            <strong><?= e($module['ue_score']) ?></strong>
                            <div class="meter blue"><span style="width: <?= e((string) min(100, (int) $module['ue_score'] * 2.5)) ?>%"></span></div>
                        </td>
                        <td><?= e($module['credits']) ?></td>
                        <td class="action-cell">
                            <a class="button subtle" href="timetable.php?search=<?= e(urlencode($module['module_name'])) ?>">View Timetable</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php
pagination_controls($pagination);
page_end();
