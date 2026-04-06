<?php
require_once __DIR__ . '/../includes/admin-check.php';
require_once __DIR__ . '/../data/products-data.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && update_product_record((int) ($_POST['id'] ?? 0), $_POST)) {
    set_flash('success', 'Produk berhasil diperbarui.');
} else {
    set_flash('error', 'Gagal memperbarui produk.');
}
redirect_to('admin.php#tools-stock');

