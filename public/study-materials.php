<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
require_login();

$repo = repository();
$user = current_user();
$moduleOptions = $repo->getModules();
$filters = [
    'module_name' => request_value('module_name'),
    'semester' => request_value('semester'),
    'search' => request_value('search'),
];
$materials = $repo->getMaterials($filters);
$pagination = paginate($materials, (int) request_value('page', '1'), app_config('items_per_page'));
$uploadNotice = request_value('upload');

page_start('Study Materials', 'study-materials');
?>
<section class="page-title-row">
    <h2>Study Materials</h2>
</section>

<section class="page-toolbar">
    <form method="get" class="filter-bar">
        <select name="module_name" aria-label="Module name">
            <option value="">Module Name</option>
            <?php foreach ($moduleOptions as $module): ?>
                <option value="<?= e($module['module_name']) ?>" <?= selected($filters['module_name'], $module['module_name']) ?>><?= e($module['module_name']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="semester" aria-label="Semester">
            <option value="">Semester</option>
            <option value="Semester 1" <?= selected($filters['semester'], 'Semester 1') ?>>Semester 1</option>
            <option value="Semester 2" <?= selected($filters['semester'], 'Semester 2') ?>>Semester 2</option>
        </select>
        <input type="search" name="search" value="<?= e($filters['search']) ?>" placeholder="Search files">
        <button class="button yellow" type="submit">Search</button>
    </form>
</section>

<?php if (in_array($user['role'], ['lecturer', 'admin'], true)): ?>
    <section class="panel compact">
        <div class="panel-heading">
            <h2>Upload Study Material</h2>
            <?php if ($uploadNotice === 'success'): ?><span class="pill success">Uploaded</span><?php endif; ?>
            <?php if (in_array($uploadNotice, ['failed', 'type'], true)): ?><span class="pill warning">Upload failed</span><?php endif; ?>
        </div>
        <form class="upload-form" action="upload-material.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <select name="module_code" required aria-label="Module">
                <?php foreach ($moduleOptions as $module): ?>
                    <option value="<?= e($module['code']) ?>"><?= e($module['module_name']) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="semester" required aria-label="Semester">
                <option value="Semester 1">Semester 1</option>
                <option value="Semester 2" selected>Semester 2</option>
            </select>
            <input type="file" name="material_file" required>
            <button class="button primary" type="submit">Upload</button>
        </form>
    </section>
<?php endif; ?>

<section class="panel table-panel">
    <div class="table-actions">
        <span><?= e($pagination['total']) ?> files</span>
    </div>
    <div class="responsive-table">
        <table>
            <thead>
                <tr>
                    <th>File Name</th>
                    <th>Module</th>
                    <th>Date Uploaded</th>
                    <th>Size</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pagination['items'] as $material): ?>
                    <tr>
                        <td>
                            <strong><?= e($material['file_name']) ?></strong>
                            <span><?= e($material['file_type']) ?></span>
                        </td>
                        <td><?= e($material['module_name']) ?></td>
                        <td><?= e($material['date_uploaded']) ?></td>
                        <td><?= e($material['file_size']) ?></td>
                        <td><a class="button yellow" href="<?= e($material['file_path'] ?? '#') ?>" download>Download</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php
pagination_controls($pagination);
page_end();
