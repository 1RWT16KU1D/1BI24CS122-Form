<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/validation.php';

$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($requestMethod !== 'POST') {
    http_response_code(200);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registration Notice - BIT </title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
        <header class="site-header">
            <nav class="nav-container" aria-label="Primary Navigation">
                <a href="index.php" class="brand">
                    <img src="assets/logo.svg" alt="BIT  Crest" class="brand-logo" width="34" height="34">
                    <div class="brand-text">
                        <span class="brand-name">BIT </span>
                        <span class="brand-sub">Office of Admissions</span>
                    </div>
                </a>
                <div class="nav-meta">
                    <span class="cycle-badge">Admissions Cycle 2026–27</span>
                </div>
            </nav>
        </header>

        <main class="page-wrapper">
            <section class="notice-card" aria-labelledby="notice-heading">
                <span class="notice-tag">Direct Access</span>
                <h1 id="notice-heading" class="notice-title">No Registration Submission Found</h1>
                <p class="notice-desc">
                    This page processes completed admission registrations. To begin or submit your application, please return to the registration form.
                </p>
                <div class="notice-actions">
                    <a href="index.php" class="btn-submit">
                        <span>Go to Registration Form</span>
                        <svg class="btn-arrow" width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true">
                            <path d="M3.75 9H14.25M14.25 9L9.75 4.5M14.25 9L9.75 13.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </div>
            </section>
        </main>

        <footer class="site-footer">
            <div class="footer-inner">
                <span>&copy; <?= date('Y') ?> BIT  - Office of Admissions</span>
                <span>Online Registration Portal</span>
            </div>
        </footer>
    </body>
    </html>
    <?php
    exit;
}

$data = sanitizeRegistrationInput($_POST);
$errors = validateRegistrationData($data);

if (!empty($errors)) {
    http_response_code(422);
    $old = $data;
    require __DIR__ . '/index.php';
    exit;
}

$options = getRegistrationOptions();
$referenceNumber = generateReferenceNumber();
$submittedAt = (new DateTimeImmutable('now'))->format('d M Y, h:i A T');
$dobFormatted = DateTimeImmutable::createFromFormat('Y-m-d', $data['dob'])->format('d M Y');

