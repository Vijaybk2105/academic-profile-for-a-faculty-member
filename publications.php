<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/repositories.php';

$pageTitle = 'Publications';
$pageDescription = 'Searchable catalog of research publications, journals, conferences, and book chapters by ' . FACULTY_NAME . '.';
$currentPage = 'publications.php';

$searchQuery = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$selectedCategory = is_string($_GET['category'] ?? null) ? trim($_GET['category']) : 'all';
$selectedYear = is_string($_GET['year'] ?? null) ? trim($_GET['year']) : 'all';

$publications = [];
$categories = [];
$years = [];
$totalPublicationsCount = 0;
$dbError = '';

try {
    $categories = getPublicationCategories();
    $years = getPublicationYears();
    $totalPublicationsCount = count(getPublications());
    $publications = getPublications($searchQuery, $selectedCategory, $selectedYear);
} catch (Throwable $exception) {
    error_log('Publications page database error: ' . $exception->getMessage());
    $dbError = 'Unable to load publications from the database right now. Please try again later.';
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow eyebrow-light">Research Output</span>
        <h1>Publications</h1>
        <p>Search and filter demonstration journal articles, conference papers, research papers, and book chapters stored in SQLite.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($dbError !== ''): ?>
            <div class="alert alert-error" role="alert">
                <?= icon('alert', 'icon icon-sm') ?>
                <span><?= e($dbError) ?></span>
            </div>
        <?php else: ?>
            <form class="filter-bar filter-bar-pub reveal-in" method="get" action="publications.php" id="publication-filter-form" role="search">
                <div class="filter-field filter-field-search">
                    <label for="publication-search">Search publications</label>
                    <div class="input-with-icon">
                        <?= icon('search', 'icon icon-sm') ?>
                        <input
                            id="publication-search"
                            name="q"
                            type="search"
                            placeholder="Title, author, journal, DOI, or keyword..."
                            value="<?= e($searchQuery) ?>"
                            autocomplete="off"
                        >
                    </div>
                </div>

                <div class="filter-field">
                    <label for="publication-category">Category</label>
                    <select id="publication-category" name="category">
                        <option value="all"<?= $selectedCategory === 'all' ? ' selected' : '' ?>>All categories</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= e($category) ?>"<?= $selectedCategory === $category ? ' selected' : '' ?>><?= e($category) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-field">
                    <label for="publication-year">Year</label>
                    <select id="publication-year" name="year">
                        <option value="all"<?= $selectedYear === 'all' ? ' selected' : '' ?>>All years</option>
                        <?php foreach ($years as $year): ?>
                            <option value="<?= (int) $year ?>"<?= $selectedYear === (string) $year ? ' selected' : '' ?>><?= (int) $year ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-actions">
                    <button class="button button-navy" type="submit">Apply</button>
                    <a class="button button-ghost" href="publications.php" id="publication-reset">
                        <?= icon('reset', 'icon icon-xs') ?>
                        <span>Reset</span>
                    </a>
                </div>
            </form>

            <div class="results-toolbar">
                <p id="publication-count" class="result-count" aria-live="polite">
                    Showing <strong><?= count($publications) ?></strong> publication<?= count($publications) === 1 ? '' : 's' ?>
                </p>
                <span class="demo-pill">Illustrative DOI &amp; Records</span>
            </div>

            <div class="publication-list" id="publication-list">
                <?php foreach ($publications as $pub): ?>
                    <?php
                    $doiLink = doiUrl($pub['doi'] ?? null);
                    $externalLink = safeExternalUrl($pub['publication_url'] ?? null) ?? $doiLink;
                    $searchIndex = strtolower(
                        $pub['title'] . ' ' .
                        $pub['authors'] . ' ' .
                        $pub['journal_name'] . ' ' .
                        $pub['publication_type'] . ' ' .
                        $pub['publication_year'] . ' ' .
                        ($pub['doi'] ?? '')
                    );
                    ?>
                    <article
                        class="publication-card reveal"
                        data-category="<?= e($pub['publication_type']) ?>"
                        data-year="<?= (int) $pub['publication_year'] ?>"
                        data-search="<?= e($searchIndex) ?>"
                    >
                        <div class="publication-card-top">
                            <span class="badge badge-type"><?= e($pub['publication_type']) ?></span>
                            <span class="pub-year-tag"><?= (int) $pub['publication_year'] ?></span>
                        </div>
                        <h2><?= e($pub['title']) ?></h2>
                        <p class="publication-venue"><?= icon('book', 'icon icon-xs') ?> <?= e($pub['journal_name']) ?></p>
                        <div class="publication-meta">
                            <span><?= icon('users', 'icon icon-xs') ?> <strong>Authors:</strong> <?= e($pub['authors']) ?></span>
                            <?php if (!empty($pub['doi'])): ?>
                                <span class="doi-code">
                                    <strong>DOI:</strong>
                                    <?php if ($doiLink !== null): ?>
                                        <a href="<?= e($doiLink) ?>" target="_blank" rel="noopener noreferrer"><?= e($pub['doi']) ?></a>
                                    <?php else: ?>
                                        <?= e($pub['doi']) ?>
                                    <?php endif; ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <?php if ($externalLink !== null): ?>
                            <div class="publication-actions">
                                <a class="button button-sm button-outline-navy" href="<?= e($externalLink) ?>" target="_blank" rel="noopener noreferrer">
                                    <span>View Publication</span>
                                    <?= icon('external', 'icon icon-xs') ?>
                                </a>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="empty-state" id="publication-empty"<?= $publications !== [] ? ' hidden' : '' ?>>
                <?= icon($totalPublicationsCount === 0 ? 'book' : 'search', 'icon icon-lg') ?>
                <h3><?= $totalPublicationsCount === 0 ? 'No publications available' : 'No matching publications found' ?></h3>
                <p><?= $totalPublicationsCount === 0 ? 'There are currently no publication records in the database.' : 'Try adjusting your search keywords, category, or publication year filter.' ?></p>
                <?php if ($totalPublicationsCount > 0): ?>
                    <a class="button button-navy" href="publications.php" id="publication-empty-reset">Reset Filters</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
