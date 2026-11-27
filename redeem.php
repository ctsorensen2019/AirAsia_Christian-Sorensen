<?php
$pageTitle = 'Redeem a Gift Card';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/validation.php';
$user = requireLogin($pdo);
requireRole($user, ['Customer', 'Admin']);       // the requirements document lists both roles for redemption

// The logged-in user's own account, found from the session.
$stmt = $pdo->prepare('SELECT accountId, points FROM ACCOUNT WHERE userId = ? ORDER BY accountId LIMIT 1');
$stmt->execute([$user['userId']]);
$account = $stmt->fetch();

$card = null;
$cards = [];
$notFound = false;
if (isset($_GET['card_id'])) {
    $cardId = valid_id($_GET['card_id']);
    if ($cardId !== null) {
        $stmt = $pdo->prepare('SELECT cardId, cardName, cardValue, points FROM GIFTCARD WHERE cardId = ?');
        $stmt->execute([$cardId]);
        $card = $stmt->fetch();
    }
    if (!$card) {
        http_response_code($cardId === null ? 400 : 404);
        $notFound = true;
    }
} else {
    $cards = $pdo->query('SELECT cardId, cardName, cardValue, points FROM GIFTCARD ORDER BY points, cardId')->fetchAll();
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>
  <main>
<?php if (!$account): ?>
    <section class="panel">
      <h2>Redeem a Gift Card</h2>
      <p>Your user does not have a rewards account, so you cannot redeem gift cards.</p>
    </section>
<?php elseif ($notFound): ?>
    <section class="panel">
      <h2>Gift card not found</h2>
      <p>That gift card ID is invalid or does not exist.</p>
      <a class="btn btn-secondary" href="redeem.php">Back to redeemable cards</a>
    </section>
<?php elseif ($card): ?>
    <section class="panel form-narrow">
      <h2>Confirm Redemption</h2>
      <table>
        <tr><th scope="row">Gift Card</th><td><?= htmlspecialchars($card['cardName']) ?></td></tr>
        <tr><th scope="row">Card Value</th><td>$<?= number_format((float)$card['cardValue'], 2) ?></td></tr>
        <tr><th scope="row">Points Required</th><td><?= number_format((int)$card['points']) ?></td></tr>
        <tr><th scope="row">Your Points</th><td><?= number_format((int)$account['points']) ?></td></tr>
      </table>
      <form action="process-redemption.php" method="post">
        <?= csrfField() ?>
        <input type="hidden" name="card_id" value="<?= (int)$card['cardId'] ?>">
        <div class="actions">
          <a class="btn btn-secondary" href="redeem.php">Cancel</a>
          <button type="submit" class="btn">Confirm Redemption</button>
        </div>
      </form>
    </section>
<?php else: ?>
    <h2>Redeem a Gift Card</h2>
    <p>You have <strong><?= number_format((int)$account['points']) ?></strong> points.</p>
    <section class="card-grid" aria-label="Redeemable gift cards">
<?php foreach ($cards as $c): ?>
      <article class="card">
        <img src="images/gift-card.png" alt="<?= htmlspecialchars($c['cardName']) ?> gift card">
        <h3><?= htmlspecialchars($c['cardName']) ?></h3>
        <p class="points"><?= number_format((int)$c['points']) ?> points &middot; $<?= number_format((float)$c['cardValue'], 2) ?></p>
        <a class="btn" href="redeem.php?card_id=<?= (int)$c['cardId'] ?>">Redeem</a>
      </article>
<?php endforeach; ?>
    </section>
<?php endif; ?>
  </main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
