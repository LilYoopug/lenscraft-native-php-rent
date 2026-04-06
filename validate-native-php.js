const fs = require("fs");
const path = require("path");
const { execFileSync } = require("child_process");

const rentDir = __dirname;

function assert(condition, message) {
  if (!condition) {
    throw new Error(message);
  }
}

function read(file) {
  return fs.readFileSync(path.join(rentDir, file), "utf8");
}

function exists(file) {
  return fs.existsSync(path.join(rentDir, file));
}

function phpLint(file) {
  execFileSync("php", ["-l", path.join(rentDir, file)], { stdio: "pipe" });
}

const requiredFiles = [
  "index.php",
  "login.php",
  "register.php",
  "forgot-password.php",
  "logout.php",
  "products.php",
  "products-floating.php",
  "product-detail.php",
  "rentals.php",
  "settings.php",
  "admin.php",
  "staff.php",
  "config/koneksi.php",
  "config/base_url.php",
  "includes/header.php",
  "includes/footer.php",
  "includes/navbar-public.php",
  "includes/navbar-user.php",
  "includes/sidebar-admin.php",
  "includes/sidebar-staff.php",
  "includes/auth-check.php",
  "includes/admin-check.php",
  "includes/staff-check.php",
  "includes/functions.php",
  "includes/templates.php",
  "includes/flash.php",
  "process/login-process.php",
  "process/register-process.php",
  "process/forgot-password-process.php",
  "process/profile-update-process.php",
  "process/password-update-process.php",
  "process/rental-create-process.php",
  "process/rental-return-process.php",
  "process/admin-user-tambah.php",
  "process/admin-user-edit.php",
  "process/admin-user-hapus.php",
  "process/admin-kategori-tambah.php",
  "process/admin-kategori-edit.php",
  "process/admin-kategori-hapus.php",
  "process/admin-produk-tambah.php",
  "process/admin-produk-edit.php",
  "process/admin-produk-hapus.php",
  "process/admin-peminjaman-tambah.php",
  "process/admin-peminjaman-edit.php",
  "process/admin-peminjaman-hapus.php",
  "process/admin-pengembalian-edit.php",
  "process/staff-peminjaman-approve.php",
  "process/staff-peminjaman-reject.php",
  "process/staff-pengembalian-konfirmasi.php",
  "pages/admin/dashboard.php",
  "pages/admin/users.php",
  "pages/admin/categories.php",
  "pages/admin/products.php",
  "pages/admin/borrowings.php",
  "pages/admin/returns.php",
  "pages/admin/activity-log.php",
  "pages/staff/dashboard.php",
  "pages/staff/borrowings.php",
  "pages/staff/returns.php",
  "data/users/admin-data.php",
  "data/users/staff-data.php",
  "data/users/customer-data.php",
  "data/categories-data.php",
  "data/products-data.php",
  "data/rentals-data.php",
  "data/returns-data.php",
  "data/settings-data.php",
  "data/activity-data.php",
  "assets/css/custom.css",
  "assets/js/main.js",
  "assets/js/products.js",
  "assets/js/product-detail.js",
  "assets/js/rentals.js",
  "assets/js/admin.js",
  "assets/js/staff.js",
  "assets/js/settings.js",
  "database/lenscraft.sql",
  "database/seed-lenscraft.sql",
];

try {
  for (const file of requiredFiles) {
    assert(exists(file), `Missing required file: ${file}`);
  }

  for (const file of requiredFiles.filter((file) => file.endsWith(".php"))) {
    phpLint(file);
  }

  const loginPhp = read("login.php");
  const registerPhp = read("register.php");
  const forgotPhp = read("forgot-password.php");
  const productsPhp = read("products.php");
  const floatingPhp = read("products-floating.php");
  const detailPhp = read("product-detail.php");
  const rentalsPhp = read("rentals.php");
  const settingsPhp = read("settings.php");
  const adminPhp = read("admin.php");
  const staffPhp = read("staff.php");
  const indexPhp = read("index.php");
  const templatesPhp = read("includes/templates.php");
  const functionsPhp = read("includes/functions.php");

  assert(loginPhp.includes("process/login-process.php"), "login.php must post to process/login-process.php");
  assert(registerPhp.includes("process/register-process.php"), "register.php must post to process/register-process.php");
  assert(forgotPhp.includes("process/forgot-password-process.php"), "forgot-password.php must post to process/forgot-password-process.php");
  assert(indexPhp.includes("load_mockup_template(") === false, "index.php should not load .html templates at runtime");
  assert(loginPhp.includes("load_mockup_template(") === false, "login.php should not load .html templates at runtime");
  assert(registerPhp.includes("load_mockup_template(") === false, "register.php should not load .html templates at runtime");
  assert(forgotPhp.includes("load_mockup_template(") === false, "forgot-password.php should not load .html templates at runtime");
  assert(productsPhp.includes("load_mockup_template(") === false, "products.php should not load .html templates at runtime");
  assert(floatingPhp.includes("load_mockup_template(") === false, "products-floating.php should not load .html templates at runtime");
  assert(detailPhp.includes("load_mockup_template(") === false, "product-detail.php should not load .html templates at runtime");
  assert(rentalsPhp.includes("load_mockup_template(") === false, "rentals.php should not load .html templates at runtime");
  assert(settingsPhp.includes("load_mockup_template(") === false, "settings.php should not load .html templates at runtime");
  assert(adminPhp.includes("load_mockup_template(") === false, "admin.php should not load .html templates at runtime");
  assert(staffPhp.includes("load_mockup_template(") === false, "staff.php should not load .html templates at runtime");
  assert(templatesPhp.includes("function embedded_template_map"), "includes/templates.php must provide embedded templates");
  assert(functionsPhp.includes("mock_db(") === false, "includes/functions.php must not contain mock_db fallback");
  assert(functionsPhp.includes("app_seed_data(") === false, "includes/functions.php must not contain app_seed_data fallback");
  assert(functionsPhp.includes("require_db_connection("), "includes/functions.php must require a real DB connection");
  assert(productsPhp.includes("products.html") === false, "products.php should not link back to products.html");
  assert(floatingPhp.includes("products-floating.html") === false, "products-floating.php should not link back to products-floating.html");
  assert(detailPhp.includes("login.php?product_id="), "product-detail.php should redirect guests to login.php?product_id=");
  assert(rentalsPhp.includes("return-modal"), "rentals.php must keep the return modal");
  assert(settingsPhp.includes("data-section=\"profile\""), "settings.php must keep the profile section");
  assert(adminPhp.includes("pages/admin/users.php"), "admin.php must include pages/admin/users.php");
  assert(staffPhp.includes("pages/staff/returns.php"), "staff.php must include pages/staff/returns.php");

  const schema = read("database/lenscraft.sql");
  assert(schema.includes("CREATE TABLE users"), "Schema must create users table");
  assert(schema.includes("CREATE TABLE products"), "Schema must create products table");
  assert(schema.includes("CREATE TABLE rentals"), "Schema must create rentals table");

  console.log("native php validation passed");
} catch (error) {
  console.error(error.message);
  process.exit(1);
}
