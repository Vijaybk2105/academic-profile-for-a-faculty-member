<?php

declare(strict_types=1);

// Bootstrap & handle POST BEFORE any HTML output so PRG redirects work cleanly
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/contact_handler.php';

$formState = handleContactForm();
$errors = $formState['errors'];
$success = $formState['success'];
$emailNotice = $formState['email_notice'];
$values = $formState['values'];

$pageTitle = 'Contact';
$pageDescription = 'Send an academic enquiry or contact ' . FACULTY_NAME . ' at ' . FACULTY_INSTITUTION . '.';
$currentPage = 'contact.php';

require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow eyebrow-light">Get in Touch</span>
        <h1>Contact &amp; Enquiry</h1>
        <p>For research collaboration, academic mentorship, invited talks, workshops, or general enquiries.</p>
    </div>
</section>

<section class="section">
    <div class="container contact-grid">
        <aside class="contact-details reveal-in">
            <h2>Academic Information</h2>
            <p class="contact-intro">Feel free to submit an enquiry using the form. All messages are securely validated and recorded in SQLite.</p>

            <div class="contact-item">
                <span class="contact-icon"><?= icon('mail', 'icon icon-sm') ?></span>
                <div>
                    <span class="contact-label">Email</span>
                    <a href="mailto:<?= e(FACULTY_EMAIL) ?>"><?= e(FACULTY_EMAIL) ?></a>
                </div>
            </div>

            <div class="contact-item">
                <span class="contact-icon"><?= icon('phone', 'icon icon-sm') ?></span>
                <div>
                    <span class="contact-label">Phone</span>
                    <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', FACULTY_PHONE)) ?>"><?= e(FACULTY_PHONE) ?></a>
                </div>
            </div>

            <div class="contact-item">
                <span class="contact-icon"><?= icon('map-pin', 'icon icon-sm') ?></span>
                <div>
                    <span class="contact-label">Office &amp; Institution</span>
                    <p><?= e(FACULTY_OFFICE) ?><br><?= e(FACULTY_DEPARTMENT) ?><br><?= e(FACULTY_INSTITUTION) ?><br><?= e(FACULTY_LOCATION) ?></p>
                </div>
            </div>

            <div class="contact-item">
                <span class="contact-icon"><?= icon('clock', 'icon icon-sm') ?></span>
                <div>
                    <span class="contact-label">Consultation Hours (Demo)</span>
                    <p><?= e(FACULTY_OFFICE_HOURS) ?></p>
                </div>
            </div>

            <div class="contact-note">
                <strong>Demonstration Details</strong>
                <p>Contact information shown here is illustrative. Email delivery notifications are disabled by default; enquiries are safely stored in the local SQLite database.</p>
            </div>
        </aside>

        <div class="form-card reveal-in reveal-delay-1" id="enquiry-form">
            <div class="form-card-head">
                <h2>Send an Enquiry</h2>
                <p>Fields marked with <span class="required-star">*</span> are required.</p>
            </div>

            <?php if ($success !== ''): ?>
                <div class="alert alert-success" role="status">
                    <?= icon('check', 'icon icon-sm') ?>
                    <div>
                        <strong><?= e($success) ?></strong>
                        <?php if ($emailNotice !== ''): ?>
                            <p class="alert-sub"><?= e($emailNotice) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($errors !== []): ?>
                <div class="alert alert-error" role="alert">
                    <?= icon('alert', 'icon icon-sm') ?>
                    <div>
                        <strong>Please review and correct the following:</strong>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= e($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>

            <form method="post" action="contact.php" id="contact-form" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">

                <!-- Honeypot field for basic automated bot filtering -->
                <div class="hp-field" aria-hidden="true">
                    <label for="website">Leave this field empty</label>
                    <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                </div>

                <div class="form-grid">
                    <div class="form-field">
                        <label for="full_name">Full Name <span class="required-star">*</span></label>
                        <input
                            id="full_name"
                            name="full_name"
                            type="text"
                            minlength="2"
                            maxlength="100"
                            required
                            autocomplete="name"
                            placeholder="e.g., Arjun Kumar"
                            value="<?= e($values['full_name']) ?>"
                        >
                        <span class="field-error" id="full_name-error" aria-live="polite"></span>
                    </div>

                    <div class="form-field">
                        <label for="email">Email Address <span class="required-star">*</span></label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            maxlength="150"
                            required
                            autocomplete="email"
                            placeholder="e.g., arjun@university.edu"
                            value="<?= e($values['email']) ?>"
                        >
                        <span class="field-error" id="email-error" aria-live="polite"></span>
                    </div>

                    <div class="form-field">
                        <label for="phone">Phone Number <span class="required-star">*</span></label>
                        <input
                            id="phone"
                            name="phone"
                            type="tel"
                            minlength="7"
                            maxlength="20"
                            required
                            autocomplete="tel"
                            placeholder="e.g., +91 98765 43210"
                            value="<?= e($values['phone']) ?>"
                        >
                        <span class="field-error" id="phone-error" aria-live="polite"></span>
                    </div>

                    <div class="form-field">
                        <label for="subject">Subject <span class="required-star">*</span></label>
                        <input
                            id="subject"
                            name="subject"
                            type="text"
                            minlength="3"
                            maxlength="150"
                            required
                            placeholder="e.g., Research Collaboration Enquiry"
                            value="<?= e($values['subject']) ?>"
                        >
                        <span class="field-error" id="subject-error" aria-live="polite"></span>
                    </div>

                    <div class="form-field full-width">
                        <div class="label-row">
                            <label for="message">Message <span class="required-star">*</span></label>
                            <span class="char-counter" id="message-counter">0 / 2000</span>
                        </div>
                        <textarea
                            id="message"
                            name="message"
                            rows="6"
                            minlength="10"
                            maxlength="2000"
                            required
                            placeholder="Write your enquiry details here (minimum 10 characters)..."
                        ><?= e($values['message']) ?></textarea>
                        <span class="field-error" id="message-error" aria-live="polite"></span>
                    </div>
                </div>

                <div class="form-footer">
                    <button class="button button-gold" type="submit" id="contact-submit">
                        <?= icon('send', 'icon icon-sm') ?>
                        <span>Submit Enquiry</span>
                    </button>
                    <p class="form-privacy-note">
                        <?= icon('shield', 'icon icon-xs') ?>
                        Protected with CSRF verification, server-side validation &amp; prepared SQLite statements.
                    </p>
                </div>
            </form>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
