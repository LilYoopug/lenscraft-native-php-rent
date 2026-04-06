<?php

require_once __DIR__ . '/products-data.php';
require_once __DIR__ . '/users/customer-data.php';

function normalize_rental_row(array $row)
{
    return [
        'id' => $row['rental_code'],
        'dbId' => (int) $row['id'],
        'product' => [
            'id' => (int) $row['product_id'],
            'name' => $row['product_name'],
            'brand' => $row['brand'],
            'category' => $row['category_slug'],
            'image' => $row['image_path'],
        ],
        'startDate' => $row['start_date'],
        'endDate' => $row['end_date'],
        'totalDays' => (int) $row['total_days'],
        'dailyRate' => (float) $row['daily_rate'],
        'discount' => (int) $row['discount_percentage'],
        'deliveryMethod' => $row['delivery_method'],
        'deliveryFee' => (float) $row['delivery_fee'],
        'total' => (float) $row['total_price'],
        'status' => $row['status'],
        'createdAt' => date('Y-m-d', strtotime($row['created_at'])),
        'approvedAt' => $row['approved_at'] ? date('Y-m-d', strtotime($row['approved_at'])) : null,
        'completedAt' => $row['completed_at'] ? date('Y-m-d', strtotime($row['completed_at'])) : null,
        'cancelledAt' => $row['cancelled_at'] ? date('Y-m-d', strtotime($row['cancelled_at'])) : null,
        'cancelReason' => $row['cancel_reason'],
    ];
}

function get_customer_rentals($userId)
{
    return array_map(
        'normalize_rental_row',
        db_fetch_all(
            'SELECT r.*, p.name AS product_name, p.brand, p.category_slug, p.image_path
             FROM rentals r
             JOIN products p ON p.id = r.product_id
             WHERE r.user_id = ?
             ORDER BY r.created_at DESC',
            [$userId]
        )
    );
}

function get_all_borrowings()
{
    return db_fetch_all(
        'SELECT r.*, u.fullname, p.name AS product_name, p.brand, p.category_slug, p.image_path
         FROM rentals r
         JOIN users u ON u.id = r.user_id
         JOIN products p ON p.id = r.product_id
         ORDER BY r.created_at DESC'
    );
}

function find_rental_by_code($rentalCode)
{
    return db_fetch_one('SELECT * FROM rentals WHERE rental_code = ?', [$rentalCode]);
}

function create_rental_request($userId, array $data)
{
    $product = get_product_row($data['product_id'] ?? 0);
    if (!$product) {
        return false;
    }

    $days = max(1, (int) $data['total_days']);
    $dailyRate = product_daily_rate([
        'price_per_day' => $product['price_per_day'],
        'discount_percentage' => $product['discount_percentage'],
    ]);
    $deliveryMethod = $data['delivery_method'] ?? 'pickup';
    $deliveryFee = $deliveryMethod === 'delivery' ? 15 : 0;
    $total = ($dailyRate * $days) + $deliveryFee;

    $saved = db_execute(
        'INSERT INTO rentals (rental_code, user_id, product_id, start_date, end_date, total_days, daily_rate, discount_percentage, delivery_method, delivery_fee, total_price, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "pending", NOW())',
        [
            build_rental_code(),
            $userId,
            $product['id'],
            $data['start_date'],
            $data['end_date'],
            $days,
            $dailyRate,
            $product['discount_percentage'],
            $deliveryMethod,
            $deliveryFee,
            $total,
        ]
    );

    if ($saved) {
        update_product_stock_after_rental($product['id'], -1);
    }

    return $saved;
}

function update_rental_status($rentalCode, $status, array $extra = [])
{
    $row = find_rental_by_code($rentalCode);
    if (!$row) {
        return false;
    }

    $approvedAt = $extra['approved_at'] ?? $row['approved_at'];
    $completedAt = $extra['completed_at'] ?? $row['completed_at'];
    $cancelledAt = $extra['cancelled_at'] ?? $row['cancelled_at'];
    $cancelReason = $extra['cancel_reason'] ?? $row['cancel_reason'];

    return db_execute(
        'UPDATE rentals SET status = ?, approved_at = ?, completed_at = ?, cancelled_at = ?, cancel_reason = ? WHERE rental_code = ?',
        [$status, $approvedAt, $completedAt, $cancelledAt, $cancelReason, $rentalCode]
    );
}

function delete_rental_record($rentalCode)
{
    return db_execute('DELETE FROM rentals WHERE rental_code = ?', [$rentalCode]);
}
