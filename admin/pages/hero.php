<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$db     = getDB();
$action = $_GET['action'] ?? 'list';
$id     = (int)($_GET['id'] ?? 0);
$flash  = null;

/* ── Upload helper ─────────────────────────────────────────── */
function handleHeroImageUpload(): array {
    // Returns ['path'=>'hero/filename.ext', 'error'=>null]  OR  ['path'=>null, 'error'=>'message']

    if (empty($_FILES['image']['name'])) {
        return ['path' => null, 'error' => null]; // no file chosen — keep existing
    }

    // PHP-level upload error
    $phpErr = $_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($phpErr !== UPLOAD_ERR_OK) {
        $phpErrMap = [
            UPLOAD_ERR_INI_SIZE   => 'File exceeds server upload_max_filesize (' . ini_get('upload_max_filesize') . ').',
            UPLOAD_ERR_FORM_SIZE  => 'File exceeds the form MAX_FILE_SIZE.',
            UPLOAD_ERR_PARTIAL    => 'File was only partially uploaded.',
            UPLOAD_ERR_NO_FILE    => 'No file was uploaded.',
            UPLOAD_ERR_NO_TMP_DIR => 'Server has no temporary upload directory.',
            UPLOAD_ERR_CANT_WRITE => 'Server failed to write the file to disk.',
            UPLOAD_ERR_EXTENSION  => 'A PHP extension stopped the upload.',
        ];
        return ['path' => null, 'error' => $phpErrMap[$phpErr] ?? "PHP upload error code {$phpErr}."];
    }

    // Validate extension
    $ext     = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    if (!in_array($ext, $allowed)) {
        return ['path' => null, 'error' => "Invalid file type «.{$ext}». Allowed: " . implode(', ', $allowed) . '.'];
    }

    // Validate MIME (secondary check)
    $finfo    = new finfo(FILEINFO_MIME_TYPE);
    $mime     = $finfo->file($_FILES['image']['tmp_name']);
    $okMimes  = ['image/jpeg','image/png','image/webp','image/gif'];
    if (!in_array($mime, $okMimes)) {
        return ['path' => null, 'error' => "File MIME type «{$mime}» is not an accepted image."];
    }

    // Validate size (5 MB)
    $maxBytes = 5 * 1024 * 1024;
    if ($_FILES['image']['size'] > $maxBytes) {
        $mb = round($_FILES['image']['size'] / 1048576, 2);
        return ['path' => null, 'error' => "File is {$mb} MB — max allowed is 5 MB."];
    }

    // Ensure target directory exists and is writable
    $targetDir = UPLOAD_DIR . 'hero/';
    if (!is_dir($targetDir)) {
        if (!mkdir($targetDir, 0755, true)) {
            return ['path' => null, 'error' => "Could not create upload directory «{$targetDir}». Check server permissions."];
        }
    }
    if (!is_writable($targetDir)) {
        return ['path' => null, 'error' => "Upload directory «{$targetDir}» is not writable. Fix permissions (chmod 755 or 775)."];
    }

    // Move file
    $filename = 'hero_' . uniqid('', true) . '.' . $ext;
    $dest     = $targetDir . $filename;
    if (!move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
        return ['path' => null, 'error' => "move_uploaded_file() failed. Destination: «{$dest}»."];
    }

    // Verify it landed
    if (!file_exists($dest)) {
        return ['path' => null, 'error' => "File moved but cannot be found at «{$dest}»."];
    }

    return ['path' => 'hero/' . $filename, 'error' => null];
}

