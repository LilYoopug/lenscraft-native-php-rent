<?php

require_once __DIR__ . '/includes/auth-check.php';
require_once __DIR__ . '/data/products-data.php';
require_once __DIR__ . '/includes/flash.php';

$html = apply_common_template_transforms(load_embedded_template('products-floating'));
$html = replace_script_array($html, 'products', get_all_products());
$html = str_replace(
    '<a href="login.php" class="text-sm text-neutral-400 hover:text-white transition-colors" title="Logout">',
    '<a href="logout.php" class="text-sm text-neutral-400 hover:text-white transition-colors" title="Logout">',
    $html
);
$html = inject_before_body_end($html, '<script>window.currentUser = ' . json_encode(current_user(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ';</script>' . page_runtime_bundle($flash_script));

echo $html;
