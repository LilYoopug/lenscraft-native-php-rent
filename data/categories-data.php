<?php

require_once __DIR__ . '/../includes/functions.php';

function get_all_categories()
{
    return db_fetch_all('SELECT * FROM categories ORDER BY name ASC');
}

function create_category(array $data)
{
    $slug = strtolower(trim((string) ($data['slug'] ?? $data['name'] ?? '')));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim((string) $slug, '-');

    return db_execute(
        'INSERT INTO categories (name, slug, description, icon, color, status) VALUES (?, ?, ?, ?, ?, ?)',
        [
            $data['name'] ?? '',
            $slug,
            $data['description'] ?? '',
            $data['icon'] ?? 'camera',
            $data['color'] ?? 'neutral',
            $data['status'] ?? 'active',
        ]
    );
}

function update_category_record($id, array $data)
{
    return db_execute(
        'UPDATE categories SET name = ?, description = ?, icon = ?, color = ?, status = ? WHERE id = ?',
        [
            $data['name'] ?? '',
            $data['description'] ?? '',
            $data['icon'] ?? 'camera',
            $data['color'] ?? 'neutral',
            $data['status'] ?? 'active',
            $id,
        ]
    );
}

function delete_category_record($id)
{
    return db_execute('DELETE FROM categories WHERE id = ?', [$id]);
}
