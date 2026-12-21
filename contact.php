<?php
declare(strict_types=1);

$pageTitle = 'Contact';
$currentPage = 'contact.php';

$errors = [];
$success = '';
$values = [
    'full_name' => '',
    'email' => '',
    'phone' => '',
    'subject' => '',
    'message' => '',
];

require_once __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        $errors[] = 'Invalid security token. Please refresh the page and try again.';
    }

    foreach ($values as $field => $_) {
        $input = $_POST[$field] ?? '';
        $values[$field] = is_string($input) ? trim($input) : '';
    }

    if ($values['full_name'] === '' || strlen($values['full_name']) < 2 || strlen($values['full_name']) > 100) {
        $errors[] = 'Full name must be between 2 and 100 characters.';
    }
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL) || strlen($values['email']) > 150) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (!preg_match('/^[0-9+() -]{7,20}$/', $values['phone'])) {
        $errors[] = 'Phone number must contain 7 to 20 valid characters.';
    }
    if ($values['subject'] === '' || strlen($values['subject']) < 3 || strlen($values['subject']) > 150) {
        $errors[] = 'Subject must be between 3 and 150 characters.';
    }
    if ($values['message'] === '' || strlen($values['message']) < 10 || strlen($values['message']) > 2000) {
        $errors[] = 'Message must be between 10 and 2,000 characters.';
    }

    if ($errors === []) {
        try {
            require_once __DIR__ . '/includes/database.php';
            $statement = getDatabase()->prepare(
                'INSERT INTO enquiries (full_name, email, phone, subject, message) VALUES (:full_name, :email, :phone, :subject, :message)'
            );
            $statement->execute([
                ':full_name' => $values['full_name'],
                ':email' => $values['email'],
                ':phone' => $values['phone'],
                ':subject' => $values['subject'],
                ':message' => $values['message'],
            ]);
            $success = 'Thank you. Your enquiry has been recorded successfully.';
            $values = array_fill_keys(array_keys($values), '');
        } catch (Throwable $exception) {
            error_log('Enquiry database error: ' . $exception->getMessage());
            $errors[] = 'Your enquiry could not be saved. Please try again later.';
        }
    }
}
?>
<section class="page-hero"><div class="container"><span class="eyebrow">Get in Touch</span><h1>Contact</h1><p>For academic collaboration, student guidance, or general enquiries.</p></div></section>
<section class="section">
    <div class="container contact-grid">
        <aside class="contact-details">
            <h2>Academic Information</h2>
            <div class="contact-item"><span>Email</span><a href="mailto:faculty.demo@example.edu">faculty.demo@example.edu</a></div>
            <div class="contact-item"><span>Phone</span><a href="tel:+919876543210">+91 98765 43210</a></div>
            <div class="contact-item"><span>Institution</span><p>Demo University of Technology<br>Department of Computer Science & Engineering<br>Bengaluru, Karnataka, India</p></div>
            <div class="contact-note"><strong>Demonstration details</strong><p>These contact details are illustrative and should be replaced with real faculty information for a live deployment.</p></div>
        </aside>
        <div class="form-card">
            <h2>Send an Enquiry</h2>
            <?php if ($success !== ''): ?><div class="alert alert-success" role="status"><?= e($success) ?></div><?php endif; ?>
            <?php if ($errors !== []): ?><div class="alert alert-error" role="alert"><strong>Please correct the following:</strong><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
            <form method="post" action="contact.php" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                <div class="form-grid">
                    <div class="form-field"><label for="full_name">Full Name <span>*</span></label><input id="full_name" name="full_name" type="text" maxlength="100" required value="<?= e($values['full_name']) ?>"></div>
                    <div class="form-field"><label for="email">Email <span>*</span></label><input id="email" name="email" type="email" maxlength="150" required value="<?= e($values['email']) ?>"></div>
                    <div class="form-field"><label for="phone">Phone Number <span>*</span></label><input id="phone" name="phone" type="tel" maxlength="20" required value="<?= e($values['phone']) ?>"></div>
                    <div class="form-field"><label for="subject">Subject <span>*</span></label><input id="subject" name="subject" type="text" maxlength="150" required value="<?= e($values['subject']) ?>"></div>
                    <div class="form-field full-width"><label for="message">Message <span>*</span></label><textarea id="message" name="message" rows="6" maxlength="2000" required><?= e($values['message']) ?></textarea></div>
                </div>
                <button class="button button-gold" type="submit">Submit Enquiry</button>
            </form>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

