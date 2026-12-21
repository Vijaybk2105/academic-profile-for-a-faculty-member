<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/repositories.php';

$pageTitle = 'Patents';
$pageDescription = 'Patent filings, published applications, and granted innovations for ' . FACULTY_NAME . '.';
$currentPage = 'patents.php';

$searchQuery = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$selectedStatus = is_string($_GET['status'] ?? null) ? trim($_GET['status']) : 'all';

$patents = [];
$statuses = [];
$allPatentsCount = 0;
$grantedCount = 0;
$publishedCount = 0;
$dbError = '';

try {
    $allPatents = getPatents();
    $allPatentsCount = count($allPatents);
    foreach ($allPatents as $item) {
        if ($item['status'] === 'Granted') {
            $grantedCount++;
        } elseif ($item['status'] === 'Published') {
            $publishedCount++;
        }
    }
    $statuses = getPatentStatuses();
    $patents = getPatents($searchQuery, $selectedStatus);
} catch (Throwable $exception) {
    error_log('Patents page database error: ' . $exception->getMessage());
    $dbError = 'Unable to load patent records from the database right now. Please try again later.';
}

function patentBadgeClass(string $status): string
{
    return match ($status) {
        'Granted' => 'status-granted',
        'Published' => 'status-published',
        'Under Review' => 'status-review',
        default => 'status-filed',
    };
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow eyebrow-light">Innovation Portfolio</span>
        <h1>Patents</h1>
        <p>Illustrative granted patents and patent applications retrieved dynamically from SQLite.</p>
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
            <div class="mini-stats-grid reveal-in">
                <div class="mini-stat">
                    <strong><?= $allPatentsCount ?></strong>
                    <span>Total Records</span>
                </div>
                <div class="mini-stat mini-stat-green">
                    <strong><?= $grantedCount ?></strong>
                    <span>Granted</span>
                </div>
                <div class="mini-stat mini-stat-blue">
                    <strong><?= $publishedCount ?></strong>
                    <span>Published</span>
                </div>
                <div class="mini-stat mini-stat-amber">
                    <strong><?= max(0, $allPatentsCount - $grantedCount - $publishedCount) ?></strong>
                    <span>In Review / Filed</span>
                </div>
            </div>

            <form class="filter-bar filter-bar-patent reveal-in" method="get" action="patents.php" id="patent-filter-form" role="search">
                <div class="filter-field filter-field-search">
                    <label for="patent-search">Search patents</label>
                    <div class="input-with-icon">
                        <?= icon('search', 'icon icon-sm') ?>
                        <input
                            id="patent-search"
                            name="q"
                            type="search"
                            placeholder="Search patent title, number, inventor, or description..."
                            value="<?= e($searchQuery) ?>"
                            autocomplete="off"
                        >
                    </div>
                </div>

                <div class="filter-field">
                    <label for="patent-status">Status</label>
                    <select id="patent-status" name="status">
                        <option value="all"<?= $selectedStatus === 'all' ? ' selected' : '' ?>>All statuses</option>
                        <?php foreach ($statuses as $status): ?>
                            <option value="<?= e($status) ?>"<?= $selectedStatus === $status ? ' selected' : '' ?>><?= e($status) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-actions">
                    <button class="button button-navy" type="submit">Apply</button>
                    <a class="button button-ghost" href="patents.php" id="patent-reset">
                        <?= icon('reset', 'icon icon-xs') ?>
                        <span>Reset</span>
                    </a>
                </div>
            </form>

            <div class="results-toolbar">
                <p id="patent-count" class="result-count" aria-live="polite">
                    Showing <strong><?= count($patents) ?></strong> patent record<?= count($patents) === 1 ? '' : 's' ?>
                </p>
                <span class="demo-pill">Illustrative Patent Numbers</span>
            </div>

            <div class="patent-grid" id="patent-list">
                <?php foreach ($patents as $patent): ?>
                    <?php
                    $searchIndex = strtolower(
                        $patent['patent_title'] . ' ' .
                        $patent['patent_number'] . ' ' .
                        $patent['inventors'] . ' ' .
                        $patent['status'] . ' ' .
                        $patent['description']
                    );
                    ?>
                    <article
                        class="patent-card reveal"
                        data-status="<?= e($patent['status']) ?>"
                        data-search="<?= e($searchIndex) ?>"
                    >
                        <div class="patent-head">
                            <span class="status-badge <?= e(patentBadgeClass((string) $patent['status'])) ?>">
                                <span class="status-dot" aria-hidden="true"></span>
                                <?= e($patent['status']) ?>
                            </span>
                            <span class="patent-id"><?= e($patent['patent_number']) ?></span>
                        </div>
                        <h2><?= e($patent['patent_title']) ?></h2>
                        <p class="patent-desc"><?= e($patent['description']) ?></p>
                        <dl class="patent-meta-list">
                            <div>
                                <dt>Inventors</dt>
                                <dd><?= e($patent['inventors']) ?></dd>
                            </div>
                            <div>
                                <dt>Filing Date</dt>
                                <dd><?= e(formatDateDisplay($patent['filing_date'])) ?></dd>
                            </div>
                            <div>
                                <dt>Publication Date</dt>
                                <dd><?= e(formatDateDisplay($patent['publication_date'])) ?></dd>
                            </div>
                        </dl>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="empty-state" id="patent-empty"<?= $patents !== [] ? ' hidden' : '' ?>>
                <?= icon($allPatentsCount === 0 ? 'lightbulb' : 'search', 'icon icon-lg') ?>
                <h3><?= $allPatentsCount === 0 ? 'No patent records available' : 'No matching patent records found' ?></h3>
                <p><?= $allPatentsCount === 0 ? 'There are currently no patent records in the database.' : 'Try a different keyword or clear the status filter.' ?></p>
                <?php if ($allPatentsCount > 0): ?>
                    <a class="button button-navy" href="patents.php" id="patent-empty-reset">Reset Filters</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
