# Haber Sitesi Projesi

Bu proje, PHP ve MySQL kullanılarak geliştirilmiş, dinamik içerik yönetimine sahip modern bir **Haber Portalı** uygulamasıdır. Projede hem ziyaretçilerin haberleri okuyup yorum yapabileceği bir ön yüz (arayüz) hem de yöneticilerin haberleri ve kategorileri yönetebileceği gelişmiş bir **Yönetim Paneli (Admin Panel)** bulunmaktadır.

---

## 🚀 Özellikler

### 📱 Ön Yüz (Ziyaretçi Arayüzü)
- **Öne Çıkan Haberler:** Ana sayfada öne çıkarılan haberler listelenir.
- **Son Haberler:** Eklenen son haberlerin kronolojik listesi sunulur.
- **Detay Sayfası:** Haber içeriğinin tamamı, görseli ve eklenme tarihi okunabilir.
- **Yorum Sistemi:** Ziyaretçiler haber detay sayfalarından ad-soyad belirterek yorum yazabilirler.

### 🔐 Yönetim Paneli (Admin Panel)
- **Güvenli Giriş Sistemi:** Şifrelenmiş parola korumalı (bcrypt/password_verify) admin girişi.
- **Haber Yönetimi:** Haber ekleme, düzenleme, silme ve görsel yükleme işlemleri.
- **Kategori Yönetimi:** Kategorileri ekleme, listeleme, düzenleme ve silme.
- **CSRF Güvenlik Koruması:** Form işlemlerinde güvenlik açığı oluşmaması için CSRF Token kontrolü.

---

## 🛠️ Kullanılan Teknolojiler

- **Backend:** PHP (Native/Procedural)
- **Database:** MySQL / MariaDB (MySQLi ile güvenli sorgular)
- **Frontend:** HTML5, CSS3, Bootstrap 5 (Responsive / Mobil Uyumlu)
- **Güvenlik:** Parola şifreleme (Bcrypt) ve CSRF koruması

---

## 📦 Kurulum ve Çalıştırma

Projeyi yerel bilgisayarınızda (localhost) çalıştırmak için aşağıdaki adımları takip edebilirsiniz:

### 1. Dosyaları Taşıyın
Projeyi XAMPP kurulumunuzun `htdocs` klasörü altına yerleştirin.
```text
C:\xampp\htdocs\haber_sitesi
```

### 2. Veritabanını İçe Aktarın
1. Tarayıcınızdan **phpMyAdmin** panelini açın (`http://localhost/phpmyadmin`).
2. Üst menüden **İçe Aktar (Import)** sekmesine tıklayın.
3. Proje klasöründeki [haber_sitesi.sql](haber_sitesi.sql) dosyasını seçip **İçe Aktar (Go)** butonuna tıklayın.
*(Dosya otomatik olarak `haber_sitesi` adında bir veritabanı oluşturacak ve tabloları yükleyecektir.)*

### 3. Veritabanı Bağlantısını Yapılandırın
Eğer yerel veritabanı kullanıcı adınız veya şifreniz varsayılandan farklı ise [includes/db.php](includes/db.php) dosyasından ayarları güncelleyin:
```php
$host = 'localhost';
$user = 'root';
$pass = ''; // MySQL şifreniz
$db = 'haber_sitesi';
```

### 4. Tarayıcıda Açın
Tarayıcınızın adres çubuğuna aşağıdaki URL'yi girerek projeyi çalıştırın:
👉 **`http://localhost/haber_sitesi/`**

---

## 🔑 Yönetici Giriş Bilgileri

Yönetim paneline erişmek için:
- **Giriş Linki:** `http://localhost/haber_sitesi/admin/login.php`
- **Kullanıcı Adı:** `admin`
- **Şifre:** `123456`

---

## 📂 Proje Yapısı

```text
haber_sitesi/
├── admin/                  # Yönetim Paneli Dosyaları
│   ├── haberler/           # Haber Yönetim Ekranları (Ekle, Sil, Düzenle)
│   ├── kategoriler/        # Kategori Yönetim Ekranları (Ekle, Sil, Düzenle)
│   ├── includes/           # Admin Ortak Şablonları (Navbar, Footer)
│   ├── auth.php            # Oturum Kontrolü (Middleware)
│   └── login.php           # Yönetici Giriş Sayfası
├── assets/                 # CSS Tasarımları, Logolar ve Haber Görselleri
├── includes/               # Sitenin Ortak PHP Dosyaları (db, security, flash)
├── haber.php               # Haber Detay ve Yorum Gönderme Sayfası
├── index.php               # Sitenin Ana Sayfası (Haber Listesi)
├── haber_sitesi.sql        # Güncel SQL Veritabanı Şablonu
└── .gitignore              # Git Tarafından İzlenmeyecek Dosyalar Listesi
```
