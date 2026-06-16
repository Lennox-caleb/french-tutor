<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$slugLabels = [
    'interpretation' => 'Interpretation Services',
    'consultancy'    => 'Consultancy (BA.Theo & BA.Phl)',
    'translation'    => 'Translation Services',
    'jobs'           => 'Bilingual Job Opportunities',
];

$flash      = null;
$activeSlug = $_GET['slug'] ?? array_key_first($slugLabels);
$action     = $_POST['action'] ?? $_GET['action'] ?? 'list';
$videoId    = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// ── Handle POST actions ──────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action     = $_POST['action'] ?? '';
    $activeSlug = clean($_POST['page_slug'] ?? $activeSlug);

    if ($action === 'add' || $action === 'edit') {
        $type  = $_POST['video_type'] === 'upload' ? 'upload' : 'youtube';
        $vidUrl  = '';
        $vidPath = '';

        if ($type === 'youtube') {
            $vidUrl = youtubeToEmbed(clean($_POST['video_url'] ?? ''));
        } else {
            // Uploaded video
            $newPath = handleVideoUpload('video_file');
            $vidPath = $newPath ?: clean($_POST['existing_video_path'] ?? '');
        }

        // Thumbnail
        $thumbPath = handleThumbUpload('thumb_file');
        if (empty($thumbPath)) $thumbPath = clean($_POST['existing_thumb_path'] ?? '');

        $data = [
            'page_slug'      => $activeSlug,
            'title'          => clean($_POST['title'] ?? ''),
            'caption'        => clean($_POST['caption'] ?? ''),
            'video_type'     => $type,
            'video_url'      => $vidUrl,
            'video_path'     => $vidPath,
            'thumbnail_path' => $thumbPath,
            'sort_order'     => (int)($_POST['sort_order'] ?? 0),
            'is_active'      => isset($_POST['is_active']) ? 1 : 0,
        ];

        if ($action === 'edit' && $videoId) {
            updateServiceVideo($videoId, $data);
            $flash = ['type'=>'success','message'=>'Video updated successfully.'];
        } else {
            insertServiceVideo($data);
            $flash = ['type'=>'success','message'=>'Video added successfully.'];
        }
        $action = 'list';
    }

    if ($action === 'delete') {
        $delId = (int)($_POST['delete_id'] ?? 0);
        if ($delId) {
            deleteServiceVideo($delId);
            $flash = ['type'=>'success','message'=>'Video removed.'];
        }
        $action = 'list';
    }

    if ($action === 'reorder') {
        $db = getDB();
        $ids = $_POST['order'] ?? [];
        foreach ($ids as $i => $id) {
            $db->prepare('UPDATE service_videos SET sort_order=? WHERE id=?')->execute([$i, (int)$id]);
        }
        header('Content-Type: application/json');
        echo json_encode(['ok'=>true]);
        exit;
    }
}

$videos   = getServiceVideosAdmin($activeSlug);
$editData = null;
if ($action === 'edit' && $videoId) {
    $db = getDB();
    $stmt = $db->prepare('SELECT * FROM service_videos WHERE id=?');
    $stmt->execute([$videoId]);
    $editData = $stmt->fetch();
    if (!$editData) { $action = 'list'; }
}

$adminTitle = 'Video Gallery';
require_once __DIR__ . '/../includes/admin-header.php';
?>

<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>

<!-- Page tabs per service -->
<div class="vid-slug-tabs">
    <?php foreach ($slugLabels as $slug => $label): ?>
    <a href="?slug=<?= e($slug) ?>" class="vid-slug-tab <?= $slug === $activeSlug ? 'active' : '' ?>">
        <?= e($label) ?>
    </a>
    <?php endforeach; ?>
</div>

