<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

/** Escape output against XSS */
function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Generate URL relative to BASE_URL */
function url(string $path = ''): string {
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

/** CSRF Token helpers */
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token): bool {
    return is_string($token) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/** Flash messages */
function set_flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array {
    if (!isset($_SESSION['flash'])) return null;
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/** Cached Site Settings */
function get_settings(): array {
    static $settings = null;
    if ($settings === null) {
        $stmt = getDB()->query('SELECT setting_key, setting_value FROM site_settings');
        $settings = [];
        foreach ($stmt->fetchAll() as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
    }
    return $settings;
}

function setting(string $key, string $default = ''): string {
    $settings = get_settings();
    return $settings[$key] ?? $default;
}

/** URL-friendly slug */
function slugify(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-') ?: 'item-' . time();
}

/** Format Nepali Rupees */
function format_npr(float|string $amount): string {
    return 'NPR ' . number_format((float)$amount, 0);
}

/** Secure Image Upload */
function upload_image(array $file, string $subDir): array {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['error' => 'Upload failed with error code ' . $file['error']];
    }
    if ($file['size'] > 3 * 1024 * 1024) {
        return ['error' => 'Image must be smaller than 3MB.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    if (!isset($allowed[$mime])) {
        return ['error' => 'Only JPG, PNG, and WebP images are allowed.'];
    }

    $targetDir = UPLOAD_PATH . '/' . trim($subDir, '/');
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $filename = bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
    $destination = $targetDir . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return ['error' => 'Failed to save uploaded image.'];
    }
    return ['path' => 'uploads/' . trim($subDir, '/') . '/' . $filename];
}

/** Delete uploaded file safely */
function delete_uploaded_file(?string $relativePath): void {
    if (!$relativePath || !str_starts_with($relativePath, 'uploads/')) return;
    $fullPath = realpath(ROOT_PATH . '/' . $relativePath);
    $uploadsReal = realpath(UPLOAD_PATH);
    if ($fullPath && $uploadsReal && str_starts_with($fullPath, $uploadsReal) && is_file($fullPath)) {
        unlink($fullPath);
    }
}

/** Track real page visit (privacy-safe salted daily hash) */
function track_page_view(string $pagePath, ?int $productId = null): void {
    try {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $visitorHash = hash('sha256', $ip . $ua . date('Y-m-d'));
        $stmt = getDB()->prepare(
            'INSERT INTO page_views (page_path, product_id, visitor_hash) VALUES (?, ?, ?)'
        );
        $stmt->execute([$pagePath, $productId, $visitorHash]);
    } catch (Throwable $e) {
        // Non-blocking analytics
    }
}

/** Admin Authentication Guard */
function require_admin(): void {
    if (empty($_SESSION['admin_id'])) {
        header('Location: ' . url('admin/login.php'));
        exit;
    }
}