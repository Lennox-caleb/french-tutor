<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$flash    = null;
$editSlug = $_GET['slug'] ?? null;

$slugLabels = [
    'interpretation' => 'BICOFISE Interpretation Services',
    'consultancy'    => 'BICOFISE Consultancy (BA.Theo & BA.Phl)',
    'translation'    => 'BICOFISE Translation Services',
    'jobs'           => 'BICOFISE Bilingual Job Opportunities',
];

/* ---- Reliable image upload: validates real MIME from file bytes ---- */
function handleImageUpload(string $fieldName, string $currentPath): string {
    if (empty($_FILES[$fieldName]['tmp_name']) || $_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        return $currentPath;
    }
    $tmp  = $_FILES[$fieldName]['tmp_name'];
    $size = $_FILES[$fieldName]['size'];

    if ($size > 10 * 1024 * 1024) return $currentPath; // 10 MB hard cap

    // Validate MIME from actual file bytes (not user-supplied type)
    $finfo    = new finfo(FILEINFO_MIME_TYPE);
    $realMime = $finfo->file($tmp);
    $allowed  = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];

    if (!isset($allowed[$realMime])) return $currentPath;

    $ext  = $allowed[$realMime];
    $name = 'svcpage_' . bin2hex(random_bytes(8)) . '.' . $ext;

    // Ensure destination directory exists
    $destDir = UPLOAD_DIR . 'general/';
    if (!is_dir($destDir)) {
        mkdir($destDir, 0755, true);
    }
    $dest = $destDir . $name;

    if (move_uploaded_file($tmp, $dest)) {
        return 'general/' . $name;   // stored relative to uploads/
    }
    return $currentPath;
}

/* ---- Convert any YouTube URL to embed URL ---- */
function toEmbedUrl(string $url): string {
    $url = trim($url);
    if (empty($url)) return '';
    if (strpos($url, 'youtube.com/embed/') !== false) return $url;
    if (preg_match('#youtu\.be/([a-zA-Z0-9_-]+)#', $url, $m))
        return 'https://www.youtube.com/embed/' . $m[1];
    if (preg_match('#[?&]v=([a-zA-Z0-9_-]+)#', $url, $m))
        return 'https://www.youtube.com/embed/' . $m[1];
    return $url;
}

