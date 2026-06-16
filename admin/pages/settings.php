<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$db    = getDB();
$flash = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = ['site_title','contact_email','phone','location','instagram','facebook','linkedin'];
    foreach ($fields as $key) {
        if (isset($_POST[$key])) {
            $val  = clean($_POST[$key]);
            $stmt = $db->prepare('INSERT INTO site_settings (setting_key,setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
            $stmt->execute([$key, $val]);
        }
    }

    // Handle password change
    if (!empty($_POST['new_password'])) {
        if (strlen($_POST['new_password']) < 8) {
            $flash = ['type'=>'error','message'=>'Password must be at least 8 characters.'];
        } else {
            $hash = password_hash($_POST['new_password'], PASSWORD_BCRYPT, ['cost'=>12]);
            $db->prepare('UPDATE admin_users SET password_hash=? WHERE username=?')->execute([$hash, $_SESSION['admin_user']]);
            $flash = ['type'=>'success','message'=>'Settings and password saved.'];
        }
    }

    if (!$flash) $flash = ['type'=>'success','message'=>'Settings saved successfully.'];
}

// Load settings
$settings = [];
$rows     = $db->query('SELECT setting_key,setting_value FROM site_settings')->fetchAll();
foreach ($rows as $r) $settings[$r['setting_key']] = $r['setting_value'];

function st(array $s, string $key, string $fallback = ''): string {
    return $s[$key] ?? $fallback;
}

$adminTitle = 'Site Settings';
require_once __DIR__ . '/../includes/admin-header.php';
?>

<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start;">

    <!-- General Settings -->
    <div class="card">
        <div class="card-header"><h3>General Settings</h3></div>
        <div class="card-body">
            <form method="POST">
                <div class="form-group">
                    <label>Site Title</label>
                    <input type="text" name="site_title" value="<?= e(st($settings,'site_title','Sophie Marchand  French Tutor')) ?>">
                </div>
                <div class="form-group">
                    <label>Contact Email</label>
                    <input type="email" name="contact_email" value="<?= e(st($settings,'contact_email')) ?>">
                </div>
                <div class="form-group">
                    <label>Phone / WhatsApp</label>
                    <input type="text" name="phone" value="<?= e(st($settings,'phone')) ?>">
                </div>
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location" value="<?= e(st($settings,'location','Online & Paris, France')) ?>">
                </div>
                <button type="submit" class="btn btn-primary">Save Settings</button>
            </form>
        </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:20px;">
        <!-- Social Links -->
        <div class="card">
            <div class="card-header"><h3>Social Links</h3></div>
            <div class="card-body">
                <form method="POST">
                    <div class="form-group">
                        <label>Instagram URL</label>
                        <input type="url" name="instagram" value="<?= e(st($settings,'instagram','#')) ?>">
                    </div>
                    <div class="form-group">
                        <label>Facebook URL</label>
                        <input type="url" name="facebook" value="<?= e(st($settings,'facebook','#')) ?>">
                    </div>
                    <div class="form-group">
                        <label>LinkedIn URL</label>
                        <input type="url" name="linkedin" value="<?= e(st($settings,'linkedin','#')) ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">Save Social Links</button>
                </form>
            </div>
        </div>

        <!-- Change Password -->
        <div class="card">
            <div class="card-header"><h3>Change Password</h3></div>
            <div class="card-body">
                <form method="POST">
                    <div class="form-group">
                        <label>Current Username</label>
                        <input type="text" value="<?= e($_SESSION['admin_user'] ?? '') ?>" disabled style="background:#faf7f8;color:var(--text-muted);">
                    </div>
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="new_password" placeholder="Leave blank to keep current" autocomplete="new-password">
                        <div class="form-hint">Minimum 8 characters.</div>
                    </div>
                    <button type="submit" class="btn btn-outline">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
