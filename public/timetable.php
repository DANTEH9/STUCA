<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
require_login();

$repo = repository();
$filters = [
    'day' => request_value('day'),
    'search' => request_value('search'),
];
$timetable = $repo->getTimetable($filters);
$pagination = paginate($timetable, (int) request_value('page', '1'), app_config('items_per_page'));

page_start('Timetable', 'timetable');
?>
<section class="page-title-row">
    <h2>Timetable</h2>
</section>

<section class="page-toolbar">
    <form method="get" class="filter-bar">
        <select name="day" aria-label="Day">
            <option value="">Day</option>
            <?php foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day): ?>
                <option value="<?= e($day) ?>" <?= selected($filters['day'], $day) ?>><?= e($day) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="search" name="search" value="<?= e($filters['search']) ?>" placeholder="Search timetable">
        <button class="button yellow" type="submit">Search</button>
    </form>
</section>

<section class="panel table-panel">
    <div class="table-actions">
        <span><?= e($pagination['total']) ?> classes</span>
    </div>
    <div class="responsive-table">
        <table>
            <thead>
                <tr>
                    <th>Day</th>
                    <th>Time</th>
                    <th>Module</th>
                    <th>Lecturer</th>
                    <th>Room</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pagination['items'] as $slot): ?>
                    <tr>
                        <td><strong><?= e($slot['day']) ?></strong></td>
                        <td><?= e($slot['time']) ?></td>
                        <td>
                            <strong><?= e($slot['module_name']) ?></strong>
                            <span><?= e($slot['module_code']) ?></span>
                        </td>
                        <td><?= e($slot['lecturer']) ?></td>
                        <td><span class="pill soft"><?= e($slot['room']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php
pagination_controls($pagination);
page_end();
