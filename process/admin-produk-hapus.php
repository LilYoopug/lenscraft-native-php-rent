<?php
require_once __DIR__ . '/../includes/admin-check.php';
require_once __DIR__ . '/../data/products-data.php';
if (delete_product_record((int) ($_GET['id'] ?? $_POST['id'] ?? 0))) {
    set_flash('success', 'Produk berhasil dihapus.');
} else {
    set_flash('error', 'Gagal menghapus produk.');
}
redirect_to('admin.php#tools-stock');

