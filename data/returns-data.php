<?php

require_once __DIR__ . '/rentals-data.php';

function normalize_return_row(array $row)
{
    return [
        'id' => $row['return_code'],
        'rentalCode' => $row['rental_code'],
        'fullname' => $row['fullname'],
        'productName' => $row['product_name'],
        'brand' => $row['brand'],
        'category' => $row['category_slug'],
        'image' => $row['image_path'],
        'status' => $row['status'],
        'condition' => $row['condition_status'],
        'returnedAt' => $row['returned_at'] ? date('Y-m-d', strtotime($row['returned_at'])) : null,
        'createdAt' => date('Y-m-d', strtotime($row['created_at'])),
        'notes' => $row['notes'],
    ];
}

function get_all_returns()
{
    return array_map(
        'normalize_return_row',
        db_fetch_all(
            'SELECT re.*, r.rental_code, u.fullname, p.name AS product_name, p.brand, p.category_slug, p.image_path
             FROM returns re
             JOIN rentals r ON r.id = re.rental_id
             JOIN users u ON u.id = r.user_id
             JOIN products p ON p.id = r.product_id
             ORDER BY re.created_at DESC'
        )
    );
}

function create_return_for_rental($rentalCode, $processedBy = null)
{
    $rental = find_rental_by_code($rentalCode);
    if (!$rental) {
        return false;
    }

    $saved = db_execute(
        'INSERT INTO returns (return_code, rental_id, processed_by, condition_status, notes, status, returned_at, created_at) VALUES (?, ?, ?, "good", ?, "completed", NOW(), NOW())',
        [
            build_return_code(),
            $rental['id'],
            $processedBy,
            'Returned through customer flow.',
        ]
    );

    if ($saved) {
        update_rental_status($rentalCode, 'completed', ['completed_at' => date('Y-m-d H:i:s')]);
        update_product_stock_after_rental($rental['product_id'], 1);
    }

    return $saved;
}

function update_return_record($returnCode, array $data)
{
    return db_execute(
        'UPDATE returns SET condition_status = ?, notes = ?, status = ?, processed_by = ? WHERE return_code = ?',
        [
            $data['condition_status'] ?? 'good',
            $data['notes'] ?? '',
            $data['status'] ?? 'completed',
            $data['processed_by'] ?? null,
            $returnCode,
        ]
    );
}
