<?php

require_once __DIR__ . '/includes/admin-check.php';
require_once __DIR__ . '/data/users/admin-data.php';
require_once __DIR__ . '/data/categories-data.php';
require_once __DIR__ . '/data/products-data.php';
require_once __DIR__ . '/data/rentals-data.php';
require_once __DIR__ . '/data/returns-data.php';
require_once __DIR__ . '/data/activity-data.php';
require_once __DIR__ . '/includes/flash.php';

if (false) {
    include __DIR__ . '/pages/admin/dashboard.php';
    include __DIR__ . '/pages/admin/users.php';
    include __DIR__ . '/pages/admin/categories.php';
    include __DIR__ . '/pages/admin/products.php';
    include __DIR__ . '/pages/admin/borrowings.php';
    include __DIR__ . '/pages/admin/returns.php';
    include __DIR__ . '/pages/admin/activity-log.php';
}

function admin_user_rows()
{
    return array_map(static function ($row) {
        return [
            'id' => (int) ($row['id'] ?? 0),
            'name' => $row['fullname'] ?? '',
            'email' => $row['email'] ?? '',
            'role' => $row['role'] ?? 'user',
            'status' => $row['status'] ?? 'active',
            'joined' => !empty($row['created_at']) ? date('Y-m-d', strtotime((string) $row['created_at'])) : '',
            'lastActive' => !empty($row['last_active']) ? date('Y-m-d H:i', strtotime((string) $row['last_active'])) : 'Never',
        ];
    }, get_admin_users());
}

function admin_category_rows()
{
    $products = get_admin_products();
    $counts = [];
    foreach ($products as $product) {
        $slug = $product['category_slug'] ?? '';
        $counts[$slug] = ($counts[$slug] ?? 0) + 1;
    }

    $iconMap = [
        'mirrorless' => 'camera',
        'lens' => 'lens',
        'video' => 'video',
        'audio' => 'audio',
        'tripod' => 'tripod',
        'light' => 'light',
        'lighting' => 'light',
        'accessory' => 'accessory',
        'accessories' => 'accessory',
    ];
    $colorMap = [
        'mirrorless' => 'blue',
        'lens' => 'purple',
        'video' => 'yellow',
        'audio' => 'red',
        'tripod' => 'indigo',
        'light' => 'orange',
        'lighting' => 'orange',
        'accessory' => 'teal',
        'accessories' => 'teal',
    ];

    return array_map(static function ($row) use ($counts, $iconMap, $colorMap) {
        $slug = $row['slug'] ?? '';

        return [
            'id' => (int) ($row['id'] ?? 0),
            'name' => $row['name'] ?? '',
            'description' => $row['description'] ?? '',
            'icon' => $iconMap[$slug] ?? 'accessory',
            'color' => $colorMap[$slug] ?? 'blue',
            'itemCount' => $counts[$slug] ?? 0,
            'status' => $row['status'] ?? 'active',
        ];
    }, get_all_categories());
}

function admin_inventory_rows()
{
    return array_map(static function ($row) {
        $available = (int) ($row['stock_available'] ?? 0);
        $total = (int) ($row['stock_total'] ?? 0);
        $status = 'available';
        if ($available <= 0) {
            $status = 'rented';
        } elseif (($row['status'] ?? 'active') !== 'active') {
            $status = 'maintenance';
        }

        return [
            'id' => (int) ($row['id'] ?? 0),
            'name' => $row['name'] ?? '',
            'brand' => $row['brand'] ?? '',
            'category' => $row['category_slug'] ?? '',
            'price' => (float) ($row['price_per_day'] ?? 0),
            'status' => $status,
            'stock' => $available,
            'totalStock' => $total,
            'image' => $row['image_path'] ?? 'assets/images/gear-placeholder.svg',
            'discount' => (int) ($row['discount_percentage'] ?? 0),
        ];
    }, get_admin_products());
}

function admin_borrowing_rows()
{
    $statusMap = [
        'pending' => 'pending',
        'upcoming' => 'pending',
        'active' => 'approved',
        'completed' => 'approved',
        'cancelled' => 'rejected',
        'rejected' => 'rejected',
    ];

    return array_map(static function ($row) use ($statusMap) {
        return [
            'id' => $row['rental_code'] ?? '',
            'customer' => $row['fullname'] ?? '',
            'equipment' => $row['product_name'] ?? '',
            'startDate' => $row['start_date'] ?? '',
            'endDate' => $row['end_date'] ?? '',
            'days' => (int) ($row['total_days'] ?? 0),
            'amount' => (float) ($row['total_price'] ?? 0),
            'status' => $statusMap[$row['status'] ?? 'pending'] ?? 'pending',
        ];
    }, get_all_borrowings());
}