/* ---- POST handler ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $slug = clean($_POST['page_slug'] ?? '');
    if (!isset($slugLabels[$slug])) {
        $flash = ['type' => 'danger', 'message' => 'Invalid service page.'];
    } else {
        $existing = getServicePage($slug);

        $img1 = handleImageUpload('image1_file', $existing['image1_path'] ?? '');
        $img2 = handleImageUpload('image2_file', $existing['image2_path'] ?? '');
        $img3 = handleImageUpload('image3_file', $existing['image3_path'] ?? '');

        // Optional clear-image checkboxes
        if (!empty($_POST['clear_image1'])) $img1 = '';
        if (!empty($_POST['clear_image2'])) $img2 = '';
        if (!empty($_POST['clear_image3'])) $img3 = '';

        // Features JSON
        $featRaw   = $_POST['features'] ?? '';
        $featLines = array_filter(array_map('trim', explode("\n", $featRaw)));
        $featJson  = json_encode(array_values($featLines));

        saveServicePage([
            'page_slug'        => $slug,
            'page_title'       => clean($_POST['page_title']       ?? ''),
            'hero_heading'     => clean($_POST['hero_heading']     ?? ''),
            'hero_subheading'  => clean($_POST['hero_subheading']  ?? ''),
            'intro_title'      => clean($_POST['intro_title']      ?? ''),
            'intro_body'       => clean($_POST['intro_body']       ?? ''),
            'section2_title'   => clean($_POST['section2_title']   ?? ''),
            'section2_body'    => clean($_POST['section2_body']    ?? ''),
            'section3_title'   => clean($_POST['section3_title']   ?? ''),
            'section3_body'    => clean($_POST['section3_body']    ?? ''),
            'features'         => $featJson,
            'cta_text'         => clean($_POST['cta_text']         ?? ''),
            'cta_url'          => clean($_POST['cta_url']          ?? 'contact.php'),
            'video_embed_url'  => toEmbedUrl($_POST['video_embed_url'] ?? ''),
            'image1_path'      => $img1,
            'image2_path'      => $img2,
            'image3_path'      => $img3,
            'meta_title'       => clean($_POST['meta_title']       ?? ''),
            'meta_description' => clean($_POST['meta_description'] ?? ''),
            'is_active'        => isset($_POST['is_active']) ? 1 : 0,
        ]);

        $flash    = ['type' => 'success', 'message' => 'Service page saved successfully.'];
        $editSlug = $slug;
    }
}

$spData   = $editSlug ? getServicePage($editSlug) : null;
$allPages = getAllServicePages();

$adminTitle = 'Service Pages';
require_once __DIR__ . '/../includes/admin-header.php';
?>

<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>

<?php if (!$editSlug): ?>
<!-- ====== LIST VIEW ====== -->
<div class="card">
    <div class="card-header">
        <h3>Service Pages (<?= count($slugLabels) ?>)</h3>
        <p style="font-size:.82rem;color:var(--text-muted);margin:0;">Each service has its own dedicated page. Click <strong>Edit</strong> to update text, images, and video.</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>Service</th>
                <th>URL</th>
                <th>Images</th>
                <th>Status</th>
                <th>Updated</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $dbPages = [];
        foreach ($allPages as $ap) $dbPages[$ap['page_slug']] = $ap;
        foreach ($slugLabels as $slug => $label):
            $pg = $dbPages[$slug] ?? null;
            $imgCount = 0;
            if ($pg) {
                if (!empty($pg['image1_path'])) $imgCount++;
                if (!empty($pg['image2_path'])) $imgCount++;
                if (!empty($pg['image3_path'])) $imgCount++;
            }
        ?>
        <tr>
            <td><strong><?= e($label) ?></strong></td>
            <td style="font-size:.8rem;"><code>/<?= e($slug) ?>.php</code></td>
            <td>
                <?php if ($imgCount > 0): ?>
                <span class="badge badge-green"><?= $imgCount ?>/3 uploaded</span>
                <?php else: ?>
                <span style="font-size:.8rem;color:var(--text-muted);">No images</span>
                <?php endif; ?>
            </td>
            <td>
                <?php if (!$pg): ?>
                <span class="badge badge-red">Not seeded</span>
                <?php elseif ($pg['is_active']): ?>
                <span class="badge badge-green">Active</span>
                <?php else: ?>
                <span class="badge badge-red">Hidden</span>
                <?php endif; ?>
            </td>
            <td style="font-size:.8rem;color:var(--text-muted);">
                <?= $pg ? date('d M Y, H:i', strtotime($pg['updated_at'])) : '—' ?>
            </td>
            <td style="display:flex;gap:6px;flex-wrap:wrap;padding:10px 16px;">
                <a href="?slug=<?= e($slug) ?>" class="btn btn-primary btn-sm">Edit</a>
                <a href="<?= SITE_URL ?>/<?= e($slug) ?>.php" class="btn btn-outline btn-sm" target="_blank">View ↗</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php else: ?>
<!-- ====== EDIT VIEW ====== -->
<div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;flex-wrap:wrap;">
    <a href="?" class="btn btn-outline btn-sm">← Back to List</a>
    <h3 style="font-family:var(--font-display);font-size:1.1rem;color:var(--plum);font-weight:500;margin:0;">
        Editing: <?= e($slugLabels[$editSlug] ?? $editSlug) ?>
    </h3>
    <a href="<?= SITE_URL ?>/<?= e($editSlug) ?>.php" class="btn btn-outline btn-sm" target="_blank" style="margin-left:auto;">View Live Page ↗</a>
</div>

<form method="POST" enctype="multipart/form-data">
<input type="hidden" name="page_slug" value="<?= e($editSlug) ?>">
<?php $sp = $spData; ?>

<!-- Tabs -->
<div class="svcpage-tabs">
    <button type="button" class="svcpage-tab active" data-tab="tab-hero">Hero</button>
    <button type="button" class="svcpage-tab" data-tab="tab-content">Content</button>
    <button type="button" class="svcpage-tab" data-tab="tab-media">Images & Video</button>
    <button type="button" class="svcpage-tab" data-tab="tab-seo">SEO</button>
</div>

<!-- ─── Tab: Hero ─── -->
<div class="card tab-panel active" id="tab-hero">
    <div class="card-header"><h3>Hero Section</h3></div>
    <div class="card-body">
        <div class="form-group">
            <label>Page Title</label>
            <input type="text" name="page_title" value="<?= e($sp['page_title'] ?? $slugLabels[$editSlug]) ?>" required>
        </div>
        <div class="form-group">
            <label>Hero Heading</label>
            <input type="text" name="hero_heading" value="<?= e($sp['hero_heading'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Hero Sub-heading</label>
            <textarea name="hero_subheading" rows="3"><?= e($sp['hero_subheading'] ?? '') ?></textarea>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>CTA Button Text</label>
                <input type="text" name="cta_text" value="<?= e($sp['cta_text'] ?? 'Get in Touch') ?>">
            </div>
            <div class="form-group">
                <label>CTA Button URL</label>
                <input type="text" name="cta_url" value="<?= e($sp['cta_url'] ?? 'contact.php') ?>">
                <div class="form-hint">Relative path e.g. <code>contact.php</code></div>
            </div>
        </div>
        <div class="form-group">
            <label style="display:flex;align-items:center;gap:8px;text-transform:none;letter-spacing:0;font-size:.88rem;cursor:pointer;font-weight:500;">
                <input type="checkbox" name="is_active" value="1" <?= ($sp['is_active'] ?? 1) ? 'checked' : '' ?> style="width:auto;">
                Page is Active (visible to visitors)
            </label>
        </div>
    </div>
</div>

<!-- ─── Tab: Content ─── -->
<div class="card tab-panel" id="tab-content" style="display:none;">
    <div class="card-header"><h3>Page Content</h3></div>
    <div class="card-body">
        <div class="admin-section-title">Introduction Section</div>
        <div class="form-group">
            <label>Intro Title</label>
            <input type="text" name="intro_title" value="<?= e($sp['intro_title'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Intro Body</label>
            <textarea name="intro_body" rows="6"><?= e($sp['intro_body'] ?? '') ?></textarea>
        </div>

        <div class="admin-section-divider"></div>
        <div class="admin-section-title">Section 2</div>
        <div class="form-group">
            <label>Title</label>
            <input type="text" name="section2_title" value="<?= e($sp['section2_title'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Body</label>
            <textarea name="section2_body" rows="7"><?= e($sp['section2_body'] ?? '') ?></textarea>
        </div>

        <div class="admin-section-divider"></div>
        <div class="admin-section-title">Section 3</div>
        <div class="form-group">
            <label>Title</label>
            <input type="text" name="section3_title" value="<?= e($sp['section3_title'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Body</label>
            <textarea name="section3_body" rows="7"><?= e($sp['section3_body'] ?? '') ?></textarea>
        </div>

        <div class="admin-section-divider"></div>
        <div class="admin-section-title">Feature / Bullet Points</div>
        <div class="form-group">
            <label>Features (one per line)</label>
            <textarea name="features" rows="12"><?php
                $feats = json_decode($sp['features'] ?? '[]', true) ?: [];
                echo e(implode("\n", $feats));
            ?></textarea>
            <div class="form-hint">Each line becomes a bullet point or feature card on the page.</div>
        </div>
    </div>
</div>

<!-- ─── Tab: Media ─── -->
<div class="card tab-panel" id="tab-media" style="display:none;">
    <div class="card-header"><h3>Images & Video</h3></div>
    <div class="card-body">
        <?php
        $mediaFields = [
            [
                'fileField'  => 'image1_file',
                'clearField' => 'clear_image1',
                'path'       => $sp['image1_path'] ?? '',
                'label'      => '① Hero Background Image',
                'hint'       => 'Shown as the full-width hero banner background. Recommended: 1920 × 800 px, JPG/PNG/WebP, max 10 MB.',
            ],
            [
                'fileField'  => 'image2_file',
                'clearField' => 'clear_image2',
                'path'       => $sp['image2_path'] ?? '',
                'label'      => '② Intro Section Image',
                'hint'       => 'Shown beside the intro text. Recommended: 800 × 600 px.',
            ],
            [
                'fileField'  => 'image3_file',
                'clearField' => 'clear_image3',
                'path'       => $sp['image3_path'] ?? '',
                'label'      => '③ Section 3 Image',
                'hint'       => 'Shown in the split layout of Section 3. Recommended: 800 × 600 px.',
            ],
        ];
        foreach ($mediaFields as $mf):
            $imgUrl = !empty($mf['path']) ? UPLOAD_URL . $mf['path'] : '';
        ?>
        <div class="svcmedia-row">
            <label class="svcmedia-label"><?= $mf['label'] ?></label>
            <?php if ($imgUrl): ?>
            <div class="svcmedia-preview">
                <img src="<?= e($imgUrl) ?>" alt="" loading="lazy">
                <div class="svcmedia-preview-meta">
                    <span class="badge badge-green">Uploaded</span>
                    <code style="font-size:.75rem;color:var(--text-muted);"><?= e($mf['path']) ?></code>
                    <label class="svcmedia-clear-label">
                        <input type="checkbox" name="<?= $mf['clearField'] ?>" value="1" style="width:auto;">
                        Remove this image
                    </label>
                </div>
            </div>
            <?php else: ?>
            <div class="svcmedia-empty">No image uploaded yet</div>
            <?php endif; ?>
            <input type="file" name="<?= $mf['fileField'] ?>" accept="image/jpeg,image/png,image/gif,image/webp" class="svcmedia-input">
            <div class="form-hint"><?= $mf['hint'] ?></div>
        </div>
        <?php endforeach; ?>

        <div class="admin-section-divider"></div>

        <div class="form-group">
            <label>YouTube Video URL</label>
            <input type="text" name="video_embed_url"
                value="<?= e($sp['video_embed_url'] ?? '') ?>"
                placeholder="https://www.youtube.com/watch?v=XXXXXXXXXXX or https://youtu.be/XXXXXXX">
            <div class="form-hint">Paste any YouTube URL — it will be auto-converted to embed format. Leave empty to hide the video section entirely.</div>
            <?php if (!empty($sp['video_embed_url'])): ?>
            <div class="svcmedia-embed-preview">
                <span class="badge badge-green">Video set</span>
                <code><?= e($sp['video_embed_url']) ?></code>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ─── Tab: SEO ─── -->
<div class="card tab-panel" id="tab-seo" style="display:none;">
    <div class="card-header"><h3>SEO & Meta Tags</h3></div>
    <div class="card-body">
        <div class="form-group">
            <label>Meta Title</label>
            <input type="text" name="meta_title" value="<?= e($sp['meta_title'] ?? '') ?>" placeholder="BICOFISE Interpretation Services | BICOFISE LTD">
            <div class="form-hint">Appears in the browser tab and Google search results.</div>
        </div>
        <div class="form-group">
            <label>Meta Description</label>
            <textarea name="meta_description" rows="3"><?= e($sp['meta_description'] ?? '') ?></textarea>
            <div class="form-hint">Aim for 140–160 characters for best Google preview.</div>
        </div>
    </div>
</div>

<div class="svcpage-actions">
    <button type="submit" class="btn btn-primary">💾 Save Service Page</button>
    <a href="<?= SITE_URL ?>/<?= e($editSlug) ?>.php" class="btn btn-outline" target="_blank">View Live Page ↗</a>
    <a href="?" class="btn btn-outline" style="color:var(--text-muted);">Cancel</a>
</div>

</form>

<style>
/* Tabs */
.svcpage-tabs { display:flex; gap:4px; margin-bottom:0; flex-wrap:wrap; }
.svcpage-tab {
    padding:10px 22px; background:var(--white); border:1px solid var(--plum-pale);
    border-bottom:none; border-radius:8px 8px 0 0;
    cursor:pointer; font-family:var(--font-body); font-size:.84rem;
    color:var(--text-muted); transition:all .2s;
}
.svcpage-tab.active { background:var(--plum); color:var(--white); border-color:var(--plum); }
.tab-panel { border-radius:0 var(--radius) var(--radius) var(--radius); margin-bottom:20px; }

