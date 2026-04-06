<?php
require_once __DIR__ . '/../includes/admin-check.php';
require_once __DIR__ . '/../data/rentals-data.php';
if (delete_rental_record((string) ($_GET['rental_code'] ?? $_POST['rental_code'] ?? ''))) {
    set_flash('success', 'Peminjaman berhasil dihapus.');
} else {
    set_flash('error', 'Gagal menghapus peminjaman.');
}
redirect_to('admin.php#borrowings');

