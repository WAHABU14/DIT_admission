<?php
declare(strict_types=1);

require __DIR__ . '/config.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    redirect('index.php');
}

$fields = [
    'first_name', 'middle_name', 'last_name', 'gender', 'date_of_birth',
    'nationality', 'national_id', 'email', 'phone', 'region', 'district',
    'postal_address', 'programme', 'entry_level', 'study_mode',
    'previous_school', 'qualification', 'graduation_year', 'index_number',
    'guardian_name', 'guardian_relationship', 'guardian_phone',
    'guardian_occupation', 'motivation',
];

$old = [];

foreach ($fields as $field) {
    $old[$field] = trim((string) ($_POST[$field] ?? ''));
}

$old['declaration'] = isset($_POST['declaration']) ? '1' : '';

if (!verify_csrf()) {
    remember_form($old, ['general' => 'Your session expired. Please review the form and submit it again.']);
    redirect('index.php#apply');
}

$errors = [];

$textLength = static function (string $value): int {
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
};

$checkText = static function (string $field, string $label, int $max, bool $required) use (&$errors, $old, $textLength): void {
    $value = $old[$field];

    if ($required && $value === '') {
        $errors[$field] = $label . ' is required.';
        return;
    }

    if ($value !== '' && $textLength($value) > $max) {
        $errors[$field] = $label . ' must be ' . $max . ' characters or fewer.';
    }
};

$checkName = static function (string $field, string $label, int $max, bool $required) use (&$errors, $old, $textLength): void {
    $value = $old[$field];

    if ($required && $value === '') {
        $errors[$field] = $label . ' is required.';
        return;
    }

    if ($value === '') {
        return;
    }

    if ($textLength($value) < 2 || $textLength($value) > $max) {
        $errors[$field] = $label . ' must be between 2 and ' . $max . ' characters.';
        return;
    }

    if (!preg_match("/^[\p{L}][\p{L}\s'.-]*$/u", $value)) {
        $errors[$field] = $label . ' can only contain letters, spaces, apostrophes, hyphens and full stops.';
    }
};

$checkPhone = static function (string $field, string $label, bool $required) use (&$errors, $old): void {
    $value = $old[$field];

    if ($required && $value === '') {
        $errors[$field] = $label . ' is required.';
        return;
    }

    if ($value === '') {
        return;
    }

    $digits = preg_replace('/\D/', '', $value) ?? '';

    if (!preg_match('/^\+?[0-9][0-9\s()-]{8,24}$/', $value) || strlen($digits) < 9 || strlen($digits) > 15) {
        $errors[$field] = 'Enter a valid phone number (9–15 digits).';
    }
};

$checkName('first_name', 'First name', 80, true);
$checkName('middle_name', 'Middle name', 80, false);
$checkName('last_name', 'Surname', 80, true);

if (!in_array($old['gender'], ['Male', 'Female'], true)) {
    $errors['gender'] = 'Select a valid gender.';
}

$dateOfBirth = DateTimeImmutable::createFromFormat('!Y-m-d', $old['date_of_birth']);
$today = new DateTimeImmutable('today');

if (!$dateOfBirth || $dateOfBirth->format('Y-m-d') !== $old['date_of_birth']) {
    $errors['date_of_birth'] = 'Enter a valid date of birth.';
} else {
    $age = $dateOfBirth->diff($today)->y;

    if ($age < 15 || $age > 80) {
        $errors['date_of_birth'] = 'Applicants must be between 15 and 80 years old.';
    }
}

$checkText('nationality', 'Nationality', 80, true);
$checkText('national_id', 'National ID', 50, false);

if ($old['email'] === '') {
    $errors['email'] = 'Email address is required.';
} elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || $textLength($old['email']) > 150) {
    $errors['email'] = 'Enter a valid email address.';
}

$checkPhone('phone', 'Mobile number', true);

if (!in_array($old['region'], region_list(), true)) {
    $errors['region'] = 'Select a valid region.';
}

$checkText('district', 'District', 80, true);
$checkText('postal_address', 'Postal address', 255, false);

if (!in_array($old['programme'], programme_list(), true)) {
    $errors['programme'] = 'Select a valid programme.';
}

if (!in_array($old['entry_level'], ['Certificate', 'Diploma', 'Degree'], true)) {
    $errors['entry_level'] = 'Select a valid entry level.';
}

if (!in_array($old['study_mode'], ['Full-time', 'Evening', 'Weekend'], true)) {
    $errors['study_mode'] = 'Select a valid study mode.';
}

$checkText('previous_school', 'Previous school', 180, true);

if (!in_array($old['qualification'], ['CSEE', 'ACSEE', 'Diploma', 'Other'], true)) {
    $errors['qualification'] = 'Select a valid qualification.';
}

$graduationYear = filter_var($old['graduation_year'], FILTER_VALIDATE_INT);
$currentYear = (int) date('Y');

if ($graduationYear === false || $graduationYear < 1990 || $graduationYear > $currentYear) {
    $errors['graduation_year'] = 'Enter a completion year between 1990 and ' . $currentYear . '.';
}

$checkText('index_number', 'Index number', 50, false);
$checkName('guardian_name', 'Guardian name', 150, true);

if (!in_array($old['guardian_relationship'], ['Parent', 'Father', 'Mother', 'Sibling', 'Sponsor', 'Other'], true)) {
    $errors['guardian_relationship'] = 'Select a valid relationship.';
}

$checkPhone('guardian_phone', 'Guardian phone number', true);
$checkText('guardian_occupation', 'Guardian occupation', 100, false);
$checkText('motivation', 'Motivation', 1200, false);

if ($old['declaration'] !== '1') {
    $errors['declaration'] = 'You must confirm the declaration before submitting.';
}

