<?php
// Role-aware navigation. Hiding a link is only a convenience: every destination page still
// checks login and role on the server.
require_once __DIR__ . '/auth.php';
startSecureSession();
$navSignedIn = !empty($_SESSION['user_id']);
$navRole     = $navSignedIn ? ($_SESSION['role'] ?? '') : '';
?>
<?php if ($navSignedIn): ?>
<nav aria-label="Main navigation">
  <a href="card-list.php">Gift Card List</a>
<?php if ($navRole === 'Admin'): ?>
  <a href="card-add.php">Add Gift Card</a>
  <a href="cust-add.php">Add Customer</a>
<?php endif; ?>
<?php if ($navRole === 'Customer'): ?>
  <a href="customer-profile.php">My Profile</a>
<?php endif; ?>
  <a href="redeem.php">Redeem</a>
  <span class="nav-user"><?= htmlspecialchars($_SESSION['username'] ?? '') ?> (<?= htmlspecialchars($navRole) ?>)</span>
  <form class="nav-form" method="post" action="logout.php">
    <?= csrfField() ?>
    <button class="nav-logout" type="submit">Log Out</button>
  </form>
</nav>
<?php endif; ?>