$genderLabel = $options['gender'][$data['gender']] ?? $data['gender'];
$qualificationLabel = $options['qualification'][$data['qualification']] ?? $data['qualification'];
$courseLabel = $options['course'][$data['course']] ?? $data['course'];
$categoryLabel = $options['category'][$data['category']] ?? $data['category'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Confirmation (<?= e($referenceNumber) ?>) - BIT </title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="receipt-page">
    <header class="site-header no-print">
        <nav class="nav-container" aria-label="Primary Navigation">
            <a href="index.php" class="brand">
                <img src="assets/logo.svg" alt="BIT  Crest" class="brand-logo" width="34" height="34">
                <div class="brand-text">
                    <span class="brand-name">BIT </span>
                    <span class="brand-sub">Office of Admissions</span>
                </div>
            </a>
            <div class="nav-meta">
                <span class="cycle-badge">Admissions Cycle 2026–27</span>
            </div>
        </nav>
    </header>

    <main class="page-wrapper">
        <div class="receipt-actions-bar no-print">
            <a href="index.php" class="btn-secondary">
                &larr; Return to Registration Form
            </a>
            <button type="button" class="btn-submit" id="print-receipt-btn" onclick="window.print()">
                <span>Print Receipt</span>
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true">
                    <path d="M4.5 6.75V3H13.5V6.75M4.5 13.5H3.375C2.75368 13.5 2.25 12.9963 2.25 12.375V8.625C2.25 8.00368 2.75368 7.5 3.375 7.5H14.625C15.2463 7.5 15.75 8.00368 15.75 8.625V12.375C15.75 12.9963 15.2463 13.5 14.625 13.5H13.5M4.5 10.5H13.5V15H4.5V10.5Z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>

        <article class="receipt-sheet" aria-labelledby="receipt-title">
            <header class="receipt-header">
                <div class="receipt-brand">
                    <img src="assets/logo.svg" alt="BIT  Crest" width="44" height="44">
                    <div>
                        <div class="receipt-org">BIT </div>
                        <div class="receipt-dept">Office of Admissions &bull; Official Registration Receipt</div>
                    </div>
                </div>
                <div class="receipt-status-wrap">
                    <span class="receipt-status-badge">Application Received</span>
                </div>
            </header>

            <div class="receipt-hero">
                <div>
                    <h1 id="receipt-title" class="receipt-title">Registration Confirmed</h1>
                    <p class="receipt-subtitle">
                        Thank you, <strong><?= e($data['full_name']) ?></strong>. Your admissions registration has been recorded for the 2026–27 cycle. Please retain this receipt for your records.
                    </p>
                </div>
                <div class="reference-box">
                    <span class="ref-label">Application Reference No.</span>
                    <span class="ref-code"><?= e($referenceNumber) ?></span>
                    <span class="ref-date">Submitted: <?= e($submittedAt) ?></span>
                </div>
            </div>

            <div class="receipt-body">
                <section class="receipt-section" aria-labelledby="r-sec-1">
                    <h2 id="r-sec-1" class="receipt-sec-title"><span>01</span> Personal Information</h2>
                    <dl class="receipt-grid">
                        <div class="receipt-item">
                            <dt>Full Name</dt>
                            <dd><?= e($data['full_name']) ?></dd>
                        </div>
                        <div class="receipt-item">
                            <dt>Date of Birth</dt>
                            <dd><?= e($dobFormatted) ?></dd>
                        </div>
                        <div class="receipt-item">
                            <dt>Gender</dt>
                            <dd><?= e($genderLabel) ?></dd>
                        </div>
                        <div class="receipt-item">
                            <dt>Email Address</dt>
                            <dd><?= e($data['email']) ?></dd>
                        </div>
                        <div class="receipt-item">
                            <dt>Phone Number</dt>
                            <dd class="mono"><?= e($data['phone']) ?></dd>
                        </div>
                    </dl>
                </section>

                <section class="receipt-section" aria-labelledby="r-sec-2">
                    <h2 id="r-sec-2" class="receipt-sec-title"><span>02</span> Address Information</h2>
                    <dl class="receipt-grid">
                        <div class="receipt-item span-2">
                            <dt>Street Address</dt>
                            <dd><?= e($data['address']) ?></dd>
                        </div>
                        <div class="receipt-item">
                            <dt>City</dt>
                            <dd><?= e($data['city']) ?></dd>
                        </div>
                        <div class="receipt-item">
                            <dt>State / Province</dt>
                            <dd><?= e($data['state']) ?></dd>
                        </div>
                        <div class="receipt-item">
                            <dt>PIN Code</dt>
                            <dd class="mono"><?= e($data['pin_code']) ?></dd>
                        </div>
                    </dl>
                </section>

                <section class="receipt-section" aria-labelledby="r-sec-3">
                    <h2 id="r-sec-3" class="receipt-sec-title"><span>03</span> Academic Information</h2>
                    <dl class="receipt-grid">
                        <div class="receipt-item span-2">
                            <dt>Institution Name</dt>
                            <dd><?= e($data['institution_name']) ?></dd>
                        </div>
                        <div class="receipt-item">
                            <dt>Previous Qualification</dt>
                            <dd><?= e($qualificationLabel) ?></dd>
                        </div>
                        <div class="receipt-item">
                            <dt>Year of Passing</dt>
                            <dd class="mono"><?= e($data['passing_year']) ?></dd>
                        </div>
                        <div class="receipt-item">
                            <dt>Percentage / CGPA</dt>
                            <dd class="mono"><?= e($data['score']) ?></dd>
                        </div>
                    </dl>
                </section>

                <section class="receipt-section" aria-labelledby="r-sec-4">
                    <h2 id="r-sec-4" class="receipt-sec-title"><span>04</span> Application Information</h2>
                    <dl class="receipt-grid">
                        <div class="receipt-item">
                            <dt>Course Applied For</dt>
                            <dd><strong><?= e($courseLabel) ?></strong></dd>
                        </div>
                        <div class="receipt-item">
                            <dt>Application Category</dt>
                            <dd><?= e($categoryLabel) ?></dd>
                        </div>
                        <div class="receipt-item span-2">
                            <dt>Additional Remarks</dt>
                            <dd><?= $data['remarks'] !== '' ? nl2br(e($data['remarks'])) : '<span class="muted-none">None provided</span>' ?></dd>
                        </div>
                    </dl>
                </section>
            </div>

            <footer class="receipt-footer">
                <p>This is a system-generated admission registration acknowledgment from BIT . No physical signature is required.</p>
                <p class="mono">REF: <?= e($referenceNumber) ?></p>
            </footer>
        </article>
    </main>

    <footer class="site-footer no-print">
        <div class="footer-inner">
            <span>&copy; <?= date('Y') ?> BIT  - Office of Admissions</span>
            <span>Online Registration Portal</span>
        </div>
    </footer>
</body>
</html>
