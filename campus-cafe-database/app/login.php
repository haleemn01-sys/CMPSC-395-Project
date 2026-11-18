<?php
require 'db.php';
start_app_session();

if (!empty($_SESSION['staff_id'])) {
    redirect('index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (is_string($username) && is_string($password)) {
        $stmt = get_db()->prepare('SELECT staff_id, username, staff_name, password_hash FROM staff WHERE username = ?');
        $stmt->execute([trim($username)]);
        $staff = $stmt->fetch();
        if ($staff && password_verify($password, $staff['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['staff_id'] = (int) $staff['staff_id'];
            $_SESSION['staff_username'] = $staff['username'];
            $_SESSION['staff_name'] = $staff['staff_name'];
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            redirect('index.php');
        }
    }

    $error = 'Invalid username or password.';
}

$page_title = 'Staff login';
require 'header.php';
?>
<section class="login-panel">
    <p class="eyebrow">Campus Cafe · Staff</p>
    <h1>Welcome back</h1>
    <p class="muted">Sign in to manage orders, customers, and the menu.</p>
    <?php if ($error !== ''): ?>
        <div class="flash error" role="alert"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="post" class="login-form">
        <?= csrf_field() ?>
        <label>Username <input name="username" autocomplete="username" required autofocus></label>
        <label>Password <input type="password" name="password" autocomplete="current-password" required></label>
        <button type="submit">Sign in</button>
    </form>
</section>
<?php require 'footer.php'; ?>