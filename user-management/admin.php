<?php
session_start();
require 'autoload.php';
require 'layout.php';

use App\Services\AuthService;
use App\Services\DatabaseService;

// Guard: admins only
if (empty($_SESSION['user_id'])) {
    header('Location: login.php'); exit;
}
if ($_SESSION['user_role'] !== 'admin') {
    header('Location: dashboard.php'); exit;
}

$users = DatabaseService::getAllUsers();

pageHeader('Admin Panel');
pageNav();
?>
<div class="wrap">
  <div class="card">
    <h1>Admin Panel</h1>
    <p class="meta">All registered users (<?= count($users) ?>)</p>

    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Email</th>
          <th>Role</th>
          <th>Registered</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
          <td><?= (int)$u['id'] ?></td>
          <td><?= htmlspecialchars($u['name']) ?></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td>
            <span class="badge <?= $u['role'] === 'admin' ? 'badge-admin' : 'badge-user' ?>">
              <?= htmlspecialchars($u['role']) ?>
            </span>
          </td>
          <td><?= htmlspecialchars($u['created_at']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <p style="margin-top:24px">
      <a href="dashboard.php" class="btn">← Back to Dashboard</a>
    </p>
  </div>
</div>
<?php pageFooter(); ?>