/* ── Handle POST ───────────────────────────────────────────── */
$uploadError = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';

    if ($postAction === 'save') {
        $title    = trim($_POST['title']       ?? '');
        $subtitle = trim($_POST['subtitle']    ?? '');
        $btnText  = trim($_POST['button_text'] ?? 'Book a Lesson');
        $btnUrl   = trim($_POST['button_url']  ?? 'contact.php');
        $sort     = (int)($_POST['sort_order'] ?? 0);
        $active   = isset($_POST['is_active']) ? (int)$_POST['is_active'] : 0;
        $editId   = (int)($_POST['edit_id']    ?? 0);
        $removeImg = !empty($_POST['remove_image']);

        // Determine image path
        $imagePath = trim($_POST['existing_image'] ?? '');

        if ($removeImg) {
            // Delete the old file from disk
            if (!empty($imagePath)) {
                $oldFile = UPLOAD_DIR . $imagePath;
                if (file_exists($oldFile)) @unlink($oldFile);
            }
            $imagePath = '';
        } elseif (!empty($_FILES['image']['name'])) {
            $result = handleHeroImageUpload();
            if ($result['error']) {
                $uploadError = $result['error'];
            } else {
                // Delete old image if replaced
                if (!empty($imagePath) && $result['path']) {
                    $oldFile = UPLOAD_DIR . $imagePath;
                    if (file_exists($oldFile)) @unlink($oldFile);
                }
                if ($result['path']) {
                    $imagePath = $result['path'];
                }
            }
        }

        if (!$uploadError) {
            if ($editId) {
                $stmt = $db->prepare(
                    'UPDATE hero_slides SET title=?,subtitle=?,button_text=?,button_url=?,image_path=?,sort_order=?,is_active=? WHERE id=?'
                );
                $stmt->execute([$title, $subtitle, $btnText, $btnUrl, $imagePath, $sort, $active, $editId]);
            } else {
                $stmt = $db->prepare(
                    'INSERT INTO hero_slides (title,subtitle,button_text,button_url,image_path,sort_order,is_active) VALUES (?,?,?,?,?,?,?)'
                );
                $stmt->execute([$title, $subtitle, $btnText, $btnUrl, $imagePath, $sort, $active]);
            }
            $flash  = ['type' => 'success', 'message' => 'Slide saved successfully' . ($imagePath ? ' with image.' : ' (no image).')];
            $action = 'list';
        } else {
            // Upload failed — re-show the form with errors
            $action = $editId ? 'edit' : 'new';
            $id     = $editId;
        }
    }

    if ($postAction === 'delete') {
        $delId = (int)($_POST['del_id'] ?? 0);
        // Delete file from disk
        $row = $db->prepare('SELECT image_path FROM hero_slides WHERE id=?');
        $row->execute([$delId]);
        $row = $row->fetch();
        if (!empty($row['image_path'])) {
            $f = UPLOAD_DIR . $row['image_path'];
            if (file_exists($f)) @unlink($f);
        }
        $db->prepare('DELETE FROM hero_slides WHERE id=?')->execute([$delId]);
        $flash  = ['type' => 'success', 'message' => 'Slide deleted.'];
        $action = 'list';
    }
}

// Load slide for editing
$slide = null;
if (($action === 'edit' || ($action !== 'list' && $id)) && $id) {
    $q = $db->prepare('SELECT * FROM hero_slides WHERE id=?');
    $q->execute([$id]);
    $slide = $q->fetch();
}

$slides     = $db->query('SELECT * FROM hero_slides ORDER BY sort_order ASC')->fetchAll();
$adminTitle = 'Hero Slides';
require_once __DIR__ . '/../includes/admin-header.php';

/* ── Upload diagnostics ────────────────────────────────────── */
$heroDir      = UPLOAD_DIR . 'hero/';
$diagDirExists   = is_dir($heroDir);
$diagDirWritable = $diagDirExists && is_writable($heroDir);
$diagUploadMax   = ini_get('upload_max_filesize');
$diagPostMax     = ini_get('post_max_size');
$diagFileUploads = ini_get('file_uploads');
?>

<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>

<?php if ($uploadError): ?>
<div class="alert alert-error">
    <strong>Upload failed:</strong> <?= e($uploadError) ?>
</div>
<?php endif; ?>

