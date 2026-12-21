<?php

declare(strict_types=1);

/**
 * PDO SQLite database connectivity and non-destructive schema migration.
 *
 * Keeps database connection management strictly separated from query/business
 * logic (which lives in includes/repositories.php).
 */

function getDatabaseDirectory(): string
{
    return dirname(__DIR__) . DIRECTORY_SEPARATOR . 'database';
}

function getDatabasePath(): string
{
    return getDatabaseDirectory() . DIRECTORY_SEPARATOR . 'faculty.db';
}

function getDatabase(bool $forceSeedCheck = false): PDO
{
    static $pdo = null;
    static $initialized = false;

    if ($pdo instanceof PDO && !$forceSeedCheck) {
        return $pdo;
    }

    if (!extension_loaded('pdo_sqlite')) {
        throw new RuntimeException('The PHP pdo_sqlite extension is not enabled.');
    }

    $databaseDirectory = getDatabaseDirectory();
    if (!is_dir($databaseDirectory) && !mkdir($databaseDirectory, 0750, true) && !is_dir($databaseDirectory)) {
        throw new RuntimeException('Unable to create the database directory.');
    }

    if (!($pdo instanceof PDO)) {
        $databasePath = getDatabasePath();
        $isNewDatabase = !is_file($databasePath);
        $pdo = new PDO('sqlite:' . $databasePath);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        $pdo->exec('PRAGMA foreign_keys = ON;');
        $pdo->exec('PRAGMA busy_timeout = 5000;');

        // Use DELETE journal mode (safer than WAL inside cloud-synced folders like OneDrive)
        $currentMode = strtolower((string) $pdo->query('PRAGMA journal_mode;')->fetchColumn());
        if ($currentMode !== 'delete') {
            $pdo->exec('PRAGMA journal_mode = DELETE;');
        }

        // Restrict permissions on Unix-like systems (safe no-op on Windows)
        if (is_file($databasePath)) {
            @chmod($databasePath, 0640);
        }

        if ($isNewDatabase) {
            $forceSeedCheck = true;
        }
    }

    if (!$initialized || $forceSeedCheck) {
        initializeDatabaseSchema($pdo);
        migrateLegacyEnquiriesTable($pdo);
        if ($forceSeedCheck) {
            seedDatabaseIfEmpty($pdo);
        }
        $initialized = true;
    }

    return $pdo;
}

function initializeDatabaseSchema(PDO $pdo): void
{
    // Always read and validate schema from database/schema.sql exists
    $schemaPath = getDatabaseDirectory() . DIRECTORY_SEPARATOR . 'schema.sql';
    if (!is_file($schemaPath)) {
        throw new RuntimeException('Database schema file is missing.');
    }

    // Create tables first; delay index creation on enquiries until migration adds status column
    $statements = [
        "CREATE TABLE IF NOT EXISTS enquiries (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            full_name TEXT NOT NULL CHECK (length(trim(full_name)) BETWEEN 2 AND 100),
            email TEXT NOT NULL CHECK (length(trim(email)) BETWEEN 5 AND 150),
            phone TEXT NOT NULL CHECK (length(trim(phone)) BETWEEN 7 AND 20),
            subject TEXT NOT NULL CHECK (length(trim(subject)) BETWEEN 3 AND 150),
            message TEXT NOT NULL CHECK (length(trim(message)) BETWEEN 10 AND 2000),
            created_at TEXT NOT NULL DEFAULT (datetime('now')),
            status TEXT NOT NULL DEFAULT 'New' CHECK (status IN ('New', 'Reviewed', 'Resolved', 'Archived'))
        )",
        "CREATE TABLE IF NOT EXISTS publications (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL CHECK (length(trim(title)) > 0),
            authors TEXT NOT NULL CHECK (length(trim(authors)) > 0),
            publication_type TEXT NOT NULL CHECK (publication_type IN (
                'International Journal',
                'National Journal',
                'Conference',
                'Research Paper',
                'Book Chapter'
            )),
            journal_name TEXT NOT NULL CHECK (length(trim(journal_name)) > 0),
            publication_year INTEGER NOT NULL CHECK (publication_year BETWEEN 1990 AND 2100),
            doi TEXT DEFAULT NULL,
            publication_url TEXT DEFAULT NULL,
            UNIQUE (title, publication_year)
        )",
        "CREATE TABLE IF NOT EXISTS patents (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            patent_title TEXT NOT NULL CHECK (length(trim(patent_title)) > 0),
            patent_number TEXT NOT NULL UNIQUE CHECK (length(trim(patent_number)) > 0),
            inventors TEXT NOT NULL CHECK (length(trim(inventors)) > 0),
            filing_date TEXT NOT NULL,
            publication_date TEXT DEFAULT NULL,
            status TEXT NOT NULL CHECK (status IN ('Granted', 'Published', 'Under Review', 'Filed')),
            description TEXT NOT NULL CHECK (length(trim(description)) > 0)
        )",
        "CREATE TABLE IF NOT EXISTS achievements (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL CHECK (length(trim(title)) > 0),
            organisation TEXT NOT NULL CHECK (length(trim(organisation)) > 0),
            achievement_year INTEGER NOT NULL CHECK (achievement_year BETWEEN 1990 AND 2100),
            description TEXT NOT NULL CHECK (length(trim(description)) > 0),
            category TEXT NOT NULL CHECK (category IN (
                'Award',
                'Research',
                'Certification',
                'Workshop & Conference',
                'Leadership'
            )),
            UNIQUE (title, organisation, achievement_year)
        )",
    ];

    foreach ($statements as $sql) {
        $pdo->exec($sql);
    }

    // Ensure indexes for showcase tables
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_publications_year ON publications (publication_year DESC)');
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_publications_type ON publications (publication_type)');
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_patents_status ON patents (status)');
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_patents_filing_date ON patents (filing_date DESC)');
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_achievements_year ON achievements (achievement_year DESC)');
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_achievements_category ON achievements (category)');
}

/**
 * Non-destructively upgrades an existing enquiries table (from the initial
 * project version) by adding the `status` column and indexes if absent.
 */
function migrateLegacyEnquiriesTable(PDO $pdo): void
{
    $columns = $pdo->query('PRAGMA table_info(enquiries)')->fetchAll();
    $columnNames = array_column($columns, 'name');

    if (!in_array('status', $columnNames, true)) {
        $pdo->exec("ALTER TABLE enquiries ADD COLUMN status TEXT NOT NULL DEFAULT 'New'");
    }

    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_enquiries_created_at ON enquiries (created_at DESC)');
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_enquiries_status ON enquiries (status)');
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_enquiries_email ON enquiries (email)');
}

/**
 * Seeds demonstration academic records ONLY if a showcase table is empty.
 * Never alters or inserts into the `enquiries` table.
 */
function seedDatabaseIfEmpty(PDO $pdo): void
{
    $showcaseTables = ['publications', 'patents', 'achievements'];
    $needsSeed = false;

    foreach ($showcaseTables as $table) {
        $count = (int) $pdo->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();
        if ($count === 0) {
            $needsSeed = true;
            break;
        }
    }

    if (!$needsSeed) {
        return;
    }

    $seedPath = getDatabaseDirectory() . DIRECTORY_SEPARATOR . 'seed.sql';
    if (!is_file($seedPath)) {
        return;
    }

    $seedSql = file_get_contents($seedPath);
    if ($seedSql === false || trim($seedSql) === '') {
        return;
    }

    $pdo->beginTransaction();
    try {
        $pdo->exec($seedSql);
        $pdo->commit();
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }
}
