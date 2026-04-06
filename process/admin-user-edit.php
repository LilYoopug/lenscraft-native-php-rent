<?php
require_once __DIR__ . '/../includes/admin-check.php';
require_once __DIR__ . '/../data/users/admin-data.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && update_user_record((int) ($_POST['id'] ?? 0), $_POST)) {
    set_flash('success', 'User berhasil diperbarui.');
} else {
    set_flash('error', 'Gagal memperbarui user.');
}
redirect_to('admin.php#users');

