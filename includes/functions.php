<?php

require_once __DIR__ . '/../config/base_url.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/templates.php';

function app_db()
{
    global $pdo;

    return $pdo;
}

function db_ready()
{
    return app_db() instanceof PDO;
}

function require_db_connection()
{
    global $db_connection_error;

    if (!db_ready()) {
        throw new RuntimeException('Database connection is required. ' . ($db_connection_error ?: 'No active PDO connection.'));
    }
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function base_url_path($path = '')
{
    global $base_url;

    $prefix = rtrim((string) $base_url, '/');
    $suffix = ltrim((string) $path, '/');

    if ($prefix === '' && $suffix === '') {
        return '/';
    }

    if ($prefix === '') {
        return '/' . $suffix;
    }

    if ($suffix === '') {
        return $prefix;
    }

    return $prefix . '/' . $suffix;
}

function redirect_to($path)
{
    header('Location: ' . base_url_path($path));
    exit;
}

function set_flash($type, $message)
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function pull_flash()
{
    if (empty($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function flash_alert_script()
{
    $flash = pull_flash();

    if (!$flash) {
        return '';
    }

    return '<script>window.addEventListener("DOMContentLoaded",function(){alert(' . json_encode((string) $flash['message']) . ');});</script>';
}

function toast_runtime_script()
{
    return <<<'HTML'
<script>
(function () {
  if (window.__lenscraftToastInit) return;
  window.__lenscraftToastInit = true;

  const style = document.createElement('style');
  style.textContent = `
    .lenscraft-toast-stack {
      position: fixed;
      right: 1.25rem;
      bottom: 1.25rem;
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
      z-index: 9999;
      pointer-events: none;
      width: min(24rem, calc(100vw - 2rem));
    }
    .lenscraft-toast {
      pointer-events: auto;
      background: rgba(17, 17, 17, 0.94);
      color: #f5f5f5;
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-left: 4px solid #c7a65a;
      border-radius: 1rem;
      box-shadow: 0 16px 40px rgba(0, 0, 0, 0.35);
      backdrop-filter: blur(14px);
      padding: 0.95rem 1rem;
      font: 500 0.92rem/1.45 "Inter", sans-serif;
      transform: translateY(18px);
      opacity: 0;
      transition: opacity 0.22s ease, transform 0.22s ease;
    }
    .lenscraft-toast.is-visible {
      transform: translateY(0);
      opacity: 1;
    }
    .lenscraft-toast__row {
      display: flex;
      align-items: flex-start;
      gap: 0.75rem;
    }
    .lenscraft-toast__icon {
      flex-shrink: 0;
      width: 1.75rem;
      height: 1.75rem;
      border-radius: 9999px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: rgba(199, 166, 90, 0.16);
      color: #e5c277;
      font-size: 0.9rem;
      font-weight: 700;
    }
    .lenscraft-toast__message {
      flex: 1;
      white-space: pre-wrap;
      word-break: break-word;
    }
    .lenscraft-toast__close {
      flex-shrink: 0;
      border: 0;
      background: transparent;
      color: #a3a3a3;
      cursor: pointer;
      font: inherit;
      padding: 0;
      line-height: 1;
    }
    .lenscraft-toast__close:hover {
      color: #ffffff;
    }
  `;
  document.head.appendChild(style);

  const stack = document.createElement('div');
  stack.className = 'lenscraft-toast-stack';
  document.addEventListener('DOMContentLoaded', function () {
    if (!document.body.contains(stack)) {
      document.body.appendChild(stack);
    }
  });

  function showToast(message) {
    if (!document.body.contains(stack)) {
      document.body.appendChild(stack);
    }

    const toast = document.createElement('div');
    toast.className = 'lenscraft-toast';
    toast.innerHTML = `
      <div class="lenscraft-toast__row">
        <div class="lenscraft-toast__icon">!</div>
        <div class="lenscraft-toast__message"></div>
        <button type="button" class="lenscraft-toast__close" aria-label="Close">×</button>
      </div>
    `;
    toast.querySelector('.lenscraft-toast__message').textContent = String(message ?? '');
    toast.querySelector('.lenscraft-toast__close').addEventListener('click', function () {
      dismissToast(toast);
    });
    stack.appendChild(toast);

    requestAnimationFrame(function () {
      toast.classList.add('is-visible');
    });

    setTimeout(function () {
      dismissToast(toast);
    }, 4200);
  }

  function dismissToast(toast) {
    if (!toast || !toast.parentNode) return;
    toast.classList.remove('is-visible');
    setTimeout(function () {
      if (toast.parentNode) toast.parentNode.removeChild(toast);
    }, 220);
  }

  window.showToast = showToast;
  window.nativeAlert = window.alert.bind(window);
  window.alert = function (message) {
    showToast(message);
  };
})();
</script>
HTML;
}

function page_runtime_bundle($flashScript = '')
{
    return toast_runtime_script() . $flashScript;
}

function current_user()
{
    return $_SESSION['current_user'] ?? null;
}

function is_logged_in()
{
    return current_user() !== null;
}

function is_admin_user()
{
    return (current_user()['role'] ?? '') === 'admin';
}

function is_staff_user()
{
    $role = current_user()['role'] ?? '';

    return $role === 'staff' || $role === 'admin';
}

function db_fetch_all($sql, array $params = [])
{
    require_db_connection();
    $statement = app_db()->prepare($sql);
    $statement->execute($params);

    return $statement->fetchAll();
}

function db_fetch_one($sql, array $params = [])
{
    require_db_connection();
    $statement = app_db()->prepare($sql);
    $statement->execute($params);
    $row = $statement->fetch();

    return $row === false ? null : $row;
}

function db_execute($sql, array $params = [])
{
    require_db_connection();
    $statement = app_db()->prepare($sql);

    return $statement->execute($params);
}

function db_last_id()
{
    require_db_connection();
    return app_db()->lastInsertId();
}

function format_currency($amount)
{
    return '$' . number_format((float) $amount, 2);
}

function format_date_label($value)
{
    if (!$value) {
        return '-';
    }

    return date('M j, Y', strtotime((string) $value));
}

function product_daily_rate(array $product)
{
    $price = (float) ($product['price'] ?? $product['price_per_day'] ?? 0);
    $discount = (float) ($product['discount'] ?? $product['discount_percentage'] ?? 0);

    return $discount > 0 ? round($price * (1 - ($discount / 100))) : $price;
}

function build_rental_code()
{
    return 'RENT-' . date('Y') . '-' . str_pad((string) random_int(100, 999), 3, '0', STR_PAD_LEFT);
}

function build_return_code()
{
    return 'RET-' . date('Y') . '-' . str_pad((string) random_int(100, 999), 3, '0', STR_PAD_LEFT);
}

function app_route_map()
{
    return [
        'index.html' => 'index.php',
        'login.html' => 'login.php',
        'register.html' => 'register.php',
        'forgot-password.html' => 'forgot-password.php',
        'products.html' => 'products.php',
        'products-floating.html' => 'products-floating.php',
        'product-detail.html' => 'product-detail.php',
        'rentals.html' => 'rentals.php',
        'settings.html' => 'settings.php',
        'admin.html' => 'admin.php',
        'staff.html' => 'staff.php',
        'images/' => 'assets/images/',
    ];
}

function apply_common_template_transforms($html)
{
    return strtr($html, app_route_map());
}

function replace_script_array($html, $constName, $data)
{
    $pattern = '/const\s+' . preg_quote($constName, '/') . '\s*=\s*\[[\s\S]*?\];/';
    $replacement = 'const ' . $constName . ' = ' . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ';';

    return preg_replace($pattern, $replacement, $html, 1) ?? $html;
}

function replace_script_object($html, $constName, $data)
{
    $pattern = '/const\s+' . preg_quote($constName, '/') . '\s*=\s*\{[\s\S]*?\};/';
    $replacement = 'const ' . $constName . ' = ' . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ';';

    return preg_replace($pattern, $replacement, $html, $replacement === '' ? 0 : 1) ?? $html;
}

function inject_before_body_end($html, $snippet)
{
    if ($snippet === '') {
        return $html;
    }

    return str_replace('</body>', $snippet . '</body>', $html);
}

function render_template_page($template, array $replacements = [])
{
    $html = apply_common_template_transforms(load_embedded_template($template));

    foreach ($replacements as $search => $replace) {
        $html = str_replace($search, $replace, $html);
    }

    echo $html;
}
