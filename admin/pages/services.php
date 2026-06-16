<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$db     = getDB();
$action = $_GET['action'] ?? 'list';
$id     = (int)($_GET['id'] ?? 0);
$flash  = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';

    if ($postAction === 'save') {
        $title       = clean($_POST['title']       ?? '');
        $description = clean($_POST['description'] ?? '');
        $price       = clean($_POST['price']       ?? '');
        $duration    = clean($_POST['duration']    ?? '');
        $icon        = clean($_POST['icon']        ?? '');
        $sort        = (int)($_POST['sort_order']  ?? 0);
        $active      = isset($_POST['is_active'])  ? 1 : 0;
        $featured    = isset($_POST['is_featured']) ? 1 : 0;
        $editId      = (int)($_POST['edit_id']     ?? 0);

        // Build features JSON from textarea lines
        $featuresRaw = $_POST['features'] ?? '';
        $featLines   = array_filter(array_map('trim', explode("\n", $featuresRaw)));
        $featuresJson = json_encode(array_values($featLines));

        if ($editId) {
            $stmt = $db->prepare('UPDATE services SET title=?,description=?,features=?,price=?,duration=?,icon=?,is_featured=?,sort_order=?,is_active=? WHERE id=?');
            $stmt->execute([$title,$description,$featuresJson,$price,$duration,$icon,$featured,$sort,$active,$editId]);
        } else {
            $stmt = $db->prepare('INSERT INTO services (title,description,features,price,duration,icon,is_featured,sort_order,is_active) VALUES (?,?,?,?,?,?,?,?,?)');
            $stmt->execute([$title,$description,$featuresJson,$price,$duration,$icon,$featured,$sort,$active]);
        }
        $flash  = ['type'=>'success','message'=>'Service saved.'];
        $action = 'list';
    }

    if ($postAction === 'delete') {
        $db->prepare('DELETE FROM services WHERE id=?')->execute([(int)$_POST['del_id']]);
        $flash  = ['type'=>'success','message'=>'Service deleted.'];
        $action = 'list';
    }
}

$svc = null;
if ($action === 'edit' && $id) {
    $s   = $db->prepare('SELECT * FROM services WHERE id=?');
    $s->execute([$id]);
    $svc = $s->fetch();
}

$services   = $db->query('SELECT * FROM services ORDER BY sort_order ASC')->fetchAll();
$adminTitle = 'Services';
require_once __DIR__ . '/../includes/admin-header.php';
?>

<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>

<?php if ($action === 'list'): ?>
<div class="card">
    <div class="card-header">
        <h3>Services (<?= count($services) ?>)</h3>
        <a href="?action=new" class="btn btn-primary btn-sm">+ Add Service</a>
    </div>
    <?php if (empty($services)): ?>
    <p style="padding:24px;color:var(--text-muted);">No services yet.</p>
    <?php else: ?>
    <table>
        <thead><tr><th>Icon</th><th>Title</th><th>Price</th><th>Duration</th><th>Featured</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($services as $sv): ?>
        <tr>
            <td style="font-size:1.4rem;"><?= e($sv['icon']) ?></td>
            <td><strong><?= e($sv['title']) ?></strong></td>
            <td><?= e($sv['price']) ?></td>
            <td><?= e($sv['duration']) ?></td>
            <td><?= $sv['is_featured'] ? '<span class="badge badge-amber">Yes</span>' : '<span style="color:var(--text-muted);font-size:.8rem;">—</span>' ?></td>
            <td><?= $sv['is_active'] ? '<span class="badge badge-green">Active</span>' : '<span class="badge badge-red">Hidden</span>' ?></td>
            <td>
                <a href="?action=edit&id=<?= $sv['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this service?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="del_id" value="<?= $sv['id'] ?>">
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php else: ?>
<div class="card">
    <div class="card-header">
        <h3><?= $svc ? 'Edit Service' : 'New Service' ?></h3>
        <a href="?action=list" class="btn btn-outline btn-sm">← Back to List</a>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="edit_id" value="<?= $svc['id'] ?? 0 ?>">

            <div class="form-row">
                <div class="form-group">
                    <label>Service Title *</label>
                    <input type="text" name="title" value="<?= e($svc['title'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Emoji Icon</label>
                    <input type="text" name="icon" value="<?= e($svc['icon'] ?? '') ?>" placeholder="">
                    <div class="form-hint">Paste an emoji character</div>
                </div>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description"><?= e($svc['description'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label>Features (one per line)</label>
                <textarea name="features" rows="6"><?php
                    $feats = json_decode($svc['features'] ?? '[]', true) ?: [];
                    echo e(implode("\n", $feats));
                ?></textarea>
                <div class="form-hint">Each line becomes a bullet point on the services page.</div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Price</label>
                    <input type="text" name="price" value="<?= e($svc['price'] ?? '') ?>" placeholder="$45">
                </div>
                <div class="form-group">
                    <label>Duration</label>
                    <input type="text" name="duration" value="<?= e($svc['duration'] ?? '') ?>" placeholder="60 min">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="<?= $svc['sort_order'] ?? 0 ?>" min="0">
                </div>
                <div class="form-group" style="display:flex;gap:20px;align-items:flex-end;padding-bottom:6px;">
                    <label style="display:flex;align-items:center;gap:8px;text-transform:none;letter-spacing:0;font-size:.88rem;color:#2c1a1e;cursor:pointer;">
                        <input type="checkbox" name="is_active" value="1" <?= ($svc['is_active'] ?? 1) ? 'checked' : '' ?> style="width:auto;">
                        Active (visible)
                    </label>
                    <label style="display:flex;align-items:center;gap:8px;text-transform:none;letter-spacing:0;font-size:.88rem;color:#2c1a1e;cursor:pointer;">
                        <input type="checkbox" name="is_featured" value="1" <?= ($svc['is_featured'] ?? 0) ? 'checked' : '' ?> style="width:auto;">
                        Featured (highlighted)
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Save Service</button>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
