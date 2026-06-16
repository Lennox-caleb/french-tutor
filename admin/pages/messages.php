<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$db    = getDB();
$flash = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pa = $_POST['action'] ?? '';
    if ($pa === 'mark_read') {
        $db->prepare('UPDATE contact_submissions SET is_read=1 WHERE id=?')->execute([(int)$_POST['msg_id']]);
        $flash = ['type'=>'success','message'=>'Marked as read.'];
    }
    if ($pa === 'mark_unread') {
        $db->prepare('UPDATE contact_submissions SET is_read=0 WHERE id=?')->execute([(int)$_POST['msg_id']]);
        $flash = ['type'=>'success','message'=>'Marked as unread.'];
    }
    if ($pa === 'delete') {
        $db->prepare('DELETE FROM contact_submissions WHERE id=?')->execute([(int)$_POST['msg_id']]);
        $flash = ['type'=>'success','message'=>'Message deleted.'];
    }
}

$view = $_GET['view'] ?? 0;
$viewMsg = null;
if ($view) {
    $s = $db->prepare('SELECT * FROM contact_submissions WHERE id=?');
    $s->execute([(int)$view]);
    $viewMsg = $s->fetch();
    if ($viewMsg && !$viewMsg['is_read']) {
        $db->prepare('UPDATE contact_submissions SET is_read=1 WHERE id=?')->execute([(int)$view]);
        $viewMsg['is_read'] = 1;
    }
}

$msgs       = $db->query('SELECT * FROM contact_submissions ORDER BY submitted_at DESC')->fetchAll();
$adminTitle = 'Messages';
require_once __DIR__ . '/../includes/admin-header.php';
?>

<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>

<?php if ($viewMsg): ?>
<!-- Single message view -->
<div class="card" style="margin-bottom:20px;">
    <div class="card-header">
        <h3>Message from <?= e($viewMsg['name']) ?></h3>
        <a href="?action=list" class="btn btn-outline btn-sm"> All Messages</a>
    </div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;margin-bottom:24px;">
            <div>
                <div style="font-size:.72rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:var(--text-muted);margin-bottom:4px;">From</div>
                <strong><?= e($viewMsg['name']) ?></strong>
            </div>
            <div>
                <div style="font-size:.72rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:var(--text-muted);margin-bottom:4px;">Email</div>
                <a href="mailto:<?= e($viewMsg['email']) ?>" style="color:var(--plum);"><?= e($viewMsg['email']) ?></a>
            </div>
            <div>
                <div style="font-size:.72rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:var(--text-muted);margin-bottom:4px;">Received</div>
                <?= date('M j, Y \a\t g:ia', strtotime($viewMsg['submitted_at'])) ?>
            </div>
        </div>
        <?php if ($viewMsg['subject']): ?>
        <div style="font-size:.82rem;font-weight:600;color:var(--text-muted);margin-bottom:8px;text-transform:uppercase;letter-spacing:.06em;">Subject: <?= e($viewMsg['subject']) ?></div>
        <?php endif; ?>
        <div style="background:var(--plum-pale);border-radius:10px;padding:24px;white-space:pre-wrap;font-size:.95rem;line-height:1.75;color:#2c1a1e;"><?= e($viewMsg['message']) ?></div>

        <div style="display:flex;gap:10px;margin-top:20px;flex-wrap:wrap;">
            <a href="mailto:<?= e($viewMsg['email']) ?>?subject=Re: <?= urlencode($viewMsg['subject'] ?: 'Your Enquiry') ?>" class="btn btn-primary btn-sm">Reply via Email</a>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="action" value="<?= $viewMsg['is_read'] ? 'mark_unread' : 'mark_read' ?>">
                <input type="hidden" name="msg_id" value="<?= $viewMsg['id'] ?>">
                <button class="btn btn-outline btn-sm"><?= $viewMsg['is_read'] ? 'Mark Unread' : 'Mark Read' ?></button>
            </form>
            <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this message permanently?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="msg_id" value="<?= $viewMsg['id'] ?>">
                <button class="btn btn-danger btn-sm">Delete</button>
            </form>
        </div>
    </div>
</div>

<?php else: ?>
<!-- Message list -->
<div class="card">
    <div class="card-header">
        <h3>All Messages (<?= count($msgs) ?>)</h3>
        <?php $unread = count(array_filter($msgs, fn($m) => !$m['is_read'])); ?>
        <?php if ($unread): ?><span class="badge badge-amber"><?= $unread ?> unread</span><?php endif; ?>
    </div>
    <?php if (empty($msgs)): ?>
    <p style="padding:24px;color:var(--text-muted);text-align:center;">No messages yet. They'll appear here when visitors submit the contact form.</p>
    <?php else: ?>
    <table>
        <thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($msgs as $m): ?>
        <tr style="<?= !$m['is_read'] ? 'font-weight:600;' : '' ?>">
            <td><?= e($m['name']) ?></td>
            <td style="font-size:.85rem;color:var(--text-muted);"><?= e($m['email']) ?></td>
            <td style="font-size:.85rem;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= e($m['subject'] ?: '') ?></td>
            <td style="font-size:.8rem;color:var(--text-muted);white-space:nowrap;"><?= date('M j, Y', strtotime($m['submitted_at'])) ?></td>
            <td><?= $m['is_read'] ? '<span class="badge badge-green">Read</span>' : '<span class="badge badge-amber">New</span>' ?></td>
            <td style="display:flex;gap:6px;align-items:center;">
                <a href="?view=<?= $m['id'] ?>" class="btn btn-outline btn-sm">View</a>
                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="msg_id" value="<?= $m['id'] ?>">
                    <button class="btn btn-danger btn-sm"></button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
