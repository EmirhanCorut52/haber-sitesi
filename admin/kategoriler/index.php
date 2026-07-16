<?php
require_once __DIR__ . '/../auth.php';

$kategoriler = $conn->query("SELECT id, tanim FROM kategoriler ORDER BY tanim");
$csrf_token = get_csrf_token();

ob_start();
?>
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="card-title mb-0">Kategori Listesi</h2>
                <a href="<?= SITE_BASE_URL ?>/admin/kategoriler/ekle.php" class="btn btn-primary">+ Yeni Kategori</a>
            </div>
            <div class="card-body">
                <?php if ($kategoriler && $kategoriler->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th style="width: 60px">#ID</th>
                            <th>Kategori Adı</th>
                            <th style="width: 140px">İşlemler</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = $kategoriler->fetch_assoc()): ?>
                            <tr>
                                <td><?= safe_output($row['id']) ?></td>
                                <td><?= safe_output($row['tanim']) ?></td>
                                <td>
                                    <a href="<?= SITE_BASE_URL ?>/admin/kategoriler/duzenle.php?id=<?= safe_output($row['id']) ?>"
                                       class="btn btn-sm btn-primary">Düzenle</a>
                                    <a href="<?= SITE_BASE_URL ?>/admin/kategoriler/sil.php?id=<?= safe_output($row['id']) ?>&csrf_token=<?= urlencode($csrf_token) ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Bu kategoriyi silmek istediğinize emin misiniz?');">Sil</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                    <div class="alert alert-info mb-0">
                        <strong>Henüz kategori eklenmedi.</strong> <a href="<?= SITE_BASE_URL ?>/admin/kategoriler/ekle.php">İlk kategoriyi eklemek için tıklayın</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card bg-light">
            <div class="card-body">
                <h5 class="card-title">Kategori Yönetimi</h5>
                <p class="card-text text-muted">Haberleri organize etmek için kategori ekleyin ve yönetin.</p>
                <a href="<?= SITE_BASE_URL ?>/admin/kategoriler/ekle.php" class="btn btn-primary w-100">Yeni Kategori Ekle</a>
            </div>
        </div>
    </div>
</div>
<?php
$pageContent = ob_get_clean();
$pageTitle = 'Kategoriler';

include __DIR__ . '/../includes/admin_layout.php';
?>
