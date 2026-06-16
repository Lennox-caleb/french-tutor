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
    $pa = $_POST['action'] ?? '';
    if ($pa === 'save') {
        $name     = clean($_POST['name']     ?? '');
        $location = clean($_POST['location'] ?? '');
        $quote    = clean($_POST['quote']    ?? '');
        $rating   = (int)($_POST['rating']   ?? 5);
        $initials = clean($_POST['avatar_initials'] ?? '');
        $sort     = (int)($_POST['sort_order'] ?? 0);
        $active   = isset($_POST['is_active']) ? 1 : 0;
        $editId   = (int)($_POST['edit_id']  ?? 0);

        if (!$initials && $name) {
            $parts    = explode(' ', $name);
            $initials = strtoupper(substr($parts[0],0,1) . (isset($parts[1]) ? substr($parts[1],0,1) : ''));
        }

        if ($editId) {
            $stmt = $db->prepare('UPDATE testimonials SET name=?,location=?,quote=?,rating=?,avatar_initials=?,sort_order=?,is_active=? WHERE id=?');
            $stmt->execute([$name,$location,$quote,$rating,$initials,$sort,$active,$editId]);
        } else {
            $stmt = $db->prepare('INSERT INTO testimonials (name,location,quote,rating,avatar_initials,sort_order,is_active) VALUES (?,?,?,?,?,?,?)');
            $stmt->execute([$name,$location,$quote,$rating,$initials,$sort,$active]);
        }
        $flash  = ['type'=>'success','message'=>'Testimonial saved.'];
        $action = 'list';
    }
    if ($pa === 'delete') {
        $db->prepare('DELETE FROM testimonials WHERE id=?')->execute([(int)$_POST['del_id']]);
        $flash  = ['type'=>'success','message'=>'Testimonial deleted.'];
        $action = 'list';
    }
}

$t = null;
if ($action === 'edit' && $id) {
    $s = $db->prepare('SELECT * FROM testimonials WHERE id=?');
    $s->execute([$id]);
    $t = $s->fetch();
}

$testimonials = $db->query('SELECT * FROM testimonials ORDER BY sort_order ASC')->fetchAll();
$adminTitle   = 'Testimonials';
require_once __DIR__ . '/../includes/admin-header.php';
?>

<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>

<?php if ($action === 'list'): ?>
<div class="card">
    <div class="card-header">
        <h3>Testimonials (<?= count($testimonials) ?>)</h3>
        <a href="?action=new" class="btn btn-primary btn-sm">+ Add Testimonial</a>
    </div>
    <?php if (empty($testimonials)): ?>
    <p style="padding:24px;color:var(--text-muted);">No testimonials yet.</p>
    <?php else: ?>
    <table>
        <thead><tr><th>Avatar</th><th>Name</th><th>Location</th><th>Rating</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($testimonials as $tm): ?>
        <tr>
            <td><div style="width:36px;height:36px;background:var(--plum);color:var(--cream);border-radius:50%;display:grid;place-items:center;font-size:.75rem;font-weight:600;"><?= e($tm['avatar_initials']) ?></div></td>
            <td><strong><?= e($tm['name']) ?></strong><br><small style="color:var(--text-muted);font-size:.8rem;"><?= e(mb_substr($tm['quote'],0,50)) ?>…</small></td>
            <td style="color:var(--text-muted);font-size:.85rem;"><?= e($tm['location']) ?></td>
            <td><?= str_repeat('', (int)$tm['rating']) ?></td>
            <td><?= $tm['is_active'] ? '<span class="badge badge-green">Active</span>' : '<span class="badge badge-red">Hidden</span>' ?></td>
            <td>
                <a href="?action=edit&id=<?= $tm['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="del_id" value="<?= $tm['id'] ?>">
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
        <h3><?= $t ? 'Edit Testimonial' : 'New Testimonial' ?></h3>
        <a href="?action=list" class="btn btn-outline btn-sm"> Back</a>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="edit_id" value="<?= $t['id'] ?? 0 ?>">

            <div class="form-row">
                <div class="form-group">
                    <label>Student Name *</label>
                    <input type="text" name="name" value="<?= e($t['name'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location" value="<?= e($t['location'] ?? '') ?>" placeholder="e.g. London, UK">
                </div>
            </div>

            <div class="form-group">
                <label>Quote / Review *</label>
                <textarea name="quote" rows="4" required><?= e($t['quote'] ?? '') ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Rating (1–5)</label>
                    <select name="rating">
                        <?php for ($r=5;$r>=1;$r--): ?>
                        <option value="<?= $r ?>" <?= ($t['rating'] ?? 5) == $r ? 'selected' : '' ?>><?= str_repeat('',$r) ?> (<?= $r ?>)</option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Avatar Initials</label>
                    <input type="text" name="avatar_initials" value="<?= e($t['avatar_initials'] ?? '') ?>" placeholder="Auto-generated from name" maxlength="3">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="<?= $t['sort_order'] ?? 0 ?>" min="0">
                </div>
                <div class="form-group" style="display:flex;align-items:flex-end;padding-bottom:6px;">
                    <label style="display:flex;align-items:center;gap:8px;text-transform:none;letter-spacing:0;font-size:.9rem;color:#2c1a1e;cursor:pointer;">
                        <input type="checkbox" name="is_active" value="1" <?= ($t['is_active'] ?? 1) ? 'checked' : '' ?> style="width:auto;">
                        Active (visible on site)
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Save Testimonial</button>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
