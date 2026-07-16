<?php
include 'includes/db.php';
include 'includes/security.php';

$id = intval($_GET['id'] ?? 0);
$sorgu = $conn->prepare("SELECT id, baslik, icerik, resim, eklenme_tarihi FROM haberler WHERE id = ?");
$sorgu->bind_param("i", $id);
$sorgu->execute();
$sonuc = $sorgu->get_result();
$haber = $sonuc->fetch_assoc();

if (!$haber) {
    http_response_code(404);
    header('Location: ' . SITE_BASE_URL);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['yorum'])) {
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    if (!verify_csrf_token($csrf_token)) {
        http_response_code(403);
        die('Güvenlik doğrulaması başarısız.');
    }

    $isim = sanitize_input($_POST['isim'] ?? '');
    $yorum = sanitize_input($_POST['yorum'] ?? '');

    if (empty($isim) || empty($yorum)) {
        die('Lütfen ad ve yorum alanlarını doldurun!');
    }

    $stmt = $conn->prepare("INSERT INTO yorumlar (haber_id, isim, yorum) VALUES (?, ?, ?)");
    if (!$stmt) {
        error_log('[Haber Sitesi] Yorum ekleme hazırlanamadı: ' . $conn->error);
        die('Yorum eklenemedi. Lütfen daha sonra tekrar deneyin.');
    }
    $stmt->bind_param("iss", $id, $isim, $yorum);
    if (!$stmt->execute()) {
        error_log('[Haber Sitesi] Yorum eklenemedi: ' . $stmt->error);
        die('Yorum eklenemedi. Lütfen daha sonra tekrar deneyin.');
    }

    $insertedId = $stmt->insert_id;
    $uri = $_SERVER['REQUEST_URI'];
    $uri = preg_replace('/#.*/', '', $uri);
    header('Location: ' . $uri . '#yorum-' . (int)$insertedId);
    exit;
}

$csrf_token = get_csrf_token();
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= safe_output($haber['baslik']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="container my-4">
    <div class="row">
        <div class="col-12  d-flex justify-content-center">
            <a href="<?= SITE_BASE_URL ?>" class="brand-link">
                <img src="assets/images/haber_sitesi_logo.png" alt="HABER SİTESİ" class="brand-logo">
            </a>
        </div>
    </div>
</div>
<div class="container my-4">
    <div class="row">
        <div class="text-center">
            <h1><?= safe_output($haber['baslik']) ?></h1>
            <?php if ($haber['resim']): ?>
                <img src="assets/images/<?= safe_output($haber['resim']) ?>" class="haber-hero img-fluid mb-3" alt="<?= safe_output($haber['baslik']) ?>">
            <?php endif; ?>
            <p><?= nl2br(safe_output($haber['icerik'])) ?></p>

        </div>
    </div>
    <hr>

    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Yorum Yaz</h5>
                </div>
                <form method="post">
                    <div class="card-body">
                        <input type="hidden" name="csrf_token" value="<?= safe_output($csrf_token) ?>">
                        <input name="isim" class="form-control mb-2" placeholder="Adınız" required>
                        <textarea name="yorum" class="form-control mb-2" placeholder="Yorumunuz" required></textarea>
                    </div>
                    <div class="card-footer text-end">
                        <button type="submit" class="btn btn-primary">Yorum Yaz</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <hr>
    <h4 class="my-3">Yorumlar</h4>
    <hr>
    <?php
    $yorumStmt = $conn->prepare("SELECT * FROM yorumlar WHERE haber_id = ? ORDER BY tarih DESC");
    $yorumStmt->bind_param("i", $id);
    $yorumStmt->execute();
    $yorumlar = $yorumStmt->get_result();
    while ($y = $yorumlar->fetch_assoc()):
        ?>
        <div class="container">
            <div id="yorum-<?= (int)$y['id'] ?>" class="ps-5 py-3 mb-3 border-bottom border-top">
                <strong><?= safe_output($y['isim']) ?></strong><br>
                <?= nl2br(safe_output($y['yorum'])) ?><br>
                <small><?= date("d.m.Y H:i:s", strtotime($y['tarih'])) ?></small>
            </div>
        </div>
    <?php endwhile; ?>

</div>
</body>
</html>