$photo = $_FILES['photo'] ?? null;
$photoExtension = null;

if (is_array($photo) && ($photo['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
    if ($photo['error'] !== UPLOAD_ERR_OK) {
        $errors['photo'] = match ($photo['error']) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'The photo is too large. Choose an image under 2 MB.',
            UPLOAD_ERR_PARTIAL => 'The photo upload did not complete. Please try again.',
            default => 'The photo could not be uploaded. Please try again.',
        };
    } elseif (($photo['size'] ?? 0) <= 0 || ($photo['size'] ?? 0) > MAX_PHOTO_BYTES) {
        $errors['photo'] = 'The photo must be 2 MB or smaller.';
    } elseif (!is_uploaded_file((string) ($photo['tmp_name'] ?? ''))) {
        $errors['photo'] = 'The photo upload is invalid. Please try again.';
    } else {
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file((string) $photo['tmp_name']);
        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($allowedTypes[$mime])) {
            $errors['photo'] = 'The photo must be a JPG, PNG or WebP image.';
        } elseif (@getimagesize((string) $photo['tmp_name']) === false) {
            $errors['photo'] = 'The selected file is not a valid image.';
        } else {
            $photoExtension = $allowedTypes[$mime];
        }
    }
}

if ($errors) {
    remember_form($old, $errors);
    redirect('index.php#apply');
}

$newPhotoPath = null;

if ($photoExtension !== null) {
    if (!is_dir(UPLOAD_DIR) && !mkdir(UPLOAD_DIR, 0775, true) && !is_dir(UPLOAD_DIR)) {
        remember_form($old, ['general' => 'The upload folder is not writable. Check the uploads/photos folder permissions.']);
        redirect('index.php#apply');
    }

    $fileName = bin2hex(random_bytes(16)) . '.' . $photoExtension;
    $destination = UPLOAD_DIR . '/' . $fileName;

    if (!move_uploaded_file((string) $photo['tmp_name'], $destination)) {
        remember_form($old, ['general' => 'Your photo could not be saved. Please try again.']);
        redirect('index.php#apply');
    }

    $newPhotoPath = UPLOAD_URL . '/' . $fileName;
}

try {
    $pdo = db();
    $pdo->beginTransaction();

    $sql = 'INSERT INTO applications (
                first_name, middle_name, last_name, gender, date_of_birth,
                nationality, national_id, email, phone, region, district,
                postal_address, programme, entry_level, study_mode,
                previous_school, qualification, graduation_year, index_number,
                guardian_name, guardian_relationship, guardian_phone,
                guardian_occupation, motivation, photo_path, declaration
            ) VALUES (
                :first_name, :middle_name, :last_name, :gender, :date_of_birth,
                :nationality, :national_id, :email, :phone, :region, :district,
                :postal_address, :programme, :entry_level, :study_mode,
                :previous_school, :qualification, :graduation_year, :index_number,
                :guardian_name, :guardian_relationship, :guardian_phone,
                :guardian_occupation, :motivation, :photo_path, :declaration
            )';

    if (DB_DRIVER === 'pgsql') {
        $sql .= ' RETURNING id';
    }

    $statement = $pdo->prepare($sql);
    $statement->execute([
        ':first_name' => $old['first_name'],
        ':middle_name' => $old['middle_name'] !== '' ? $old['middle_name'] : null,
        ':last_name' => $old['last_name'],
        ':gender' => $old['gender'],
        ':date_of_birth' => $old['date_of_birth'],
        ':nationality' => $old['nationality'],
        ':national_id' => $old['national_id'] !== '' ? $old['national_id'] : null,
        ':email' => $old['email'],
        ':phone' => $old['phone'],
        ':region' => $old['region'],
        ':district' => $old['district'],
        ':postal_address' => $old['postal_address'] !== '' ? $old['postal_address'] : null,
        ':programme' => $old['programme'],
        ':entry_level' => $old['entry_level'],
        ':study_mode' => $old['study_mode'],
        ':previous_school' => $old['previous_school'],
        ':qualification' => $old['qualification'],
        ':graduation_year' => $graduationYear,
        ':index_number' => $old['index_number'] !== '' ? $old['index_number'] : null,
        ':guardian_name' => $old['guardian_name'],
        ':guardian_relationship' => $old['guardian_relationship'],
        ':guardian_phone' => $old['guardian_phone'],
        ':guardian_occupation' => $old['guardian_occupation'] !== '' ? $old['guardian_occupation'] : null,
        ':motivation' => $old['motivation'] !== '' ? $old['motivation'] : null,
        ':photo_path' => $newPhotoPath,
        ':declaration' => true,
    ]);

    $applicationId = DB_DRIVER === 'pgsql'
        ? (int) $statement->fetchColumn()
        : (int) $pdo->lastInsertId();
    $applicationNumber = 'DIT-' . admission_intake_year() . '-' . str_pad((string) $applicationId, 5, '0', STR_PAD_LEFT);

    $update = $pdo->prepare('UPDATE applications SET application_number = :number WHERE id = :id');
    $update->execute([
        ':number' => $applicationNumber,
        ':id' => $applicationId,
    ]);

    $pdo->commit();

    unset($_SESSION['csrf_token']);
    $_SESSION['last_application_id'] = $applicationId;

    redirect('success.php');
} catch (Throwable $exception) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    if ($newPhotoPath !== null && is_file(__DIR__ . '/' . $newPhotoPath)) {
        @unlink(__DIR__ . '/' . $newPhotoPath);
    }

    error_log('DIT application submission failed: ' . $exception->getMessage());
    remember_form($old, ['general' => 'We could not save your application right now. Please try again in a moment.']);
    redirect('index.php#apply');
}
