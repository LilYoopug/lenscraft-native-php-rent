<?php

require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../data/rentals-data.php';
require_once __DIR__ . '/../data/products-data.php';
require_once __DIR__ . '/../data/activity-data.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

$productId = (int) ($_POST['product_id'] ?? 0);
$startDate = (string) ($_POST['start_date'] ?? '');
$endDate = (string) ($_POST['end_date'] ?? '');
$deliveryMethod = (string) ($_POST['delivery_method'] ?? 'pickup');

if ($productId < 1 || $startDate === '' || $endDate === '') {
    echo json_encode(['success' => false, 'message' => 'Data rental tidak lengkap.']);
    exit;
}

$days = (new DateTime($startDate))->diff(new DateTime($endDate))->days + 1;
$saved = create_rental_request((int) current_user()['id'], [
    'product_id' => $productId,
    'start_date' => $startDate,
    'end_date' => $endDate,
    'total_days' => $days,
    'delivery_method' => $deliveryMethod,
]);

if (!$saved) {
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan rental.']);
    exit;
}

$rentals = get_customer_rentals((int) current_user()['id']);
$rental = $rentals[0] ?? null;
add_activity_log((int) current_user()['id'], current_user()['fullname'], current_user()['role'], 'rental', 'Created a new rental request.');

echo json_encode(['success' => true, 'rental' => $rental]);

