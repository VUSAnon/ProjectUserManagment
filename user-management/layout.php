<?php
// layout.php — shared HTML helpers

function pageHeader(string $title): void { ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($title) ?> — User Management</title>
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body   { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; color: #1a1a2e; min-height: 100vh; }
  nav    { background: #1a1a2e; color: #fff; padding: 14px 32px; display: flex; justify-content: space-between; align-items: center; }
  nav a  { color: #90caf9; text-decoration: none; margin-left: 18px; font-size: .95rem; }
  nav a:hover { text-decoration: underline; }
  .brand { font-size: 1.15rem; font-weight: 700; letter-spacing: .5px; }
  .wrap  { max-width: 860px; margin: 40px auto; padding: 0 20px; }
  .card  { background: #fff; border-radius: 10px; box-shadow: 0 2px 12px rgba(0,0,0,.08); padding: 32px 36px; }
  h1     { margin-bottom: 22px; font-size: 1.45rem; color: #1a1a2e; }
  h2     { margin-bottom: 16px; font-size: 1.15rem; }
  label  { display: block; margin-bottom: 6px; font-size: .9rem; font-weight: 600; }
  input  { width: 100%; padding: 10px 13px; border: 1px solid #ccd; border-radius: 6px; font-size: .97rem; margin-bottom: 16px; }
  input:focus { outline: 2px solid #90caf9; border-color: #90caf9; }
  .btn   { display: inline-block; padding: 10px 26px; background: #1565c0; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: .97rem; text-decoration: none; }
  .btn:hover { background: #0d47a1; }
  .btn-danger { background: #c62828; }
  .btn-danger:hover { background: #b71c1c; }
  .alert { padding: 12px 16px; border-radius: 6px; margin-bottom: 18px; font-size: .93rem; }
  .alert-err  { background: #ffebee; color: #b71c1c; border: 1px solid #ef9a9a; }
  .alert-ok   { background: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7; }
  .badge      { display: inline-block; padding: 2px 10px; border-radius: 12px; font-size: .78rem; font-weight: 700; text-transform: uppercase; }
  .badge-admin { background: #ffe082; color: #5d4037; }
  .badge-user  { background: #b3e5fc; color: #01579b; }
  table  { width: 100%; border-collapse: collapse; margin-top: 18px; font-size: .92rem; }
  th, td { text-align: left; padding: 10px 14px; border-bottom: 1px solid #eee; }
  th     { background: #f5f7fa; font-weight: 600; }
  .meta  { color: #666; font-size: .85rem; margin-bottom: 8px; }
  .link  { color: #1565c0; }
</style>
</head>
<body>
<?php } ?>

<?php
function pageNav(): void {
    $role = $_SESSION['user_role'] ?? null;
    $name = htmlspecialchars($_SESSION['user_name'] ?? ''); ?>
<nav>
  <span class="brand">👤 UserMS</span>
  <span>
    <?php if ($role): ?>
      <a href="dashboard.php">Dashboard</a>
      <?php if ($role === 'admin'): ?>
        <a href="admin.php">Admin Panel</a>
      <?php endif; ?>
      <a href="logout.php" style="color:#ef9a9a">Logout (<?= $name ?>)</a>
    <?php else: ?>
      <a href="login.php">Login</a>
      <a href="register.php">Register</a>
    <?php endif; ?>
  </span>
</nav>
<?php } ?>

<?php
function pageFooter(): void { ?>
</body>
</html>
<?php } ?>
