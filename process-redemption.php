<?php
$pageTitle = 'Redemption Result';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/validation.php';
$user = requireLogin($pdo);
requireRole($user, ['Customer', 'Admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {     // this page only does work on a POST
    redirectTo('redeem.php', 302);
}
verifyCsrfToken($_POST);

$ok = false;
$message = '';
$card = null;
$newBalance = null;
$cardId = valid_id($_POST['card_id'] ?? null);

if ($cardId === null) {
    http_response_code(400);
    $message = 'Invalid gift card.';
} else {
    try {
        $pdo->beginTransaction();

        // Read both rows INSIDE the transaction, so the numbers we check are the numbers we change.
        $stmt = $pdo->prepare('SELECT accountId, points FROM ACCOUNT WHERE userId = ? ORDER BY accountId LIMIT 1');
        $stmt->execute([$user['userId']]);                 // the account belongs to the logged-in user
        $account = $stmt->fetch();

        $stmt = $pdo->prepare('SELECT cardId, cardName, cardValue, points FROM GIFTCARD WHERE cardId = ?');
        $stmt->execute([$cardId]);
        $card = $stmt->fetch();

        if (!$account) {
            http_response_code(403);
            $message = 'You do not have a rewards account.';
        } elseif (!$card) {
            http_response_code(404);
            $message = 'That gift card does not exist.';
        } elseif ($account['points'] < $card['points']) {
            $short = $card['points'] - $account['points'];
            $message = 'Not enough points: you need ' . number_format($short) . ' more points for this card. No points were deducted.';
        } else {
            $pdo->prepare('INSERT INTO REDEMPTION (date, accountId, cardId, pointsRedeemed) VALUES (?, ?, ?, ?)')
                ->execute([date('Y-m-d H:i:s'), $account['accountId'], $card['cardId'], $card['points']]);

            // "AND points >= ?" is a second safety net: the row only changes if the balance is still enough.
            $update = $pdo->prepare('UPDATE ACCOUNT SET points = points - ? WHERE accountId = ? AND points >= ?');
            $update->execute([$card['points'], $account['accountId'], $card['points']]);
            if ($update->rowCount() !== 1) {
                throw new RuntimeException('Point deduction failed');
            }

            $pdo->commit();                                 // both changes are saved together
            $ok = true;
            $newBalance = (int)$account['points'] - (int)$card['points'];
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $message = 'The redemption could not be completed. No points were deducted.';
    }
    if ($pdo->inTransaction()) {
        $pdo->rollBack();                                   // anything not committed is undone
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>
  <main>
    <section class="panel form-narrow">
<?php if ($ok): ?>
      <h2>Redemption successful</h2>
      <table>
        <tr><th scope="row">Gift Card</th><td><?= htmlspecialchars($card['cardName']) ?></td></tr>
        <tr><th scope="row">Points Redeemed</th><td><?= number_format((int)$card['points']) ?></td></tr>
        <tr><th scope="row">New Balance</th><td><?= number_format($newBalance) ?></td></tr>
      </table>
<?php else: ?>
      <h2>Redemption unsuccessful</h2>
      <p class="error-summary"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>
      <div class="actions"><a class="btn btn-secondary" href="redeem.php">Back to redeemable cards</a></div>
    </section>
  </main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
