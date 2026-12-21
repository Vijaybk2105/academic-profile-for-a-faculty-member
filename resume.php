<?php
$pageTitle = 'Resume';
$currentPage = 'resume.php';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow">Curriculum Vitae</span><h1>Professional Resume</h1><p>A concise overview of academic qualifications, experience, and expertise.</p></div></section>
<section class="section">
    <div class="container resume-layout">
        <aside class="resume-sidebar">
            <div class="resume-profile">
                <img src="assets/images/faculty-photo.svg" alt="Demonstration profile portrait">
                <h2><?= e(FACULTY_NAME) ?></h2>
                <p><?= e(FACULTY_DESIGNATION) ?></p>
            </div>
            <button class="button button-gold print-button" type="button" onclick="window.print()">Download / Print Resume</button>
            <div class="sidebar-block"><h3>Contact</h3><p>faculty.demo@example.edu</p><p>+91 98765 43210</p></div>
            <div class="sidebar-block"><h3>Technical Skills</h3><div class="tag-list"><span>Python</span><span>Java</span><span>SQL</span><span>Machine Learning</span><span>HTML/CSS</span><span>PHP</span></div></div>
        </aside>
        <div class="resume-content">
            <article class="resume-section"><h2>Professional Summary</h2><p>Demonstration faculty profile with over twelve years of experience in computer science education, applied research, curriculum development, and student mentoring. Experienced in leading interdisciplinary projects and translating research outcomes into classroom practice.</p></article>
            <article class="resume-section"><h2>Educational Qualifications</h2><div class="timeline"><div class="timeline-item"><span>2012</span><h3>Ph.D. in Computer Science</h3><p>Demo Institute of Technology · Research in intelligent data systems</p></div><div class="timeline-item"><span>2007</span><h3>M.Tech. in Computer Science</h3><p>Demo University · Specialization in Software Engineering</p></div><div class="timeline-item"><span>2005</span><h3>B.E. in Information Science</h3><p>Demo Engineering College · First Class with Distinction</p></div></div></article>
            <article class="resume-section"><h2>Teaching Experience</h2><div class="timeline"><div class="timeline-item"><span>2015 – Present</span><h3>Associate Professor</h3><p><?= e(FACULTY_INSTITUTION) ?> · Courses in AI, Machine Learning, Data Structures, and Software Engineering.</p></div><div class="timeline-item"><span>2012 – 2015</span><h3>Assistant Professor</h3><p>Demo College of Engineering · Undergraduate teaching and laboratory coordination.</p></div></div></article>
            <article class="resume-section"><h2>Professional Experience</h2><p>Academic coordinator for outcome-based curriculum, faculty mentor for student innovation projects, and principal investigator for demonstration research initiatives in intelligent systems.</p></article>
            <article class="resume-section"><h2>Research Interests</h2><p>Explainable AI, data analytics, natural language processing, cloud-based application development, and ethical computing.</p></article>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

