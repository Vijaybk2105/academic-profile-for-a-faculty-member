<?php

declare(strict_types=1);

/**
 * Router for PHP's built-in development server.
 *
 * Usage:
 *   php -S 127.0.0.1:8000 router.php
 *
 * Blocks direct HTTP access to sensitive directories, dotfiles, database files,
 * and SQL scripts while allowing normal static assets and PHP pages.
 */

$requestPath = rawurldecode((string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'));

// Block sensitive directories, hidden files, and database/script artifacts
$blockedPatterns = [
    '#^/(?:database|includes|\.git)(?:/|$)#i',
    '#(^|/)\.[^/]+#',
    '#\.(?:db|sqlite|sqlite3|db-wal|db-shm|db-journal|sql|env|log|ini|htaccess)$#i',
];

foreach ($blockedPatterns as $pattern) {
    if (preg_match($pattern, $requestPath) === 1) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=utf-8');
        exit('403 Forbidden');
    }
}

$fullPath = realpath(__DIR__ . $requestPath);
$rootPath = realpath(__DIR__);

if ($fullPath !== false && $rootPath !== false && str_starts_with($fullPath, $rootPath) && is_file($fullPath)) {
    return false; // Let PHP built-in server serve valid static asset or PHP file
}

if ($requestPath === '/' || $requestPath === '') {
    require __DIR__ . '/index.php';
    return true;
}

http_response_code(404);
header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 Page Not Found</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<main class="section">
    <div class="container empty-state">
        <span class="eyebrow">Error 404</span>
        <h1>Page Not Found</h1>
        <p>The page you requested could not be found.</p>
        <a class="button button-navy" href="/index.php">Return Home</a>
    </div>
</main>
</body>
</html>