/* Section helpers */
.admin-section-title {
    font-size:.75rem; font-weight:600; letter-spacing:.12em; text-transform:uppercase;
    color:var(--text-muted); margin:8px 0 16px;
}
.admin-section-divider { border-top:1px solid var(--plum-pale); margin:28px 0; }

/* Media rows */
.svcmedia-row { margin-bottom:32px; padding-bottom:32px; border-bottom:1px solid var(--plum-pale); }
.svcmedia-row:last-of-type { border-bottom:none; }
.svcmedia-label { display:block; font-size:.78rem; font-weight:600; letter-spacing:.06em; text-transform:uppercase; color:var(--plum); margin-bottom:10px; }
.svcmedia-preview { display:flex; align-items:flex-start; gap:16px; margin:10px 0 12px; }
.svcmedia-preview img { max-height:130px; max-width:220px; border-radius:8px; box-shadow:var(--shadow-sm); object-fit:cover; }
.svcmedia-preview-meta { display:flex; flex-direction:column; gap:8px; }
.svcmedia-clear-label { display:flex; align-items:center; gap:6px; font-size:.8rem; text-transform:none; letter-spacing:0; cursor:pointer; color:#c0392b; font-weight:500; }
.svcmedia-empty { font-size:.82rem; color:var(--text-muted); background:var(--plum-pale); border-radius:8px; padding:12px 16px; margin:8px 0 10px; display:inline-block; }
.svcmedia-input { margin-top:4px; }
.svcmedia-embed-preview { display:flex; align-items:center; gap:10px; margin-top:10px; }
.svcmedia-embed-preview code { font-size:.75rem; color:var(--text-muted); }

/* Actions bar */
.svcpage-actions { display:flex; gap:12px; align-items:center; flex-wrap:wrap; margin-top:4px; padding:20px 0; }
</style>

<script>
document.querySelectorAll('.svcpage-tab').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.svcpage-tab').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-panel').forEach(p => { p.style.display = 'none'; });
        btn.classList.add('active');
        document.getElementById(btn.dataset.tab).style.display = 'block';
    });
});
</script>

<?php endif; ?>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
