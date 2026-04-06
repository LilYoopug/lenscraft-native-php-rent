<?php
require_once __DIR__ . '/../includes/admin-check.php';
require_once __DIR__ . '/../data/users/admin-data.php';
require_once __DIR__ . '/../data/activity-data.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && create_user_record([
    'fullname' => $_POST['fullname'] ?? '',
    'email' => $_POST['email'] ?? '',
    'username' => $_POST['username'] ?? '',
    'password' => password_hash((string) ($_POST['password'] ?? 'user123'), PASSWORD_DEFAULT),
    'role' => $_POST['role'] ?? 'user',
    'status' => $_POST['status'] ?? 'active',
])) {
    add_activity_log((int) current_user()['id'], current_user()['fullname'], current_user()['role'], 'user', 'Added a new user.');
    set_flash('success', 'User berhasil ditambahkan.');
} else {
    set_flash('error', 'Gagal menambah user.');
}
redirect_to('admin.php#users');