<?php if ($action === 'list'): ?>
<!-- ══ List View ══════════════════════════════════════════ -->
<div class="card">
    <div class="card-header">
        <h3>Hero Slides (<?= count($slides) ?>)</h3>
        <a href="?action=new" class="btn btn-primary btn-sm">+ Add Slide</a>
    </div>

    <?php if (empty($slides)): ?>
    <p style="padding:24px;color:var(--text-muted);">No slides yet. <a href="?action=new">Add one →</a></p>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th style="width:70px">Image</th>
                <th>Title</th>
                <th>Button</th>
                <th>Order</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($slides as $s): ?>
        <tr>
            <td>
                <?php if (!empty($s['image_path'])): ?>
                <img src="<?= UPLOAD_URL . e($s['image_path']) ?>?v=<?= filemtime(UPLOAD_DIR . $s['image_path']) ?>"
                     style="width:60px;height:40px;object-fit:cover;border-radius:6px;border:2px solid var(--mint);"
                     alt="slide image"
                     onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                <div style="display:none;width:60px;height:40px;background:var(--plum-pale);border-radius:6px;align-items:center;justify-content:center;font-size:.65rem;color:var(--text-muted);text-align:center;">
                    broken<br>path
                </div>
                <?php else: ?>
                <div style="width:60px;height:40px;background:var(--plum);border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:.65rem;color:var(--cream);">
                    no img
                </div>
                <?php endif; ?>
            </td>
            <td>
                <strong><?= e($s['title']) ?></strong>
                <?php if (!empty($s['image_path'])): ?>
                <br><small style="color:var(--mint-dark);font-size:.7rem;">📁 <?= e($s['image_path']) ?></small>
                <?php endif; ?>
            </td>
            <td style="font-size:.82rem;"><?= e($s['button_text']) ?></td>
            <td><?= $s['sort_order'] ?></td>
            <td><?= $s['is_active']
                    ? '<span class="badge badge-green">Active</span>'
                    : '<span class="badge badge-red">Hidden</span>' ?></td>
            <td>
                <a href="?action=edit&id=<?= $s['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this slide and its image?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="del_id" value="<?= $s['id'] ?>">
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<!-- Upload diagnostics panel -->
<div class="card" style="margin-top:20px;">
    <div class="card-header" style="cursor:pointer;" onclick="this.nextElementSibling.style.display=this.nextElementSibling.style.display==='none'?'block':'none'">
        <h3 style="font-size:.9rem;">🔧 Upload Diagnostics</h3>
        <span style="font-size:.8rem;color:var(--text-muted);">Click to expand</span>
    </div>
    <div style="display:none;padding:20px;">
        <table style="font-size:.83rem;width:100%;border-collapse:collapse;">
            <tr>
                <td style="padding:6px 12px;color:var(--text-muted);">file_uploads (PHP ini)</td>
                <td><?= $diagFileUploads ? '<span style="color:green;font-weight:600;">✔ Enabled</span>' : '<span style="color:red;font-weight:600;">✘ Disabled — images cannot be uploaded</span>' ?></td>
            </tr>
            <tr style="background:var(--plum-pale);">
                <td style="padding:6px 12px;color:var(--text-muted);">upload_max_filesize</td>
                <td><?= e($diagUploadMax) ?></td>
            </tr>
            <tr>
                <td style="padding:6px 12px;color:var(--text-muted);">post_max_size</td>
                <td><?= e($diagPostMax) ?></td>
            </tr>
            <tr style="background:var(--plum-pale);">
                <td style="padding:6px 12px;color:var(--text-muted);">uploads/hero/ exists</td>
                <td><?= $diagDirExists ? '<span style="color:green;font-weight:600;">✔ Yes</span>' : '<span style="color:orange;">✘ Not yet — will be created on first upload</span>' ?></td>
            </tr>
            <tr>
                <td style="padding:6px 12px;color:var(--text-muted);">uploads/hero/ writable</td>
                <td><?= $diagDirWritable ? '<span style="color:green;font-weight:600;">✔ Writable</span>' : ($diagDirExists ? '<span style="color:red;font-weight:600;">✘ Not writable — run: chmod 755 uploads/hero</span>' : '<span style="color:orange;">— (dir not yet created)</span>') ?></td>
            </tr>
            <tr style="background:var(--plum-pale);">
                <td style="padding:6px 12px;color:var(--text-muted);">UPLOAD_DIR (resolved)</td>
                <td style="font-family:monospace;font-size:.78rem;"><?= e(realpath(UPLOAD_DIR) ?: UPLOAD_DIR) ?></td>
            </tr>
            <tr>
                <td style="padding:6px 12px;color:var(--text-muted);">UPLOAD_URL</td>
                <td style="font-family:monospace;font-size:.78rem;"><?= e(UPLOAD_URL) ?></td>
            </tr>
        </table>
        <?php if (!$diagDirWritable && $diagDirExists): ?>
        <div style="margin-top:12px;padding:12px;background:#fff3cd;border-radius:8px;border-left:4px solid var(--amber);font-size:.82rem;">
            <strong>Fix permissions:</strong><br>
            Run in terminal: <code style="background:#fff;padding:2px 6px;border-radius:4px;">chmod 755 <?= e($heroDir) ?></code>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php else: ?>
