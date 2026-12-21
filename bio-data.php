<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Bio-Data';
$pageDescription = 'Structured personal, educational, and professional Bio-Data for ' . FACULTY_NAME . '.';
$currentPage = 'bio-data.php';
$portraitPath = getFacultyPortraitPath();

require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container page-hero-inner">
        <div>
            <span class="eyebrow eyebrow-light">Personal Profile</span>
            <h1>Academic Bio-Data</h1>
            <p>A formal, clearly structured summary of personal, educational, linguistic, and institutional details.</p>
        </div>
        <div class="page-hero-actions">
            <button class="button button-gold no-print" type="button" data-print-page>
                <?= icon('printer', 'icon icon-sm') ?>
                <span>Print Bio-Data</span>
            </button>
        </div>
    </div>
</section>

<section class="section">
    <div class="container bio-grid">
        <aside class="bio-card reveal-in">
            <div class="bio-photo-frame">
                <img
                    src="<?= e($portraitPath) ?>"
                    alt="Portrait of <?= e(FACULTY_NAME) ?> (demonstration image)"
                    width="320"
                    height="360"
                    loading="eager"
                >
            </div>
            <h2><?= e(FACULTY_NAME) ?></h2>
            <p class="bio-role"><?= e(FACULTY_DESIGNATION) ?></p>
            <p class="bio-dept"><?= e(FACULTY_DEPARTMENT) ?></p>
            <span class="demo-pill demo-pill-dark">Demonstration Profile</span>
            <button class="button button-gold btn-block no-print" type="button" data-print-page>
                <?= icon('printer', 'icon icon-sm') ?>
                <span>Print / Save PDF</span>
            </button>
        </aside>

        <div class="bio-panels">
            <article class="info-panel reveal">
                <div class="info-panel-head">
                    <?= icon('user', 'icon') ?>
                    <h2>Personal Information</h2>
                </div>
                <dl class="details-list">
                    <?php foreach (BIODATA_PERSONAL as $label => $value): ?>
                        <div>
                            <dt><?= e($label) ?></dt>
                            <dd><?= e($value) ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            </article>

            <article class="info-panel reveal">
                <div class="info-panel-head">
                    <?= icon('briefcase', 'icon') ?>
                    <h2>Professional Information</h2>
                </div>
                <dl class="details-list">
                    <?php foreach (BIODATA_PROFESSIONAL as $label => $value): ?>
                        <div>
                            <dt><?= e($label) ?></dt>
                            <dd><?= e($value) ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            </article>

            <article class="info-panel reveal">
                <div class="info-panel-head">
                    <?= icon('graduation', 'icon') ?>
                    <h2>Educational Background</h2>
                </div>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th scope="col">Qualification</th>
                                <th scope="col">Institution (Demo)</th>
                                <th scope="col">Year</th>
                                <th scope="col">Class / Award</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (EDUCATION_RECORDS as $edu): ?>
                                <tr>
                                    <td><strong><?= e($edu['degree']) ?></strong></td>
                                    <td><?= e($edu['institution']) ?></td>
                                    <td><span class="badge badge-neutral"><?= e($edu['year']) ?></span></td>
                                    <td><?= e($edu['grade']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </article>

            <article class="info-panel reveal">
                <div class="info-panel-head">
                    <?= icon('globe', 'icon') ?>
                    <h2>Languages Known</h2>
                </div>
                <div class="language-grid">
                    <?php foreach (BIODATA_LANGUAGES as $lang): ?>
                        <div class="language-card">
                            <strong><?= e($lang['language']) ?></strong>
                            <span><?= e($lang['proficiency']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </article>

            <article class="info-panel reveal">
                <div class="info-panel-head">
                    <?= icon('flask', 'icon') ?>
                    <h2>Areas of Specialization &amp; Interest</h2>
                </div>
                <div class="tag-list tag-list-lg">
                    <span class="tag tag-navy">Artificial Intelligence</span>
                    <span class="tag tag-navy">Machine Learning</span>
                    <span class="tag tag-navy">Data Science</span>
                    <span class="tag tag-navy">Software Engineering</span>
                    <span class="tag tag-navy">Educational Technology</span>
                    <span class="tag tag-navy">Responsible Computing</span>
                </div>
            </article>

            <article class="info-panel info-panel-declaration reveal">
                <div class="info-panel-head">
                    <?= icon('shield', 'icon') ?>
                    <h2>Declaration</h2>
                </div>
                <p>
                    The information presented on this page is clearly marked as <strong>illustrative demonstration content</strong> created for an undergraduate Web Development academic project and does not represent a verified individual's official record.
                </p>
                <div class="declaration-meta">
                    <div>
                        <span class="meta-label">Place</span>
                        <strong>Bengaluru, Karnataka</strong>
                    </div>
                    <div class="declaration-sign">
                        <span class="meta-label">Profile Name</span>
                        <strong><?= e(FACULTY_NAME) ?></strong>
                    </div>
                </div>
            </article>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
