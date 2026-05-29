<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
require_login();
require_role(['lecturer', 'admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? null)) {
    redirect('study-materials.php?upload=failed');
}

$config = app_config();
$file = $_FILES['material_file'] ?? null;

if (!$file || $file['error'] !== UPLOAD_ERR_OK || $file['size'] > $config['upload_max_bytes']) {
    redirect('study-materials.php?upload=failed');
}

$extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if (!in_array($extension, $config['allowed_upload_extensions'], true)) {
    redirect('study-materials.php?upload=type');
}

$safeName = preg_replace('/[^A-Za-z0-9._-]+/', '-', pathinfo($file['name'], PATHINFO_FILENAME));
$storedName = $safeName . '-' . time() . '.' . $extension;
$target = PUBLIC_PATH . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $storedName;

if (!move_uploaded_file($file['tmp_name'], $target)) {
    redirect('study-materials.php?upload=failed');
}

$user = current_user();
repository()->createMaterial([
    'file_name' => $file['name'],
    'file_path' => 'uploads/' . $storedName,
    'file_size' => human_file_size((int) $file['size']),
    'file_type' => strtoupper($extension),
    'module_code' => (string) ($_POST['module_code'] ?? ''),
    'module_name' => (string) ($_POST['module_code'] ?? ''),
    'semester' => (string) ($_POST['semester'] ?? 'Semester 2'),
    'uploaded_by' => $user['id'] ?? null,
    'date_uploaded' => 'Just now',
]);

redirect('study-materials.php?upload=success');
