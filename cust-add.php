<?php
$pageTitle = 'Add Customer';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/validation.php';
$user = requireLogin($pdo);
requireRole($user, ['Admin']);                   // Admin only

$errors = [];
$created = null;
$old = ['username' => '', 'first_name' => '', 'last_name' => '', 'account_type' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrfToken($_POST);
    foreach ($old as $field => $blank) {
        $old[$field] = is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : '';
    }
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';   // never trimmed
    $errors = validate_customer($old + ['password' => $password]);

    if (!$errors && findUserByUsername($pdo, $old['username'])) {
        $errors[] = 'That username is already in use.';
    }

    if (!$errors) {
        try {
            $pdo->beginTransaction();            // USER and ACCOUNT are created together or not at all
            $pdo->prepare('INSERT INTO USER (userName, password, firstName, lastName, role) VALUES (?, ?, ?, ?, ?)')
                ->execute([$old['username'], password_hash($password, PASSWORD_DEFAULT),
                           $old['first_name'], $old['last_name'], 'Customer']);   // role is set here, never read from the form
            $newUserId = (int)$pdo->lastInsertId();
            $pdo->prepare('INSERT INTO ACCOUNT (userId, accountType, points) VALUES (?, ?, 0)')
                ->execute([$newUserId, $old['account_type']]);
            $pdo->commit();
            $created = $old + ['user_id' => $newUserId];
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) { $pdo->rollBack(); }
            $errors[] = 'The customer could not be created. The username may already exist.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>
  <main>
<?php if ($created): ?>
    <section class="panel form-narrow">
      <h2>Customer created</h2>
      <table>
        <tr><th scope="row">User ID</th><td><?= (int)$created['user_id'] ?></td></tr>
        <tr><th scope="row">Name</th><td><?= htmlspecialchars($created['first_name'] . ' ' . $created['last_name']) ?></td></tr>
        <tr><th scope="row">Username</th><td><?= htmlspecialchars($created['username']) ?></td></tr>
        <tr><th scope="row">Role</th><td>Customer</td></tr>
        <tr><th scope="row">Account Type</th><td><?= htmlspecialchars($created['account_type']) ?></td></tr>
        <tr><th scope="row">Starting Points</th><td>0</td></tr>
      </table>
      <div class="actions">
        <a class="btn" href="cust-add.php">Add another customer</a>
        <a class="btn btn-secondary" href="card-list.php">Back to list</a>
      </div>
    </section>
<?php else: ?>
    <a class="back-link" href="card-list.php">&larr; Back</a>

    <section class="panel form-narrow">
      <h2>Add Customer</h2>
<?php if ($errors): ?>
      <ul class="error-summary">
<?php foreach ($errors as $error): ?>
        <li><?= htmlspecialchars($error) ?></li>
<?php endforeach; ?>
      </ul>
<?php endif; ?>
      <form action="cust-add.php" method="post">
        <?= csrfField() ?>
        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" value="<?= htmlspecialchars($old['username']) ?>" maxlength="50" autocomplete="off" required>
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" required>
        </div>
        <div class="form-group">
          <label for="first-name">First Name</label>
          <input type="text" id="first-name" name="first_name" value="<?= htmlspecialchars($old['first_name']) ?>" maxlength="100" required>
        </div>
        <div class="form-group">
          <label for="last-name">Last Name</label>
          <input type="text" id="last-name" name="last_name" value="<?= htmlspecialchars($old['last_name']) ?>" maxlength="100" required>
        </div>
        <div class="form-group">
          <label for="account-type">Account Type</label>
          <select id="account-type" name="account_type" required>
            <option value="" disabled <?= $old['account_type'] === '' ? 'selected' : '' ?>>-- Select type --</option>
<?php foreach (ACCOUNT_TYPES as $type): ?>
            <option value="<?= htmlspecialchars($type) ?>" <?= $old['account_type'] === $type ? 'selected' : '' ?>><?= htmlspecialchars($type) ?></option>
<?php endforeach; ?>
          </select>
        </div>
        <div class="actions">
          <a class="btn btn-secondary" href="card-list.php">Cancel</a>
          <button type="submit" class="btn">Add Customer</button>
        </div>
      </form>
    </section>
<?php endif; ?>
  </main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
