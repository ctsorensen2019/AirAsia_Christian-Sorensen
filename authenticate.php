<?php
// Processes the login form. No HTML here: it either logs the user in or sends them back to login.php.
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

startSecureSession();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('login.php', 302);                // opening this URL directly just shows the form
}
verifyCsrfToken($_POST);

$username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
$password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';   // never trimmed

try {
    $user = authenticateUser($pdo, $username, $password);
} catch (Throwable $e) {
    error_log($e->getMessage());
    redirectTo('login.php?error=1');             // database problems look like a failed login to the visitor
}

if ($user) {
    establishSession($user);                     // regenerates the session ID, stores user_id, username, role
    redirectTo('card-list.php');                 // both roles start at the gift card list
}

redirectTo('login.php?error=1');                 // same message whether the username or the password was wrong
