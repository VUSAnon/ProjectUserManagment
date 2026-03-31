<?php
session_start();
require 'autoload.php';
require 'layout.php';

use App\Services\AuthService;

// Guard: must be logged in
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$auth = new AuthService();
$user = $auth->currentUser();

pageHeader('Dashboard');
pageNav();
?>
<div class="wrap">
  <div class="card">
    <h1>Welcome, <?= htmlspecialchars($user->getName()) ?>!</h1>

    <p class="meta">Logged in as
      <span class="badge <?= $user->userRole() === 'admin' ? 'badge-admin' : 'badge-user' ?>">
        <?= htmlspecialchars($user->userRole()) ?>
      </span>
    </p>

    <hr style="margin:20px 0;border:none;border-top:1px solid #eee">

    <h2>Your Profile</h2>
    <table style="max-width:400px">
      <tr><th>Name</th>  <td><?= htmlspecialchars($user->getName())  ?></td></tr>
      <tr><th>Email</th> <td><?= htmlspecialchars($user->getEmail()) ?></td></tr>
      <tr><th>Role</th>  <td><?= htmlspecialchars($user->userRole()) ?></td></tr>
    </table>

    <?php if ($user->userRole() === 'admin'): ?>
    <p style="margin-top:24px">
      <a href="admin.php" class="btn">Go to Admin Panel →</a>
    </p>
    <?php endif; ?>

    <p style="margin-top:20px">
      <a href="logout.php" class="btn btn-danger">Logout</a>
    </p>
  </div>
</div>
<?php pageFooter(); ?>
