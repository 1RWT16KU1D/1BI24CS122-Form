<?php

declare(strict_types=1);

/**
 * Shared helpers, option lists, and server-side validation
 * for the Online Registration Portal.
 */

/**
 * Escapes a string for safe HTML output.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Returns UTF-8 character length without requiring the mbstring extension.
 */
function strLenUtf8(string $value): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }
    $count = preg_match_all('/./us', $value);
    return $count === false ? strlen($value) : $count;
}

/**
 * Returns canonical option lists for dropdowns and validation whitelists.
 *
 * @return array<string, array<string, string>>
 */
function getRegistrationOptions(): array
{
    return [
        'gender' => [
            'female' => 'Female',
            'male' => 'Male',
            'non_binary' => 'Non-binary',
            'prefer_not_to_say' => 'Prefer not to say',
        ],
        'qualification' => [
            'higher_secondary' => 'Higher Secondary (12th / PUC)',
            'diploma' => 'Diploma',
            'bachelors' => "Bachelor's Degree",
            'masters' => "Master's Degree",
            'equivalent' => 'Equivalent Qualification',
        ],
        'course' => [
            'btech_cse' => 'B.Tech - Computer Science & Engineering',
            'btech_ece' => 'B.Tech - Electronics & Communication',
            'bsc_ds' => 'B.Sc - Data Science & Applied Statistics',
            'bba_ba' => 'BBA - Business Analytics',
            'mtech_ai' => 'M.Tech - Artificial Intelligence',
            'mba_gen' => 'MBA - General Management',
        ],
        'category' => [
            'general_merit' => 'General Merit',
            'scholarship' => 'Merit Scholarship / Financial Aid',
            'management' => 'Management Quota',
            'lateral_entry' => 'Lateral Entry',
            'international' => 'International / NRI',
        ],
    ];
}

/**
 * Normalizes and trims incoming POST fields.
 *
 * @param array<string, mixed> $post
 * @return array<string, string>
 */
function sanitizeRegistrationInput(array $post): array
{
    $fields = [
        'full_name',
        'dob',
        'gender',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'pin_code',
        'institution_name',
        'qualification',
        'passing_year',
        'score',
        'course',
        'category',
        'remarks',
    ];

    $clean = [];
    foreach ($fields as $field) {
        $raw = $post[$field] ?? '';
        $value = is_string($raw) ? trim($raw) : '';
        if ($field !== 'remarks' && $field !== 'address') {
            $value = preg_replace('/\s+/', ' ', $value) ?? $value;
        }
        $clean[$field] = $value;
    }

    return $clean;
}

/**
 * Validates sanitized registration data on the server.
 *
 * @param array<string, string> $data
 * @return array<string, string> Field-keyed error messages.
 */
