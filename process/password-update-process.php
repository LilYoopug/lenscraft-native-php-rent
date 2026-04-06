<?php

require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../data/users/customer-data.php';
require_once __DIR__ . '/../data/activity-data.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('settings.php');
}

$user = find_user_by_id((int) current_user()['id']);
$currentPassword = (string) ($_POST['current_password'] ?? '');
$newPassword = (string) ($_POST['new_password'] ?? '');
$confirmPassword = (string) ($_POST['confirm_password'] ?? '');

if (!$user || !password_verify($currentPassword, $user['password'])) {
    set_flash('error', 'Kata sandi saat ini tidak valid.');
    redirect_to('settings.php#security');
}

if ($newPassword === '' || $newPassword !== $confirmPassword) {
    set_flash('error', 'Konfirmasi kata sandi baru tidak cocok.');
    redirect_to('settings.php#security');
}

if (update_customer_password((int) $user['id'], password_hash($newPassword, PASSWORD_DEFAULT))) {
    add_activity_log((int) $user['id'], $user['fullname'], $user['role'], 'security', 'Changed account password.');
    set_flash('success', 'Kata sandi berhasil diperbarui.');
} else {
    set_flash('error', 'Gagal memperbarui kata sandi.');
}

redirect_to('settings.php#security');

