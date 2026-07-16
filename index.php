<?php
include 'includes/db.php';
include 'includes/security.php';

$oneCikanList = [];
$stmt = $conn->prepare("SELECT id, baslik, icerik, resim, eklenme_tarihi, kategori_id, one_cikan FROM haberler WHERE one_cikan = 1 ORDER BY eklenme_tarihi DESC LIMIT 5");
if ($stmt && $stmt->execute()) {
    $oneCikanResult = $stmt->get_result();
    while ($row = $oneCikanResult->fetch_assoc()) {
        $oneCikanList[] = $row;
    }
}

$haberlerList = [];
$stmt = $conn->prepare("SELECT id, baslik, icerik, resim, eklenme_tarihi, kategori_id, one_cikan FROM haberler ORDER BY eklenme_tarihi DESC LIMIT 10");
if ($stmt && $stmt->execute()) {
    $haberlerResult = $stmt->get_result();
    while ($row = $haberlerResult->fetch_assoc()) {
        $haberlerList[] = $row;
    }
}

$leadHaber = $haberlerList[0] ?? ($oneCikanList[0] ?? null);
$kisaHaberler = array_slice($haberlerList, 1, 3);
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Haber Sitesi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="container page-shell">
    <header class="site-brand d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
        <a class="brand-link" href="<?= SITE_BASE_URL ?>">
            <img src="assets/images/haber_sitesi_logo.png" alt="HABER SİTESİ" class="brand-logo">
        </a>
        <div class="site-kicker text-uppercase small fw-semibold text-muted">Son dakika haberleri</div>
    </header>

    <section class="front-hero mb-5">
        <?php if ($leadHaber): ?>
            <div class="row g-0">
                <div class="col-lg-8">
                    <a class="front-hero-media d-block" href="haber.php?id=<?= (int) $leadHaber['id'] ?>">
                        <?php if (!empty($leadHaber['resim'])): ?>
                            <img src="assets/images/<?= safe_output($leadHaber['resim']) ?>" alt="<?= safe_output($leadHaber['baslik']) ?>">
                        <?php else: ?>
                            <div class="front-hero-placeholder d-flex align-items-center justify-content-center">
                                <span>Görsel yok</span>
                            </div>
                        <?php endif; ?>
                    </a>
                </div>
                <div class="col-lg-4">
                    <div class="front-hero-copy h-100 d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge text-bg-light mb-3">Günün ana haberi</span>
                            <h1 class="display-6 fw-bold mb-3"><?= safe_output($leadHaber['baslik']) ?></h1>
                            <p class="lead mb-4">
                                <?= safe_output(mb_strimwidth(strip_tags($leadHaber['icerik']), 0, 220, '...')) ?>
                            </p>
                        </div>
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                            <small class="text-white-50"><?= date("d.m.Y H:i", strtotime($leadHaber['eklenme_tarihi'])) ?></small>
                            <a href="haber.php?id=<?= (int) $leadHaber['id'] ?>" class="btn btn-light btn-lg">Haberi Oku</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="front-hero-empty d-flex align-items-center justify-content-center text-center">
                <div>
                    <h1 class="display-6 fw-bold mb-2">Henüz haber eklenmedi</h1>
                    <p class="mb-0">Yönetim panelinden ilk haberi eklediğinde ana sayfa burada dolacak.</p>
                </div>
            </div>
        <?php endif; ?>
    </section>

    <div class="row g-4 align-items-start">
        <div class="col-lg-8">
            <div class="section-heading d-flex align-items-end justify-content-between gap-3 mb-3">
                <div>
                    <p class="text-uppercase small fw-semibold text-muted mb-1">Gündem</p>
                    <h2 class="mb-0">Tüm Haberler</h2>
                </div>
            </div>

            <div class="row g-4">
                <?php if (!empty($haberlerList)): ?>
                    <?php foreach ($haberlerList as $row): ?>
                        <div class="col-md-6">
                            <article class="news-card card h-100">
                                <a class="news-card-image" href="haber.php?id=<?= (int) $row['id'] ?>">
                                    <?php if (!empty($row['resim'])): ?>
                                        <img src="assets/images/<?= safe_output($row['resim']) ?>" alt="<?= safe_output($row['baslik']) ?>">
                                    <?php else: ?>
                                        <div class="news-card-placeholder d-flex align-items-center justify-content-center">
                                            <span>Görsel yok</span>
                                        </div>
                                    <?php endif; ?>
                                </a>
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <small class="text-muted"><?= date("d.m.Y H:i", strtotime($row['eklenme_tarihi'])) ?></small>
                                        <?php if (!empty($row['one_cikan'])): ?>
                                            <span class="badge text-bg-success">Öne çıkan</span>
                                        <?php endif; ?>
                                    </div>
                                    <h3 class="h5 card-title mb-3"><?= safe_output($row['baslik']) ?></h3>
                                    <p class="text-muted mb-0">
                                        <?= safe_output(mb_strimwidth(strip_tags($row['icerik']), 0, 140, '...')) ?>
                                    </p>
                                </div>
                                <div class="card-footer bg-transparent border-0 p-4 pt-0 text-end">
                                    <a href="haber.php?id=<?= (int) $row['id'] ?>" class="btn btn-primary">Devamını Oku</a>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-info mb-0">Henüz haber eklenmedi.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-4">
            <aside class="side-panel card p-4">
                <p class="text-uppercase small fw-semibold text-muted mb-2">Kısa akış</p>
                <h2 class="h5 mb-4">Son başlıklar</h2>
                <div class="side-list d-grid gap-3">
                    <?php if (!empty($kisaHaberler)): ?>
                        <?php foreach ($kisaHaberler as $row): ?>
                            <a class="side-item" href="haber.php?id=<?= (int) $row['id'] ?>">
                                <div class="small text-muted mb-1"><?= date("d.m.Y H:i", strtotime($row['eklenme_tarihi'])) ?></div>
                                <div class="fw-semibold"><?= safe_output($row['baslik']) ?></div>
                            </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-muted">Henüz ekli haber yok.</div>
                    <?php endif; ?>
                </div>
                <hr class="my-4">
                <a href="<?= SITE_BASE_URL ?>/admin/login.php" class="btn btn-outline-primary w-100">Admin Girişi</a>
            </aside>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
