<?php

require_once __DIR__ . '/../data/users/customer-data.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('login.php');
}

$login = trim((string) ($_POST['username'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
$remember = !empty($_POST['remember']);
$user = find_user_by_login($login);

if (!$user || !password_verify($password, $user['password'])) {
    set_flash('error', 'Username atau kata sandi tidak valid.');
    redirect_to('login.php');
}

$_SESSION['current_user'] = [
    'id' => (int) $user['id'],
    'fullname' => $user['fullname'],
    'email' => $user['email'],
    'username' => $user['username'],
    'role' => $user['role'],
];

if ($remember) {
    ini_set('session.cookie_lifetime', 60 * 60 * 24 * 30);
}

db_execute('UPDATE users SET last_active = NOW() WHERE id = ?', [$user['id']]);

$productId = trim((string) ($_POST['product_id'] ?? $_GET['product_id'] ?? ''));

if ($user['role'] === 'admin') {
    redirect_to('admin.php');
}
if ($user['role'] === 'staff') {
    redirect_to('staff.php');
}
if ($productId !== '') {
    redirect_to('product-detail.php?id=' . urlencode($productId));
}

redirect_to('products-floating.php');
