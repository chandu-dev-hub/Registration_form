<?php
/**
 * InternPulse - Core Session, Security & Helper Bootstrap
 * VTU BCSL504 Web Technology Lab (Chandrashekhar P Pujari - 1MV25CS405)
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

if (!isset($_SESSION['internpulse']) || !is_array($_SESSION['internpulse'])) {
    $_SESSION['internpulse'] = [
        'step1_completed'  => false,
        'submitted'        => false,
        'reference_number' => '',
        'submitted_at'     => '',
        'personal'         => [],
        'academic'         => [],
    ];
}

const INTERNPULSE_GENDERS = [
    'Male',
    'Female',
    'Non-Binary',
    'Prefer not to say',
];

const INTERNPULSE_TRACKS = [
    'Full-Stack Web Development (HTML, CSS, JS, PHP, MySQL)',
    'Python Software & Backend Engineering',
    'Artificial Intelligence & Machine Learning (AI/ML)',
    'Java Application & Database Systems',
    'Computer Networks & Operating Systems Track',
    'Data Analytics & SQL Engineering',
];

const INTERNPULSE_QUALIFICATIONS = [
    'B.E. / B.Tech Computer Science & Engineering (Pursuing)',
    'Diploma in Computer Science / Engineering',
    'B.E. / B.Tech Information Science / AI & ML',
    'BCA / MCA (Computer Applications)',
    'Bachelor\'s Degree (B.Sc CS / IT)',
];

const INTERNPULSE_UPLOAD_MAX_BYTES = 2097152; // 2 MB
const INTERNPULSE_UPLOAD_DIR = __DIR__ . '/../uploads';

function e(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function get_csrf_token(): string
{
    if (empty($_SESSION['internpulse_csrf'])) {
        $_SESSION['internpulse_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['internpulse_csrf'];
}

function verify_csrf_token(?string $token): bool
{
    if (empty($token) || empty($_SESSION['internpulse_csrf'])) {
        return false;
    }
    return hash_equals($_SESSION['internpulse_csrf'], $token);
}

function set_flash(string $type, string $message): void
{
    $_SESSION['internpulse_flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

function consume_flash(): ?array
{
    if (!empty($_SESSION['internpulse_flash'])) {
        $flash = $_SESSION['internpulse_flash'];
        unset($_SESSION['internpulse_flash']);
        return $flash;
    }
    return null;
}

function require_step1(): void
{
    if (empty($_SESSION['internpulse']['step1_completed'])) {
        set_flash('warning', 'Complete Step 1 (Candidate Personal Details) before choosing an internship track.');
        header('Location: personal-details.php');
        exit;
    }
}

function require_submitted(): void
{
    if (empty($_SESSION['internpulse']['submitted'])) {
        if (empty($_SESSION['internpulse']['step1_completed'])) {
            set_flash('warning', 'Please begin your internship registration from Step 1.');
            header('Location: personal-details.php');
        } else {
            set_flash('warning', 'Complete and submit Step 2 (Academic & Internship Details) first.');
            header('Location: academic-details.php');
        }
        exit;
    }
}

function generate_reference_number(): string
{
    return 'IP-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3))) . '-' . random_int(100, 999);
}

function format_bytes(int $bytes): string
{
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    }
    return number_format(max(1, $bytes / 1024), 1) . ' KB';
}

function reset_internpulse_session(): void
{
    $oldFile = $_SESSION['internpulse']['academic']['saved_filename'] ?? '';
    if ($oldFile !== '') {
        $path = INTERNPULSE_UPLOAD_DIR . '/' . basename($oldFile);
        if (is_file($path)) {
            @unlink($path);
        }
    }

    $_SESSION['internpulse'] = [
        'step1_completed'  => false,
        'submitted'        => false,
        'reference_number' => '',
        'submitted_at'     => '',
        'personal'         => [],
        'academic'         => [],
    ];
    unset($_SESSION['internpulse_csrf']);
}
