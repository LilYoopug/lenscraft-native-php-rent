<?php
require_once __DIR__ . '/../includes/admin-check.php';
require_once __DIR__ . '/../data/products-data.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && create_product_record($_POST)) {
    set_flash('success', 'Produk berhasil ditambahkan.');
} else {
    set_flash('error', 'Gagal menambah produk.');
}
redirect_to('admin.php#tools-stock');

