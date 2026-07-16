<?php
/**
 * Güvenlik Yardımcı Fonksiyonları
 */

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

/**
 * CSRF Token oluştur/al
 */
function get_csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * CSRF Token doğrula
 */
function verify_csrf_token(string $token): bool
{
    return hash_equals($_SESSION['csrf_token'] ?? '', $token);
}


function safe_output(mixed $data): string
{
    return htmlspecialchars((string)$data, ENT_QUOTES, 'UTF-8');
}

function safe_error(string $message): string
{
    error_log('[Haber Sitesi] ' . $message);
    return 'İşlem gerçekleştirilirken bir hata oluştu. Lütfen daha sonra tekrar deneyin.';
}

function validate_uploaded_image(array $file, int $maxSizeBytes = 2097152): array
{
    $errors = [];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

    if (empty($file['tmp_name'])) {
        return ['success' => false, 'error' => 'Dosya seçilmedi'];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Dosya yükleme hatası: ' . $file['error']];
    }

    if ($file['size'] > $maxSizeBytes) {
        return ['success' => false, 'error' => 'Dosya boyutu ' . ($maxSizeBytes / 1024 / 1024) . ' MB\'den fazla olamaz'];
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $allowedExtensions, true)) {
        return ['success' => false, 'error' => 'Geçersiz dosya türü. İzin verilen türler: ' . implode(', ', $allowedExtensions)];
    }

    $mime = mime_content_type($file['tmp_name']);
    if (!in_array($mime, $allowedMimes, true)) {
        return ['success' => false, 'error' => 'Dosya gerçek bir görüntü dosyası değil'];
    }

    $filename = time() . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
    $uploadDir = __DIR__ . '/../assets/images/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $uploadPath = $uploadDir . $filename;

    if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
        return ['success' => false, 'error' => 'Dosya kaydedilemedi'];
    }

    return ['success' => true, 'filename' => $filename];
}

function sanitize_input(string $input): string
{
    return trim(strip_tags($input));
}
?>
