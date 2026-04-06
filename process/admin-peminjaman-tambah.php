<?php
require_once __DIR__ . '/../includes/admin-check.php';
require_once __DIR__ . '/../data/rentals-data.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && create_rental_request((int) ($_POST['user_id'] ?? 3), [
    'product_id' => $_POST['product_id'] ?? 0,
    'start_date' => $_POST['start_date'] ?? date('Y-m-d'),
    'end_date' => $_POST['end_date'] ?? date('Y-m-d'),
    'total_days' => $_POST['total_days'] ?? 1,
    'delivery_method' => $_POST['delivery_method'] ?? 'pickup',
])) {
    set_flash('success', 'Peminjaman berhasil ditambahkan.');
} else {
    set_flash('error', 'Gagal menambah peminjaman.');
}
redirect_to('admin.php#borrowings');

