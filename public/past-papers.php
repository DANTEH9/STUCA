<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
require_login();

$repo = repository();
$filters = [
    'academic_year' => request_value('academic_year'),
    'study_year' => request_value('study_year'),
    'semester' => request_value('semester'),
    'exam_type' => request_value('exam_type'),
    'search' => request_value('search'),
];
$papers = $repo->getPastPapers($filters);
$pagination = paginate($papers, (int) request_value('page', '1'), app_config('items_per_page'));

page_start('Past Papers', 'past-papers');
?>
<section class="page-title-row">
    <h2>Past Papers</h2>
</section>

<section class="page-toolbar">
    <form method="get" class="filter-bar">
        <select name="academic_year" aria-label="Academic year">
            <option value="">Academic Year</option>
            <option value="2025/26" <?= selected($filters['academic_year'], '2025/26') ?>>2025/26</option>
            <option value="2024/25" <?= selected($filters['academic_year'], '2024/25') ?>>2024/25</option>
        </select>
        <select name="study_year" aria-label="Year of study">
            <option value="">Year of Study</option>
            <option value="1st Year" <?= selected($filters['study_year'], '1st Year') ?>>1st Year</option>
            <option value="2nd Year" <?= selected($filters['study_year'], '2nd Year') ?>>2nd Year</option>
        </select>
        <select name="semester" aria-label="Semester">
            <option value="">Select Semester</option>
            <option value="Semester 1" <?= selected($filters['semester'], 'Semester 1') ?>>Semester 1</option>
            <option value="Semester 2" <?= selected($filters['semester'], 'Semester 2') ?>>Semester 2</option>
        </select>
        <select name="exam_type" aria-label="Exam type">
            <option value="">Select Exam Type</option>
            <option value="UE" <?= selected($filters['exam_type'], 'UE') ?>>UE</option>
            <option value="Supplementary" <?= selected($filters['exam_type'], 'Supplementary') ?>>Supplementary</option>
            <option value="Test 1" <?= selected($filters['exam_type'], 'Test 1') ?>>Test 1</option>
            <option value="Special Exam" <?= selected($filters['exam_type'], 'Special Exam') ?>>Special Exam</option>
        </select>
        <input type="search" name="search" value="<?= e($filters['search']) ?>" placeholder="Search">
        <button class="button yellow" type="submit">Search</button>
    </form>
</section>

<section class="panel table-panel">
    <div class="table-actions">
        <span><?= e($pagination['total']) ?> past papers</span>
    </div>
    <div class="responsive-table">
        <table>
            <thead>
                <tr>
                    <th>Module</th>
                    <th>Academic Year</th>
                    <th>Year</th>
                    <th>Semester</th>
                    <th>Exam Type</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pagination['items'] as $paper): ?>
                    <tr>
                        <td>
                            <strong><?= e($paper['module_name']) ?> <small>(<?= e($paper['module_code']) ?>)</small></strong>
                            <span><?= e($paper['module_name']) ?></span>
                        </td>
                        <td><?= e($paper['academic_year']) ?></td>
                        <td><?= e($paper['study_year']) ?></td>
                        <td><?= e($paper['semester']) ?></td>
                        <td><?= e($paper['exam_type']) ?></td>
                        <td><a class="button yellow" href="<?= e($paper['file_path'] ?? '#') ?>" download>Download</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php
pagination_controls($pagination);
page_end();
