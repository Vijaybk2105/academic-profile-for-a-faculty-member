<?php

declare(strict_types=1);

/**
 * Server-side enquiry form handler using PRG (Post/Redirect/Get), CSRF
 * protection, honeypot spam filtering, duplicate detection, and PDO storage.
 */

require_once __DIR__ . '/repositories.php';

/**
 * @return array{errors: array<int, string>, success: string, values: array<string, string>, email_notice: string}
 */
function handleContactForm(): array
{
    $defaultValues = [
        'full_name' => '',
        'email' => '',
        'phone' => '',
        'subject' => '',
        'message' => '',
    ];

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        $errors = [];
        $values = $defaultValues;

        // 1. CSRF verification
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $errors[] = 'Your security session expired. Please refresh the page and try submitting again.';
        }

        // 2. Honeypot bot check (hidden field should always stay blank)
        $honeypot = $_POST['website'] ?? '';
        if (is_string($honeypot) && trim($honeypot) !== '') {
            // Silently act as accepted without persisting automated spam
            setFlash('contact_success', 'Thank you. Your submission has been received.');
            redirect('contact.php#enquiry-form');
        }

        // 3. Collect and sanitize raw text input
        foreach ($defaultValues as $field => $_) {
            $raw = $_POST[$field] ?? '';
            $values[$field] = is_string($raw) ? trim($raw) : '';
        }

        // Normalize multi-space runs in single-line fields
        foreach (['full_name', 'email', 'phone', 'subject'] as $singleLineField) {
            $values[$singleLineField] = (string) preg_replace('/\s+/', ' ', $values[$singleLineField]);
        }

        // 4. Field-level validation
        $nameLen = textLength($values['full_name']);
        if ($nameLen < 2 || $nameLen > 100) {
            $errors[] = 'Full Name must be between 2 and 100 characters.';
        } elseif (preg_match("/^[\p{L}\p{M} .'-]+$/u", $values['full_name']) !== 1) {
            $errors[] = 'Full Name may contain only letters, spaces, periods, apostrophes, and hyphens.';
        }

        $emailLen = textLength($values['email']);
        if ($values['email'] === '' || $emailLen > 150 || filter_var($values['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errors[] = 'Please enter a valid email address (for example, name@domain.edu).';
        }

        $phoneLen = textLength($values['phone']);
        $digitCount = countDigits($values['phone']);
        if (
            $values['phone'] === '' ||
            $phoneLen < 7 ||
            $phoneLen > 20 ||
            preg_match('/^[0-9+()\- ]+$/', $values['phone']) !== 1 ||
            $digitCount < 7 ||
            $digitCount > 15
        ) {
            $errors[] = 'Please enter a valid phone number containing 7 to 15 digits.';
        }

        $subjectLen = textLength($values['subject']);
        if ($subjectLen < 3 || $subjectLen > 150) {
            $errors[] = 'Subject must be between 3 and 150 characters.';
        }

        $messageLen = textLength($values['message']);
        if ($messageLen < 10 || $messageLen > 2000) {
            $errors[] = 'Message must be between 10 and 2,000 characters.';
        }

        // 5. Persist enquiry if valid
        if ($errors === []) {
            try {
                if (hasRecentDuplicateEnquiry($values['email'], $values['subject'], $values['message'])) {
                    setFlash('contact_success', 'Your identical enquiry was already recorded moments ago. No duplicate entry was created.');
                    redirect('contact.php#enquiry-form');
                }

                $enquiryId = saveEnquiry($values);
                $emailSent = sendOptionalEnquiryNotification($values, $enquiryId);

                $successMessage = sprintf(
                    'Thank you, %s! Your enquiry (Reference #%d) has been securely saved to the database.',
                    $values['full_name'],
                    $enquiryId
                );

                setFlash('contact_success', $successMessage);
                if (ENABLE_EMAIL_NOTIFICATIONS && $emailSent) {
                    setFlash('contact_email_notice', 'An email notification was also dispatched.');
                } elseif (ENABLE_EMAIL_NOTIFICATIONS && !$emailSent) {
                    setFlash('contact_email_notice', 'Note: Your enquiry is saved in the database, though email notification could not be delivered.');
                }

                // Rotate CSRF token after successful state-changing request
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                redirect('contact.php#enquiry-form');
            } catch (Throwable $exception) {
                error_log('Enquiry storage error: ' . $exception->getMessage());
                $errors[] = 'We could not save your enquiry right now due to a server error. Please try again shortly.';
            }
        }

        // Validation or storage error -> PRG redirect preserving valid values
        setFlash('contact_errors', $errors);
        setFlash('contact_values', $values);
        redirect('contact.php#enquiry-form');
    }

    $flashErrors = getFlash('contact_errors', []);
    $flashSuccess = getFlash('contact_success', '');
    $flashEmailNotice = getFlash('contact_email_notice', '');
    $flashValues = getFlash('contact_values', $defaultValues);

    return [
        'errors' => is_array($flashErrors) ? $flashErrors : [],
        'success' => is_string($flashSuccess) ? $flashSuccess : '',
        'email_notice' => is_string($flashEmailNotice) ? $flashEmailNotice : '',
        'values' => is_array($flashValues) ? array_merge($defaultValues, $flashValues) : $defaultValues,
    ];
}

/**
 * Optional email notification hook. Returns false whenever disabled or if the
 * mail transport does not report success.
 *
 * @param array{full_name: string, email: string, phone: string, subject: string, message: string} $data
 */
function sendOptionalEnquiryNotification(array $data, int $enquiryId): bool
{
    if (!ENABLE_EMAIL_NOTIFICATIONS) {
        return false;
    }

    // Strip CR/LF from header fields to prevent email header injection
    $cleanSubject = str_replace(["\r", "\n"], ' ', $data['subject']);
    $cleanEmail = str_replace(["\r", "\n"], '', $data['email']);

    $subject = sprintf('[Academic Profile Enquiry #%d] %s', $enquiryId, $cleanSubject);
    $body = "New enquiry received:\n\n"
        . "Reference: #{$enquiryId}\n"
        . "Name: {$data['full_name']}\n"
        . "Email: {$cleanEmail}\n"
        . "Phone: {$data['phone']}\n"
        . "Subject: {$cleanSubject}\n\n"
        . "Message:\n{$data['message']}\n";

    $headers = [
        'From: noreply@example.edu',
        'Reply-To: ' . $cleanEmail,
        'Content-Type: text/plain; charset=UTF-8',
    ];

    return @mail(NOTIFICATION_RECIPIENT, $subject, $body, implode("\r\n", $headers));
}