<!-- ====== LIST ====== -->
<?php if ($action === 'list'): ?>
<div class="card">
    <div class="card-header" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
        <div>
            <h3>Videos — <?= e($slugLabels[$activeSlug]) ?></h3>
            <p style="font-size:.82rem;color:var(--text-muted);margin:4px 0 0;">
                <?= count($videos) ?> video(s) · Drag rows to reorder
            </p>
        </div>
        <a href="?slug=<?= e($activeSlug) ?>&action=add" class="btn btn-primary">+ Add Video</a>
    </div>

    <?php if (empty($videos)): ?>
    <div style="padding:48px;text-align:center;color:var(--text-muted);">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin:0 auto 16px;display:block;opacity:.4;"><path d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z"/></svg>
        <p>No videos added yet for this service.</p>
        <a href="?slug=<?= e($activeSlug) ?>&action=add" class="btn btn-primary" style="margin-top:8px;">Add First Video</a>
    </div>
    <?php else: ?>
    <table id="vid-table">
        <thead>
            <tr>
                <th style="width:32px;"></th>
                <th>Thumbnail</th>
                <th>Title</th>
                <th>Type</th>
                <th>Order</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="sortable-body">
        <?php foreach ($videos as $v): ?>
        <tr data-id="<?= $v['id'] ?>">
            <td class="drag-handle" title="Drag to reorder">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="5" r="1" fill="currentColor"/><circle cx="9" cy="12" r="1" fill="currentColor"/><circle cx="9" cy="19" r="1" fill="currentColor"/><circle cx="15" cy="5" r="1" fill="currentColor"/><circle cx="15" cy="12" r="1" fill="currentColor"/><circle cx="15" cy="19" r="1" fill="currentColor"/></svg>
            </td>
            <td>
                <?php
                $thumb = '';
                if (!empty($v['thumbnail_path'])) {
                    $thumb = UPLOAD_URL . $v['thumbnail_path'];
                } elseif ($v['video_type'] === 'youtube') {
                    $ytId  = youtubeId($v['video_url']);
                    if ($ytId) $thumb = "https://img.youtube.com/vi/{$ytId}/mqdefault.jpg";
                }
                ?>
                <?php if ($thumb): ?>
                <img src="<?= e($thumb) ?>" style="width:80px;height:50px;object-fit:cover;border-radius:6px;" loading="lazy">
                <?php else: ?>
                <div style="width:80px;height:50px;background:var(--plum-pale);border-radius:6px;display:grid;place-items:center;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="opacity:.4;"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                </div>
                <?php endif; ?>
            </td>
            <td>
                <strong><?= e($v['title'] ?: '(no title)') ?></strong>
                <?php if ($v['caption']): ?>
                <div style="font-size:.78rem;color:var(--text-muted);margin-top:2px;"><?= e(substr($v['caption'],0,70)) ?>…</div>
                <?php endif; ?>
            </td>
            <td>
                <?php if ($v['video_type'] === 'youtube'): ?>
                <span class="badge badge-amber">YouTube</span>
                <?php else: ?>
                <span class="badge badge-green">Uploaded</span>
                <?php endif; ?>
            </td>
            <td style="font-size:.82rem;color:var(--text-muted);"><?= $v['sort_order'] ?></td>
            <td>
                <?= $v['is_active'] ? '<span class="badge badge-green">Active</span>' : '<span class="badge badge-red">Hidden</span>' ?>
            </td>
            <td>
                <div style="display:flex;gap:6px;">
                    <a href="?slug=<?= e($activeSlug) ?>&action=edit&id=<?= $v['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                    <form method="POST" onsubmit="return confirm('Delete this video?')" style="margin:0;">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="page_slug" value="<?= e($activeSlug) ?>">
                        <input type="hidden" name="delete_id" value="<?= $v['id'] ?>">
                        <button type="submit" class="btn btn-outline btn-sm" style="color:#c0392b;">Delete</button>
                    </form>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <div style="padding:16px 20px;font-size:.8rem;color:var(--text-muted);border-top:1px solid var(--plum-pale);">
        ↕ Drag rows to reorder — changes save automatically.
    </div>
    <?php endif; ?>
</div>

<script>
// Simple drag-to-reorder without external library
(function(){
    const tbody = document.getElementById('sortable-body');
    if (!tbody) return;
    let dragging = null;

    tbody.querySelectorAll('tr').forEach(row => {
        row.draggable = true;
        row.querySelector('.drag-handle').style.cursor = 'grab';

        row.addEventListener('dragstart', e => {
            dragging = row;
            row.style.opacity = '.4';
        });
        row.addEventListener('dragend', e => {
            row.style.opacity = '';
            dragging = null;
            saveOrder();
        });
        row.addEventListener('dragover', e => {
            e.preventDefault();
            const after = getDragAfterElement(tbody, e.clientY);
            if (after == null) tbody.appendChild(dragging);
            else tbody.insertBefore(dragging, after);
        });
    });

    function getDragAfterElement(container, y) {
        const rows = [...container.querySelectorAll('tr:not([style*="opacity: 0.4"])')];
        return rows.reduce((closest, child) => {
            const box = child.getBoundingClientRect();
            const offset = y - box.top - box.height / 2;
            return offset < 0 && offset > closest.offset ? {offset, element: child} : closest;
        }, {offset: Number.NEGATIVE_INFINITY}).element;
    }

    function saveOrder() {
        const ids = [...tbody.querySelectorAll('tr')].map(r => r.dataset.id);
        const fd  = new FormData();
        fd.append('action','reorder');
        fd.append('page_slug','<?= e($activeSlug) ?>');
        ids.forEach(id => fd.append('order[]', id));
        fetch('', {method:'POST', body:fd})
            .then(r => r.json())
            .then(d => { if(d.ok) { /* silent success */ } });
    }
})();
</script>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<!-- ====== ADD / EDIT FORM ====== -->
<div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;flex-wrap:wrap;">
    <a href="?slug=<?= e($activeSlug) ?>" class="btn btn-outline btn-sm">← Back</a>
    <h3 style="font-family:var(--font-display);font-size:1.1rem;color:var(--plum);font-weight:500;margin:0;">
        <?= $action === 'edit' ? 'Edit Video' : 'Add New Video' ?> — <?= e($slugLabels[$activeSlug]) ?>
    </h3>
