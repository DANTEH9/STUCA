<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
require_login();

$repo = repository();
$filters = [
    'semester' => request_value('semester'),
    'status' => request_value('status'),
    'search' => request_value('search'),
];
$results = $repo->getResults($filters);
$pagination = paginate($results, (int) request_value('page', '1'), app_config('items_per_page'));

page_start('Results', 'results');
?>
<section class="page-title-row">
    <h2>Results</h2>
</section>

<section class="page-toolbar">
    <form method="get" class="filter-bar">
        <select name="semester" aria-label="Semester">
            <option value="">Semester</option>
            <option value="Semester 1" <?= selected($filters['semester'], 'Semester 1') ?>>Semester 1</option>
            <option value="Semester 2" <?= selected($filters['semester'], 'Semester 2') ?>>Semester 2</option>
        </select>
        <select name="status" aria-label="Status">
            <option value="">Status</option>
            <option value="Pass" <?= selected($filters['status'], 'Pass') ?>>Pass</option>
            <option value="Repeat" <?= selected($filters['status'], 'Repeat') ?>>Repeat</option>
        </select>
        <input type="search" name="search" value="<?= e($filters['search']) ?>" placeholder="Search results">
        <button class="button yellow" type="submit">Search</button>
    </form>
</section>

<section class="panel table-panel">
    <div class="table-actions">
        <span><?= e($pagination['total']) ?> result records</span>
    </div>
    <div class="responsive-table">
        <table>
            <thead>
                <tr>
                    <th>Module</th>
                    <th>Semester</th>
                    <th>CA</th>
                    <th>UE</th>
                    <th>Total</th>
                    <th>Grade</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pagination['items'] as $result): ?>
                    <tr>
                        <td>
                            <strong><?= e($result['module_name']) ?></strong>
                            <span><?= e($result['module_code']) ?></span>
                        </td>
                        <td><?= e($result['semester']) ?></td>
                        <td><?= e($result['ca_score']) ?></td>
                        <td><?= e($result['ue_score']) ?></td>
                        <td><strong><?= e($result['total']) ?></strong></td>
                        <td><span class="pill success"><?= e($result['grade']) ?></span></td>
                        <td><?= e($result['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php
pagination_controls($pagination);
page_end();
