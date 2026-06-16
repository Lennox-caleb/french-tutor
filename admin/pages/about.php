<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$db    = getDB();
$flash = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle photo upload
    if (!empty($_FILES['tutor_photo']['tmp_name']) && $_FILES['tutor_photo']['error'] === UPLOAD_ERR_OK) {
        $finfo    = new finfo(FILEINFO_MIME_TYPE);
        $realMime = $finfo->file($_FILES['tutor_photo']['tmp_name']);
        $allowed  = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];
        if (isset($allowed[$realMime]) && $_FILES['tutor_photo']['size'] <= 8*1024*1024) {
            $ext  = $allowed[$realMime];
            $name = 'tutor_' . bin2hex(random_bytes(8)) . '.' . $ext;
            $dir  = UPLOAD_DIR . 'general/';
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            if (move_uploaded_file($_FILES['tutor_photo']['tmp_name'], $dir . $name)) {
                $imgPath = 'general/' . $name;
                $stmt = $db->prepare('INSERT INTO about_content (section_key,title,content) VALUES (?,?,?) ON DUPLICATE KEY UPDATE content=VALUES(content)');
                $stmt->execute(['tutor_image', 'Tutor Photo', $imgPath]);
            }
        }
    }
    if (!empty($_POST['clear_photo'])) {
        $db->prepare('INSERT INTO about_content (section_key,title,content) VALUES (?,?,?) ON DUPLICATE KEY UPDATE content=VALUES(content)')
           ->execute(['tutor_image','Tutor Photo','']);
    }

    // Save text fields
    $keys = ['hero_name','hero_tagline','story','philosophy','qualifications','badge_label'];
    foreach ($keys as $key) {
        if (isset($_POST[$key])) {
            $val   = clean($_POST[$key]);
            $title = clean($_POST[$key . '_title'] ?? ucfirst($key));
            $db->prepare('INSERT INTO about_content (section_key,title,content) VALUES (?,?,?) ON DUPLICATE KEY UPDATE title=VALUES(title),content=VALUES(content)')
               ->execute([$key, $title, $val]);
        }
    }
    $flash = ['type'=>'success','message'=>'About content updated.'];
}

$sections = [];
$rows     = $db->query('SELECT * FROM about_content')->fetchAll();
foreach ($rows as $r) { $sections[$r['section_key']] = $r; }

function sec(array $s, string $key, string $fallback = ''): string {
    return $s[$key]['content'] ?? $fallback;
}

$currentPhoto = sec($sections, 'tutor_image', '');
$photoUrl     = $currentPhoto ? UPLOAD_URL . $currentPhoto : '';

$adminTitle = 'About Content';
require_once __DIR__ . '/../includes/admin-header.php';
?>

<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

    <!-- ── Photo Upload ── -->
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><h3>Profile / About Photo</h3></div>
        <div class="card-body">
            <div style="display:flex;gap:32px;align-items:flex-start;flex-wrap:wrap;">

                <!-- Current photo preview -->
                <div>
                    <?php if ($photoUrl): ?>
                    <img src="<?= e($photoUrl) ?>" alt="Current tutor photo"
                         style="width:180px;height:220px;object-fit:cover;border-radius:16px;box-shadow:0 8px 32px rgba(10,32,64,.15);display:block;">
                    <label style="display:flex;align-items:center;gap:6px;margin-top:10px;font-size:.8rem;color:#c0392b;cursor:pointer;font-weight:500;">
                        <input type="checkbox" name="clear_photo" value="1" style="width:auto;">
                        Remove photo (reverts to illustration)
                    </label>
                    <?php else: ?>
                    <div style="width:180px;height:220px;border-radius:16px;background:var(--plum-pale);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;color:var(--text-muted);font-size:.82rem;text-align:center;padding:16px;">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="opacity:.4;"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        No photo<br>uploaded yet
                    </div>
                    <?php endif; ?>
                </div>

                <div style="flex:1;min-width:240px;">
                    <label style="display:block;font-size:.78rem;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:var(--plum);margin-bottom:8px;">
                        Upload New Photo
                    </label>
                    <input type="file" name="tutor_photo" accept="image/jpeg,image/png,image/webp">
                    <div class="form-hint" style="margin-top:8px;">
                        JPG, PNG, or WebP · Max 8 MB<br>
                        Recommended: portrait orientation, at least <strong>600 × 750 px</strong>.<br>
                        This photo appears on the <strong>Homepage</strong> and <strong>About</strong> page.
                    </div>

                    <div style="margin-top:20px;">
                        <label style="display:block;font-size:.78rem;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:var(--plum);margin-bottom:6px;">
                            Credential Badge Label
                        </label>
                        <input type="text" name="badge_label"
                               value="<?= e(sec($sections,'badge_label','DELF Certified Examiner')) ?>"
                               placeholder="e.g. DELF Certified Examiner"
                               style="max-width:300px;">
                        <div class="form-hint">Shown on the decorative badge overlay beside the photo.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── Identity ── -->
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><h3>Identity & Tagline</h3></div>
        <div class="card-body">
            <div class="form-row">
                <div class="form-group">
                    <label>Full Name / Organisation Name</label>
                    <input type="text" name="hero_name" value="<?= e(sec($sections,'hero_name','BICOFISE LTD')) ?>">
                </div>
                <div class="form-group">
                    <label>Tagline / Role</label>
                    <input type="text" name="hero_tagline" value="<?= e(sec($sections,'hero_tagline','Certified Language & Consultancy Services')) ?>">
                </div>
            </div>
        </div>
    </div>

    <!-- ── Story ── -->
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><h3>Our Story</h3></div>
        <div class="card-body">
            <div class="form-group">
                <label>Section Title</label>
                <input type="text" name="story_title" value="<?= e($sections['story']['title'] ?? 'Our Story') ?>">
            </div>
            <div class="form-group">
                <label>Story Content</label>
                <textarea name="story" rows="9"><?= e(sec($sections,'story')) ?></textarea>
                <div class="form-hint">Separate paragraphs with a blank line.</div>
            </div>
        </div>
    </div>

    <!-- ── Philosophy ── -->
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><h3>Philosophy / Approach</h3></div>
        <div class="card-body">
            <div class="form-group">
                <label>Section Title</label>
                <input type="text" name="philosophy_title" value="<?= e($sections['philosophy']['title'] ?? 'Our Approach') ?>">
            </div>
            <div class="form-group">
                <label>Content</label>
                <textarea name="philosophy" rows="6"><?= e(sec($sections,'philosophy')) ?></textarea>
            </div>
        </div>
    </div>

    <!-- ── Qualifications ── -->
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><h3>Qualifications & Credentials</h3></div>
        <div class="card-body">
            <div class="form-group">
                <label>Section Title</label>
                <input type="text" name="qualifications_title" value="<?= e($sections['qualifications']['title'] ?? 'Qualifications') ?>">
            </div>
            <div class="form-group">
                <label>Content</label>
                <textarea name="qualifications" rows="8"><?= e(sec($sections,'qualifications')) ?></textarea>
                <div class="form-hint">Each credential on its own line. Use • as a bullet prefix.</div>
            </div>
        </div>
    </div>

    <div style="padding-bottom:32px;">
        <button type="submit" class="btn btn-primary">💾 Save All Changes</button>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
