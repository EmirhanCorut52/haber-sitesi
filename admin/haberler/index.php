<?php
require_once __DIR__ . '/../auth.php';

$haberler = $conn->query("SELECT id, baslik, resim, eklenme_tarihi, one_cikan FROM haberler ORDER BY eklenme_tarihi DESC");
$csrf_token = get_csrf_token();

ob_start();
?>
<div class="row">
    <div class="col">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="card-title mb-0">Haber Listesi</h2>
                <a href="<?= SITE_BASE_URL ?>/admin/haberler/ekle.php" class="btn btn-primary">+ Yeni Haber Ekle</a>
            </div>
            <div class="card-body">
                <?php if ($haberler && $haberler->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th style="width: 60px">#ID</th>
                            <th style="width: 120px">Görsel</th>
                            <th>Başlık</th>
                            <th style="width: 150px">Tarih</th>
                            <th style="width: 150px">İşlemler</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = $haberler->fetch_assoc()): ?>
                            <tr>
                                <td><?= safe_output($row['id']) ?></td>
                                <td class="text-center">
                                    <?php if (!empty($row['resim'])): ?>
                                        <img src="<?= SITE_BASE_URL ?>/assets/images/<?= safe_output($row['resim']) ?>" 
                                             alt="<?= safe_output($row['baslik']) ?>" style="max-width: 100px; height: auto;">
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Yok</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div><?= safe_output($row['baslik']) ?></div>
                                    <?php if ($row['one_cikan']): ?>
                                        <small class="badge bg-danger">Öne Çıkan</small>
                                    <?php endif; ?>
                                </td>
                                <td><?= date("d.m.Y H:i", strtotime($row['eklenme_tarihi'])) ?></td>
                                <td>
                                    <a href="<?= SITE_BASE_URL ?>/admin/haberler/duzenle.php?id=<?= safe_output($row['id']) ?>" 
                                       class="btn btn-sm btn-primary">Düzenle</a>
                                    <a href="<?= SITE_BASE_URL ?>/admin/haberler/sil.php?id=<?= safe_output($row['id']) ?>&csrf_token=<?= urlencode($csrf_token) ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Bu haberi silmek istediğinize emin misiniz?');">Sil</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                    <div class="alert alert-info mb-0">
                        <strong>Henüz haber eklenmedi.</strong> <a href="<?= SITE_BASE_URL ?>/admin/haberler/ekle.php">İlk haberi eklemek için tıklayın</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php
$pageContent = ob_get_clean();
$pageTitle = 'Haberler';

include __DIR__ . '/../includes/admin_layout.php';
?>
