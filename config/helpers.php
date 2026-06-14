<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function base_url($path = '') {
    return 'http://localhost/smartwaste_monitor/' . ltrim($path, '/');
}

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . base_url('login.php'));
        exit;
    }
}

function status_by_volume($volume) {
    if ($volume >= 0 && $volume <= 40) return 'Kosong';
    if ($volume >= 41 && $volume <= 80) return 'Penuh';
    return 'Overflow';
}

function upload_foto($file) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) return null;
    $allowed = ['jpg', 'jpeg', 'png'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) return false;
    $filename = time() . '_' . uniqid() . '.' . $ext;
    $target = __DIR__ . '/../uploads/' . $filename;
    if (move_uploaded_file($file['tmp_name'], $target)) return $filename;
    return false;
}
?>
