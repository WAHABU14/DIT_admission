<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool
{
    $submitted = $_POST['csrf_token'] ?? '';

    return is_string($submitted)
        && $submitted !== ''
        && hash_equals($_SESSION['csrf_token'] ?? '', $submitted);
}

function flash_set(string $key, mixed $value): void
{
    $_SESSION['flash'][$key] = $value;
}

function flash_get(string $key, mixed $default = null): mixed
{
    if (!isset($_SESSION['flash'][$key])) {
        return $default;
    }

    $value = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);

    return $value;
}

function remember_form(array $old, array $errors): void
{
    $_SESSION['old_input'] = $old;
    $_SESSION['form_errors'] = $errors;
}

function pull_old_input(): array
{
    $old = $_SESSION['old_input'] ?? [];
    unset($_SESSION['old_input']);

    return is_array($old) ? $old : [];
}

function pull_form_errors(): array
{
    $errors = $_SESSION['form_errors'] ?? [];
    unset($_SESSION['form_errors']);

    return is_array($errors) ? $errors : [];
}

function is_admin(): bool
{
    return !empty($_SESSION['admin_logged_in']);
}

function require_admin(): void
{
    if (!is_admin()) {
        flash_set('login_error', 'Please sign in to open the applications dashboard.');
        redirect('login.php');
    }
}

function programmes(): array
{
    return [
        'Certificate programmes' => [
            'Certificate in Computer Studies',
            'Certificate in Electrical and Electronics Engineering',
            'Certificate in Information Technology',
        ],
        'Diploma programmes' => [
            'Diploma in Accountancy',
            'Diploma in Business Administration',
            'Diploma in Civil Engineering',
            'Diploma in Computer Studies',
            'Diploma in Electrical and Electronics Engineering',
            'Diploma in Information Technology',
            'Diploma in Laboratory Science and Technology',
            'Diploma in Mechanical Engineering',
        ],
        'Degree programmes' => [
            'Bachelor of Engineering in Civil Engineering',
            'Bachelor of Engineering in Electrical and Electronics Engineering',
            'Bachelor of Engineering in Mechanical Engineering',
            'Bachelor of Science in Computer Science',
            'Bachelor of Science in Information Technology',
        ],
    ];
}

function programme_list(): array
{
    return array_merge(...array_values(programmes()));
}

function region_list(): array
{
    return [
        'Arusha', 'Dar es Salaam', 'Dodoma', 'Geita', 'Iringa', 'Kagera',
        'Katavi', 'Kigoma', 'Kilimanjaro', 'Lindi', 'Manyara', 'Mara',
        'Mbeya', 'Morogoro', 'Mtwara', 'Mwanza', 'Njombe', 'Pemba North',
        'Pemba South', 'Pwani', 'Rukwa', 'Ruvuma', 'Shinyanga', 'Simiyu',
        'Singida', 'Songwe', 'Tabora', 'Tanga', 'Unguja North',
        'Unguja South', 'Zanzibar Urban/West',
    ];
}

function status_badge_class(string $status): string
{
    return match ($status) {
        'Under Review' => 'status-review',
        'Accepted' => 'status-accepted',
        'Rejected' => 'status-rejected',
        default => 'status-pending',
    };
}

function initials(string $firstName, string $lastName): string
{
    return strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1));
}

function format_date(?string $date, string $format = 'd M Y'): string
{
    if (!$date) {
        return '—';
    }

    $timestamp = strtotime($date);

    return $timestamp ? date($format, $timestamp) : '—';
}

function application_photo_url(?string $path): ?string
{
    if (!$path || !str_starts_with($path, UPLOAD_URL . '/')) {
        return null;
    }

    return is_file(dirname(__DIR__) . '/' . $path) ? $path : null;
}

function admission_intake_year(): int
{
    return (int) date('Y') + ((int) date('n') >= 9 ? 1 : 0);
}

function academic_year(): string
{
    $start = admission_intake_year();

    return $start . '/' . ($start + 1);
}
