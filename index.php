<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/validation.php';

$options = getRegistrationOptions();
$old = $old ?? [];
$errors = $errors ?? [];
$maxPassingYear = (int) date('Y') + 1;
$maxDob = (new DateTimeImmutable('-15 years'))->format('Y-m-d');
$minDob = (new DateTimeImmutable('-100 years'))->format('Y-m-d');

/**
 * Helper to fetch an old value safely.
 */
function oldValue(array $old, string $key): string
{
    return e($old[$key] ?? '');
}

/**
 * Helper to render an inline server-side error if present.
 */
function fieldError(array $errors, string $key): string
{
    $message = $errors[$key] ?? '';
    $hiddenClass = $message === '' ? ' is-empty' : '';
    return '<span class="field-error' . $hiddenClass . '" id="error-' . e($key) . '" role="alert">' . e($message) . '</span>';
}

/**
 * Helper to return error CSS class if field has a server-side error.
 */
function errorClass(array $errors, string $key): string
{
    return isset($errors[$key]) ? ' has-error' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admissions Registration - BIT </title>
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
        <section class="intro-section" aria-labelledby="page-title">
            <div class="intro-kicker">Undergraduate &amp; Postgraduate Admissions</div>
            <h1 id="page-title" class="intro-title">Your Next Chapter Starts Here.</h1>
            <p class="intro-lead">
                Complete the online registration form below to submit your application for the upcoming academic session.
                All fields marked with <span class="req-star" aria-hidden="true">*</span> are required.
            </p>
            <dl class="intro-facts">
                <div class="fact-item">
                    <dt>Estimated Time</dt>
                    <dd>4–6 Minutes</dd>
                </div>
                <div class="fact-item">
                    <dt>Application Mode</dt>
                    <dd>Direct Online Filing</dd>
                </div>
                <div class="fact-item">
                    <dt>Confirmation</dt>
                    <dd>Instant Printable Receipt</dd>
                </div>
            </dl>
        </section>

        <!-- Progress Indicator -->
        <nav class="progress-tracker" aria-label="Registration Progress">
            <div class="progress-header">
                <span class="progress-label">Application Progress</span>
                <span class="progress-percentage" id="progress-percent">0% Complete</span>
            </div>
            <div class="progress-track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="progress-bar-track">
                <div class="progress-fill" id="progress-fill"></div>
            </div>
            <ol class="progress-steps">
                <li class="progress-step is-active" data-step="1">
                    <span class="step-num">01</span>
                    <span class="step-name">Personal</span>
                </li>
                <li class="progress-step" data-step="2">
                    <span class="step-num">02</span>
                    <span class="step-name">Address</span>
                </li>
                <li class="progress-step" data-step="3">
                    <span class="step-num">03</span>
                    <span class="step-name">Academic</span>
                </li>
                <li class="progress-step" data-step="4">
                    <span class="step-num">04</span>
                    <span class="step-name">Application</span>
                </li>
            </ol>
        </nav>

        <?php if (!empty($errors)): ?>
            <div class="server-alert" role="alert" aria-live="assertive">
                <div class="server-alert-title">Please review your submission</div>
                <p class="server-alert-desc">
                    We found <?= count($errors) ?> <?= count($errors) === 1 ? 'issue' : 'issues' ?> that need your attention before your registration can be finalized.
                </p>
            </div>
        <?php endif; ?>

        <form id="registration-form" class="registration-form" action="process.php" method="POST" novalidate>
            <!-- Section 01: Personal Information -->
            <section class="form-section" data-section="1" aria-labelledby="sec-1-heading">
                <div class="section-header">
                    <span class="section-number">01</span>
                    <div>
                        <h2 id="sec-1-heading" class="section-title">Personal Information</h2>
                        <p class="section-desc">Legal identity and primary contact details for admissions correspondence.</p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group<?= errorClass($errors, 'full_name') ?>">
                        <label for="full_name">Full Name <span class="req-star" aria-hidden="true">*</span></label>
                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            value="<?= oldValue($old, 'full_name') ?>"
                            placeholder="e.g., Ananya Sharma"
                            autocomplete="name"
                            required
                            aria-required="true"
                            aria-describedby="error-full_name"
                        >
                        <?= fieldError($errors, 'full_name') ?>
                    </div>

                    <div class="form-group<?= errorClass($errors, 'dob') ?>">
                        <label for="dob">Date of Birth <span class="req-star" aria-hidden="true">*</span></label>
                        <input
                            type="date"
                            id="dob"
                            name="dob"
                            value="<?= oldValue($old, 'dob') ?>"
                            min="<?= e($minDob) ?>"
                            max="<?= e($maxDob) ?>"
                            required
                            aria-required="true"
                            aria-describedby="error-dob"
                        >
                        <?= fieldError($errors, 'dob') ?>
                    </div>

                    <div class="form-group<?= errorClass($errors, 'gender') ?>">
                        <label for="gender">Gender <span class="req-star" aria-hidden="true">*</span></label>
                        <select
                            id="gender"
                            name="gender"
                            required
                            aria-required="true"
                            aria-describedby="error-gender"
                        >
                            <option value="">Select gender</option>
                            <?php foreach ($options['gender'] as $val => $label): ?>
                                <option value="<?= e($val) ?>" <?= ($old['gender'] ?? '') === $val ? 'selected' : '' ?>>
                                    <?= e($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?= fieldError($errors, 'gender') ?>
                    </div>

                    <div class="form-group<?= errorClass($errors, 'email') ?>">
                        <label for="email">Email Address <span class="req-star" aria-hidden="true">*</span></label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?= oldValue($old, 'email') ?>"
                            placeholder="applicant@example.edu"
                            autocomplete="email"
                            required
                            aria-required="true"
                            aria-describedby="error-email"
                        >
                        <?= fieldError($errors, 'email') ?>
                    </div>

                    <div class="form-group<?= errorClass($errors, 'phone') ?>">
                        <label for="phone">Phone Number <span class="req-star" aria-hidden="true">*</span></label>
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            value="<?= oldValue($old, 'phone') ?>"
                            placeholder="e.g., 9876543210"
                            autocomplete="tel"
                            inputmode="tel"
                            required
                            aria-required="true"
                            aria-describedby="error-phone"
                        >
                        <?= fieldError($errors, 'phone') ?>
                    </div>
                </div>
            </section>

            <!-- Section 02: Address Information -->
            <section class="form-section" data-section="2" aria-labelledby="sec-2-heading">
                <div class="section-header">
                    <span class="section-number">02</span>
                    <div>
                        <h2 id="sec-2-heading" class="section-title">Address Information</h2>
                        <p class="section-desc">Permanent residential address for official records and postal notices.</p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group span-2<?= errorClass($errors, 'address') ?>">
                        <label for="address">Street Address <span class="req-star" aria-hidden="true">*</span></label>
                        <input
                            type="text"
                            id="address"
                            name="address"
                            value="<?= oldValue($old, 'address') ?>"
                            placeholder="House / Flat No., Street Name, Locality"
                            autocomplete="street-address"
                            required
                            aria-required="true"
                            aria-describedby="error-address"
                        >
                        <?= fieldError($errors, 'address') ?>
                    </div>

                    <div class="form-group<?= errorClass($errors, 'city') ?>">
                        <label for="city">City <span class="req-star" aria-hidden="true">*</span></label>
                        <input
                            type="text"
                            id="city"
                            name="city"
                            value="<?= oldValue($old, 'city') ?>"
                            placeholder="e.g., Bengaluru"
                            autocomplete="address-level2"
                            required
                            aria-required="true"
                            aria-describedby="error-city"
                        >
                        <?= fieldError($errors, 'city') ?>
                    </div>

                    <div class="form-group<?= errorClass($errors, 'state') ?>">
                        <label for="state">State / Province <span class="req-star" aria-hidden="true">*</span></label>
                        <input
                            type="text"
                            id="state"
                            name="state"
                            value="<?= oldValue($old, 'state') ?>"
                            placeholder="e.g., Karnataka"
                            autocomplete="address-level1"
                            required
                            aria-required="true"
                            aria-describedby="error-state"
                        >
                        <?= fieldError($errors, 'state') ?>
                    </div>

                    <div class="form-group<?= errorClass($errors, 'pin_code') ?>">
                        <label for="pin_code">PIN Code <span class="req-star" aria-hidden="true">*</span></label>
                        <input
                            type="text"
                            id="pin_code"
                            name="pin_code"
                            value="<?= oldValue($old, 'pin_code') ?>"
                            placeholder="6-digit postal code"
                            inputmode="numeric"
                            maxlength="6"
                            autocomplete="postal-code"
                            required
                            aria-required="true"
                            aria-describedby="error-pin_code"
                        >
                        <?= fieldError($errors, 'pin_code') ?>
                    </div>
                </div>
            </section>

            <!-- Section 03: Academic Information -->
            <section class="form-section" data-section="3" aria-labelledby="sec-3-heading">
                <div class="section-header">
                    <span class="section-number">03</span>
                    <div>
                        <h2 id="sec-3-heading" class="section-title">Academic Information</h2>
                        <p class="section-desc">Details of your most recent qualifying examination and institution.</p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group span-2<?= errorClass($errors, 'institution_name') ?>">
                        <label for="institution_name">Institution Name <span class="req-star" aria-hidden="true">*</span></label>
                        <input
                            type="text"
                            id="institution_name"
                            name="institution_name"
                            value="<?= oldValue($old, 'institution_name') ?>"
                            placeholder="Full name of school, college, or university"
                            required
                            aria-required="true"
                            aria-describedby="error-institution_name"
                        >
                        <?= fieldError($errors, 'institution_name') ?>
                    </div>

                    <div class="form-group<?= errorClass($errors, 'qualification') ?>">
                        <label for="qualification">Previous Qualification <span class="req-star" aria-hidden="true">*</span></label>
                        <select
                            id="qualification"
                            name="qualification"
                            required
                            aria-required="true"
                            aria-describedby="error-qualification"
                        >
                            <option value="">Select qualification</option>
                            <?php foreach ($options['qualification'] as $val => $label): ?>
                                <option value="<?= e($val) ?>" <?= ($old['qualification'] ?? '') === $val ? 'selected' : '' ?>>
                                    <?= e($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?= fieldError($errors, 'qualification') ?>
                    </div>

                    <div class="form-group<?= errorClass($errors, 'passing_year') ?>">
                        <label for="passing_year">Year of Passing <span class="req-star" aria-hidden="true">*</span></label>
                        <input
                            type="number"
                            id="passing_year"
                            name="passing_year"
                            value="<?= oldValue($old, 'passing_year') ?>"
                            placeholder="e.g., 2025"
                            min="1970"
                            max="<?= e((string) $maxPassingYear) ?>"
                            required
                            aria-required="true"
                            aria-describedby="error-passing_year"
                        >
                        <?= fieldError($errors, 'passing_year') ?>
                    </div>

                    <div class="form-group<?= errorClass($errors, 'score') ?>">
                        <label for="score">Percentage / CGPA <span class="req-star" aria-hidden="true">*</span></label>
                        <input
                            type="text"
                            id="score"
                            name="score"
                            value="<?= oldValue($old, 'score') ?>"
                            placeholder="e.g., 91.5 or 8.8"
                            inputmode="decimal"
                            required
                            aria-required="true"
                            aria-describedby="error-score"
                        >
                        <span class="field-hint">Enter percentage (0–100) or CGPA (0–10).</span>
                        <?= fieldError($errors, 'score') ?>
                    </div>
                </div>
            </section>

            <!-- Section 04: Application Information -->
            <section class="form-section" data-section="4" aria-labelledby="sec-4-heading">
                <div class="section-header">
                    <span class="section-number">04</span>
                    <div>
                        <h2 id="sec-4-heading" class="section-title">Application Information</h2>
                        <p class="section-desc">Program selection, admission category, and any supporting notes.</p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group<?= errorClass($errors, 'course') ?>">
                        <label for="course">Course Applied For <span class="req-star" aria-hidden="true">*</span></label>
                        <select
                            id="course"
                            name="course"
                            required
                            aria-required="true"
                            aria-describedby="error-course"
                        >
                            <option value="">Select a program</option>
                            <?php foreach ($options['course'] as $val => $label): ?>
                                <option value="<?= e($val) ?>" <?= ($old['course'] ?? '') === $val ? 'selected' : '' ?>>
                                    <?= e($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?= fieldError($errors, 'course') ?>
                    </div>

                    <div class="form-group<?= errorClass($errors, 'category') ?>">
                        <label for="category">Application Category <span class="req-star" aria-hidden="true">*</span></label>
                        <select
                            id="category"
                            name="category"
                            required
                            aria-required="true"
                            aria-describedby="error-category"
                        >
                            <option value="">Select category</option>
                            <?php foreach ($options['category'] as $val => $label): ?>
                                <option value="<?= e($val) ?>" <?= ($old['category'] ?? '') === $val ? 'selected' : '' ?>>
                                    <?= e($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?= fieldError($errors, 'category') ?>
                    </div>

                    <div class="form-group span-2<?= errorClass($errors, 'remarks') ?>">
                        <div class="label-row">
                            <label for="remarks">Additional Remarks <span class="optional-tag">(Optional)</span></label>
                            <span class="char-counter" id="remarks-counter">0 / 500</span>
                        </div>
                        <textarea
                            id="remarks"
                            name="remarks"
                            rows="3"
                            maxlength="500"
                            placeholder="Share extracurricular achievements, scholarship notes, or special accommodations if applicable."
                            aria-describedby="error-remarks"
                        ><?= oldValue($old, 'remarks') ?></textarea>
                        <?= fieldError($errors, 'remarks') ?>
                    </div>
                </div>
            </section>

            <div class="form-footer">
                <p class="declaration-note">
                    By submitting this form, you confirm that all details provided above are accurate and complete to the best of your knowledge.
                </p>
                <div class="form-actions">
                    <button type="reset" class="btn-secondary" id="reset-btn">Clear Form</button>
                    <button type="submit" class="btn-submit" id="submit-btn">
                        <span>Submit Registration</span>
                        <svg class="btn-arrow" width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true">
                            <path d="M3.75 9H14.25M14.25 9L9.75 4.5M14.25 9L9.75 13.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
            </div>
        </form>
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <span>&copy; <?= date('Y') ?> BIT  - Office of Admissions</span>
            <span>Online Registration Portal</span>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="js/script.js"></script>
</body>
</html>
