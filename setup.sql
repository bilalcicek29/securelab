-- setup.sql — Veritabanı ve Tablo Kurulumları

-- Eğer daha önceden varsa eski veritabanını siliyoruz ki temiz bir kurulum olsun
DROP DATABASE IF EXISTS securelab_db;
CREATE DATABASE securelab_db CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci;
USE securelab_db;

-- 1. Kullanıcılar Tablosu (Admin ve Normal Kullanıcı Girişi İçin)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL, -- Şifreler MD5 formatında saklanacak
    role VARCHAR(10) DEFAULT 'user'  -- 'admin' veya 'user' rolü
);

-- 2. Yorumlar Tablosu (Stored XSS Zafiyetini Göstermek İçin)
CREATE TABLE yorumlar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    yorum TEXT NOT NULL,
    tarih TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Dosyalar Tablosu (File Upload Zafiyetini Göstermek İçin)
CREATE TABLE dosyalar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dosya VARCHAR(255) NOT NULL,
    tarih TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Test Hesapları: İkisinin de şifresi düz metin olarak '123456'dır.
INSERT INTO users (username, password, role) VALUES
('admin', MD5('123456'), 'admin'),
('kullanici', MD5('123456'), 'user');