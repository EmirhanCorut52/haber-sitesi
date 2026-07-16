<?php
require_once __DIR__ . '/../auth.php';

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
            $stmt = $conn->prepare("INSERT INTO kategoriler (tanim) VALUES (?)");
            if (!$stmt) {
                $hata = safe_error('Kategori ekleme hazırlanamadı: ' . $conn->error);
            } elseif (!$stmt->bind_param("s", $tanim)) {
                $hata = safe_error('Kategori ekleme parametreleri bağlanamadı.');
            } elseif (!$stmt->execute()) {
                $hata = safe_error('Kategori eklenemedi: ' . $stmt->error);
            } else {
                set_flash('success', 'Kategori başarıyla eklendi.');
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
                <h3 class="card-title mb-0">Yeni Kategori Ekle</h3>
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
                        <label for="tanim" class="form-label">Kategori Adı <span class="text-danger">*</span></label>
                        <input type="text" id="tanim" name="tanim" class="form-control" placeholder="Kategori adını yazınız" required autofocus>
                    </div>
                </div>
                <div class="card-footer bg-light border-top text-end">
                    <a href="<?= SITE_BASE_URL ?>/admin/kategoriler/" class="btn btn-secondary">Vazgeç</a>
                    <button type="submit" class="btn btn-primary">Kategoriyi Ekle</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$pageContent = ob_get_clean();
$pageTitle = 'Yeni Kategori Ekle';

include __DIR__ . '/../includes/admin_layout.php';
?>
