<?php

require_once __DIR__ . '/includes/auth-check.php';
require_once __DIR__ . '/data/products-data.php';
require_once __DIR__ . '/data/rentals-data.php';
require_once __DIR__ . '/includes/flash.php';

$return_modal_marker = 'return-modal';

$html = apply_common_template_transforms(load_embedded_template('rentals'));
$html = replace_script_array($html, 'products', get_all_products());
$html = replace_script_array($html, 'sampleRentals', get_customer_rentals((int) current_user()['id']));
$html = preg_replace('/function loadRentals\(\) \{[\s\S]*?return sampleRentals;\n      \}/', "function loadRentals() {\n        return sampleRentals;\n      }", $html, 1) ?? $html;
$html = preg_replace(
    '/function confirmReturn\(\) \{[\s\S]*?\n      \}/',
    "function confirmReturn() {\n        if (!pendingReturnRentalId) return;\n        fetch('process/rental-return-process.php', {\n          method: 'POST',\n          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },\n          body: new URLSearchParams({ rental_code: pendingReturnRentalId }).toString()\n        })\n        .then(response => response.json())\n        .then(result => {\n          if (!result.success) {\n            showErrorModal(result.message || 'Return failed.');\n            return;\n          }\n          closeReturnModal();\n          showReturnSuccessModal(result.rental);\n          setTimeout(() => { window.location.href = 'rentals.php'; }, 600);\n        })\n        .catch(() => showErrorModal('Return failed. Please try again.'));\n      }",
    $html,
    1
) ?? $html;
$html = inject_before_body_end($html, '<script>window.currentUser = ' . json_encode(current_user(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ';</script>' . page_runtime_bundle($flash_script));

echo $html;
