<?php
// Role checks and the shared error page. Authentication (who are you?) lives in auth.php;
// authorization (are you allowed to do this?) lives here.

// Pure check, easy to test.
function roleAllowed($user, array $allowedRoles): bool
{
    return is_array($user) && isset($user['role']) && in_array($user['role'], $allowedRoles, true);
}

// Authenticated but not permitted -> 403 page and stop. Call right after requireLogin().
//   Admin only:        requireRole($user, ['Admin']);
//   Customer only:     requireRole($user, ['Customer']);
function requireRole($user, array $allowedRoles): void
{
    if (!roleAllowed($user, $allowedRoles)) {
        renderErrorPage(403, 'Access denied', 'Your account does not have permission to view this page.');
    }
}

// Show a complete error page (403, 404 ...) inside the normal header, nav and footer, then stop.
function renderErrorPage(int $status, string $title, string $message, string $backHref = 'card-list.php', string $backLabel = 'Back to gift cards'): void
{
    http_response_code($status);
    $pageTitle = $title;
    require_once __DIR__ . '/header.php';
    require_once __DIR__ . '/nav.php';
    echo '  <main>' . "\n" . '    <section class="panel">' . "\n"
        . '      <h2>' . htmlspecialchars($title) . '</h2>' . "\n"
        . '      <p>' . htmlspecialchars($message) . '</p>' . "\n"
        . '      <a class="btn btn-secondary" href="' . htmlspecialchars($backHref) . '">' . htmlspecialchars($backLabel) . '</a>' . "\n"
        . '    </section>' . "\n" . '  </main>' . "\n";
    require_once __DIR__ . '/footer.php';
    exit;
}
