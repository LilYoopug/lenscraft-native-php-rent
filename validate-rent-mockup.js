const fs = require("fs");
const path = require("path");
const { execFileSync } = require("child_process");

const rentDir = __dirname;

function read(file) {
  return fs.readFileSync(path.join(rentDir, file), "utf8");
}

function assert(condition, message) {
  if (!condition) {
    throw new Error(message);
  }
}

function assertIncludes(haystack, needle, message) {
  assert(haystack.includes(needle), message);
}

function assertNotIncludes(haystack, needle, message) {
  assert(!haystack.includes(needle), message);
}

function assertFileExists(file, message) {
  assert(fs.existsSync(path.join(rentDir, file)), message);
}

function countMatches(haystack, needle) {
  return (haystack.match(new RegExp(needle, "g")) || []).length;
}

function runHtmlHint(file) {
  execFileSync("htmlhint", [path.join(rentDir, file)], { stdio: "pipe" });
}

try {
  const adminHtml = read("admin.html");
  const indexHtml = read("index.html");
  const loginHtml = read("login.html");
  const productDetailHtml = read("product-detail.html");
  const rentalsHtml = read("rentals.html");
  const settingsHtml = read("settings.html");
  const staffHtml = read("staff.html");
  const productsHtml = read("products.html");
  const productsFloatingHtml = read("products-floating.html");

  assertFileExists("images/gear-placeholder.svg", "Missing shared placeholder asset");

  assertNotIncludes(loginHtml, "rental-create.html", "Login flow still points to missing rental-create.html");
  assertNotIncludes(indexHtml, 'href="#"', "Homepage still contains dead # links");
  assertNotIncludes(indexHtml, "© 2024", "Homepage footer still uses 2024");
  assertNotIncludes(indexHtml, "2024", "Homepage still contains 2024");
  assertNotIncludes(adminHtml, "2024", "Admin mockup still contains 2024 data");
  assertNotIncludes(adminHtml, "getStatusBadgeClass(user.status)", "Admin user table still renders status badge column");
  assertNotIncludes(adminHtml, 'href="#reports"', "Admin sidebar still contains reports navigation");
  assertNotIncludes(adminHtml, 'id="reports"', "Admin page still contains reports section");
  assertNotIncludes(adminHtml, "cdn.jsdelivr.net/npm/chart.js", "Admin page still loads Chart.js after reports removal");
  assertNotIncludes(adminHtml, "generateReport()", "Admin page still contains reports generation logic");
  assertIncludes(adminHtml, "window.innerWidth < 1024 && !sidebar.classList.contains('-translate-x-full')", "Admin sidebar first-load guard is missing");
  assertIncludes(staffHtml, "window.innerWidth < 1024 && !sidebar.classList.contains('-translate-x-full')", "Staff sidebar first-load guard is missing");
  assertIncludes(settingsHtml, "window.innerWidth < 1024 && !sidebar.classList.contains('-translate-x-full')", "Settings sidebar first-load guard is missing");
  assertNotIncludes(adminHtml, 'd="M15 17h5', "Admin navbar still contains notification bell");
  assertNotIncludes(staffHtml, 'd="M15 17h5', "Staff navbar still contains notification bell");
  assertNotIncludes(adminHtml, 'w-2 h-2 bg-red-500 rounded-full', "Admin navbar still contains notification badge");
  assertNotIncludes(staffHtml, 'w-2 h-2 bg-red-500 rounded-full', "Staff navbar still contains notification badge");
  assertNotIncludes(loginHtml, "Camera Rental System", "Login copy still uses English system label");
  assertNotIncludes(loginHtml, "Developed for Sistem Peminjaman Alat", "Login footer still uses mixed-language copy");
  assertNotIncludes(productsHtml, "classNama", "Logged-out products page still uses classNama typo for cards");
  assertNotIncludes(productsFloatingHtml, "classNama", "Logged-in products page still uses classNama typo for cards");
  assertNotIncludes(productsHtml, 'type="number" id="jump-page"', "Logged-out products page still uses number input for jump page");
  assertNotIncludes(productsFloatingHtml, 'type="number" id="jump-page"', "Logged-in products page still uses number input for jump page");
  assertIncludes(productsHtml, "slice(0, 3)", "Logged-out products page does not enforce 3-digit jump-page limit");
  assertIncludes(productsFloatingHtml, "slice(0, 3)", "Logged-in products page does not enforce 3-digit jump-page limit");
  assertIncludes(productsFloatingHtml, ".floating-nav.footer-near:not(:hover)", "Logged-in products page missing footer-near floating-nav style");
  assertIncludes(rentalsHtml, ".floating-nav.footer-near:not(:hover)", "Rentals page missing footer-near floating-nav style");
  assertIncludes(settingsHtml, ".floating-nav.footer-near:not(:hover)", "Settings page missing footer-near floating-nav style");
  assertIncludes(productsFloatingHtml, "syncFloatingNavFooterState", "Logged-in products page missing floating-nav footer proximity handler");
  assertIncludes(rentalsHtml, "syncFloatingNavFooterState", "Rentals page missing floating-nav footer proximity handler");
  assertIncludes(settingsHtml, "syncFloatingNavFooterState", "Settings page missing floating-nav footer proximity handler");
  assertNotIncludes(productsHtml, "images/placeholder.jpg", "Logged-out products page still references missing JPG placeholder");
  assertNotIncludes(productsFloatingHtml, "images/placeholder.jpg", "Logged-in products page still references missing JPG placeholder");
  assertNotIncludes(productDetailHtml, "images/placeholder.jpg", "Product detail page still references missing JPG placeholder");
  assertNotIncludes(rentalsHtml, "images/placeholder.jpg", "Rentals page still references missing JPG placeholder");
  assertNotIncludes(adminHtml, "images/placeholder.jpg", "Admin page still references missing JPG placeholder");
  assert(countMatches(rentalsHtml, 'id="return-modal"') === 1, "Rentals file should define exactly one return modal");
  assert(countMatches(rentalsHtml, 'id="return-modal-content"') === 1, "Rentals file should define exactly one return modal content block");
  assert(countMatches(rentalsHtml, 'id="return-success-modal"') === 1, "Rentals file should define exactly one return success modal");
  assert(countMatches(rentalsHtml, 'id="error-modal"') === 1, "Rentals file should define exactly one error modal");
  assertNotIncludes(adminHtml, 'id="inventory-status-filter"', "Admin inventory still exposes equipment status filter");
  assertNotIncludes(adminHtml, 'id="returns-condition-filter"', "Admin returns still exposes condition filter");
  assertNotIncludes(staffHtml, 'id="returns-condition-filter"', "Staff returns still exposes condition filter");
  assertIncludes(productDetailHtml, "window.location.href = `login.html?product_id=${productId}`;", "Product detail page does not redirect logged-out users to login");

  [
    "index.html",
    "admin.html",
    "rentals.html",
    "settings.html",
    "staff.html",
  ].forEach(runHtmlHint);

  console.log("rent mockup validation passed");
} catch (error) {
  console.error(error.message);
  process.exit(1);
}
