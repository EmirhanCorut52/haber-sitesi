<?php
$csrf_token = get_csrf_token();
?>
<nav class="navbar navbar-expand-lg bg-success border-bottom border-body" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand" href="<?= SITE_BASE_URL ?>/admin">
            <img src="<?= SITE_BASE_URL ?>/assets/images/haber_sitesi_logo.png" alt="HABER SİTESİ" width="150">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/haberler') !== false) ? 'active' : '' ?>" href="<?= SITE_BASE_URL ?>/admin/haberler">Haberler</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/kategoriler') !== false) ? 'active' : '' ?>" href="<?= SITE_BASE_URL ?>/admin/kategoriler">Kategoriler</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= SITE_BASE_URL ?>">Site Ana Sayfa</a>
                </li>
            </ul>
            <div class="d-flex gap-2">
                <span class="navbar-text text-light me-3">Hoşgeldiniz</span>
                <a href="<?= SITE_BASE_URL ?>/admin/cikis.php" class="btn btn-danger btn-sm">Çıkış Yap</a>
            </div>
        </div>
    </div>
</nav>
