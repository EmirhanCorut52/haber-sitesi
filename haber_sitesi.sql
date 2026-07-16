-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 16 Tem 2026, 21:04:52
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE DATABASE IF NOT EXISTS `haber_sitesi` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `haber_sitesi`;

--
-- Veritabanı: `haber_sitesi`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `kullanici_adi` varchar(100) DEFAULT NULL,
  `sifre` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `admin`
--

INSERT INTO `admin` (`id`, `kullanici_adi`, `sifre`) VALUES
(1, 'admin', '$2y$10$aVowlcTQTm9wjMvBOAXISuzsErld.1.ldmZFVNBKm.5AVbMIB6JrC');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `haberler`
--

CREATE TABLE `haberler` (
  `id` int(11) NOT NULL,
  `baslik` varchar(255) DEFAULT NULL,
  `icerik` text DEFAULT NULL,
  `resim` varchar(255) DEFAULT NULL,
  `one_cikan` tinyint(1) DEFAULT 0,
  `eklenme_tarihi` datetime DEFAULT current_timestamp(),
  `kategori_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `haberler`
--

INSERT INTO `haberler` (`id`, `baslik`, `icerik`, `resim`, `one_cikan`, `eklenme_tarihi`, `kategori_id`) VALUES
(1, 'İstanbul\'da 4 büyüklüğünde deprem', 'Marmara Denizi\'nde, İstanbul\'un Büyükçekmece ilçesi açıklarında, saat 23.36\'da 4 büyüklüğünde deprem meydana geldi. İstanbul Valisi Davut Gül, Marmara Denizi Büyükçekmece açıklarında meydana gelen 4 büyüklüğündeki depremle ilgili şu ana kadar bir olumsuzluk tespit edilmediğini bildirdi', '1747783254_640x360.jpeg', 0, '2025-05-21 02:20:54', 1),
(2, 'Arda Turan Shakhtar Donetsk\'te!', '38 yaşındaki teknik direktör Arda Turan, Ukrayna Ligi ekiplerinden Shakhtar Donetsk ile anlaşma sağladı. Öte yandan genç çalıştırıcının alacağı ücret de belli oldu.', '1747783333_arda-turan.jpeg', 0, '2025-05-21 02:22:13', 2),
(3, '\"Yüksek teknolojide yerli üretim kapasitesi artacak\"', 'Sanayi ve Teknoloji Bakanı Kacır, Boğaziçi Üniversitesi Finans Zirvesinde konuştu. Kacır, 2030 Sanayi ve Teknoloji Strateji Belgesi doğrultusunda gelecek beş yılda hayata geçirilecek programlarla yüksek teknoloji ve kritik alanlarda AR-GE ve yerli üretim kapasitesinin artırılacağını bildirdi.', '1747783441_bakan-kacir.jpeg', 0, '2025-05-21 02:24:01', 3),
(4, '\'Faik Şenol: Şehrin Hafızası\' sergisi Taksim Sanat\'ta', 'Cumhuriyet döneminin önde gelen fotoğraf sanatçılarından Faik Şenol\'un İstanbul\'a dair arşivinden seçilen eserler, \"Faik Şenol: Şehrin Hafızası\" sergisi 31 Temmuz tarihine kadar ücretsiz olarak Taksim Sanat\'ta sanatseverlerle buluşacak', '1747783624_faik-senol.jpeg', 0, '2025-05-21 02:27:04', 4),
(6, 'Dışişleri’nden Gazze’de saldırılarını genişleten İsrail’e tepki', 'Dışişleri Bakanlığı, İsrail’in Gazze’deki saldırılarını kınadı ve uluslararası toplumu harekete geçmeye çağırdı.', '1747819110_disisleri.jpeg', 1, '2025-05-21 12:18:30', 1),
(7, 'Kütahya Simav’da 3,6 büyüklüğünde deprem', 'Kütahya’nın Simav ilçesinde meydana gelen 3,6 büyüklüğündeki depremde can ve mal kaybı yaşanmadı.', '1747819167_simav.jpeg', 0, '2025-05-21 12:19:27', 1),
(8, '“Kıyının Getirdikleri” sergisi sanatseverlerle buluştu', 'Üç sanatçının yapay zeka ile ürettikleri eserlerin sergilendiği “Kıyının Getirdikleri” sergisi, sanatseverlere kapılarını açtı.', '1747819252_viyana.jpg', 1, '2025-05-21 12:20:52', 4),
(9, 'Sanat, matematik ve bilim kadar önemli', 'Nazlı Keçili, “Sanat insan hayatında, matematik ve bilim kadar önemli” diyerek sanatın önemine vurgu yaptı.', '1747819339_sanat_matematik.jpg', 0, '2025-05-21 12:22:19', 4),
(10, 'Nazan Öncel: Kalbime iki stent takıldı', 'Nazan Öncel, 8 Mayıs\'ta ambulansla hastaneye kaldırıldığını duyurmuştu. Müzisyen; Üzmek ve korkutmak için söylemiyorum, benim emektar kalbim bir şaka yaptı sanırım. Dedim ya \'Hayat bir karış\' ama yırttık. Ambulansa kadar eşlik eden kedim Türkan\'a \'Bekle beni sana söz geleceğim\' dedim. Sabah 06.00\'da eve döndüğümde kapıda karşıladı beni. Bugün yine hastane… Anjiyo faslına geçildi… Yarın akşamki konser için bir özür borcum var size. Biletleriniz geçerlidir. Affedin lütfen\" demişti.', '1747819688_nazan-oncel.jpeg', 1, '2025-05-21 12:28:08', 6),
(11, 'Yeni dizi projesiyle ekranlara dönüyor', 'Adını ilk kez 2010 yılındaki \'Öyle Bir Geçer Zaman Ki\' adlı dizide Jale karakteriyle duyuran güzel oyuncu Elçin Sangu, son olarak Star TV\'de yayınlanan Kiralık Aşk dizisindeki Defne karakteriyle kariyerinin en büyük çıkışını yakalamıştı. Başarılı oyuncunun Kanal D\'de başlayacak olan bir dizi projesinde rol alacağı iddia edildi. Oyuncunun hayranları, yeni projeyi heyecanla beklemeye başladı.', '1747819939_elcin_sangu.jpeg', 1, '2025-05-21 12:32:19', 6),
(12, 'Youssef En Nesyri, 28. golünü attı', 'Fenerbahçe\'nin Faslı forveti Youssef En-Nesyri, üst üste 2 lig maçında gol atarken, bu sezon tüm kulvarlarda 28. golüne ulaştı.', '1747820021_yousef.jpeg', 0, '2025-05-21 12:33:41', 2),
(13, 'Euroleague şampiyonu Fenerbahçe Beko kupasını aldı!', 'Fenerbahçe Beko, THY EuroLeague finalinde Monaco\'yu mağlup ederek tarihinde ikinci kez Avrupa şampiyonu oldu. 2024-2025 sezonunun şampiyonu olan Fenerbahçe Beko, şampiyonluk kupasını kaldırdı.\r\n', '1748208240_euroleague-sampiyonu-fenerbahce.jpg', 1, '2025-05-26 00:24:00', 2),
(14, 'Fenerbahçe Beko-Monaco: 81-70 (MAÇ SONUCU)', 'Basketbolda Avrupa\'nın en büyüğü Fenerbahçe Beko!... Sarı-lacivertliler, Final Four finalinde karşılaştığı Monaco\'yu 81-70 mağlup ederek Euroleague\'de 2024-2025 sezonunun şampiyonu oldu. Kanarya, 2017\'nin ardından Avrupa\'nın 1 numaralı kupasını ikinci kez müzesine götürdü.', '1748208431_marco-guduric.jpg', 1, '2025-05-26 00:27:11', 2);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kategoriler`
--

CREATE TABLE `kategoriler` (
  `id` int(11) NOT NULL,
  `tanim` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `kategoriler`
--

INSERT INTO `kategoriler` (`id`, `tanim`) VALUES
(1, 'Gündem'),
(2, 'Spor'),
(3, 'Teknoloji'),
(4, 'Kültür'),
(5, 'Siyaset'),
(6, 'Magazin');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `yorumlar`
--

CREATE TABLE `yorumlar` (
  `id` int(11) NOT NULL,
  `haber_id` int(11) DEFAULT NULL,
  `isim` varchar(100) DEFAULT NULL,
  `yorum` text DEFAULT NULL,
  `tarih` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `yorumlar`
--

INSERT INTO `yorumlar` (`id`, `haber_id`, `isim`, `yorum`, `tarih`) VALUES
(10, 4, 'Emirhan', 'Bunu duymak güzel', '2026-07-16 21:52:00');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `haberler`
--
ALTER TABLE `haberler`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Tablo için indeksler `kategoriler`
--
ALTER TABLE `kategoriler`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `yorumlar`
--
ALTER TABLE `yorumlar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `haber_id` (`haber_id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `haberler`
--
ALTER TABLE `haberler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Tablo için AUTO_INCREMENT değeri `kategoriler`
--
ALTER TABLE `kategoriler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Tablo için AUTO_INCREMENT değeri `yorumlar`
--
ALTER TABLE `yorumlar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
