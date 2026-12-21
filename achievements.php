<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/repositories.php';

$pageTitle = 'Achievements';
$pageDescription = 'Awards, research grants, certifications, leadership roles, and workshops for ' . FACULTY_NAME . '.';
$currentPage = 'achievements.php';

$selectedCategory = is_string($_GET['category'] ?? null) ? trim($_GET['category']) : 'all';
$achievements = [];
$categories = [];
$totalAchievementsCount = 0;
$dbError = '';

try {
    $categories = getAchievementCategories();
    $totalAchievementsCount = count(getAchievements());
    $achievements = getAchievements($selectedCategory);
} catch (Throwable $exception) {
    error_log('Achievements page database error: ' . $exception->getMessage());
    $dbError = 'Unable to load achievements from the database right now. Please try again later.';
}

function achievementIconName(string $category): string
{
    return match ($category) {
        'Award' => 'award',
        'Research' => 'flask',
        'Certification' => 'certificate',
        'Workshop & Conference' => 'users',
        'Leadership' => 'graduation',
        default => 'award',
    };
}

$grouped = [];
foreach ($achievements as $row) {
    $grouped[(string) $row['category']][] = $row;
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow eyebrow-light">Recognition &amp; Milestones</span>
        <h1>Achievements</h1>
        <p>Demonstration awards, research recognitions, certifications, and academic leadership milestones.</p>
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
            <div class="filter-pills reveal-in" role="tablist" aria-label="Filter achievements by category" id="achievement-filters">
                <a
                    class="filter-pill<?= $selectedCategory === 'all' ? ' active' : '' ?>"
                    href="achievements.php"
                    data-achievement-filter="all"
                >All Milestones (<?= $totalAchievementsCount ?>)</a>
                <?php foreach ($categories as $category): ?>
                    <a
                        class="filter-pill<?= $selectedCategory === $category ? ' active' : '' ?>"
                        href="achievements.php?category=<?= urlencode($category) ?>"
                        data-achievement-filter="<?= e($category) ?>"
                    ><?= e($category) ?></a>
                <?php endforeach; ?>
            </div>

            <div class="section-subheading">
                <span class="eyebrow">Chronological View</span>
                <h2>Achievement Timeline</h2>
            </div>

            <div class="achievement-timeline" id="achievement-timeline">
                <?php foreach ($achievements as $item): ?>
                    <article class="ach-timeline-item reveal" data-category="<?= e($item['category']) ?>">
                        <div class="ach-timeline-marker">
                            <span><?= icon(achievementIconName((string) $item['category']), 'icon icon-sm') ?></span>
                        </div>
                        <div class="ach-timeline-card">
                            <div class="ach-card-top">
                                <span class="badge badge-type"><?= e($item['category']) ?></span>
                                <span class="pub-year-tag"><?= (int) $item['achievement_year'] ?></span>
                            </div>
                            <h3><?= e($item['title']) ?></h3>
                            <p class="ach-org"><?= e($item['organisation']) ?></p>
                            <p class="ach-desc"><?= e($item['description']) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="divider-space"></div>

            <div class="section-subheading">
                <span class="eyebrow">By Category</span>
                <h2>Awards &amp; Certifications Overview</h2>
            </div>

            <div class="achievement-cards-grid" id="achievement-cards">
                <?php foreach ($achievements as $item): ?>
                    <article class="award-card reveal" data-category="<?= e($item['category']) ?>">
                        <div class="award-card-head">
                            <span class="icon-box icon-box-gold"><?= icon(achievementIconName((string) $item['category']), 'icon') ?></span>
                            <span class="pub-year-tag"><?= (int) $item['achievement_year'] ?></span>
                        </div>
                        <span class="badge badge-neutral"><?= e($item['category']) ?></span>
                        <h3><?= e($item['title']) ?></h3>
                        <p class="ach-org"><?= e($item['organisation']) ?></p>
                        <p class="ach-desc"><?= e($item['description']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="empty-state" id="achievement-empty"<?= $achievements !== [] ? ' hidden' : '' ?>>
                <?= icon('award', 'icon icon-lg') ?>
                <h3><?= $totalAchievementsCount === 0 ? 'No records available' : 'No achievements found in this category' ?></h3>
                <p><?= $totalAchievementsCount === 0 ? 'There are currently no achievement records in the database.' : 'Select another category pill or view all milestones.' ?></p>
                <?php if ($totalAchievementsCount > 0): ?>
                    <a class="button button-navy" href="achievements.php">Show All Achievements</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
