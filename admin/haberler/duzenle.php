<?php
require_once __DIR__ . '/../auth.php';

$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT id, baslik, icerik, kategori_id, resim, one_cikan FROM haberler WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$haber = $stmt->get_result()->fetch_assoc();

if (!$haber) {
    http_response_code(404);
    header('Location: ' . SITE_BASE_URL . '/admin/haberler');
    exit;
}

$kategoriler = $conn->query("SELECT id, tanim FROM kategoriler ORDER BY tanim");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hata = '';

    $csrf_token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($csrf_token)) {
        $hata = 'Güvenlik doğrulaması başarısız. Lütfen sayfayı yenileyip tekrar deneyin.';
    } else {
        $baslik = sanitize_input($_POST['baslik'] ?? '');
        $icerik = sanitize_input($_POST['icerik'] ?? '');
        $kategori_id = intval($_POST['kategori_id'] ?? 0);
        $one_cikan = isset($_POST['one_cikan']) ? 1 : 0;
        $resim = $haber['resim'];

        if (empty($baslik) || empty($icerik) || $kategori_id <= 0) {
            $hata = 'Lütfen başlık, içerik ve kategori alanlarını doldurun!';
        } else {
            if (!empty($_FILES['resim']['tmp_name'])) {
                $uploadResult = validate_uploaded_image($_FILES['resim']);
                if (!$uploadResult['success']) {
                    $hata = $uploadResult['error'];
                } else {
                    $resim = $uploadResult['filename'];
                }
            }

            if (empty($hata)) {
                $stmt = $conn->prepare("UPDATE haberler SET baslik = ?, icerik = ?, kategori_id = ?, resim = ?, one_cikan = ? WHERE id = ?");
                if (!$stmt) {
                    $hata = safe_error('Haber güncelleme hazırlanamadı: ' . $conn->error);
                } elseif (!$stmt->bind_param("ssisii", $baslik, $icerik, $kategori_id, $resim, $one_cikan, $id)) {
                    $hata = safe_error('Haber güncelleme parametreleri bağlanamadı.');
                } elseif (!$stmt->execute()) {
                    $hata = safe_error('Haber güncellenemedi: ' . $stmt->error);
                } else {
                    set_flash('success', 'Haber başarıyla güncellendi.');
                    header('Location: ' . SITE_BASE_URL . '/admin/haberler');
                    exit;
                }
            }
        }
    }
}

$csrf_token = get_csrf_token();

ob_start();
?>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header bg-light border-bottom">
                <h3 class="card-title mb-0">Haberi Düzenle</h3>
            </div>
            <form method="post" enctype="multipart/form-data">
                <div class="card-body">
                    <?php if (!empty($hata)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= safe_output($hata) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    <input type="hidden" name="csrf_token" value="<?= safe_output($csrf_token) ?>">
                    
                    <div class="mb-3">
                        <label for="baslik" class="form-label">Başlık <span class="text-danger">*</span></label>
                        <input type="text" id="baslik" name="baslik" class="form-control" required
                               value="<?= safe_output($haber['baslik']) ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="icerik" class="form-label">İçerik <span class="text-danger">*</span></label>
                        <textarea id="icerik" name="icerik" class="form-control" required rows="8"><?= safe_output($haber['icerik']) ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="kategori_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select id="kategori_id" name="kategori_id" class="form-select" required>
                            <?php if ($kategoriler && $kategoriler->num_rows > 0): ?>
                                <?php while ($kat = $kategoriler->fetch_assoc()): ?>
                                    <option value="<?= safe_output($kat['id']) ?>" <?= $haber['kategori_id'] == $kat['id'] ? 'selected' : '' ?>><?= safe_output($kat['tanim']) ?></option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="resim" class="form-label">Haber Görseli</label>
                        <?php if (!empty($haber['resim'])): ?>
                            <div class="mb-2">
                                <img src="<?= SITE_BASE_URL ?>/assets/images/<?= safe_output($haber['resim']) ?>" 
                                     alt="<?= safe_output($haber['baslik']) ?>" style="max-width: 200px; height: auto;" class="rounded">
                                <p class="text-muted small mt-2">Mevcut Görsel</p>
                            </div>
                        <?php endif; ?>
                        <input type="file" id="resim" name="resim" class="form-control" accept="image/*">
                        <small class="text-muted d-block mt-1">Yeni bir görsel seçerseniz mevcut görsel değiştirilecektir</small>
                    </div>
                    
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="one_cikan" name="one_cikan" value="1"
                               <?= $haber['one_cikan'] ? 'checked' : '' ?>>
                        <label class="form-check-label" for="one_cikan">
                            <strong>Öne Çıkan Haber Yap</strong> - Ana sayfada öne çıkacak
                        </label>
                    </div>
                </div>
                <div class="card-footer bg-light border-top text-end">
                    <a href="<?= SITE_BASE_URL ?>/admin/haberler/" class="btn btn-secondary">Vazgeç</a>
                    <button type="submit" class="btn btn-primary">Güncelle</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$pageContent = ob_get_clean();
$pageTitle = 'Haberi Düzenle';

include __DIR__ . '/../includes/admin_layout.php';
?>
