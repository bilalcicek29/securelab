<?php
// config.php — Sistem Ayarları ve Veritabanı Bağlantısı

// mysqli_report'u kapatıyoruz; çünkü SQL Injection testlerinde veritabanının 
// direkt PHP'yi çökertmesini değil, bizim zafiyetli kodla hatayı yönetmemizi sağlar.
mysqli_report(MYSQLI_REPORT_OFF);

// Kullanıcı giriş çıkışlarını ve rollerini hafızada tutmak için oturumu başlatıyoruz.
session_start();

// Veritabanı Bağlantısı (Sunucu, Kullanıcı Adı, Şifre, Veritabanı Adı)
$conn = new mysqli("localhost", "root", "", "securelab_db");

// Eğer bağlantıda hata varsa sistemi durdur ve hatayı ekrana yazdır.
if ($conn->connect_error) {
    die("Veritabanı bağlantı hatası: " . $conn->connect_error);
}

// Türkçe karakter sorunları yasamamak için bağlantı setini UTF-8 yapıyoruz.
$conn->set_charset("utf8mb4");
?>