<!-- ══ Add / Edit Form ════════════════════════════════════ -->
<div class="card">
    <div class="card-header">
        <h3><?= $slide ? 'Edit Slide #' . $slide['id'] : 'New Slide' ?></h3>
        <a href="?action=list" class="btn btn-outline btn-sm">← Back</a>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data" id="hero-form">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="edit_id" value="<?= (int)($slide['id'] ?? 0) ?>">
            <input type="hidden" name="existing_image" value="<?= e($slide['image_path'] ?? '') ?>">

            <!-- Title / Subtitle -->
            <div class="form-group">
                <label>Slide Title <span style="color:red">*</span></label>
                <input type="text" name="title" value="<?= e($slide['title'] ?? '') ?>" required placeholder="e.g. Speak French with Confidence">
            </div>
            <div class="form-group">
                <label>Subtitle</label>
                <textarea name="subtitle" rows="2" placeholder="Supporting tagline..."><?= e($slide['subtitle'] ?? '') ?></textarea>
            </div>

            <!-- Buttons -->
            <div class="form-row">
                <div class="form-group">
                    <label>Button Text</label>
                    <input type="text" name="button_text" value="<?= e($slide['button_text'] ?? 'Book a Lesson') ?>">
                </div>
                <div class="form-group">
                    <label>Button URL</label>
                    <input type="text" name="button_url" value="<?= e($slide['button_url'] ?? 'contact.php') ?>">
                </div>
            </div>

            <!-- Order / Status -->
            <div class="form-row">
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="<?= (int)($slide['sort_order'] ?? 0) ?>" min="0">
                    <div class="form-hint">Lower number = shown first</div>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="is_active">
                        <option value="1" <?= (($slide['is_active'] ?? 1) == 1) ? 'selected' : '' ?>>Active</option>
                        <option value="0" <?= (($slide['is_active'] ?? 1) == 0) ? 'selected' : '' ?>>Hidden</option>
                    </select>
                </div>
            </div>

            <!-- Image upload -->
            <div class="form-group">
                <label>Background Image</label>

                <!-- Current image -->
                <?php if (!empty($slide['image_path'])): ?>
                <div id="current-image-wrap" style="margin-bottom:14px;">
                    <p style="font-size:.78rem;color:var(--text-muted);margin-bottom:6px;">
                        Current image: <code style="font-size:.75rem;"><?= e($slide['image_path']) ?></code>
                    </p>
                    <img id="current-thumb"
                         src="<?= UPLOAD_URL . e($slide['image_path']) ?>?v=<?= time() ?>"
                         style="max-height:140px;border-radius:10px;border:2px solid var(--mint);"
                         alt="Current slide image"
                         onerror="document.getElementById('img-load-err').style.display='block';this.style.display='none';">
                    <div id="img-load-err" style="display:none;padding:10px;background:#fff3cd;border-radius:8px;font-size:.82rem;margin-top:6px;">
                        ⚠️ Image path is saved but the file can't be loaded at:<br>
                        <code><?= UPLOAD_URL . e($slide['image_path']) ?></code><br>
                        The file may be missing from disk. Upload a new one below.
                    </div>
                    <label style="display:flex;align-items:center;gap:8px;margin-top:10px;font-size:.83rem;cursor:pointer;">
                        <input type="checkbox" name="remove_image" value="1" id="remove-img-cb">
                        Remove current image (show colour background only)
                    </label>
                </div>
                <?php endif; ?>

                <!-- Live preview box -->
                <div id="preview-wrap" style="display:none;margin-bottom:12px;">
                    <p style="font-size:.78rem;color:var(--text-muted);margin-bottom:6px;">Preview of selected file:</p>
                    <img id="file-preview" src="" alt="" style="max-height:140px;border-radius:10px;border:2px dashed var(--amber);">
                    <p id="file-info" style="font-size:.75rem;color:var(--text-muted);margin-top:4px;"></p>
                </div>

                <!-- File input -->
                <div style="position:relative;">
                    <input type="file" name="image" id="image-input" accept=".jpg,.jpeg,.png,.webp,.gif,image/*"
                           style="display:block;width:100%;padding:10px;background:#faf7f8;border:2px dashed var(--plum-pale);border-radius:8px;cursor:pointer;font-size:.85rem;">
                </div>
                <div class="form-hint" style="margin-top:6px;">
                    Max <strong>5 MB</strong> · JPG, PNG, WebP, GIF ·
                    PHP limit: <?= e($diagUploadMax) ?> /
                    POST limit: <?= e($diagPostMax) ?>
                    <?php if (!$diagDirWritable && $diagDirExists): ?>
                    · <span style="color:red;font-weight:600;">⚠ uploads/hero/ not writable</span>
                    <?php endif; ?>
                </div>
            </div>

            <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin-top:8px;">
                <button type="submit" class="btn btn-primary" id="save-btn">Save Slide</button>
                <span id="saving-indicator" style="display:none;color:var(--text-muted);font-size:.85rem;">Uploading…</span>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    // Live file preview
    const input   = document.getElementById('image-input');
    const preview = document.getElementById('file-preview');
    const wrap    = document.getElementById('preview-wrap');
    const info    = document.getElementById('file-info');
    const removeC = document.getElementById('remove-img-cb');
    const currWrap = document.getElementById('current-image-wrap');

    if (input) {
        input.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) { wrap.style.display = 'none'; return; }

            // Size check (client-side warning)
            const mb = (file.size / 1048576).toFixed(2);
            if (file.size > 5 * 1024 * 1024) {
                info.textContent = `⚠ File is ${mb} MB — exceeds 5 MB limit. Upload will be rejected.`;
                info.style.color = 'red';
            } else {
                info.textContent = `${file.name} · ${mb} MB`;
                info.style.color = '';
            }

            const reader = new FileReader();
            reader.onload = e => {
                preview.src = e.target.result;
                wrap.style.display = 'block';
            };
            reader.readAsDataURL(file);
        });
    }

    // Remove-image checkbox hides the thumbnail
    if (removeC && currWrap) {
        removeC.addEventListener('change', function () {
            currWrap.style.opacity = this.checked ? '0.35' : '1';
        });
    }

    // Show "Uploading…" on submit
    const form = document.getElementById('hero-form');
    const btn  = document.getElementById('save-btn');
    const ind  = document.getElementById('saving-indicator');
    if (form && btn && ind) {
        form.addEventListener('submit', function () {
            const hasFile = input && input.files.length > 0;
            if (hasFile) {
                btn.disabled = true;
                btn.textContent = 'Saving…';
                ind.style.display = 'inline';
            }
        });
    }
})();
</script>

<?php endif; ?>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
