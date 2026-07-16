<?php
require_once __DIR__ . '/../auth.php';

$id = intval($_GET['id'] ?? 0);
$csrf_token = $_GET['csrf_token'] ?? '';

if ($id <= 0 || !verify_csrf_token($csrf_token)) {
    set_flash('error', 'Güvenlik doğrulaması başarısız.');
    header('Location: ' . SITE_BASE_URL . '/admin/kategoriler');
    exit;
}

$stmt = $conn->prepare("DELETE FROM kategoriler WHERE id = ?");
if ($stmt) {
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        set_flash('success', 'Kategori başarıyla silindi.');
    } else {
        set_flash('error', 'Kategori silinemedi.');
    }
} else {
    set_flash('error', 'Silme işlemi hazırlanamadı.');
}

header('Location: ' . SITE_BASE_URL . '/admin/kategoriler');
?>
