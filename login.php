<?php
// Public page. Shows the form; authenticate.php checks the credentials.
require_once __DIR__ . '/includes/auth.php';

startSecureSession();
if (!empty($_SESSION['user_id'])) {
    redirectTo('card-list.php', 302);            // already signed in
}

// Fixed messages chosen by a whitelisted flag, so nothing from the URL is ever echoed.
$notices = [
    'error'      => ['error-summary', 'Invalid username or password.'],
    'logged_out' => ['notice', 'You have been logged out.'],
    'expired'    => ['notice', 'Your session has expired or had already ended. Please log in again.'],
];
$notice = null;
foreach ($notices as $flag => $n) {
    if (isset($_GET[$flag])) { $notice = $n; break; }
}

$pageTitle = 'Login';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';      // prints nothing for a visitor who is not logged in
?>
  <main>
    <section class="panel form-narrow">
      <h2>Login</h2>
<?php if ($notice): ?>
      <p class="<?= htmlspecialchars($notice[0]) ?>" role="alert"><?= htmlspecialchars($notice[1]) ?></p>
<?php endif; ?>
      <form action="authenticate.php" method="post">
        <?= csrfField() ?>
        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" maxlength="100" autocomplete="username" required autofocus>
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" maxlength="72" autocomplete="current-password" required>
        </div>
        <button type="submit" class="btn">Login</button>
      </form>
    </section>
  </main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
