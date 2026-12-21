<?php

declare(strict_types=1);
?>
</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <div class="footer-identity">
                <span class="brand-mark brand-mark-footer" aria-hidden="true">
                    <span><?= e(FACULTY_INITIALS) ?></span>
                </span>
                <div>
                    <h2><?= e(FACULTY_NAME) ?></h2>
                    <p class="footer-role"><?= e(FACULTY_DESIGNATION) ?></p>
                </div>
            </div>
            <p class="footer-dept"><?= e(FACULTY_DEPARTMENT) ?><br><?= e(FACULTY_INSTITUTION) ?></p>
            <span class="demo-pill demo-pill-dark">Illustrative Demonstration Profile</span>
        </div>

        <div class="footer-col">
            <h2>Explore</h2>
            <ul class="footer-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="resume.php">Resume / CV</a></li>
                <li><a href="bio-data.php">Bio-Data</a></li>
                <li><a href="publications.php">Publications</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h2>Scholarly Work</h2>
            <ul class="footer-links">
                <li><a href="patents.php">Patents &amp; Applications</a></li>
                <li><a href="achievements.php">Awards &amp; Achievements</a></li>
                <li><a href="contact.php">Contact &amp; Enquiry</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h2>Academic Contact</h2>
            <ul class="footer-contact">
                <li>
                    <?= icon('mail', 'icon icon-sm') ?>
                    <a href="mailto:<?= e(FACULTY_EMAIL) ?>"><?= e(FACULTY_EMAIL) ?></a>
                </li>
                <li>
                    <?= icon('phone', 'icon icon-sm') ?>
                    <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', FACULTY_PHONE)) ?>"><?= e(FACULTY_PHONE) ?></a>
                </li>
                <li>
                    <?= icon('map-pin', 'icon icon-sm') ?>
                    <span><?= e(FACULTY_OFFICE) ?><br><?= e(FACULTY_LOCATION) ?></span>
                </li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <span>&copy; <?= date('Y') ?> <?= e(FACULTY_NAME) ?> &middot; Academic Profile Website (Demonstration).</span>
            <span>Developed by <strong><?= e(STUDENT_AUTHOR_NAME) ?></strong> &middot; USN: <?= e(STUDENT_AUTHOR_USN) ?></span>
        </div>
    </div>
</footer>

<button class="back-to-top" id="back-to-top" type="button" aria-label="Back to top" hidden>
    <?= icon('arrow-up', 'icon icon-sm') ?>
</button>

<script src="assets/js/main.js" defer></script>
</body>
</html>
