<?php

declare(strict_types=1);

/**
 * Idempotent SQLite Database Initialisation & Non-Destructive Migration Script.
 *
 * Run via CLI:
 *   php database/init.php
 *
 * Safe to run multiple times: preserves all existing enquiry records and avoids
 * duplicating sample data.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('This script can only be run from the command line.');
}

require_once dirname(__DIR__) . '/includes/database.php';

try {
    $pdo = getDatabase(true);

    $tables = ['enquiries', 'publications', 'patents', 'achievements'];
    echo "Database initialised successfully at: " . getDatabasePath() . PHP_EOL;
    echo "Table row counts:" . PHP_EOL;

    foreach ($tables as $table) {
        $count = (int) $pdo->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();
        echo sprintf("  - %-15s %d rows%s", $table, $count, PHP_EOL);
    }
} catch (Throwable $exception) {
    fwrite(STDERR, 'Database initialisation failed: ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}
