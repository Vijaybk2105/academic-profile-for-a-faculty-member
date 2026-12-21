<?php

declare(strict_types=1);

/**
 * Data access repositories using PDO prepared statements.
 */

require_once __DIR__ . '/database.php';

/**
 * @return array<int, array<string, mixed>>
 */
function getPublications(?string $search = null, ?string $category = null, ?string $year = null): array
{
    $sql = 'SELECT id, title, authors, publication_type, journal_name, publication_year, doi, publication_url
            FROM publications WHERE 1 = 1';
    $params = [];

    if ($search !== null && trim($search) !== '') {
        $term = '%' . trim($search) . '%';
        $sql .= ' AND (
            title LIKE :search_title
            OR authors LIKE :search_authors
            OR journal_name LIKE :search_journal
            OR COALESCE(doi, \'\') LIKE :search_doi
        )';
        $params[':search_title'] = $term;
        $params[':search_authors'] = $term;
        $params[':search_journal'] = $term;
        $params[':search_doi'] = $term;
    }

    if ($category !== null && $category !== '' && $category !== 'all') {
        $sql .= ' AND publication_type = :category';
        $params[':category'] = $category;
    }

    if ($year !== null && $year !== '' && $year !== 'all' && ctype_digit($year)) {
        $sql .= ' AND publication_year = :year';
        $params[':year'] = (int) $year;
    }

    $sql .= ' ORDER BY publication_year DESC, id DESC';

    $statement = getDatabase()->prepare($sql);
    $statement->execute($params);
    return $statement->fetchAll();
}

/**
 * @return array<int, array<string, mixed>>
 */
function getFeaturedPublications(int $limit = 3): array
{
    $safeLimit = max(1, min(10, $limit));
    $statement = getDatabase()->prepare(
        'SELECT id, title, authors, publication_type, journal_name, publication_year, doi, publication_url
         FROM publications
         ORDER BY publication_year DESC, id ASC
         LIMIT :limit'
    );
    $statement->bindValue(':limit', $safeLimit, PDO::PARAM_INT);
    $statement->execute();
    return $statement->fetchAll();
}

/**
 * @return array<int, string>
 */
function getPublicationCategories(): array
{
    $rows = getDatabase()->query(
        'SELECT DISTINCT publication_type FROM publications ORDER BY publication_type ASC'
    )->fetchAll();
    return array_map(static fn(array $r): string => (string) $r['publication_type'], $rows);
}

/**
 * @return array<int, int>
 */
function getPublicationYears(): array
{
    $rows = getDatabase()->query(
        'SELECT DISTINCT publication_year FROM publications ORDER BY publication_year DESC'
    )->fetchAll();
    return array_map(static fn(array $r): int => (int) $r['publication_year'], $rows);
}

/**
 * @return array<int, array<string, mixed>>
 */
function getPatents(?string $search = null, ?string $status = null): array
{
    $sql = 'SELECT id, patent_title, patent_number, inventors, filing_date, publication_date, status, description
            FROM patents WHERE 1 = 1';
    $params = [];

    if ($search !== null && trim($search) !== '') {
        $term = '%' . trim($search) . '%';
        $sql .= ' AND (
            patent_title LIKE :search_title
            OR patent_number LIKE :search_number
            OR inventors LIKE :search_inventors
            OR description LIKE :search_description
        )';
        $params[':search_title'] = $term;
        $params[':search_number'] = $term;
        $params[':search_inventors'] = $term;
        $params[':search_description'] = $term;
    }

    if ($status !== null && $status !== '' && $status !== 'all') {
        $sql .= ' AND status = :status';
        $params[':status'] = $status;
    }

    $sql .= " ORDER BY CASE status WHEN 'Granted' THEN 1 WHEN 'Published' THEN 2 WHEN 'Under Review' THEN 3 ELSE 4 END, filing_date DESC";

    $statement = getDatabase()->prepare($sql);
    $statement->execute($params);
    return $statement->fetchAll();
}

/**
 * @return array<int, string>
 */
function getPatentStatuses(): array
{
    $rows = getDatabase()->query(
        "SELECT DISTINCT status FROM patents ORDER BY CASE status WHEN 'Granted' THEN 1 WHEN 'Published' THEN 2 WHEN 'Under Review' THEN 3 ELSE 4 END"
    )->fetchAll();
    return array_map(static fn(array $r): string => (string) $r['status'], $rows);
}

/**
 * @return array<int, array<string, mixed>>
 */
function getAchievements(?string $category = null): array
{
    $sql = 'SELECT id, title, organisation, achievement_year, description, category
            FROM achievements WHERE 1 = 1';
    $params = [];

    if ($category !== null && $category !== '' && $category !== 'all') {
        $sql .= ' AND category = :category';
        $params[':category'] = $category;
    }

    $sql .= ' ORDER BY achievement_year DESC, id ASC';

    $statement = getDatabase()->prepare($sql);
    $statement->execute($params);
    return $statement->fetchAll();
}

/**
 * @return array<int, string>
 */
function getAchievementCategories(): array
{
    $rows = getDatabase()->query(
        'SELECT DISTINCT category FROM achievements ORDER BY category ASC'
    )->fetchAll();
    return array_map(static fn(array $r): string => (string) $r['category'], $rows);
}

/**
 * @return array{publications: int, patents: int, granted_patents: int, achievements: int}
 */
function getAcademicStats(): array
{
    $pdo = getDatabase();
    return [
        'publications' => (int) $pdo->query('SELECT COUNT(*) FROM publications')->fetchColumn(),
        'patents' => (int) $pdo->query('SELECT COUNT(*) FROM patents')->fetchColumn(),
        'granted_patents' => (int) $pdo->query("SELECT COUNT(*) FROM patents WHERE status = 'Granted'")->fetchColumn(),
        'achievements' => (int) $pdo->query('SELECT COUNT(*) FROM achievements')->fetchColumn(),
    ];
}

/**
 * Checks whether an identical enquiry from the same email was submitted within
 * the last 5 minutes to protect against accidental duplicate records.
 */
function hasRecentDuplicateEnquiry(string $email, string $subject, string $message): bool
{
    $statement = getDatabase()->prepare(
        "SELECT 1 FROM enquiries
         WHERE LOWER(email) = LOWER(:email)
           AND subject = :subject
           AND message = :message
           AND created_at >= datetime('now', '-5 minutes')
         LIMIT 1"
    );
    $statement->execute([
        ':email' => $email,
        ':subject' => $subject,
        ':message' => $message,
    ]);
    return (bool) $statement->fetchColumn();
}

/**
 * @param array{full_name: string, email: string, phone: string, subject: string, message: string} $data
 */
function saveEnquiry(array $data): int
{
    $pdo = getDatabase();
    $statement = $pdo->prepare(
        'INSERT INTO enquiries (full_name, email, phone, subject, message, status)
         VALUES (:full_name, :email, :phone, :subject, :message, :status)'
    );
    $statement->execute([
        ':full_name' => $data['full_name'],
        ':email' => $data['email'],
        ':phone' => $data['phone'],
        ':subject' => $data['subject'],
        ':message' => $data['message'],
        ':status' => 'New',
    ]);

    return (int) $pdo->lastInsertId();
}
