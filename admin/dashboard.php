<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$db = getDB();

// Stats
$msgCount      = $db->query('SELECT COUNT(*) FROM contact_submissions')->fetchColumn();
$unreadCount   = $db->query('SELECT COUNT(*) FROM contact_submissions WHERE is_read = 0')->fetchColumn();
$serviceCount  = $db->query('SELECT COUNT(*) FROM services WHERE is_active = 1')->fetchColumn();
$slideCount    = $db->query('SELECT COUNT(*) FROM hero_slides WHERE is_active = 1')->fetchColumn();
$testimonials  = $db->query('SELECT COUNT(*) FROM testimonials WHERE is_active = 1')->fetchColumn();

// Recent messages
$recentMsgs = $db->query('SELECT * FROM contact_submissions ORDER BY submitted_at DESC LIMIT 5')->fetchAll();

$adminTitle = 'Dashboard';
require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon stat-icon--amber"></div>
        <div>
            <div class="stat-num"><?= $unreadCount ?></div>
            <div class="stat-label">Unread Messages</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon--mint"></div>
        <div>
            <div class="stat-num"><?= $serviceCount ?></div>
            <div class="stat-label">Active Services</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon--cream"></div>
        <div>
            <div class="stat-num"><?= $slideCount ?></div>
            <div class="stat-label">Hero Slides</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon--plum" style="color:#fff;"></div>
        <div>
            <div class="stat-num"><?= $testimonials ?></div>
            <div class="stat-label">Testimonials</div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    <!-- Recent Messages -->
    <div class="card">
        <div class="card-header">
            <h3>Recent Messages</h3>
            <a href="<?= SITE_URL ?>/admin/pages/messages.php" class="btn btn-outline btn-sm">View All</a>
        </div>
        <div style="overflow-x:auto;">
            <?php if (empty($recentMsgs)): ?>
            <p style="padding:24px;color:var(--text-muted);text-align:center;">No messages yet.</p>
            <?php else: ?>
            <table>
                <thead>
                    <tr><th>Name</th><th>Subject</th><th>Date</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($recentMsgs as $msg): ?>
                    <tr>
                        <td><?= e($msg['name']) ?></td>
                        <td style="color:var(--text-muted);max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= e($msg['subject'] ?: 'General') ?></td>
                        <td style="white-space:nowrap;font-size:.8rem;color:var(--text-muted);"><?= date('M j', strtotime($msg['submitted_at'])) ?></td>
                        <td><?php if (!$msg['is_read']): ?><span class="badge badge-amber">New</span><?php else: ?><span class="badge badge-green">Read</span><?php endif; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="card">
        <div class="card-header"><h3>Quick Actions</h3></div>
        <div class="card-body" style="display:flex;flex-direction:column;gap:10px;">
            <?php
            $links = [
                ['href'=>'pages/hero.php?action=new',        'label'=>'Add Hero Slide',    'icon'=>''],
                ['href'=>'pages/services.php?action=new',    'label'=>'Add Service',        'icon'=>''],
                ['href'=>'pages/testimonials.php?action=new','label'=>'Add Testimonial',    'icon'=>''],
                ['href'=>'pages/about.php',                  'label'=>'Edit About Content', 'icon'=>''],
                ['href'=>'pages/settings.php',               'label'=>'Site Settings',      'icon'=>''],
                ['href'=>'pages/messages.php',               'label'=>"View Messages ({$unreadCount} new)", 'icon'=>''],
            ];
            foreach ($links as $l):
            ?>
            <a href="<?= SITE_URL ?>/admin/<?= e($l['href']) ?>" style="display:flex;align-items:center;gap:10px;padding:11px 16px;background:var(--plum-pale);border-radius:9px;font-size:.88rem;color:var(--plum);transition:background .2s;" onmouseover="this.style.background='var(--mint)'" onmouseout="this.style.background='var(--plum-pale)'">
                <span><?= $l['icon'] ?></span>
                <?= e($l['label']) ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
