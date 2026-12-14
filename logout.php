<?php
// logout.php — Oturumu Kapatma Dosyası
require_once 'config.php';

// Hafızadaki tüm session (oturum) verilerini yok ediyoruz
$_SESSION = array();
session_destroy();

// Kullanıcıyı tekrardan giriş ekranına yönlendiriyoruz
header("Location: index.php");
exit;
?>