<?php
/* Veritabanı Bağlantı Ayarları */
// Bu ayarlar, XAMPP'nin varsayılanları ve sizin oluşturduğunuz DB adıdır.
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); 
define('DB_PASSWORD', '');     
define('DB_NAME', 'gok_yuzu'); // Veritabanı adı (Projenizle aynı)

// Veritabanına bağlantı oluştur
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Bağlantı kontrolü
if($link === false){
    // Eğer burası çalışırsa, MySQL çalışmıyor veya DB adı yanlış demektir.
    die("HATA: Veritabanına bağlanılamadı. " . mysqli_connect_error());
}
?>