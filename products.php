<?php

require_once __DIR__ . '/data/products-data.php';
require_once __DIR__ . '/includes/flash.php';

$html = apply_common_template_transforms(load_embedded_template('products'));
$html = replace_script_array($html, 'products', get_all_products());
$html = inject_before_body_end($html, page_runtime_bundle($flash_script));

echo $html;
