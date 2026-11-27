<?php
$pageTitle = 'My Profile';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
$user = requireLogin($pdo);
requireRole($user, ['Customer']);                // Customer only

// The user comes from the session, never from the URL, so nobody can ask for someone else's profile.
$stmt = $pdo->prepare('SELECT accountId, accountType, points FROM ACCOUNT WHERE userId = ? ORDER BY accountId');
$stmt->execute([$user['userId']]);
$accounts = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>
  <main>
    <section class="panel">
      <h2>My Profile</h2>
      <table>
        <tr><th scope="row">Name</th><td><?= htmlspecialchars($user['firstName'] . ' ' . $user['lastName']) ?></td></tr>
        <tr><th scope="row">Username</th><td><?= htmlspecialchars($user['userName']) ?></td></tr>
<?php foreach ($accounts as $account): ?>
        <tr><th scope="row">Account Type</th><td><?= htmlspecialchars($account['accountType']) ?></td></tr>
        <tr><th scope="row">Available Points</th><td><?= number_format((int)$account['points']) ?></td></tr>
<?php endforeach; ?>
<?php if (!$accounts): ?>
        <tr><th scope="row">Account</th><td>No rewards account found.</td></tr>
<?php endif; ?>
      </table>
      <div class="actions"><a class="btn" href="redeem.php">Redeem a gift card</a></div>
    </section>
  </main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
