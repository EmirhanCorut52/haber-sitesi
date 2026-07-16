<?php
require_once __DIR__ . '/../auth.php';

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

        if (empty($baslik) || empty($icerik) || $kategori_id <= 0) {
            $hata = 'Lütfen başlık, içerik ve kategori alanlarını doldurun!';
        } else {
            $resim = '';
            if (!empty($_FILES['resim']['tmp_name'])) {
                $uploadResult = validate_uploaded_image($_FILES['resim']);
                if (!$uploadResult['success']) {
                    $hata = $uploadResult['error'];
                } else {
                    $resim = $uploadResult['filename'];
                }
            }

            if (empty($hata)) {
                $stmt = $conn->prepare("INSERT INTO haberler (baslik, icerik, resim, one_cikan, kategori_id) VALUES (?, ?, ?, ?, ?)");
                if (!$stmt) {
                    $hata = safe_error('Haber ekleme hazırlanamadı: ' . $conn->error);
                } elseif (!$stmt->bind_param("sssii", $baslik, $icerik, $resim, $one_cikan, $kategori_id)) {
                    $hata = safe_error('Haber ekleme parametreleri bağlanamadı.');
                } elseif (!$stmt->execute()) {
                    $hata = safe_error('Haber eklenemedi: ' . $stmt->error);
                } else {
                    set_flash('success', 'Haber başarıyla eklendi.');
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
                <h3 class="card-title mb-0">Yeni Haber Ekle</h3>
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
                        <input type="text" id="baslik" name="baslik" class="form-control" placeholder="Haber başlığı" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="icerik" class="form-label">İçerik <span class="text-danger">*</span></label>
                        <textarea id="icerik" name="icerik" class="form-control" rows="8" placeholder="Haber içeriğini yazınız" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="kategori_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select id="kategori_id" name="kategori_id" class="form-select" required>
                            <option value="">-- Kategori Seçiniz --</option>
                            <?php if ($kategoriler && $kategoriler->num_rows > 0): ?>
                                <?php while ($kat = $kategoriler->fetch_assoc()): ?>
                                    <option value="<?= safe_output($kat['id']) ?>"><?= safe_output($kat['tanim']) ?></option>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <option value="" disabled>Kategori bulunmamaktadır</option>
                            <?php endif; ?>
                        </select>
                        <small class="text-muted d-block mt-1"><a href="<?= SITE_BASE_URL ?>/admin/kategoriler/ekle.php">Yeni kategori oluşturmak için tıklayın</a></small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="resim" class="form-label">Haber Görseli</label>
                        <input type="file" id="resim" name="resim" class="form-control" accept="image/*">
                        <small class="text-muted d-block mt-1">İzin verilen dosya türleri: JPG, PNG, GIF, WebP (Max: 2MB)</small>
                    </div>
                    
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="one_cikan" name="one_cikan" value="1">
                        <label class="form-check-label" for="one_cikan">
                            <strong>Öne Çıkan Haber Yap</strong> - Ana sayfada öne çıkacak
                        </label>
                    </div>
                </div>
                <div class="card-footer bg-light border-top text-end">
                    <a href="<?= SITE_BASE_URL ?>/admin/haberler/" class="btn btn-secondary">Vazgeç</a>
                    <button type="submit" class="btn btn-primary">Haberi Ekle</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$pageContent = ob_get_clean();
$pageTitle = 'Yeni Haber Ekle';

include __DIR__ . '/../includes/admin_layout.php';
?>
