<?php
$pageTitle = 'Home';
$currentPage = 'index.php';
require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <span class="eyebrow">Faculty Profile · Demonstration</span>
            <h1>Advancing knowledge through teaching and research.</h1>
            <p class="lead">I am <?= e(FACULTY_NAME) ?>, <?= e(FACULTY_DESIGNATION) ?> in the <?= e(FACULTY_DEPARTMENT) ?> at <?= e(FACULTY_INSTITUTION) ?>.</p>
            <div class="hero-actions">
                <a class="button button-gold" href="resume.php">View Resume</a>
                <a class="button button-outline" href="contact.php">Enquire</a>
            </div>
        </div>
        <div class="profile-card">
            <div class="profile-image-wrap">
                <img src="assets/images/faculty-photo.svg" alt="Demonstration profile portrait of Dr. Asha Rao">
            </div>
            <div class="profile-card-body">
                <h2><?= e(FACULTY_NAME) ?></h2>
                <p><?= e(FACULTY_DESIGNATION) ?></p>
                <p><?= e(FACULTY_DEPARTMENT) ?></p>
                <span class="demo-label">Illustrative faculty information</span>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">About</span>
            <h2>Educator, researcher, and mentor</h2>
        </div>
        <div class="about-grid">
            <p class="large-copy">My academic work focuses on making advanced computing concepts accessible, relevant, and responsible. I combine classroom teaching with applied research in artificial intelligence, data science, and software engineering.</p>
            <div class="text-card">
                <h3>Teaching Philosophy</h3>
                <p>I encourage students to connect theory with practical problem-solving through project-based learning, collaborative inquiry, and ethical technology design.</p>
            </div>
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="section-heading centered">
            <span class="eyebrow">Academic Snapshot</span>
            <h2>Experience in numbers</h2>
        </div>
        <div class="stats-grid">
            <div class="stat"><strong>12+</strong><span>Years of teaching</span></div>
            <div class="stat"><strong>24</strong><span>Research publications</span></div>
            <div class="stat"><strong>8</strong><span>Funded projects</span></div>
            <div class="stat"><strong>6</strong><span>Patents & applications</span></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">Research Interests</span>
            <h2>Areas of academic focus</h2>
        </div>
        <div class="card-grid">
            <article class="feature-card"><span class="card-number">01</span><h3>Artificial Intelligence</h3><p>Explainable machine learning, intelligent decision systems, and trustworthy AI.</p></article>
            <article class="feature-card"><span class="card-number">02</span><h3>Data Science</h3><p>Predictive analytics, data visualization, and evidence-based modelling.</p></article>
            <article class="feature-card"><span class="card-number">03</span><h3>Software Engineering</h3><p>Scalable architectures, software quality, and agile development practices.</p></article>
            <article class="feature-card"><span class="card-number">04</span><h3>Responsible Computing</h3><p>Privacy, fairness, and the societal impact of emerging technologies.</p></article>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

