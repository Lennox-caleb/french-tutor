<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($adminTitle ?? 'Admin') ?> Lennox Caleb Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --mint:#D5F0F0; --cream:#EEF8FA; --amber:#0093CF; --plum:#0A2040;
            --amber-dark:#006FA8; --plum-light:#1A4A7A; --white:#fff;
            --text-muted:#4A6A8A; --plum-pale:#EEF6FA;
            --sidebar-w:248px;
            --font-display:'Cormorant Garamond',Georgia,serif;
            --font-body:'Jost','Helvetica Neue',sans-serif;
            --radius:10px; --shadow:0 2px 16px rgba(10,32,64,.08);
            --transition:.28s cubic-bezier(.4,0,.2,1);
        }
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        body{font-family:var(--font-body);background:#EEF6FA;color:#0A1A2E;display:flex;min-height:100vh;font-size:14px}
        a{color:inherit;text-decoration:none}
        ul{list-style:none}
        img{max-width:100%;display:block}

        /* Sidebar */
        .admin-sidebar{
            width:var(--sidebar-w);flex-shrink:0;background:var(--plum);
            display:flex;flex-direction:column;min-height:100vh;
            position:sticky;top:0;height:100vh;overflow-y:auto;
        }
        .sidebar-brand{
            padding:24px 20px;border-bottom:1px solid rgba(255,255,255,.1);
        }
        .sidebar-brand .logo-fr{
            width:36px;height:36px;background:var(--amber);color:var(--plum);
            border-radius:8px;display:grid;place-items:center;
            font-family:var(--font-display);font-weight:600;font-size:.85rem;margin-bottom:10px;
        }
        .sidebar-brand strong{display:block;color:var(--cream);font-size:.95rem;font-family:var(--font-display);}
        .sidebar-brand em{color:rgba(255,255,255,.45);font-style:normal;font-size:.7rem;letter-spacing:.1em;text-transform:uppercase;}

        .sidebar-nav{padding:12px 0;flex:1;}
        .nav-section-label{
            padding:16px 20px 6px;
            font-size:.66rem;font-weight:600;letter-spacing:.14em;text-transform:uppercase;
            color:rgba(255,255,255,.35);
        }
        .sidebar-nav a{
            display:flex;align-items:center;gap:10px;
            padding:10px 20px;color:rgba(255,255,255,.65);
            font-size:.84rem;transition:all var(--transition);
            border-left:3px solid transparent;
        }
        .sidebar-nav a:hover{color:var(--white);background:rgba(255,255,255,.06);}
        .sidebar-nav a.active{color:var(--white);background:rgba(255,255,255,.1);border-left-color:var(--amber);}
        .sidebar-nav svg{width:16px;height:16px;flex-shrink:0;opacity:.7;}
        .sidebar-nav a.active svg,.sidebar-nav a:hover svg{opacity:1;}

        .sidebar-footer{
            padding:16px 20px;border-top:1px solid rgba(255,255,255,.1);
        }
        .admin-user{display:flex;align-items:center;gap:10px;margin-bottom:12px;}
        .admin-avatar{
            width:32px;height:32px;background:var(--amber);color:var(--plum);
            border-radius:50%;display:grid;place-items:center;font-size:.75rem;font-weight:600;flex-shrink:0;
        }
        .admin-user-info strong{display:block;color:var(--white);font-size:.82rem;}
        .admin-user-info span{color:rgba(255,255,255,.45);font-size:.7rem;}
        .btn-logout{
            display:flex;align-items:center;gap:6px;width:100%;padding:9px 12px;
            background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);
            color:rgba(255,255,255,.65);border-radius:var(--radius);font-size:.8rem;
            cursor:pointer;font-family:var(--font-body);transition:all var(--transition);
        }
        .btn-logout:hover{background:rgba(255,255,255,.15);color:var(--white);}

        /* Main */
        .admin-main{flex:1;display:flex;flex-direction:column;overflow:hidden;}
        .admin-topbar{
            background:var(--white);padding:0 32px;height:64px;
            display:flex;align-items:center;justify-content:space-between;
            border-bottom:1px solid #D5F0F0;position:sticky;top:0;z-index:100;
            box-shadow:0 1px 8px rgba(79,37,46,.04);
        }
        .topbar-title{font-family:var(--font-display);font-size:1.35rem;font-weight:500;color:var(--plum);}
        .topbar-actions{display:flex;align-items:center;gap:10px;}
        .admin-content{padding:32px;flex:1;}

        /* Cards */
        .card{background:var(--white);border-radius:14px;box-shadow:var(--shadow);overflow:hidden;}
        .card-header{padding:18px 24px;border-bottom:1px solid var(--plum-pale);display:flex;align-items:center;justify-content:space-between;gap:12px;}
        .card-header h3{font-family:var(--font-display);font-size:1.1rem;font-weight:500;}
        .card-body{padding:24px;}

        /* Stats */
        .stats-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px;margin-bottom:24px;}
        .stat-card{background:var(--white);border-radius:14px;padding:20px 24px;box-shadow:var(--shadow);display:flex;align-items:center;gap:16px;}
        .stat-icon{width:44px;height:44px;border-radius:10px;display:grid;place-items:center;flex-shrink:0;font-size:1.2rem;}
        .stat-icon--mint{background:var(--mint);}
        .stat-icon--cream{background:var(--cream);}
        .stat-icon--amber{background:var(--amber);}
        .stat-icon--plum{background:var(--plum);}
        .stat-num{font-family:var(--font-display);font-size:1.8rem;font-weight:600;color:var(--plum);line-height:1;}
        .stat-label{font-size:.75rem;color:var(--text-muted);letter-spacing:.04em;margin-top:3px;}

        /* Table */
        table{width:100%;border-collapse:collapse;}
        thead th{text-align:left;padding:10px 16px;font-size:.72rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:var(--text-muted);background:#EEF6FA;border-bottom:1px solid var(--plum-pale);}
        tbody td{padding:12px 16px;border-bottom:1px solid var(--plum-pale);font-size:.88rem;vertical-align:middle;}
        tbody tr:last-child td{border:none;}
        tbody tr:hover{background:#F5FBFD;}

        /* Badges */
        .badge{display:inline-flex;align-items:center;padding:3px 10px;border-radius:100px;font-size:.72rem;font-weight:600;letter-spacing:.04em;}
        .badge-green{background:#e8f5e9;color:#2e7d32;}
        .badge-red{background:#fdecea;color:#c62828;}
        .badge-amber{background:#fff8e1;color:#e65100;}
        .badge-blue{background:#e3f2fd;color:#1565c0;}

        /* Buttons */
        .btn{display:inline-flex;align-items:center;gap:6px;padding:9px 18px;border-radius:100px;font-family:var(--font-body);font-size:.82rem;font-weight:500;cursor:pointer;border:2px solid transparent;transition:all var(--transition);white-space:nowrap;}
        .btn-primary{background:var(--plum);color:var(--white);border-color:var(--plum);}
        .btn-primary:hover{background:var(--plum-light);}
        .btn-amber{background:var(--amber);color:var(--plum);border-color:var(--amber);}
        .btn-amber:hover{background:var(--amber-dark);}
        .btn-outline{background:transparent;color:var(--plum);border-color:var(--plum);}
        .btn-outline:hover{background:var(--plum);color:var(--white);}
        .btn-danger{background:#fdecea;color:#c62828;border-color:#fdecea;}
        .btn-danger:hover{background:#c62828;color:var(--white);}
        .btn-sm{padding:6px 14px;font-size:.78rem;}
        .btn-icon{width:32px;height:32px;padding:0;border-radius:8px;justify-content:center;}

        /* Forms */
        .form-group{margin-bottom:18px;}
        label{display:block;font-size:.74rem;font-weight:600;letter-spacing:.07em;text-transform:uppercase;color:var(--text-muted);margin-bottom:6px;}
        input[type=text],input[type=email],input[type=password],input[type=number],input[type=url],textarea,select{
            width:100%;padding:10px 14px;border:2px solid #D5F0F0;border-radius:8px;
            font-family:var(--font-body);font-size:.9rem;color:#0A1A2E;background:var(--white);
            transition:border-color var(--transition);outline:none;resize:vertical;
        }
        input:focus,textarea:focus,select:focus{border-color:var(--amber);}
        textarea{min-height:110px;}
        .form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
        .form-hint{font-size:.75rem;color:var(--text-muted);margin-top:4px;}

        /* Alert */
        .alert{padding:12px 18px;border-radius:var(--radius);margin-bottom:18px;font-size:.86rem;font-weight:500;}
        .alert-success{background:#e8f5e9;color:#2e7d32;border-left:4px solid #4caf50;}
        .alert-error{background:#fdecea;color:#c62828;border-left:4px solid #f44336;}

        /* View link */
        .view-site-link{font-size:.82rem;color:var(--text-muted);display:flex;align-items:center;gap:6px;}
        .view-site-link:hover{color:var(--plum);}

        /* Responsive */
        @media(max-width:900px){
            .admin-sidebar{display:none;}
            .admin-content{padding:20px;}
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<aside class="admin-sidebar">
    <div class="sidebar-brand">
        <div class="logo-fr">BICOFISE</div>
        <strong>BICOFISE LTD</strong>
        <em>Admin Panel</em>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Dashboard</div>
        <a href="<?= SITE_URL ?>/admin/index.php" class="<?= basename($_SERVER['PHP_SELF']) === 'index.php' && !isset($_GET['page']) ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            Dashboard
        </a>

        <div class="nav-section-label">Content</div>
        <a href="<?= SITE_URL ?>/admin/pages/hero.php" class="<?= basename($_SERVER['PHP_SELF']) === 'hero.php' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
            Hero Slides
        </a>
        <a href="<?= SITE_URL ?>/admin/pages/about.php" class="<?= basename($_SERVER['PHP_SELF']) === 'about.php' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            About Content
        </a>
        <a href="<?= SITE_URL ?>/admin/pages/services.php" class="<?= basename($_SERVER['PHP_SELF']) === 'services.php' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            Services (Cards)
        </a>
        <a href="<?= SITE_URL ?>/admin/pages/service-pages.php" class="<?= basename($_SERVER['PHP_SELF']) === 'service-pages.php' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
            Service Pages
        </a>
        <a href="<?= SITE_URL ?>/admin/pages/service-videos.php" class="<?= basename($_SERVER['PHP_SELF']) === 'service-videos.php' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/></svg>
            Video Gallery
        </a>
        <a href="<?= SITE_URL ?>/admin/pages/testimonials.php" class="<?= basename($_SERVER['PHP_SELF']) === 'testimonials.php' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            Testimonials
        </a>

        <div class="nav-section-label">Enquiries</div>
        <a href="<?= SITE_URL ?>/admin/pages/messages.php" class="<?= basename($_SERVER['PHP_SELF']) === 'messages.php' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            Messages
        </a>

        <div class="nav-section-label">Settings</div>
        <a href="<?= SITE_URL ?>/admin/pages/settings.php" class="<?= basename($_SERVER['PHP_SELF']) === 'settings.php' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
            Site Settings
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="admin-user">
            <div class="admin-avatar"><?= strtoupper(substr($_SESSION['admin_user'] ?? 'A', 0, 1)) ?></div>
            <div class="admin-user-info">
                <strong><?= e($_SESSION['admin_user'] ?? 'Admin') ?></strong>
                <span>Administrator</span>
            </div>
        </div>
        <form method="POST" action="<?= SITE_URL ?>/admin/logout.php">
            <button type="submit" class="btn-logout">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16,17 21,12 16,7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Sign Out
            </button>
        </form>
    </div>
</aside>

<!-- Main Content Area -->
<main class="admin-main">
    <div class="admin-topbar">
        <div class="topbar-title"><?= e($adminTitle ?? 'Dashboard') ?></div>
        <div class="topbar-actions">
            <a href="<?= SITE_URL ?>/index.php" target="_blank" class="view-site-link">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15,3 21,3 21,9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                View Site
            </a>
        </div>
    </div>
    <div class="admin-content">