</div>

<?php $ev = $editData; ?>
<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="action" value="<?= $action ?>">
    <input type="hidden" name="page_slug" value="<?= e($activeSlug) ?>">
    <?php if ($action === 'edit'): ?>
    <input type="hidden" name="existing_video_path" value="<?= e($ev['video_path'] ?? '') ?>">
    <input type="hidden" name="existing_thumb_path" value="<?= e($ev['thumbnail_path'] ?? '') ?>">
    <?php endif; ?>

    <div class="card">
        <div class="card-header"><h3>Video Details</h3></div>
        <div class="card-body">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" value="<?= e($ev['title'] ?? '') ?>" placeholder="e.g. Conference Interpretation Demo">
            </div>
            <div class="form-group">
                <label>Caption / Description</label>
                <textarea name="caption" rows="3" placeholder="Short description shown under the video..."><?= e($ev['caption'] ?? '') ?></textarea>
            </div>

            <div class="admin-section-divider"></div>

            <!-- Video Type Selector -->
            <div class="form-group">
                <label>Video Source</label>
                <div class="vid-type-selector">
                    <label class="vid-type-option <?= ($ev['video_type'] ?? 'youtube') === 'youtube' ? 'selected' : '' ?>" id="opt-youtube">
                        <input type="radio" name="video_type" value="youtube"
                            <?= ($ev['video_type'] ?? 'youtube') === 'youtube' ? 'checked' : '' ?>>
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M23.495 6.205a3.007 3.007 0 0 0-2.088-2.088c-1.87-.501-9.396-.501-9.396-.501s-7.507-.01-9.396.501A3.007 3.007 0 0 0 .527 6.205a31.247 31.247 0 0 0-.522 5.805 31.247 31.247 0 0 0 .522 5.783 3.007 3.007 0 0 0 2.088 2.088c1.868.502 9.396.502 9.396.502s7.506 0 9.396-.502a3.007 3.007 0 0 0 2.088-2.088 31.247 31.247 0 0 0 .5-5.783 31.247 31.247 0 0 0-.5-5.805zM9.609 15.601V8.408l6.264 3.602z"/></svg>
                        YouTube URL
                    </label>
                    <label class="vid-type-option <?= ($ev['video_type'] ?? '') === 'upload' ? 'selected' : '' ?>" id="opt-upload">
                        <input type="radio" name="video_type" value="upload"
                            <?= ($ev['video_type'] ?? '') === 'upload' ? 'checked' : '' ?>>
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                        Upload Video File
                    </label>
                </div>
            </div>

            <!-- YouTube panel -->
            <div class="vid-panel" id="panel-youtube">
                <div class="form-group">
                    <label>YouTube URL</label>
                    <input type="text" name="video_url"
                        value="<?= e($ev['video_url'] ?? '') ?>"
                        placeholder="https://www.youtube.com/watch?v=... or https://youtu.be/...">
                    <div class="form-hint">Paste any YouTube video link — it will be auto-converted to embed format.</div>
                </div>
                <?php
                $ytId    = !empty($ev['video_url']) ? youtubeId($ev['video_url']) : '';
                $ytThumb = $ytId ? "https://img.youtube.com/vi/{$ytId}/mqdefault.jpg" : '';
                if ($ytThumb): ?>
                <div class="vid-yt-preview">
                    <img src="<?= e($ytThumb) ?>" alt="" style="max-height:120px;border-radius:8px;">
                    <span style="font-size:.8rem;color:var(--text-muted);">YouTube auto-thumbnail</span>
                </div>
                <?php endif; ?>
            </div>

            <!-- Upload panel -->
            <div class="vid-panel" id="panel-upload" style="display:none;">
                <?php if (!empty($ev['video_path'])): ?>
                <div class="vid-current-file">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/></svg>
                    Current file: <code><?= e(basename($ev['video_path'])) ?></code>
                </div>
                <div class="form-hint" style="margin-bottom:12px;">Upload a new file to replace it, or leave empty to keep current.</div>
                <?php endif; ?>
                <div class="form-group">
                    <label>Video File</label>
                    <input type="file" name="video_file" accept="video/mp4,video/webm,video/ogg">
                    <div class="form-hint">MP4, WebM, or OGV. Max 256 MB. MP4 (H.264) recommended for best browser support.</div>
                </div>
            </div>

            <div class="admin-section-divider"></div>

            <!-- Thumbnail -->
            <div class="form-group">
                <label>Custom Thumbnail Image <span style="font-weight:400;text-transform:none;letter-spacing:0;color:var(--text-muted);">(optional)</span></label>
                <?php if (!empty($ev['thumbnail_path'])): ?>
                <div style="margin:8px 0;">
                    <img src="<?= e(UPLOAD_URL . $ev['thumbnail_path']) ?>" style="max-height:100px;border-radius:8px;" loading="lazy">
                </div>
                <?php endif; ?>
                <input type="file" name="thumb_file" accept="image/jpeg,image/png,image/webp">
                <div class="form-hint">JPG/PNG/WebP — shown as the poster frame before playback. For YouTube videos, the platform thumbnail is used automatically if none is uploaded.</div>
            </div>

            <div class="admin-section-divider"></div>

            <div class="form-row">
                <div class="form-group">
                    <label>Display Order</label>
                    <input type="number" name="sort_order" value="<?= $ev['sort_order'] ?? 0 ?>" min="0" style="max-width:100px;">
                    <div class="form-hint">Lower = shown first. You can also drag to reorder in the list.</div>
                </div>
                <div class="form-group">
                    <label style="display:flex;align-items:center;gap:8px;text-transform:none;letter-spacing:0;cursor:pointer;font-weight:500;font-size:.88rem;margin-top:28px;">
                        <input type="checkbox" name="is_active" value="1" <?= ($ev['is_active'] ?? 1) ? 'checked' : '' ?> style="width:auto;">
                        Video is Active
                    </label>
                </div>
            </div>
        </div>
    </div>

    <div class="svcpage-actions">
        <button type="submit" class="btn btn-primary">💾 Save Video</button>
        <a href="?slug=<?= e($activeSlug) ?>" class="btn btn-outline">Cancel</a>
    </div>
