<?php
// Process form FIRST  before any HTML output
require_once __DIR__ . '/includes/functions.php';

$slides   = getHeroSlides();
$success  = false;
$errors   = [];
$formData = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Honeypot spam trap
    if (!empty($_POST['website'])) {
        die('Bot detected.');
    }

    $formData['name']    = clean($_POST['name']    ?? '');
    $formData['email']   = clean($_POST['email']   ?? '');
    $formData['subject'] = clean($_POST['subject'] ?? '');
    $formData['message'] = clean($_POST['message'] ?? '');

    // Server-side validation
    if (strlen($formData['name']) < 2) {
        $errors['name'] = 'Please enter your full name.';
    }
    if (!isValidEmail($formData['email'])) {
        $errors['email'] = 'Please enter a valid email address.';
    }
    if (strlen($formData['message']) < 10) {
        $errors['message'] = 'Please write a message (at least 10 characters).';
    }

    if (empty($errors)) {
        try {
            $db   = getDB();
            $stmt = $db->prepare(
                'INSERT INTO contact_submissions (name, email, subject, message, ip_address) VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $formData['name'],
                $formData['email'],
                $formData['subject'],
                $formData['message'],
                $_SERVER['REMOTE_ADDR'] ?? '',
            ]);

            // Optional email notification  safe to fail silently
            $adminEmail  = getSetting('contact_email', 'hello@Lennox Caleb.com');
            $mailSubject = 'New Enquiry  ' . ($formData['subject'] ?: 'General');
            $mailBody    = "Name: {$formData['name']}\nEmail: {$formData['email']}\nSubject: {$formData['subject']}\n\n{$formData['message']}";
            @mail($adminEmail, $mailSubject, $mailBody,
                  "From: noreply@Lennox Caleb.com\r\nReply-To: {$formData['email']}");

            $success  = true;
            $formData = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
        } catch (Exception $e) {
            $errors['db'] = 'Something went wrong. Please try again or email us directly.';
        }
    }
}

// Load settings before header outputs HTML
$contactEmail = getSetting('contact_email', 'hello@Lennox Caleb.com');
$phone        = getSetting('phone',         '+1 (555) 234-5678');
$location     = getSetting('location',      'Online & Paris, France');

// Now output HTML
$pageTitle       = 'Contact Lennox Caleb — Book a French Lesson';
$pageDescription = 'Get in touch with Lennox Caleb to book your free trial French lesson or ask any questions about lessons, pricing, or scheduling.';
require_once __DIR__ . '/includes/header.php';
?>

<!--  Hero  -->
<?php
$heroLabel        = 'Get in Touch';
$heroTitle        = "Let's Talk French";
$heroSubtitle     = "Whether you have questions or you're ready to book — I'd love to hear from you.";
$heroBtnPrimary   = ['text' => 'Send a Message',   'url' => '#contact-form'];
$heroBtnSecondary = ['text' => 'View Services',    'url' => 'services.php'];
$heroShowSlideControls = false;
require_once __DIR__ . '/includes/hero-section.php';
unset($heroLabel,$heroTitle,$heroSubtitle,$heroBtnPrimary,$heroBtnSecondary,$heroShowSlideControls);
?>

<!--  Contact Layout  -->
<div class="container">
    <div class="contact-layout">

        <!-- Info Column -->
        <div class="contact-info reveal reveal-left">
            <span class="section-label">Contact Information</span>
            <h2>I'd Love to Hear from You</h2>
            <p>Fill in the form and I'll get back to you within 24 hours. You can also reach me directly by email or phone.</p>

            <div class="contact-details">
                <div class="contact-detail">
                    <div class="contact-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </div>
                    <div class="contact-detail-text">
                        <strong>Email</strong>
                        <span><a href="mailto:<?= e($contactEmail) ?>"><?= e($contactEmail) ?></a></span>
                    </div>
                </div>

                <div class="contact-detail">
                    <div class="contact-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.53 3.49 2 2 0 0 1 3.5 1.27h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 9.02A16 16 0 0 0 15 16.09l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    </div>
                    <div class="contact-detail-text">
                        <strong>Phone / WhatsApp</strong>
                        <span><?= e($phone) ?></span>
                    </div>
                </div>

                <div class="contact-detail">
                    <div class="contact-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <div class="contact-detail-text">
                        <strong>Location</strong>
                        <span><?= e($location) ?></span>
                    </div>
                </div>

                <div class="contact-detail">
                    <div class="contact-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12,6 12,12 16,14"/></svg>
                    </div>
                    <div class="contact-detail-text">
                        <strong>Response Time</strong>
                        <span>Within 24 hours</span>
                    </div>
                </div>
            </div>

            <blockquote style="padding:24px;background:var(--mint);border-radius:var(--radius-lg);font-family:var(--font-display);font-style:italic;font-size:1.1rem;color:var(--plum);line-height:1.55;">
                "The journey of a thousand miles begins with a single step  or in French, <em>un premier pas</em>."
            </blockquote>
        </div>

        <!-- Form Column -->
        <div class="contact-form-wrap reveal reveal-right">
            <h3>Send a Message</h3>

            <?php if ($success): ?>
            <div class="alert alert-success">
                <strong>Message sent!</strong> Thank you  I'll be in touch within 24 hours. À bientôt!
            </div>
            <?php endif; ?>

            <?php if (!empty($errors['db'])): ?>
            <div class="alert alert-error"><?= e($errors['db']) ?></div>
            <?php endif; ?>

            <form id="contact-form" method="POST" action="contact.php" novalidate>
                <!-- Honeypot  hidden from real users -->
                <input type="text" name="website" style="display:none;" tabindex="-1" autocomplete="off">

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input
                            type="text" id="name" name="name"
                            value="<?= e($formData['name']) ?>"
                            placeholder="Your name"
                            required autocomplete="name"
                            class="<?= isset($errors['name']) ? 'error' : '' ?>">
                        <?php if (isset($errors['name'])): ?>
                        <span class="form-error"><?= e($errors['name']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input
                            type="email" id="email" name="email"
                            value="<?= e($formData['email']) ?>"
                            placeholder="your@email.com"
                            required autocomplete="email"
                            class="<?= isset($errors['email']) ? 'error' : '' ?>">
                        <?php if (isset($errors['email'])): ?>
                        <span class="form-error"><?= e($errors['email']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label for="subject">Subject</label>
                    <select id="subject" name="subject">
                        <?php
                        $subjects = ['General Enquiry','Book a Lesson','Book Free Trial','Exam Preparation','Business French','Pricing & Availability','Other'];
                        foreach ($subjects as $s):
                        ?>
                        <option value="<?= e($s) ?>" <?= $formData['subject'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="message">Your Message *</label>
                    <textarea
                        id="message" name="message"
                        placeholder="Tell me about your French goals, current level, and how I can help..."
                        required
                        class="<?= isset($errors['message']) ? 'error' : '' ?>"><?= e($formData['message']) ?></textarea>
                    <?php if (isset($errors['message'])): ?>
                    <span class="form-error"><?= e($errors['message']) ?></span>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22,2 15,22 11,13 2,9"/></svg>
                    Send Message
                </button>

                <p style="font-size:0.78rem;color:var(--text-muted);text-align:center;margin-top:14px;">
                    I respect your privacy. Your information will never be shared.
                </p>
            </form>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
