-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 08 Oca 2026, 21:07:56
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `gok_yuzu`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `gezegenler`
--

CREATE TABLE `gezegenler` (
  `id` int(11) NOT NULL COMMENT 'Gezegen ID''si',
  `name_tr` varchar(100) NOT NULL COMMENT 'Türkçe adı',
  `discovery_date` varchar(50) NOT NULL COMMENT 'keşif tarihi',
  `discoverer` varchar(100) NOT NULL COMMENT 'ilk gözlemleyen kişi',
  `moons` int(11) NOT NULL COMMENT 'uydu sayısı',
  `model_embed_code` text NOT NULL,
  `description_tr` text NOT NULL COMMENT 'Türkçe açıklama'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `gezegenler`
--

INSERT INTO `gezegenler` (`id`, `name_tr`, `discovery_date`, `discoverer`, `moons`, `model_embed_code`, `description_tr`) VALUES
(1, 'Dünya\r\n', 'Antik Dönem', 'bilinmiyor', 1, 'assets/models/dunya2.glb', 'Üzerinde Yaşam Bulunan Tek Gezegen'),
(2, 'Mars', 'Antik Dönem', 'Bilinmiyor', 2, 'assets/models/mars3.glb', 'Kızıl gezegen olarak bilinen komşumuz.'),
(3, 'Venüs', 'Antik Dönem', 'Bilinmiyor', 0, 'assets/models/venus_v1.1.glb', 'Ters Dönüş: Çoğu gezegenin aksine Venüs, kendi ekseni etrafında saat yönünde (doğudan batıya) döner. Yani Venüs\'te olsaydınız, Güneş batıdan doğar, doğudan batardı.'),
(4, 'Merkür', 'Antik Dönem', 'Bilinmiyor', 0, 'assets/models/mercury.glb', '\"Güneş Sistemi\'nin en küçük ve Güneş\'e en yakın gezegeni olan Merkür, Ay\'dan sadece biraz daha büyüktür. Atmosferi neredeyse hiç olmadığı için yüzeyi göktaşlarının çarptığı kraterlerle doludur. Güneş\'e çok yakın olmasına rağmen, ısısını tutacak bir atmosferi bulunmadığından gece ve gündüz arasındaki sıcaklık farkı 600 dereceyi bulabilir (gündüz 430°C, gece -180°C). Kendi ekseni etrafında çok yavaş dönerken Güneş etrafında o kadar hızlı hareket eder ki, Merkür\'de bir yıl sadece 88 Dünya günü sürer.\"'),
(5, 'Jüpiter', 'Antik Dönem', 'Bilinmiyor', 95, 'assets/models/realistic_jupiter.glb', '\"Güneş Sistemi\'nin en büyük gezegeni olan Jüpiter, o kadar devasadır ki içine 1.300\'den fazla Dünya sığabilir. Bir gaz devi olduğu için üzerinde yürüyebileceğiniz katı bir yüzeyi yoktur; çoğunlukla hidrojen ve helyumdan oluşur. En meşhur özelliği, içine üç tane Dünya\'nın sığabileceği kadar büyük olan ve yüzyıllardır devam eden devasa fırtına \'Büyük Kırmızı Leke\'dir. Güçlü kütle çekimi sayesinde sisteme giren pek çok göktaşı ve kuyruklu yıldızı kendine çekerek iç gezegenler için koruyucu bir kalkan görevi görür.\"'),
(6, 'Satürn', 'Antik Dönem', 'Bilinmiyor', 146, 'assets/models/saturn.glb', '\"Satürn, Güneş\'ten uzaklık sırasına göre altıncı, büyüklük açısından ise Jüpiter\'den sonra ikinci sırada yer alan dev bir gaz gezegenidir. Onu diğerlerinden ayıran en belirgin özelliği, buz ve kaya parçacıklarından oluşan muazzam halka sistemidir. Bu halkalar binlerce kilometre genişliğe yayılsa da kalınlıkları yer yer sadece birkaç on metre kadardır. Satürn o kadar düşük bir yoğunluğa sahiptir ki, eğer onu içine alacak kadar büyük bir su dolu küvet olsaydı, bu devasa gezegen suyun üzerinde yüzerdi.\"'),
(7, 'Uranüs', 'Antik Dönem', 'Bilinmiyor', 27, 'assets/models/uranus.glb', '\"Güneş Sistemi\'nin yedinci gezegeni olan Uranüs, bir \'buz devi\' olarak sınıflandırılır. Onu diğer tüm gezegenlerden ayıran en tuhaf özelliği, eksen eğikliğinin yaklaşık 98 derece olmasıdır; yani Uranüs, Güneş\'in etrafında adeta yuvarlanan bir varil gibi yan yatmış şekilde döner. Atmosferi hidrojen ve helyumun yanı sıra metan gazı içerir, bu da ona kendine has turkuaz-mavi rengini verir. Çok ince ve belirgin olmayan halkaları vardır ve Güneş Sistemi\'ndeki en soğuk atmosfere (yaklaşık -224°C) sahip gezegendir.\"'),
(8, 'Neptün', 'Antik Dönem', 'Bilinmiyor', 14, 'assets/models/neptune.glb', '\"Güneş Sistemi\'nin sekizinci ve en uzak gezegeni olan Neptün, adeta kozmik bir buz devidir. Gözle görülmesi mümkün olmayan bu gezegen, matematiksel hesaplamalarla yeri tespit edilerek keşfedilen ilk gezegendir. Yoğun bir mavi renge sahip olan Neptün\'ün atmosferinde, saatteki hızı 2.100 kilometreye ulaşan, ses hızından bile daha hızlı esen korkunç rüzgarlar hüküm sürer. Tıpkı Jüpiter\'deki gibi \'Büyük Karanlık Leke\' olarak bilinen devasa bir fırtına sistemine sahiptir ve Güneş\'e o kadar uzaktır ki Neptün\'de bir yıl tam 165 Dünya yılı sürer.\"');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `is_admin`) VALUES
(1, 'deneme1', 'deneme@test.com', '$2y$10$b1/RXUsT1hKPPwjUiHzH9ukyZbhcetzdHpT.4zghTB8uNcBHVc7E2', 0),
(2, 'Menaf', 'menafdegirmenci75@gmail.com', '$2y$10$BmM6696DYLZ6fAUMhF7CBu8JlUJCqJLh3hJ0jcBA9/uC5cb6sQWde', 1);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `uydular`
--

CREATE TABLE `uydular` (
  `id` int(11) NOT NULL,
  `name_tr` varchar(100) NOT NULL,
  `planet_id` int(11) NOT NULL,
  `description_tr` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `gezegenler`
--
ALTER TABLE `gezegenler`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Tablo için indeksler `uydular`
--
ALTER TABLE `uydular`
  ADD PRIMARY KEY (`id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `gezegenler`
--
ALTER TABLE `gezegenler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Gezegen ID''si', AUTO_INCREMENT=9;

--
-- Tablo için AUTO_INCREMENT değeri `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `uydular`
--
ALTER TABLE `uydular`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