function admin_return_rows()
{
    $statusMap = [
        'completed' => 'returned',
        'pending' => 'pending',
        'flagged' => 'damaged',
        'damaged' => 'damaged',
        'overdue' => 'overdue',
    ];

    return array_map(static function ($row) use ($statusMap) {
        return [
            'id' => $row['id'] ?? '',
            'customer' => $row['fullname'] ?? '',
            'equipment' => $row['productName'] ?? '',
            'returnDate' => $row['returnedAt'] ?? $row['createdAt'] ?? '',
            'condition' => $row['condition'] ?? 'good',
            'status' => $statusMap[$row['status'] ?? 'pending'] ?? 'pending',
            'notes' => $row['notes'] ?? '',
        ];
    }, get_all_returns());
}

function admin_activity_rows()
{
    $typeMap = [
        'rental' => 'transaction',
        'registration' => 'user',
        'profile' => 'user',
        'security' => 'security',
        'inventory' => 'inventory',
        'category' => 'inventory',
        'settings' => 'system',
        'data' => 'system',
        'return' => 'transaction',
        'user' => 'user',
    ];
    $iconMap = [
        'transaction' => 'shopping-cart',
        'user' => 'user',
        'inventory' => 'package',
        'system' => 'database',
        'security' => 'shield',
    ];
    $colorMap = [
        'transaction' => 'blue',
        'user' => 'purple',
        'inventory' => 'green',
        'system' => 'indigo',
        'security' => 'red',
    ];

    return array_map(static function ($row) use ($typeMap, $iconMap, $colorMap) {
        $type = $typeMap[$row['activity_type'] ?? 'system'] ?? 'system';
        $message = $row['message'] ?? '';
        $target = 'LensCraft';

        if (preg_match('/for ([^.]+)\.?$/', $message, $matches)) {
            $target = trim($matches[1]);
        } elseif (preg_match('/Updated (.+?)\./', $message, $matches)) {
            $target = trim($matches[1]);
        }

        return [
            'id' => (int) ($row['id'] ?? 0),
            'type' => $type,
            'user' => $row['actor_name'] ?? 'System',
            'action' => ucfirst(str_replace('-', ' ', (string) ($row['activity_type'] ?? 'activity'))),
            'target' => $target,
            'details' => $message,
            'timestamp' => $row['timestamp'] ?? date('Y-m-d H:i:s'),
            'icon' => $iconMap[$type] ?? 'alert',
            'color' => $colorMap[$type] ?? 'yellow',
        ];
    }, get_activity_logs());
}

$html = apply_common_template_transforms(load_embedded_template('admin'));
$html = str_replace(
    '<a href="login.php" class="text-sm text-neutral-400 hover:text-white transition-colors" title="Logout">',
    '<a href="logout.php" class="text-sm text-neutral-400 hover:text-white transition-colors" title="Logout">',
    $html
);
$html = replace_script_array($html, 'users', admin_user_rows());
$html = replace_script_array($html, 'categories', admin_category_rows());
$html = replace_script_array($html, 'inventory', admin_inventory_rows());
$html = replace_script_array($html, 'borrowingsData', admin_borrowing_rows());
$html = replace_script_array($html, 'returnsData', admin_return_rows());
$html = replace_script_array($html, 'activities', admin_activity_rows());
$html = inject_before_body_end($html, '<script>
function refreshAdminSection(sectionId) {
  if (sectionId === "users" && typeof renderPenggunaTable === "function") renderPenggunaTable();
  if (sectionId === "categories" && typeof renderKategori === "function") renderKategori();
  if (sectionId === "tools-stock" && typeof renderInventarisTable === "function") renderInventarisTable();
  if (sectionId === "borrowings" && typeof renderPeminjamanTable === "function") renderPeminjamanTable();
  if (sectionId === "returns" && typeof renderPengembalianTable === "function") renderPengembalianTable();
  if (sectionId === "activity-log" && typeof renderActivityTimeline === "function") renderActivityTimeline();
}

window.addEventListener("DOMContentLoaded", function () {
  ["users", "categories", "tools-stock", "borrowings", "returns", "activity-log"].forEach(refreshAdminSection);
  refreshAdminSection(window.location.hash.replace("#", ""));
});

window.addEventListener("hashchange", function () {
  refreshAdminSection(window.location.hash.replace("#", ""));
});
</script>' . page_runtime_bundle($flash_script));

echo $html;
