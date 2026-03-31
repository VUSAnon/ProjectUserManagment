<?php
session_start();
require 'autoload.php';
require 'layout.php';

use App\Services\DatabaseService;

if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm']  ?? '');

    if ($name === '' || $email === '' || $password === '') {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $newId = DatabaseService::createUser($name, $email, $password, 'user');
        if ($newId === false) {
            $error = 'That email is already registered.';
        } else {
            $success = 'Account created! You can now <a href="login.php">log in</a>.';
        }
    }
}

pageHeader('Register');
pageNav();
?>
<div class="wrap">
  <div class="card" style="max-width:440px;margin:0 auto">
    <h1>Create Account</h1>

    <?php if ($error):   ?><div class="alert alert-err"><?= $error ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-ok"><?= $success ?></div><?php endif; ?>

    <?php if (!$success): ?>
    <form method="post" action="register.php">
      <label for="name">Full Name</label>
      <input type="text"     id="name"     name="name"     required
             value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">

      <label for="email">Email</label>
      <input type="email"    id="email"    name="email"    required
             value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

      <label for="password">Password <small style="color:#888">(min 6 chars)</small></label>
      <input type="password" id="password" name="password" required>

      <label for="confirm">Confirm Password</label>
      <input type="password" id="confirm"  name="confirm"  required>

      <button type="submit" class="btn" style="width:100%">Register</button>
    </form>
    <?php endif; ?>

    <p style="margin-top:18px;font-size:.9rem">
      Already have an account? <a href="login.php" class="link">Login</a>
    </p>
  </div>
</div>
<?php pageFooter(); ?>
