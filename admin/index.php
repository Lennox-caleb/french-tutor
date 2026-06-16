<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

adminSessionStart();

// If already logged in, go to dashboard
if (isAdminLoggedIn()) {
    header('Location: ' . SITE_URL . '/admin/dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = clean($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } elseif (adminLogin($username, $password)) {
        header('Location: ' . SITE_URL . '/admin/dashboard.php');
        exit;
    } else {
        $error = 'Invalid username or password. Please try again.';
    }
}

$alert = $_GET['alert'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BICOFISE LTD</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root{--mint:#D5F0F0;--cream:#EEF8FA;--amber:#0093CF;--plum:#0A2040;--plum-light:#1A4A7A;--white:#fff;--text-muted:#4A6A8A;--font-display:'Cormorant Garamond',serif;--font-body:'Jost','Helvetica Neue',sans-serif;}
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        body{font-family:var(--font-body);background:var(--plum);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;background-image:radial-gradient(ellipse 60% 80% at 70% 30%,rgba(193,235,233,.1),transparent),radial-gradient(ellipse 40% 50% at 20% 80%,rgba(244,174,82,.07),transparent);}
        .login-box{background:var(--white);border-radius:20px;padding:52px 44px;width:100%;max-width:420px;box-shadow:0 24px 80px rgba(0,0,0,.25);}
        .login-brand{text-align:center;margin-bottom:36px;}
        .logo-fr{width:52px;height:52px;background:var(--plum);color:var(--cream);border-radius:12px;display:grid;place-items:center;font-family:var(--font-display);font-size:1.1rem;font-weight:600;margin:0 auto 14px;}
        .login-brand h1{font-family:var(--font-display);font-size:1.7rem;font-weight:500;color:var(--plum);}
        .login-brand p{font-size:.8rem;color:var(--text-muted);margin-top:4px;letter-spacing:.05em;}
        .form-group{margin-bottom:18px;}
        label{display:block;font-size:.74rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:var(--text-muted);margin-bottom:7px;}
        input{width:100%;padding:12px 16px;border:2px solid #C5DFF0;border-radius:9px;font-family:var(--font-body);font-size:.9rem;color:#0A1A2E;outline:none;transition:border-color .25s;}
        input:focus{border-color:var(--amber);}
        .btn-login{width:100%;padding:13px;background:var(--plum);color:var(--white);border:none;border-radius:100px;font-family:var(--font-body);font-size:.9rem;font-weight:500;cursor:pointer;transition:background .25s,transform .2s;margin-top:8px;}
        .btn-login:hover{background:var(--plum-light);transform:translateY(-1px);}
        .alert-error{background:#fdecea;color:#c62828;border-left:4px solid #f44336;padding:12px 16px;border-radius:8px;margin-bottom:20px;font-size:.86rem;}
        .alert-info{background:#e3f2fd;color:#1565c0;border-left:4px solid #2196f3;padding:12px 16px;border-radius:8px;margin-bottom:20px;font-size:.86rem;}
        .back-link{display:block;text-align:center;margin-top:20px;font-size:.8rem;color:var(--text-muted);}
        .back-link a{color:var(--plum);font-weight:500;}
        .default-creds{background:#f0f9f0;border:1px dashed #4caf50;border-radius:8px;padding:12px 16px;margin-bottom:20px;font-size:.82rem;color:#2e7d32;}
    </style>
</head>
<body>
<div class="login-box">
    <div class="login-brand">
        
        <h1>Admin Panel</h1>
        <p>BICOFISE LTD</p>
    </div>
    <?php if ($alert === 'login'): ?>
    <div class="alert-info">Please sign in to access the admin panel.</div>
    <?php endif; ?>
    <?php if ($error): ?>
    <div class="alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <div class="default-creds">
        <!-- <strong>Default credentials:</strong><br>Username: <code>admin</code> &nbsp; Password: <code>Admin@1234</code><br>
        <small>Welcome to the Admin Panel.</small> -->
    </div>
    <form method="POST" action="index.php">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="admin" autocomplete="username" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="••••••••" autocomplete="current-password" required>
        </div>
        <button type="submit" class="btn-login">Sign In</button>
    </form>
    <div class="back-link"><a href="<?= SITE_URL ?>/index.php"> Back to website</a></div>
</div>
</body>
</html>
