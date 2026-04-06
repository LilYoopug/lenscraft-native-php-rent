<?php
require_once __DIR__ . '/../includes/admin-check.php';
require_once __DIR__ . '/../data/users/admin-data.php';
if (delete_user_record((int) ($_GET['id'] ?? $_POST['id'] ?? 0))) {
    set_flash('success', 'User berhasil dihapus.');
} else {
    set_flash('error', 'Gagal menghapus user.');
}
redirect_to('admin.php#users');

