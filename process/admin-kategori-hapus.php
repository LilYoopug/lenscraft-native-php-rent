<?php
require_once __DIR__ . '/../includes/admin-check.php';
require_once __DIR__ . '/../data/categories-data.php';
if (delete_category_record((int) ($_GET['id'] ?? $_POST['id'] ?? 0))) {
    set_flash('success', 'Kategori berhasil dihapus.');
} else {
    set_flash('error', 'Gagal menghapus kategori.');
}
redirect_to('admin.php#categories');

