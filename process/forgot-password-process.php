<?php

require_once __DIR__ . '/../data/users/customer-data.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('forgot-password.php');
}

$email = trim((string) ($_POST['email'] ?? ''));
$user = find_user_by_email($email);

if ($user) {
    $token = bin2hex(random_bytes(16));
    db_execute(
        'INSERT INTO password_resets (user_id, email, token, expires_at, created_at) VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL 24 HOUR), NOW())',
        [$user['id'], $user['email'], $token]
    );
}

set_flash('success', 'Jika email terdaftar, tautan reset sudah dibuat untuk akun tersebut.');
redirect_to('forgot-password.php');

