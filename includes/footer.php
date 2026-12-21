<?php

declare(strict_types=1);
?>
</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <h2><?= e(FACULTY_NAME) ?></h2>
            <p><?= e(FACULTY_DESIGNATION) ?>, <?= e(FACULTY_DEPARTMENT) ?></p>
            <p><?= e(FACULTY_INSTITUTION) ?></p>
        </div>
        <div>
            <h2>Quick Links</h2>
            <div class="footer-links">
                <a href="resume.php">Resume</a>
                <a href="publications.php">Publications</a>
                <a href="achievements.php">Achievements</a>
                <a href="contact.php">Contact</a>
            </div>
        </div>
        <div>
            <h2>Academic Contact</h2>
            <p>faculty.demo@example.edu</p>
            <p>+91 98765 43210</p>
            <p>Demo University, Bengaluru, India</p>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <span>&copy; <?= date('Y') ?> <?= e(FACULTY_NAME) ?>. Demonstration profile.</span>
            <span>Developed by Vijay Bharadwaj K | USN: 1EP24CS173</span>
        </div>
    </div>
</footer>
<script src="assets/js/main.js"></script>
</body>
</html>

