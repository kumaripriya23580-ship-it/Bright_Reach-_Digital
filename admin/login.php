<?php
require_once __DIR__ . '/../includes/functions.php';
if (is_admin()) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    require __DIR__ . '/../config/database.php';
    $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admins WHERE username = :username LIMIT 1');
    $stmt->execute([':username'=>$username]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header('Location: dashboard.php'); exit;
    }
    $error = 'Invalid username or password.';
}
$pageTitle = 'Admin Login | BrightReach Digital';
include __DIR__ . '/../includes/header.php';
?>
<section class="section admin-section"><div class="login-card"><span class="eyebrow">ADMINISTRATION</span><h1>Welcome back.</h1><p>Sign in to manage website enquiries.</p><?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Username<input name="username" required autocomplete="username"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button class="btn full" type="submit">Sign in →</button></form><small class="form-hint">Create your first admin using the setup script described in README.</small></div></section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
