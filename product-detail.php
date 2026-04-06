<?php

require_once __DIR__ . '/data/products-data.php';
require_once __DIR__ . '/includes/flash.php';

$login_redirect_pattern = 'login.php?product_id=';

$html = apply_common_template_transforms(load_embedded_template('product-detail'));
$html = replace_script_array($html, 'products', get_all_products());
$html = str_replace(
    "function getCurrentUser() {\n        return localStorage.getItem('currentUser') || sessionStorage.getItem('currentUser');\n      }",
    "function getCurrentUser() {\n        return window.currentUser || null;\n      }",
    $html
);
$confirm_submit_replacement = <<<'JS'
function confirmAndSubmit() {
        if (!pendingRental) return;
        const payload = new URLSearchParams({
          product_id: String(pendingRental.productId),
          start_date: pendingRental.startDate,
          end_date: pendingRental.endDate,
          delivery_method: pendingRental.deliveryMethod,
          total_days: String(pendingRental.days)
        });
        fetch('process/rental-create-process.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: payload.toString()
        })
        .then(response => response.json())
        .then(result => {
          if (!result.success) {
            alert(result.message || 'Failed to save rental.');
            return;
          }
          const rental = result.rental;
          closeKonfirmasiModal();
          showSuccessModal(rental);
          const startDateInput = document.getElementById(`start-date-${pendingRental.productId}`);
          const endDateInput = document.getElementById(`end-date-${pendingRental.productId}`);
          startDateInput.value = new Date().toISOString().split('T')[0];
          endDateInput.value = new Date(Date.now() + 86400000).toISOString().split('T')[0];
          document.querySelector(`input[name="delivery-method-${pendingRental.productId}"][value="pickup"]`).checked = true;
          calculateTotal(pendingRental.productId);
          pendingRental = null;
        })
        .catch(() => alert('Failed to save rental. Please try again.'));
      }
JS;
$html = preg_replace(
    '/function confirmAndSubmit\(\) \{[\s\S]*?pendingRental = null;\s*[\s\S]*?\n      \}/',
    $confirm_submit_replacement,
    $html,
    1
) ?? $html;
$html = str_replace(
    '<button onclick="showKonfirmasiModal(${product.id})"',
    '<button type="button" onclick="showKonfirmasiModal(${product.id})"',
    $html
);
$html = inject_before_body_end($html, '<script>window.currentUser = ' . json_encode(current_user(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ';
window.addEventListener("DOMContentLoaded", function () {
  if (!window.currentUser) return;
  const navLinks = Array.from(document.querySelectorAll("a"));
  const loginLink = navLinks.find(function (link) { return link.textContent.trim() === "Masuk"; });
  if (loginLink) {
    loginLink.textContent = "Logout";
    loginLink.setAttribute("href", "logout.php");
  }
  const browseLink = navLinks.find(function (link) { return link.textContent.trim() === "Jelajahi Peralatan"; });
  if (browseLink) {
    browseLink.setAttribute("href", "products-floating.php");
  }
  const breadcrumbLink = navLinks.find(function (link) { return link.textContent.trim() === "Produk"; });
  if (breadcrumbLink) {
    breadcrumbLink.setAttribute("href", "products-floating.php");
  }
});
document.addEventListener("click", function (event) {
  const trigger = event.target.closest("button");
  if (!trigger) return;
  if (!trigger.textContent.includes("Ajukan Rental")) return;
  if (typeof window.showKonfirmasiModal !== "function" || !window.currentProduct) return;
  event.preventDefault();
  window.showKonfirmasiModal(window.currentProduct.id);
});
</script>' . page_runtime_bundle($flash_script));

echo $html;
