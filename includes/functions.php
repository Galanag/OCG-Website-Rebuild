<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

function e(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_url(): string {
    $configured = getenv('OCG_SITE_URL') ?: getenv('OCG_PUBLIC_URL');
    if ($configured) {
        return rtrim($configured, '/');
    }

    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);
    $scheme = $https ? 'https' : 'http';
    $host = (string)($_SERVER['HTTP_HOST'] ?? 'localhost');
    $scriptDirectory = str_replace('\\', '/', dirname((string)($_SERVER['SCRIPT_NAME'] ?? '/index.php')));
    $scriptDirectory = rtrim($scriptDirectory, '/');
    if ($scriptDirectory === '.' || $scriptDirectory === '/') {
        $scriptDirectory = '';
    }

    return $scheme . '://' . $host . $scriptDirectory;
}

function asset_url(string $path): string {
    return rtrim(base_url(), '/') . '/assets/' . ltrim($path, '/');
}

function storage_path(string $path = ''): string {
    return dirname(__DIR__) . '/storage/' . ltrim($path, '/');
}

function storage_is_writable(?string $path = null): bool {
    $path = $path ?: storage_path();
    return is_dir($path) && is_writable($path);
}
function set_flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function get_flash(): ?array {
    if (empty($_SESSION['flash'])) return null;
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return is_array($flash) ? $flash : null;
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return (string)$_SESSION['csrf_token'];
}
function verify_csrf(): bool {
    $sent = (string)($_POST['csrf_token'] ?? '');
    return $sent !== '' && !empty($_SESSION['csrf_token']) && hash_equals((string)$_SESSION['csrf_token'], $sent);
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}
function safe_mail(string $subject, string $body, ?string $replyTo = null): bool {
    $to = SITE_EMAIL;
    $host = preg_replace('/[^a-zA-Z0-9.-]/', '', (string)($_SERVER['HTTP_HOST'] ?? 'localhost')) ?: 'localhost';
    $from = filter_var(MAIL_FROM, FILTER_VALIDATE_EMAIL) ? MAIL_FROM : 'website@' . $host;
    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'From: OCG Website <' . $from . '>',
    ];
    if ($replyTo && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
        $headers[] = 'Reply-To: ' . $replyTo;
    }
    return @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, implode("\r\n", $headers));
}
function clean_line(string $value, int $max = 200): string {
    $value = trim(preg_replace('/[\r\n\t]+/', ' ', $value) ?? '');
    return function_exists('mb_substr') ? mb_substr($value, 0, $max) : substr($value, 0, $max);
}
function clean_message(string $value, int $max = 4000): string {
    $value = trim(str_replace("\0", '', $value));
    return function_exists('mb_substr') ? mb_substr($value, 0, $max) : substr($value, 0, $max);
}
function current_file(): string {
    return basename((string)($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
}
function nav_is_active(array $files): bool {
    return in_array(current_file(), $files, true);
}
function image_url(string $path): string {
    $path = ltrim($path, '/');
    // Prefer local downloaded asset when available to avoid external TLS/availability issues.
    // Check legacy folder first (for migrated WP images with sanitized paths)
    $local = dirname(__DIR__) . '/assets/img/legacy/' . str_replace(['/', '\\'], '-', $path);
    if (is_file($local)) {
        return rtrim(base_url(), '/') . '/assets/img/legacy/' . rawurlencode(basename($local));
    }
    // Check main assets/img folder
    $localMain = dirname(__DIR__) . '/assets/img/' . $path;
    if (is_file($localMain)) {
        return rtrim(base_url(), '/') . '/assets/img/' . rawurlencode(basename($localMain));
    }
    $legacyHostFiles = [
        'Walabu-Kegna.jpg',
        'photo_2025-12-17_14-55-02-1024x768.webp',
        'waliso-.webp',
        'walmal-1024x576.webp',
    ];
    $file = basename($path);
    $host = in_array($file, $legacyHostFiles, true) ? 'https://ocg.ijadevelopers.com' : 'https://ocg.gov.et';
    return $host . '/wp-content/uploads/2025/' . $path;
}
function render_flash(): void {
    $flash = get_flash();
    if (!$flash) return;
    $class = ($flash['type'] ?? '') === 'success' ? 'notice notice-success' : 'notice notice-error';
    echo '<div class="notice-wrap container"><div class="' . e($class) . '" role="status">' . e($flash['message'] ?? '') . '</div></div>';
}

if (!function_exists('wp_kses_post')) {
    function wp_kses_post($data) {
        return strip_tags((string) $data, '<p><br><strong><b><em><i><u><s><ul><ol><li><blockquote><h2><h3><h4><h5><h6><a><table><thead><tbody><tr><th><td><span><div><figure><figcaption><img><hr>');
    }
}

require_once __DIR__ . '/api.php';
require_once __DIR__ . '/components.php';
require_once __DIR__ . '/corporate.php';
