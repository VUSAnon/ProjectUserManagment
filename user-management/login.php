<?php
session_start();
require 'autoload.php';
require 'layout.php';

use App\Services\AuthService;

// Already logged in
if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        $auth = new AuthService();
        $user = $auth->attempt($email, $password);

        if ($user) {
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

pageHeader('Login');
pageNav();
?>
<div class="wrap">
  <div class="card" style="max-width:420px;margin:0 auto">
    <h1>Sign In</h1>

    <?php if ($error): ?>
      <div class="alert alert-err"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" action="login.php">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" required
             value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>

      <button type="submit" class="btn" style="width:100%">Login</button>
    </form>

    <p style="margin-top:18px;font-size:.9rem">
      No account? <a href="register.php" class="link">Register here</a>
    </p>
  </div>
</div>
<?php pageFooter(); ?>
