<?php
require_once __DIR__ . '/auth.php';

$haberStmt = $conn->prepare("SELECT COUNT(*) as total, SUM(CASE WHEN one_cikan=1 THEN 1 ELSE 0 END) as featured FROM haberler");
$haberStmt->execute();
$haberStats = $haberStmt->get_result()->fetch_assoc();

$kategorilerStmt = $conn->prepare("SELECT COUNT(*) as total FROM kategoriler");
$kategorilerStmt->execute();
$kategorilerStats = $kategorilerStmt->get_result()->fetch_assoc();

$sonHaberlerStmt = $conn->prepare("SELECT id, baslik, eklenme_tarihi FROM haberler ORDER BY eklenme_tarihi DESC LIMIT 5");
$sonHaberlerStmt->execute();
$sonHaberler = $sonHaberlerStmt->get_result();

$kategoriDagStmt = $conn->prepare("SELECT k.tanim, COUNT(h.id) as count FROM kategoriler k LEFT JOIN haberler h ON k.id = h.kategori_id GROUP BY k.id, k.tanim");
$kategoriDagStmt->execute();
$kategoriDag = $kategoriDagStmt->get_result();

ob_start();
?>

<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-2">Toplam Haber</p>
                        <h3 class="mb-0"><?= (int)$haberStats['total'] ?></h3>
                    </div>
                    <div class="bg-primary text-white p-3 rounded">
                        <i class="bi bi-newspaper" style="font-size: 20px;">📰</i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-2">Öne Çıkan</p>
                        <h3 class="mb-0"><?= (int)($haberStats['featured'] ?? 0) ?></h3>
                    </div>
                    <div class="bg-danger text-white p-3 rounded">
                        <i class="bi bi-star" style="font-size: 20px;">⭐</i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-2">Kategoriler</p>
                        <h3 class="mb-0"><?= (int)$kategorilerStats['total'] ?></h3>
                    </div>
                    <div class="bg-success text-white p-3 rounded">
                        <i class="bi bi-tags" style="font-size: 20px;">🏷️</i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-2">Ortalama</p>
                        <h3 class="mb-0"><?= (int)$kategorilerStats['total'] > 0 ? round((int)$haberStats['total'] / (int)$kategorilerStats['total']) : 0 ?></h3>
                        <small class="text-muted">haber/kategori</small>
                    </div>
                    <div class="bg-info text-white p-3 rounded">
                        <i class="bi bi-graph-up" style="font-size: 20px;">📊</i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Ana İçerik -->
<div class="row g-4">
    <!-- Son Eklenen Haberler -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-light border-bottom">
                <h5 class="card-title mb-0">Son Eklenen Haberler</h5>
            </div>
            <div class="card-body">
                <?php if ($sonHaberler && $sonHaberler->num_rows > 0): ?>
                <div class="list-group">
                    <?php while ($row = $sonHaberler->fetch_assoc()): ?>
                    <a href="<?= SITE_BASE_URL ?>/admin/haberler/duzenle.php?id=<?= safe_output($row['id']) ?>" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1"><?= safe_output($row['baslik']) ?></h6>
                                <small class="text-muted"><?= date("d.m.Y H:i", strtotime($row['eklenme_tarihi'])) ?></small>
                            </div>
                            <span class="badge bg-primary">Düzenle</span>
                        </div>
                    </a>
                    <?php endwhile; ?>
                </div>
                <?php else: ?>
                <div class="alert alert-info mb-0">Henüz haber eklenmedi. <a href="<?= SITE_BASE_URL ?>/admin/haberler/ekle.php">İlk haberi ekleyin</a></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Kategori Dağılımı -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-light border-bottom">
                <h5 class="card-title mb-0">Kategori Dağılımı</h5>
            </div>
            <div class="card-body">
                <?php if ($kategoriDag && $kategoriDag->num_rows > 0): ?>
                <div class="list-group">
                    <?php while ($row = $kategoriDag->fetch_assoc()): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span><?= safe_output($row['tanim']) ?></span>
                        <span class="badge bg-secondary rounded-pill"><?= (int)$row['count'] ?></span>
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php else: ?>
                <div class="alert alert-info mb-0">Henüz kategori eklenmedi.</div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Hızlı İşlemler -->
        <div class="card mt-4">
            <div class="card-header bg-light border-bottom">
                <h5 class="card-title mb-0">Hızlı İşlemler</h5>
            </div>
            <div class="card-body d-grid gap-2">
                <a href="<?= SITE_BASE_URL ?>/admin/haberler/ekle.php" class="btn btn-primary btn-sm">➕ Yeni Haber Ekle</a>
                <a href="<?= SITE_BASE_URL ?>/admin/kategoriler/ekle.php" class="btn btn-success btn-sm">➕ Yeni Kategori Ekle</a>
                <a href="<?= SITE_BASE_URL ?>/admin/haberler" class="btn btn-outline-primary btn-sm">📋 Tüm Haberler</a>
                <a href="<?= SITE_BASE_URL ?>/admin/kategoriler" class="btn btn-outline-success btn-sm">📚 Tüm Kategoriler</a>
            </div>
        </div>
    </div>
</div>

<?php
$pageContent = ob_get_clean();
$pageTitle = 'Dashboard';

include __DIR__ . '/includes/admin_layout.php';
?>