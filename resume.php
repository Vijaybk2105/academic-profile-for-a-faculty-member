<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Resume';
$pageDescription = 'Curriculum Vitae and academic resume for ' . FACULTY_NAME . ', including education, qualifications, experience, and skills.';
$currentPage = 'resume.php';
$portraitPath = getFacultyPortraitPath();

require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container page-hero-inner">
        <div>
            <span class="eyebrow eyebrow-light">Curriculum Vitae</span>
            <h1>Professional Resume</h1>
            <p>A comprehensive overview of academic qualifications, teaching experience, technical skills, and scholarly roles.</p>
        </div>
        <div class="page-hero-actions">
            <button class="button button-gold no-print" type="button" data-print-page>
                <?= icon('printer', 'icon icon-sm') ?>
                <span>Print / Save as PDF</span>
            </button>
        </div>
    </div>
</section>

<section class="section resume-page-section">
    <div class="container resume-layout">
        <aside class="resume-sidebar reveal-in">
            <div class="resume-profile">
                <img
                    src="<?= e($portraitPath) ?>"
                    alt="Portrait of <?= e(FACULTY_NAME) ?> (demonstration image)"
                    width="320"
                    height="360"
                    loading="eager"
                >
                <h2><?= e(FACULTY_NAME) ?></h2>
                <p class="profile-role"><?= e(FACULTY_DESIGNATION) ?></p>
                <p class="profile-dept"><?= e(FACULTY_DEPARTMENT) ?></p>
                <span class="demo-pill">Demonstration Profile</span>
            </div>

            <button class="button button-gold btn-block no-print" type="button" data-print-page>
                <?= icon('printer', 'icon icon-sm') ?>
                <span>Download / Print PDF</span>
            </button>

            <div class="sidebar-block">
                <h3><?= icon('mail', 'icon icon-xs') ?> Contact Details</h3>
                <ul class="sidebar-contact-list">
                    <li><a href="mailto:<?= e(FACULTY_EMAIL) ?>"><?= e(FACULTY_EMAIL) ?></a></li>
                    <li><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', FACULTY_PHONE)) ?>"><?= e(FACULTY_PHONE) ?></a></li>
                    <li><?= e(FACULTY_OFFICE) ?></li>
                    <li><?= e(FACULTY_LOCATION) ?></li>
                </ul>
            </div>

            <div class="sidebar-block">
                <h3><?= icon('layers', 'icon icon-xs') ?> Technical Proficiency</h3>
                <div class="skill-meters">
                    <?php foreach (TECHNICAL_SKILLS as $skill): ?>
                        <div class="skill-meter">
                            <div class="skill-meter-label">
                                <span><?= e($skill['name']) ?></span>
                                <strong><?= (int) $skill['level'] ?>%</strong>
                            </div>
                            <div class="skill-bar" role="progressbar" aria-label="<?= e($skill['name']) ?>" aria-valuenow="<?= (int) $skill['level'] ?>" aria-valuemin="0" aria-valuemax="100">
                                <span style="--skill-level: <?= (int) $skill['level'] ?>%"></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="sidebar-block">
                <h3><?= icon('globe', 'icon icon-xs') ?> Languages</h3>
                <div class="tag-list">
                    <?php foreach (BIODATA_LANGUAGES as $lang): ?>
                        <span class="tag"><?= e($lang['language']) ?> &middot; <?= e($lang['proficiency']) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </aside>

        <div class="resume-content">
            <div class="print-only-header">
                <h1><?= e(FACULTY_NAME) ?></h1>
                <p><?= e(FACULTY_DESIGNATION) ?>, <?= e(FACULTY_DEPARTMENT) ?> &middot; <?= e(FACULTY_INSTITUTION) ?></p>
                <p><?= e(FACULTY_EMAIL) ?> &middot; <?= e(FACULTY_PHONE) ?> &middot; <?= e(FACULTY_LOCATION) ?></p>
                <small>Demonstration academic curriculum vitae</small>
            </div>

            <article class="resume-section reveal">
                <div class="resume-section-head">
                    <?= icon('user', 'icon') ?>
                    <h2>Professional Summary</h2>
                </div>
                <p>
                    Dedicated academician (demonstration profile) with over twelve years of experience in computer science education, applied research, outcome-based curriculum development, and student mentorship. Experienced in guiding interdisciplinary research initiatives in explainable artificial intelligence, data science, and responsible computing.
                </p>
            </article>

            <article class="resume-section reveal">
                <div class="resume-section-head">
                    <?= icon('graduation', 'icon') ?>
                    <h2>Educational Qualifications</h2>
                </div>

                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th scope="col">Degree</th>
                                <th scope="col">Institution (Demo)</th>
                                <th scope="col">Year</th>
                                <th scope="col">Result / Status</th>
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

                <div class="timeline timeline-compact">
                    <?php foreach (EDUCATION_RECORDS as $edu): ?>
                        <div class="timeline-item">
                            <span class="timeline-date"><?= e($edu['year']) ?></span>
                            <h3><?= e($edu['degree']) ?></h3>
                            <p class="timeline-org"><?= e($edu['institution']) ?> &middot; <?= e($edu['grade']) ?></p>
                            <p><?= e($edu['focus']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </article>

            <article class="resume-section reveal">
                <div class="resume-section-head">
                    <?= icon('briefcase', 'icon') ?>
                    <h2>Teaching &amp; Academic Experience</h2>
                </div>
                <div class="timeline">
                    <?php foreach (EXPERIENCE_RECORDS as $exp): ?>
                        <div class="timeline-item">
                            <span class="timeline-date"><?= e($exp['period']) ?></span>
                            <h3><?= e($exp['role']) ?></h3>
                            <p class="timeline-org"><?= e($exp['institution']) ?></p>
                            <p><?= e($exp['description']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </article>

            <article class="resume-section reveal">
                <div class="resume-section-head">
                    <?= icon('award', 'icon') ?>
                    <h2>Academic &amp; Administrative Responsibilities</h2>
                </div>
                <ul class="check-list">
                    <?php foreach (ACADEMIC_ROLES as $role): ?>
                        <li>
                            <?= icon('check', 'icon icon-xs') ?>
                            <span><?= e($role) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </article>

            <article class="resume-section reveal">
                <div class="resume-section-head">
                    <?= icon('flask', 'icon') ?>
                    <h2>Research Interests</h2>
                </div>
                <div class="tag-list tag-list-lg">
                    <span class="tag tag-navy">Explainable Artificial Intelligence</span>
                    <span class="tag tag-navy">Educational Data Analytics</span>
                    <span class="tag tag-navy">Natural Language Processing</span>
                    <span class="tag tag-navy">Cloud Software Architecture</span>
                    <span class="tag tag-navy">Responsible &amp; Ethical Computing</span>
                    <span class="tag tag-navy">Outcome-Based Education</span>
                </div>
            </article>

            <p class="print-note">
                <strong>Note:</strong> This Curriculum Vitae uses clearly labelled demonstration data for academic web development purposes. Use the <em>Print / Save as PDF</em> button to export a clean A4 copy.
            </p>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
