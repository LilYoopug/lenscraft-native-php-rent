<?php

require_once __DIR__ . '/../includes/functions.php';

function normalize_product_row(array $row)
{
    return [
        'id' => (int) $row['id'],
        'name' => $row['name'],
        'brand' => $row['brand'],
        'category' => $row['category_slug'],
        'price' => (float) $row['price_per_day'],
        'discount' => (int) $row['discount_percentage'],
        'description' => $row['description'],
        'image' => $row['image_path'],
        'inStock' => (bool) $row['in_stock'],
        'stock' => (int) $row['stock_available'],
    ];
}

function get_all_products()
{
    return array_map('normalize_product_row', db_fetch_all('SELECT * FROM products WHERE status = "active" ORDER BY id ASC'));
}

function get_product_row($id)
{
    return db_fetch_one('SELECT * FROM products WHERE id = ?', [$id]);
}

function get_product_by_id($id)
{
    $row = get_product_row($id);

    return $row ? normalize_product_row($row) : null;
}

function get_related_products($id, $category)
{
    return array_map(
        'normalize_product_row',
        db_fetch_all('SELECT * FROM products WHERE id <> ? AND category_slug = ? AND status = "active" ORDER BY id ASC LIMIT 4', [$id, $category])
    );
}

function get_admin_products()
{
    return db_fetch_all('SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id ORDER BY p.id ASC');
}

function create_product_record(array $data)
{
    return db_execute(
        'INSERT INTO products (category_id, name, brand, category_slug, price_per_day, discount_percentage, description, image_path, stock_total, stock_available, in_stock, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
        [
            $data['category_id'] ?? 1,
            $data['name'] ?? '',
            $data['brand'] ?? '',
            $data['category_slug'] ?? 'mirrorless',
            $data['price_per_day'] ?? 0,
            $data['discount_percentage'] ?? 0,
            $data['description'] ?? '',
            $data['image_path'] ?? 'assets/images/gear-placeholder.svg',
            $data['stock_total'] ?? 1,
            $data['stock_available'] ?? 1,
            $data['in_stock'] ?? 1,
            $data['status'] ?? 'active',
        ]
    );
}

function update_product_record($id, array $data)
{
    return db_execute(
        'UPDATE products SET category_id = ?, name = ?, brand = ?, category_slug = ?, price_per_day = ?, discount_percentage = ?, description = ?, image_path = ?, stock_total = ?, stock_available = ?, in_stock = ?, status = ? WHERE id = ?',
        [
            $data['category_id'] ?? 1,
            $data['name'] ?? '',
            $data['brand'] ?? '',
            $data['category_slug'] ?? 'mirrorless',
            $data['price_per_day'] ?? 0,
            $data['discount_percentage'] ?? 0,
            $data['description'] ?? '',
            $data['image_path'] ?? 'assets/images/gear-placeholder.svg',
            $data['stock_total'] ?? 1,
            $data['stock_available'] ?? 1,
            $data['in_stock'] ?? 1,
            $data['status'] ?? 'active',
            $id,
        ]
    );
}

function delete_product_record($id)
{
    return db_execute('DELETE FROM products WHERE id = ?', [$id]);
}

function update_product_stock_after_rental($productId, $delta)
{
    $row = get_product_row($productId);
    if (!$row) {
        return false;
    }

    $available = max(0, (int) $row['stock_available'] + (int) $delta);

    return db_execute(
        'UPDATE products SET stock_available = ?, in_stock = ? WHERE id = ?',
        [$available, $available > 0 ? 1 : 0, $productId]
    );
}
