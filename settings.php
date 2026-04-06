<?php

require_once __DIR__ . '/includes/auth-check.php';
require_once __DIR__ . '/data/settings-data.php';
require_once __DIR__ . '/data/users/customer-data.php';
require_once __DIR__ . '/includes/flash.php';

$settings_profile_marker = 'data-section="profile"';

$user = find_user_by_id((int) current_user()['id']);
$settings = get_user_settings_row((int) current_user()['id']) ?: [];
$html = apply_common_template_transforms(load_embedded_template('settings'));
$html = str_replace('<form id="profile-form" class="space-y-5">', '<form id="profile-form" class="space-y-5" action="process/profile-update-process.php" method="POST">', $html);
$html = str_replace('<form id="password-form" class="space-y-5">', '<form id="password-form" class="space-y-5" action="process/password-update-process.php" method="POST">', $html);
$html = str_replace('id="first-name"', 'id="first-name" name="first_name"', $html);
$html = str_replace('id="last-name"', 'id="last-name" name="last_name"', $html);
$html = str_replace('id="email"', 'id="email" name="email"', $html);
$html = str_replace('id="phone"', 'id="phone" name="phone"', $html);
$html = str_replace('id="address-line1"', 'id="address-line1" name="address_line1"', $html);
$html = str_replace('id="address-line2"', 'id="address-line2" name="address_line2"', $html);
$html = str_replace('id="city"', 'id="city" name="city"', $html);
$html = str_replace('id="province"', 'id="province" name="province"', $html);
$html = str_replace('id="zip-code"', 'id="zip-code" name="zip_code"', $html);
$html = str_replace('id="country"', 'id="country" name="country"', $html);
$html = str_replace('id="bio"', 'id="bio" name="bio"', $html);
$html = str_replace('id="current-password"', 'id="current-password" name="current_password"', $html);
$html = str_replace('id="new-password"', 'id="new-password" name="new_password"', $html);
$html = str_replace('id="confirm-password"', 'id="confirm-password" name="confirm_password"', $html);
$html = str_replace("onclick=\"alert('Preferences saved!')\"", 'onclick="submitAppearanceSettings()"', $html);
$html = str_replace("onclick=\"alert('Data export requested. You will receive an email within 24 hours.')\"", 'onclick="requestDataExport()"', $html);
$html = str_replace("onclick=\"alert('Privacy settings saved!')\"", 'onclick="submitPrivacySettings()"', $html);
$html = str_replace(
    '<a href="login.php" class="text-sm text-neutral-400 hover:text-white transition-colors" title="Logout">',
    '<a href="logout.php" class="text-sm text-neutral-400 hover:text-white transition-colors" title="Logout">',
    $html
);
$html = inject_before_body_end(
    $html,
    '<script>window.currentUser = ' . json_encode($user, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ';window.currentSettings=' . json_encode($settings, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ';
window.addEventListener("DOMContentLoaded",function(){
  if(window.currentUser){
    const parts=(window.currentUser.fullname||"").split(" ");
    const firstName=parts.shift()||"";
    const lastName=parts.join(" ");
    const setValue=(id,value)=>{const el=document.getElementById(id);if(el&&value!==null&&value!==undefined){el.value=value;}};
    setValue("first-name", firstName);
    setValue("last-name", lastName);
    setValue("email", window.currentUser.email || "");
    setValue("phone", window.currentUser.phone || "");
    setValue("address-line1", window.currentUser.address_line1 || "");
    setValue("address-line2", window.currentUser.address_line2 || "");
    setValue("city", window.currentUser.city || "");
    setValue("province", window.currentUser.province || "");
    setValue("zip-code", window.currentUser.zip_code || "");
    setValue("country", window.currentUser.country === "Indonesia" ? "ID" : (window.currentUser.country || "ID"));
    setValue("bio", window.currentUser.bio || "");
  }
  if(window.currentSettings){
    const setValue=(id,value)=>{const el=document.getElementById(id);if(el&&value!==null&&value!==undefined){el.value=value;}};
    setValue("language", window.currentSettings.language || "id");
    setValue("timezone", window.currentSettings.timezone || "Asia/Jakarta");
    const toggle=document.getElementById("theme-toggle");
    if(toggle){toggle.checked=(window.currentSettings.theme||"dark")==="light";}
  }
  const logoutLink = document.querySelector(\'a[title="Logout"]\');
  if (logoutLink) {
    logoutLink.setAttribute("href", "logout.php");
  }
  const homeLink = Array.from(document.querySelectorAll("a")).find(function(link){ return link.textContent.trim() === "Kembali ke katalog"; });
  if (homeLink) {
    homeLink.setAttribute("href", "products-floating.php");
  }
});
function postSettingsPayload(payload){
  return fetch("process/profile-update-process.php",{
    method:"POST",
    headers:{"Content-Type":"application/x-www-form-urlencoded"},
    body:new URLSearchParams(payload).toString()
  }).then(function(){ window.location.reload(); });
}
function submitAppearanceSettings(){
  postSettingsPayload({
    settings_only:"1",
    language:document.getElementById("language")?.value || "id",
    timezone:document.getElementById("timezone")?.value || "Asia/Jakarta",
    theme:(document.getElementById("theme-toggle")?.checked ? "light" : "dark")
  });
}
function submitPrivacySettings(){
  postSettingsPayload({
    settings_only:"1",
    is_profile_public:(window.currentSettings && window.currentSettings.is_profile_public ? "1" : "0"),
    allow_marketing:(window.currentSettings && window.currentSettings.allow_marketing ? "1" : "0"),
    allow_data_export:(window.currentSettings && window.currentSettings.allow_data_export ? "1" : "0")
  });
}
function requestDataExport(){
  postSettingsPayload({
    settings_only:"1",
    export_data:"1",
    allow_data_export:"1"
  });
}
</script>' . page_runtime_bundle($flash_script)
);

$html = str_replace(
    '<a href="login.php" class="px-4 py-2 bg-white text-black text-sm font-semibold rounded-xl hover:bg-neutral-200 transition-colors button-primary">Masuk</a>',
    '<a href="logout.php" class="px-4 py-2 bg-white text-black text-sm font-semibold rounded-xl hover:bg-neutral-200 transition-colors button-primary">Logout</a>',
    $html
);

echo $html;