function validateRegistrationData(array $data): array
{
    $errors = [];
    $options = getRegistrationOptions();

    // 1. Personal Information
    if ($data['full_name'] === '') {
        $errors['full_name'] = 'Full name is required.';
    } elseif (strLenUtf8($data['full_name']) < 2 || strLenUtf8($data['full_name']) > 100) {
        $errors['full_name'] = 'Full name must be between 2 and 100 characters.';
    } elseif (!preg_match("/^[\p{L}\s.'-]+$/u", $data['full_name'])) {
        $errors['full_name'] = 'Full name may only contain letters, spaces, periods, hyphens, and apostrophes.';
    }

    if ($data['dob'] === '') {
        $errors['dob'] = 'Date of birth is required.';
    } else {
        $dob = DateTimeImmutable::createFromFormat('Y-m-d', $data['dob']);
        $dobErrors = DateTimeImmutable::getLastErrors();
        $hasParseErrors = is_array($dobErrors) && ($dobErrors['warning_count'] > 0 || $dobErrors['error_count'] > 0);

        if (!$dob || $hasParseErrors || $dob->format('Y-m-d') !== $data['dob']) {
            $errors['dob'] = 'Please enter a valid date of birth.';
        } else {
            $today = new DateTimeImmutable('today');
            $age = $dob->diff($today)->y;
            if ($dob >= $today) {
                $errors['dob'] = 'Date of birth must be in the past.';
            } elseif ($age < 15 || $age > 100) {
                $errors['dob'] = 'Applicant age must be between 15 and 100 years.';
            }
        }
    }

    if ($data['gender'] === '') {
        $errors['gender'] = 'Please select a gender option.';
    } elseif (!array_key_exists($data['gender'], $options['gender'])) {
        $errors['gender'] = 'Selected gender option is invalid.';
    }

    if ($data['email'] === '') {
        $errors['email'] = 'Email address is required.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if ($data['phone'] === '') {
        $errors['phone'] = 'Phone number is required.';
    } else {
        $digitsOnly = preg_replace('/[\s\-()+]/', '', $data['phone']) ?? '';
        if (!preg_match('/^\d{10,15}$/', $digitsOnly)) {
            $errors['phone'] = 'Please enter a valid phone number (10 to 15 digits).';
        }
    }

    // 2. Address Information
    if ($data['address'] === '') {
        $errors['address'] = 'Street address is required.';
    } elseif (strLenUtf8($data['address']) < 5 || strLenUtf8($data['address']) > 250) {
        $errors['address'] = 'Address must be between 5 and 250 characters.';
    }

    if ($data['city'] === '') {
        $errors['city'] = 'City is required.';
    } elseif (strLenUtf8($data['city']) < 2 || strLenUtf8($data['city']) > 80) {
        $errors['city'] = 'City must be between 2 and 80 characters.';
    }

    if ($data['state'] === '') {
        $errors['state'] = 'State is required.';
    } elseif (strLenUtf8($data['state']) < 2 || strLenUtf8($data['state']) > 80) {
        $errors['state'] = 'State must be between 2 and 80 characters.';
    }

    if ($data['pin_code'] === '') {
        $errors['pin_code'] = 'PIN code is required.';
    } elseif (!preg_match('/^\d{6}$/', $data['pin_code'])) {
        $errors['pin_code'] = 'PIN code must be exactly 6 digits.';
    }

    // 3. Academic Information
    if ($data['institution_name'] === '') {
        $errors['institution_name'] = 'Institution name is required.';
    } elseif (strLenUtf8($data['institution_name']) < 2 || strLenUtf8($data['institution_name']) > 150) {
        $errors['institution_name'] = 'Institution name must be between 2 and 150 characters.';
    }

    if ($data['qualification'] === '') {
        $errors['qualification'] = 'Please select your previous qualification.';
    } elseif (!array_key_exists($data['qualification'], $options['qualification'])) {
        $errors['qualification'] = 'Selected qualification is invalid.';
    }

    $maxYear = (int) date('Y') + 1;
    if ($data['passing_year'] === '') {
        $errors['passing_year'] = 'Year of passing is required.';
    } elseif (!preg_match('/^\d{4}$/', $data['passing_year'])) {
        $errors['passing_year'] = 'Year of passing must be a 4-digit year.';
    } else {
        $yearInt = (int) $data['passing_year'];
        if ($yearInt < 1970 || $yearInt > $maxYear) {
            $errors['passing_year'] = "Year of passing must be between 1970 and {$maxYear}.";
        }
    }

    if ($data['score'] === '') {
        $errors['score'] = 'Percentage or CGPA is required.';
    } else {
        $normalizedScore = str_replace('%', '', trim($data['score']));
        if (!is_numeric($normalizedScore)) {
            $errors['score'] = 'Enter a valid numeric percentage (0–100) or CGPA (0–10).';
        } else {
            $scoreVal = (float) $normalizedScore;
            if ($scoreVal <= 0 || $scoreVal > 100) {
                $errors['score'] = 'Score must be greater than 0 and at most 100.';
            }
        }
    }

    // 4. Application Information
    if ($data['course'] === '') {
        $errors['course'] = 'Please select a course to apply for.';
    } elseif (!array_key_exists($data['course'], $options['course'])) {
        $errors['course'] = 'Selected course is invalid.';
    }

    if ($data['category'] === '') {
        $errors['category'] = 'Please select an application category.';
    } elseif (!array_key_exists($data['category'], $options['category'])) {
        $errors['category'] = 'Selected application category is invalid.';
    }

    if (strLenUtf8($data['remarks']) > 500) {
        $errors['remarks'] = 'Additional remarks must not exceed 500 characters.';
    }

    return $errors;
}

/**
 * Generates a unique, human-readable application reference number.
 */
function generateReferenceNumber(): string
{
    $year = date('Y');
    $code = strtoupper(bin2hex(random_bytes(3)));
    return "AU-{$year}-{$code}";
}