</form>

<script>
(function(){
    const radios   = document.querySelectorAll('input[name="video_type"]');
    const panelYt  = document.getElementById('panel-youtube');
    const panelUp  = document.getElementById('panel-upload');
    const optYt    = document.getElementById('opt-youtube');
    const optUp    = document.getElementById('opt-upload');

    function switchPanel(val) {
        if (val === 'youtube') {
            panelYt.style.display = '';
            panelUp.style.display = 'none';
            optYt.classList.add('selected');
            optUp.classList.remove('selected');
        } else {
            panelYt.style.display = 'none';
            panelUp.style.display = '';
            optYt.classList.remove('selected');
            optUp.classList.add('selected');
        }
    }
    radios.forEach(r => r.addEventListener('change', () => switchPanel(r.value)));
    // Init
    const checked = document.querySelector('input[name="video_type"]:checked');
    if (checked) switchPanel(checked.value);
})();
</script>
<?php endif; ?>

<style>
/* Slug tabs */
.vid-slug-tabs { display:flex; gap:0; margin-bottom:24px; flex-wrap:wrap; border-bottom:2px solid var(--plum-pale); }
.vid-slug-tab {
    padding:10px 20px; font-size:.82rem; font-weight:500; color:var(--text-muted);
    border-bottom:2px solid transparent; margin-bottom:-2px; transition:all .2s;
    white-space:nowrap;
}
.vid-slug-tab:hover { color:var(--plum); }
.vid-slug-tab.active { color:var(--plum); border-bottom-color:var(--amber); }

/* Video type selector */
.vid-type-selector { display:flex; gap:12px; flex-wrap:wrap; margin-top:6px; }
.vid-type-option {
    display:flex; align-items:center; gap:10px;
    padding:14px 24px; border:2px solid var(--plum-pale);
    border-radius:var(--radius); cursor:pointer;
    font-size:.9rem; font-weight:500; color:var(--text-muted);
    transition:all .2s; user-select:none;
}
.vid-type-option input { display:none; }
.vid-type-option:hover { border-color:var(--amber); color:var(--plum); }
.vid-type-option.selected { border-color:var(--amber); color:var(--plum); background:var(--plum-pale); }

.vid-panel { margin-top:4px; }
.vid-current-file {
    display:flex; align-items:center; gap:8px;
    background:var(--plum-pale); border-radius:8px; padding:10px 14px;
    font-size:.85rem; color:var(--plum); margin-bottom:10px;
}
.vid-yt-preview { display:flex; align-items:center; gap:12px; margin-top:10px; }

/* Drag handle */
.drag-handle { cursor:grab; color:var(--text-muted); text-align:center; }
.drag-handle:active { cursor:grabbing; }

/* Admin helpers shared */
.admin-section-divider { border-top:1px solid var(--plum-pale); margin:24px 0; }
.svcpage-actions { display:flex; gap:12px; flex-wrap:wrap; margin-top:4px; padding:20px 0; }
</style>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
