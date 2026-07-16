<?php
/**
 * Admin Layout Template
 * 
 * Kullanım:
 * $pageTitle = 'Sayfa Başlığı';
 * $pageContent = 'Sayfa İçeriği';
 * include 'includes/admin_layout.php';
 */

if (!isset($pageTitle)) $pageTitle = 'Admin Paneli';
if (!isset($pageContent)) $pageContent = '';
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= safe_output($pageTitle) ?> - Yönetici Paneli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= SITE_BASE_URL ?>/assets/css/style.css">
    <?php if (isset($customCSS)): ?>
        <?= $customCSS ?>
    <?php endif; ?>
</head>
<body>
<?php include __DIR__ . '/navbar.php'; ?>

<div class="container my-5">
    <?php render_flash(); ?>
    <?= $pageContent ?>
</div>

<footer class="bg-light py-4 border-top mt-5">
    <div class="container text-center text-muted">
        <small>&copy; 2024 Haber Sitesi Yönetim Paneli. Tüm hakları saklıdır.</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php if (isset($customJS)): ?>
    <?= $customJS ?>
<?php endif; ?>
</body>
</html>
