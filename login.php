<?php

require_once __DIR__ . '/includes/flash.php';

if (is_logged_in()) {
    $role = current_user()['role'] ?? 'user';
    if ($role === 'admin') {
        redirect_to('admin.php');
    }
    if ($role === 'staff') {
        redirect_to('staff.php');
    }
    redirect_to('products-floating.php');
}

$requestedProductId = trim((string) ($_GET['product_id'] ?? ''));
$html = apply_common_template_transforms(load_embedded_template('login'));
$html = str_replace(
    '<form class="space-y-6 auth-panel p-8 rounded-[1.75rem]" id="login-form">',
    '<form class="space-y-6 auth-panel p-8 rounded-[1.75rem]" id="login-form" action="process/login-process.php" method="POST">' . ($requestedProductId !== '' ? '<input type="hidden" name="product_id" value="' . e($requestedProductId) . '">' : ''),
    $html
);
$html = preg_replace('/<script>[\s\S]*<\/script>\s*<\/body>/', '<script>
function togglePassword(inputId, button) {
  const input = document.getElementById(inputId);
  const icon = button.querySelector("svg");
  if (input.type === "password") {
    input.type = "text";
    icon.innerHTML = \'<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />\';
  } else {
    input.type = "password";
    icon.innerHTML = \'<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />\';
  }
}
</script>' . page_runtime_bundle($flash_script) . '</body>', $html, 1) ?? $html;

echo $html;
