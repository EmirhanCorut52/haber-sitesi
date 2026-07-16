<?php
require_once __DIR__ . '/../auth.php';

$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT id, tanim FROM kategoriler WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$kategori = $stmt->get_result()->fetch_assoc();

if (!$kategori) {
    http_response_code(404);
    header('Location: ' . SITE_BASE_URL . '/admin/kategoriler');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hata = '';

    $csrf_token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($csrf_token)) {
        $hata = 'Güvenlik doğrulaması başarısız. Lütfen sayfayı yenileyip tekrar deneyin.';
    } else {
        $tanim = sanitize_input($_POST['tanim'] ?? '');

        if (empty($tanim)) {
            $hata = 'Lütfen kategori tanımını girin!';
        } else {
            $stmt = $conn->prepare("UPDATE kategoriler SET tanim = ? WHERE id = ?");
            if (!$stmt) {
                $hata = safe_error('Kategori güncelleme hazırlanamadı: ' . $conn->error);
            } elseif (!$stmt->bind_param("si", $tanim, $id)) {
                $hata = safe_error('Kategori güncelleme parametreleri bağlanamadı.');
            } elseif (!$stmt->execute()) {
                $hata = safe_error('Kategori güncellenemedi: ' . $stmt->error);
            } else {
                set_flash('success', 'Kategori başarıyla güncellendi.');
                header('Location: ' . SITE_BASE_URL . '/admin/kategoriler');
                exit;
            }
        }
    }
}

$csrf_token = get_csrf_token();

ob_start();
?>

<div class="row">
    <div class="col-lg-6 mx-auto">
        <div class="card">
            <div class="card-header bg-light border-bottom">
                <h3 class="card-title mb-0">Kategori Düzenle</h3>
            </div>
            <form method="post">
                <div class="card-body">
                    <?php if (!empty($hata)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= safe_output($hata) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    <input type="hidden" name="csrf_token" value="<?= safe_output($csrf_token) ?>">
                    
                    <div class="mb-3">
                        <label for="tanim" class="form-label">Kategori Adı</label>
                        <input type="text" id="tanim" name="tanim" class="form-control" required
                               value="<?= safe_output($kategori['tanim']) ?>" placeholder="Kategori adını yazınız">
                    </div>
                </div>
                <div class="card-footer bg-light border-top text-end">
                    <a href="<?= SITE_BASE_URL ?>/admin/kategoriler/" class="btn btn-secondary">Vazgeç</a>
                    <button type="submit" class="btn btn-primary">Güncelle</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$pageContent = ob_get_clean();
$pageTitle = 'Kategori Düzenle';

include __DIR__ . '/../includes/admin_layout.php';
?>
