<?php
$pageTitle = 'Bio-Data';
$currentPage = 'bio-data.php';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow">Personal Profile</span><h1>Bio-Data</h1><p>A structured overview of personal, educational, and professional details.</p></div></section>
<section class="section">
    <div class="container bio-grid">
        <aside class="bio-card">
            <img src="assets/images/faculty-photo.svg" alt="Demonstration profile portrait">
            <h2><?= e(FACULTY_NAME) ?></h2>
            <p><?= e(FACULTY_DESIGNATION) ?></p>
            <span class="demo-label">Demonstration profile</span>
        </aside>
        <div>
            <article class="info-panel"><h2>Personal Information</h2><dl class="details-list"><div><dt>Full Name</dt><dd>Dr. Asha Rao</dd></div><div><dt>Date of Birth</dt><dd>15 August 1983</dd></div><div><dt>Nationality</dt><dd>Indian</dd></div><div><dt>Current City</dt><dd>Bengaluru, Karnataka</dd></div></dl></article>
            <article class="info-panel"><h2>Educational Background</h2><dl class="details-list"><div><dt>Doctoral Degree</dt><dd>Ph.D. in Computer Science</dd></div><div><dt>Postgraduate Degree</dt><dd>M.Tech. in Computer Science</dd></div><div><dt>Undergraduate Degree</dt><dd>B.E. in Information Science</dd></div></dl></article>
            <article class="info-panel"><h2>Languages Known</h2><div class="tag-list"><span>English · Professional</span><span>Hindi · Conversational</span><span>Kannada · Native</span></div></article>
            <article class="info-panel"><h2>Professional Information</h2><dl class="details-list"><div><dt>Designation</dt><dd><?= e(FACULTY_DESIGNATION) ?></dd></div><div><dt>Department</dt><dd><?= e(FACULTY_DEPARTMENT) ?></dd></div><div><dt>Institution</dt><dd><?= e(FACULTY_INSTITUTION) ?></dd></div></dl></article>
            <article class="info-panel"><h2>Areas of Interest</h2><p>Artificial Intelligence, Machine Learning, Data Science, Software Engineering, Educational Technology, and Responsible Computing.</p></article>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

