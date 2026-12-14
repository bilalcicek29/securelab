<?php
// index.php — SQL Injection Test Alanı
require_once 'config.php';
$hata = "";

// 🎛️ MOD SEÇİMİ: false = Zafiyet Aktif, true = Güvenli Mod Aktif
$guvenli_mod = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kullanici = $_POST['kullanici'];
    $sifre     = $_POST['sifre'];

    if (!$guvenli_mod) {
        // ❌ [ZAFİYETLİ KOD]: SQL Injection Aktif
        $sorgu = "SELECT * FROM users WHERE username = '$kullanici' AND password = '" . md5($sifre) . "'";
        $sonuc = $conn->query($sorgu);
    } else {
        // ✅ [GÜVENLİ KOD]: Prepared Statement Aktif
        $md5_sifre = md5($sifre);
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
        $stmt->bind_param("ss", $kullanici, $md5_sifre);
        $stmt->execute();
        $sonuc = $stmt->get_result();
    }

    if ($sonuc && $sonuc->num_rows > 0) {
        $user = $sonuc->fetch_assoc();
        $_SESSION['kullanici'] = $user['username'];
        $_SESSION['rol']       = $user['role'];
        
        if ($user['role'] == 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: user.php");
        }
        exit;
    } else {
        $hata = "Kullanıcı adı veya şifre hatalı!";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>SecureLab — Giriş</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="sayfa-login">
    <div class="login-kutu">
        <div class="logo">
            <h1>SECURELAB</h1>
            <p>// Siber Güvenlik Akademik Tez Projesi</p>
        </div>

        <?php if (!$guvenli_mod): ?>
            <span class="badge badge-kirmizi">⚠ SQL INJECTION ZAFİYETİ AKTİF</span>
        <?php else: ?>
            <span class="badge badge-mavi" style="background:rgba(0,229,255,0.1); color:#00e5ff; border:1px solid #00e5ff;">🛡 GÜVENLİ MOD AKTİF (PREPARED STATEMENT)</span>
        <?php endif; ?>

        <form method="POST">
            <label>KULLANICI ADI</label>
            <input type="text" name="kullanici" placeholder="Örn: admin'--" required>

            <label>ŞİFRE</label>
            <input type="password" name="sifre" placeholder="Şifre giriniz">

            <button type="submit" class="btn btn-mavi btn-tam">GİRİŞ YAP</button>
        </form>

        <?php if ($hata): ?>
            <p class="mesaj-hata"><?= $hata ?></p>
        <?php endif; ?>

        <div class="ipucu ipucu-kirmizi">
            <strong>💡 Sunum Notu (SQL Injection):</strong><br>
            • <strong>Zafiyet Durumu:</strong> Kullanıcı adı kutusuna <code>admin'--</code> yazıp şifreye ne yazarsanız yazın admin olarak giriş yapar.<br>
            • <strong>Güvenli Durum:</strong> Prepared Statement kullanıldığında girdiler komut olarak çalıştırılamaz.
        </div>
    </div>
</div>
</body>
</html>