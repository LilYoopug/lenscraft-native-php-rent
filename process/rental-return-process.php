<?php

require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../data/returns-data.php';
require_once __DIR__ . '/../data/rentals-data.php';
require_once __DIR__ . '/../data/activity-data.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

$rentalCode = (string) ($_POST['rental_code'] ?? '');
if ($rentalCode === '') {
    echo json_encode(['success' => false, 'message' => 'Rental code is required.']);
    exit;
}

if (!create_return_for_rental($rentalCode, (int) current_user()['id'])) {
    echo json_encode(['success' => false, 'message' => 'Gagal memproses pengembalian.']);
    exit;
}

$rentals = get_customer_rentals((int) current_user()['id']);
$rental = null;
foreach ($rentals as $item) {
    if ($item['id'] === $rentalCode) {
        $rental = $item;
        break;
    }
}

add_activity_log((int) current_user()['id'], current_user()['fullname'], current_user()['role'], 'return', 'Submitted equipment return.');
echo json_encode(['success' => true, 'rental' => $rental]);

