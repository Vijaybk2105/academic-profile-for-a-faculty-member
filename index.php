<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/repositories.php';

$pageTitle = 'Home';
$pageDescription = 'Academic portfolio of ' . FACULTY_NAME . ', ' . FACULTY_DESIGNATION . ' in ' . FACULTY_DEPARTMENT . ' at ' . FACULTY_INSTITUTION . '.';
$currentPage = 'index.php';

$portraitPath = getFacultyPortraitPath();
$stats = ['publications' => 0, 'patents' => 0, 'granted_patents' => 0, 'achievements' => 0];
$featuredPublications = [];
$dbAvailable = true;

try {
    $stats = getAcademicStats();
    $featuredPublications = getFeaturedPublications(3);
} catch (Throwable $exception) {
    error_log('Home page database error: ' . $exception->getMessage());
    $dbAvailable = false;
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy reveal-in">
            <span class="eyebrow eyebrow-light">Faculty Portfolio &middot; Demonstration</span>
            <h1>Advancing knowledge through teaching, research, and mentorship.</h1>
            <p class="lead">
                I am <strong><?= e(FACULTY_NAME) ?></strong>, <?= e(FACULTY_DESIGNATION) ?> in the
                <?= e(FACULTY_DEPARTMENT) ?> at <?= e(FACULTY_INSTITUTION) ?>.
            </p>
            <div class="hero-actions">
                <a class="button button-gold" href="resume.php">
                    <?= icon('file-text', 'icon icon-sm') ?>
                    <span>View Resume</span>
                </a>
                <a class="button button-outline-light" href="contact.php">
                    <?= icon('mail', 'icon icon-sm') ?>
                    <span>Contact Me</span>
                </a>
            </div>
            <div class="hero-highlights">
                <span><?= icon('graduation', 'icon icon-sm') ?> Ph.D. in Computer Science</span>
                <span><?= icon('flask', 'icon icon-sm') ?> Explainable AI &amp; Data Science</span>
                <span><?= icon('users', 'icon icon-sm') ?> Academic Mentor</span>
            </div>
        </div>

        <aside class="profile-card reveal-in reveal-delay-1" aria-label="Faculty profile summary">
            <div class="profile-image-wrap">
                <img
                    src="<?= e($portraitPath) ?>"
                    alt="Portrait of <?= e(FACULTY_NAME) ?>, <?= e(FACULTY_DESIGNATION) ?> (demonstration image)"
                    width="600"
                    height="750"
                    loading="eager"
                    decoding="async"
                    fetchpriority="high"
                >
                <span class="portrait-badge">Demo Portrait</span>
            </div>
            <div class="profile-card-body">
                <h2><?= e(FACULTY_NAME) ?></h2>
                <p class="profile-role"><?= e(FACULTY_DESIGNATION) ?></p>
                <p class="profile-dept"><?= e(FACULTY_DEPARTMENT) ?></p>
                <div class="profile-card-footer">
                    <span class="demo-pill">Illustrative Information</span>
                    <a class="text-link" href="bio-data.php">Full Bio-Data <?= icon('arrow-right', 'icon icon-xs') ?></a>
                </div>
            </div>
        </aside>
    </div>
</section>

<section class="stats-strip" aria-label="Academic statistics">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card reveal">
                <span class="stat-icon"><?= icon('graduation', 'icon') ?></span>
                <strong><?= e(FACULTY_YEARS_TEACHING) ?></strong>
                <span>Years of Teaching</span>
            </div>
            <div class="stat-card reveal">
                <span class="stat-icon"><?= icon('book', 'icon') ?></span>
                <strong><?= $dbAvailable ? (int) $stats['publications'] : '—' ?></strong>
                <span>Catalogued Publications</span>
            </div>
            <div class="stat-card reveal">
                <span class="stat-icon"><?= icon('lightbulb', 'icon') ?></span>
                <strong><?= $dbAvailable ? (int) $stats['patents'] : '—' ?></strong>
                <span>Patents &amp; Applications</span>
            </div>
            <div class="stat-card reveal">
                <span class="stat-icon"><?= icon('award', 'icon') ?></span>
                <strong><?= $dbAvailable ? (int) $stats['achievements'] : '—' ?></strong>
                <span>Honours &amp; Milestones</span>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading reveal">
            <span class="eyebrow">Biography</span>
            <h2>Educator, researcher, and academic mentor</h2>
        </div>
        <div class="about-grid">
            <div class="about-copy reveal">
                <p class="lead-serif">
                    My academic work focuses on making advanced computing concepts accessible, rigorous, and socially responsible.
                </p>
                <p>
                    Across more than twelve years of illustrative teaching and applied research experience, I have worked at the intersection of artificial intelligence, educational data analytics, and modern software engineering. My classroom methodology pairs theoretical clarity with structured laboratory design, collaborative problem solving, and ethical engineering judgement.
                </p>
                <p>
                    Beyond lecturing, I advise undergraduate capstone teams, coordinate outcome-based curriculum assessments, and contribute to interdisciplinary initiatives exploring transparent machine learning in education and healthcare decision support.
                </p>
                <div class="inline-actions">
                    <a class="button button-navy" href="bio-data.php">Explore Bio-Data</a>
                    <a class="button button-ghost" href="achievements.php">View Achievements <?= icon('arrow-right', 'icon icon-xs') ?></a>
                </div>
            </div>
            <div class="about-cards reveal">
                <article class="callout-card">
                    <span class="callout-icon"><?= icon('graduation', 'icon') ?></span>
                    <h3>Teaching Philosophy</h3>
                    <p>I encourage students to connect foundational algorithms with real-world engineering challenges through project-based learning, critical inquiry, and responsible technology design.</p>
                </article>
                <article class="callout-card callout-card-subtle">
                    <span class="callout-icon"><?= icon('shield', 'icon') ?></span>
                    <h3>Research Ethos</h3>
                    <p>Every model or software architecture we build should be interpretable, auditable, privacy-preserving, and aligned with human well-being.</p>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="section-heading centered reveal">
            <span class="eyebrow">Research Interests</span>
            <h2>Areas of academic focus</h2>
            <p class="section-subtitle">Core interdisciplinary themes guiding coursework, funded studies, and student supervision.</p>
        </div>
        <div class="card-grid card-grid-4">
            <?php foreach (RESEARCH_INTERESTS as $interest): ?>
                <article class="feature-card reveal">
                    <div class="feature-card-top">
                        <span class="icon-box"><?= icon($interest['icon'], 'icon') ?></span>
                        <span class="card-number"><?= e($interest['number']) ?></span>
                    </div>
                    <h3><?= e($interest['title']) ?></h3>
                    <p><?= e($interest['summary']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading-row reveal">
            <div>
                <span class="eyebrow">Selected Scholarship</span>
                <h2>Featured Publications</h2>
            </div>
            <a class="button button-outline-navy" href="publications.php">
                <span>View All Publications</span>
                <?= icon('arrow-right', 'icon icon-xs') ?>
            </a>
        </div>

        <?php if ($featuredPublications !== []): ?>
            <div class="featured-pub-grid">
                <?php foreach ($featuredPublications as $pub): ?>
                    <?php $link = doiUrl($pub['doi'] ?? null) ?? safeExternalUrl($pub['publication_url'] ?? null); ?>
                    <article class="pub-highlight-card reveal">
                        <div class="pub-highlight-meta">
                            <span class="badge badge-type"><?= e($pub['publication_type']) ?></span>
                            <span class="pub-year-tag"><?= e($pub['publication_year']) ?></span>
                        </div>
                        <h3><?= e($pub['title']) ?></h3>
                        <p class="pub-highlight-venue"><?= e($pub['journal_name']) ?></p>
                        <p class="pub-highlight-authors"><?= icon('users', 'icon icon-xs') ?> <?= e($pub['authors']) ?></p>
                        <div class="pub-highlight-footer">
                            <?php if (!empty($pub['doi'])): ?>
                                <span class="doi-code">DOI: <?= e($pub['doi']) ?></span>
                            <?php endif; ?>
                            <?php if ($link !== null): ?>
                                <a class="text-link" href="<?= e($link) ?>" target="_blank" rel="noopener noreferrer">
                                    View Record <?= icon('external', 'icon icon-xs') ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>Publications are temporarily unavailable. Please ensure the SQLite database extension is enabled.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="cta-band">
    <div class="container cta-band-inner reveal">
        <div>
            <span class="eyebrow eyebrow-light">Academic Collaboration</span>
            <h2>Interested in research collaboration or student guidance?</h2>
            <p>Reach out regarding project mentorship, invited talks, workshops, or general academic enquiries.</p>
        </div>
        <div class="cta-actions">
            <a class="button button-gold" href="contact.php">
                <?= icon('send', 'icon icon-sm') ?>
                <span>Send an Enquiry</span>
            </a>
            <a class="button button-outline-light" href="patents.php">Explore Patents</a>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
