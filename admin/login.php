<?php
session_start();
$hata = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include '../includes/db.php';
    $kadi = trim($_POST['kullanici_adi'] ?? '');
    $girisSifresi = $_POST['sifre'] ?? '';

    $sorgu = $conn->prepare("SELECT id, kullanici_adi, sifre FROM admin WHERE kullanici_adi = ? LIMIT 1");
    if (!$sorgu) {
        $hata = 'Giriş sorgusu hazırlanamadı: ' . $conn->error;
    } else {
        $sorgu->bind_param("s", $kadi);
        $sorgu->execute();
        $sonuc = $sorgu->get_result();
        $admin = $sonuc->fetch_assoc();

        if ($admin) {
            $eskiMd5 = strlen($admin['sifre']) === 32 && ctype_xdigit($admin['sifre']);
            $dogruSifre = password_verify($girisSifresi, $admin['sifre']) || ($eskiMd5 && md5($girisSifresi) === $admin['sifre']);

            if ($dogruSifre) {
                if ($eskiMd5) {
                    $yeniHash = password_hash($girisSifresi, PASSWORD_DEFAULT);
                    $guncelle = $conn->prepare("UPDATE admin SET sifre = ? WHERE id = ?");
                    if ($guncelle) {
                        $guncelle->bind_param("si", $yeniHash, $admin['id']);
                        $guncelle->execute();
                    }
                }

                session_regenerate_id(true);
                $_SESSION['admin'] = $admin['kullanici_adi'];
                require_once __DIR__ . '/../includes/flash.php';
                set_flash('success', 'Başarıyla giriş yapıldı. Hoş geldiniz ' . $admin['kullanici_adi'] . '!');
                header('Location: ' . SITE_BASE_URL . '/admin/');
                exit;
            }
        }

        $hata = 'Hatalı giriş!';
    }
}
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Admin Giriş</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h2>Yönetici Girişi</h2>
    <?php if (!empty($hata)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($hata) ?></div><?php endif; ?>
    <form method="post">
        <input name="kullanici_adi" class="form-control mb-2" placeholder="Kullanıcı Adı" required autofocus>
        <input type="password" name="sifre" class="form-control mb-2" placeholder="Şifre" required>
        <button class="btn btn-primary">Giriş Yap</button>
    </form>
</div>
</body>
</html>
