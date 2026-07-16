<?php
require_once __DIR__ . '/../auth.php';

$id = intval($_GET['id'] ?? 0);
$csrf_token = $_GET['csrf_token'] ?? '';

if ($id <= 0 || !verify_csrf_token($csrf_token)) {
    set_flash('error', 'Güvenlik doğrulaması başarısız.');
    header('Location: ' . SITE_BASE_URL . '/admin/haberler');
    exit;
}

$stmt = $conn->prepare("DELETE FROM haberler WHERE id = ?");
if ($stmt) {
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        set_flash('success', 'Haber başarıyla silindi.');
    } else {
        set_flash('error', 'Haber silinemedi.');
    }
} else {
    set_flash('error', 'Silme işlemi hazırlanamadı.');
}

header('Location: ' . SITE_BASE_URL . '/admin/haberler');
?>
