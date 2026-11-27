<?php
// Authentication, session and CSRF helpers (same pattern as Lab 7, adapted to the AirAsia USER table).
// Every protected page requires this file BEFORE any output, so redirect headers can still be sent.
//
// Browser -> page -> requireLogin() -> requireRole() (authorization.php) -> SQLite

require_once __DIR__ . '/authorization.php';   // requireRole(), renderErrorPage()

// 20 minutes of inactivity ends the session.
const SESSION_TIMEOUT_SECONDS = 1200;

// A valid bcrypt hash of a throw-away password. authenticateUser() checks against it when the
// username does not exist, so an unknown username takes about as long as a wrong password.
const DUMMY_PASSWORD_HASH = '$2y$10$0q4TwENaWGbJ7v0imDN91.gbWv.6dtpELz3tdzkia0CXVREecbPQ2';

// Redirect and stop. Relative URLs only. 303 makes the browser's next request a GET.
function redirectTo(string $url, int $code = 303): void
{
    header('Location: ' . $url, true, $code);
    exit;
}

// ---------------------------------------------------------------- session ----

// Configure the cookie BEFORE session_start().
function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    // A Codespaces URL is HTTPS even though PHP itself sees plain HTTP, so also honour
    // X-Forwarded-Proto. A forged header can only change the Secure flag on the sender's own cookie.
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
    ini_set('session.use_strict_mode', '1');     // refuse a session ID the server never issued
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $https,
        'httponly' => true,                      // not readable by JavaScript
        'samesite' => 'Lax',
    ]);
    session_start();
}

// The moment an anonymous visitor becomes an authenticated user.
function establishSession(array $user): void
{
    startSecureSession();
    session_regenerate_id(true);                 // new session ID: defeats session fixation
    $_SESSION['user_id']       = (int)$user['userId'];   // store only what identifies the user
    $_SESSION['username']      = $user['userName'];
    $_SESSION['role']          = $user['role'];
    $_SESSION['last_activity'] = time();
    unset($_SESSION['csrf_token']);              // fresh CSRF token for the new login
    csrfToken();
}

// Clear the data, expire the cookie, destroy the server-side session.
function logoutSession(): void
{
    startSecureSession();
    $_SESSION = [];
    if (ini_get('session.use_cookies') && !headers_sent()) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

// ------------------------------------------------------------------ login ----

function findUserByUsername(PDO $pdo, string $username)
{
    $stmt = $pdo->prepare('SELECT userId, userName, password, firstName, lastName, role FROM USER WHERE userName = ?');
    $stmt->execute([$username]);
    return $stmt->fetch();
}

function findUserById(PDO $pdo, int $userId)
{
    $stmt = $pdo->prepare('SELECT userId, userName, firstName, lastName, role FROM USER WHERE userId = ?');
    $stmt->execute([$userId]);
    return $stmt->fetch();
}

// Returns the user row (without the password hash) when the credentials are right, otherwise null.
function authenticateUser(PDO $pdo, string $username, string $password)
{
    $row  = ($username === '') ? false : findUserByUsername($pdo, $username);
    $hash = $row ? $row['password'] : DUMMY_PASSWORD_HASH;
    if (!password_verify($password, $hash) || !$row) {
        return null;                              // same result for "no such user" and "wrong password"
    }
    // Upgrade the stored hash if PHP's recommended algorithm or cost has moved on.
    if (password_needs_rehash($row['password'], PASSWORD_DEFAULT)) {
        $upd = $pdo->prepare('UPDATE USER SET password = ? WHERE userId = ?');
        $upd->execute([password_hash($password, PASSWORD_DEFAULT), $row['userId']]);
    }
    unset($row['password']);
    return $row;
}

// ------------------------------------------------------------ the guard ------

// Pure decision function (no headers, no exit) so it can be tested.
// Returns ['status' => anonymous|expired|missing|ok, 'user' => row|null].
// The user row is ALWAYS reloaded from SQLite: the role is never trusted from the session.
function evaluateSession(PDO $pdo, array $session, int $now): array
{
    if (empty($session['user_id'])) {
        return ['status' => 'anonymous', 'user' => null];
    }
    $last = isset($session['last_activity']) ? (int)$session['last_activity'] : 0;
    if ($now - $last > SESSION_TIMEOUT_SECONDS) {
        return ['status' => 'expired', 'user' => null];
    }
    $user = findUserById($pdo, (int)$session['user_id']);
    if (!$user) {
        return ['status' => 'missing', 'user' => null];
    }
    return ['status' => 'ok', 'user' => $user];
}

// Call first on every protected page. Returns the current user row or redirects to login.php.
function requireLogin(PDO $pdo): array
{
    startSecureSession();
    header('Cache-Control: no-store');           // do not show protected pages from the cache after logout
    $result = evaluateSession($pdo, $_SESSION, time());
    if ($result['status'] === 'anonymous') {
        redirectTo('login.php', 302);
    }
    if ($result['status'] === 'expired') {
        logoutSession();
        redirectTo('login.php?expired=1', 302);
    }
    if ($result['status'] === 'missing') {
        logoutSession();
        redirectTo('login.php', 302);
    }
    $user = $result['user'];
    $_SESSION['last_activity'] = time();         // refresh only after the session proved valid
    $_SESSION['username']      = $user['userName'];
    $_SESSION['role']          = $user['role'];
    return $user;
}

// ------------------------------------------------------------------ CSRF ----

function csrfToken(): string
{
    startSecureSession();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrfToken()) . '">';
}

// Call at the start of every state-changing POST handler.
function verifyCsrfToken(array $post): void
{
    startSecureSession();
    $expected  = $_SESSION['csrf_token'] ?? '';
    $submitted = is_string($post['csrf_token'] ?? null) ? $post['csrf_token'] : '';
    if ($expected === '' || $submitted === '' || !hash_equals($expected, $submitted)) {
        renderErrorPage(403, 'Request blocked', 'The security token was missing or invalid. Go back, reload the form and try again.');
    }
}
