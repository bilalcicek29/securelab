<?php
// user.php — Kullanıcı Paneli (Stored XSS Laboratuvarı)
require_once 'config.php';

if (!isset($_SESSION['kullanici'])) {
    header("Location: index.php");
    exit;
}

// 🎛️ MOD SEÇİMİ: false = Zafiyet Aktif, true = Güvenli Mod Aktif
$guvenli_mod = false;
$mesaj = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['yorum'])) {
    $yorum = $_POST['yorum'];

    if (!$guvenli_mod) {
        // ❌ [ZAFİYETLİ KOD]: Girdi filtrelenmeden veritabanına yazılır
        $yorum_sql = $conn->real_escape_string($yorum);
        $sorgu = "INSERT INTO yorumlar (yorum) VALUES ('$yorum_sql')";
        $conn->query($sorgu);
    } 
    else {
        // ✅ [GÜVENLİ KOD]: Girdi veritabanına yazılmadan önce XSS'e karşı filtrelenir
        $guvenli_yorum = htmlspecialchars($yorum, ENT_QUOTES, 'UTF-8');
        $stmt = $conn->prepare("INSERT INTO yorumlar (yorum) VALUES (?)");
        $stmt->bind_param("s", $guvenli_yorum);
        $stmt->execute();
    }
    $mesaj = "Yorum başarıyla eklendi!";
}

$yorumlar = $conn->query("SELECT * FROM yorumlar ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>SecureLab — Kullanıcı Paneli</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="sayfa">
    <div class="ustbar">
        <h1>KULLANICI PANELİ</h1>
        <div class="ustbar-sag">
            <span>👤 <?= htmlspecialchars($_SESSION['kullanici']) ?></span>
            <a href="logout.php">Çıkış</a>
        </div>
    </div>

    <div class="panel">
        <?php if (!$guvenli_mod): ?>
            <span class="badge badge-kirmizi">⚠ STORED XSS ZAFİYETİ AKTİF</span>
        <?php else: ?>
            <span class="badge badge-mavi" style="background:rgba(0,229,255,0.1); color:#00e5ff; border:1px solid #00e5ff;">🛡 GÜVENLİ MOD AKTİF (HTMLSPECIALCHARS)</span>
        <?php endif; ?>
        <h2>// PANEL YORUMU BIRAK</h2>
        
        <form method="POST">
            <textarea name="yorum" rows="4" placeholder="<script>alert('XSS')</script>" required></textarea>
            <br>
            <button type="submit" class="btn btn-kirmizi" style="margin-top:10px;">YORUMU GÖNDER</button>
        </form>
        
        <?php if ($mesaj): ?>
            <p class="mesaj-basari"><?= $mesaj ?></p>
        <?php endif; ?>
    </div>

    <div class="panel">
        <h2>// DUVARDAKİ YORUMLAR</h2>
        <?php if ($yorumlar && $yorumlar->num_rows > 0): ?>
            <?php while ($y = $yorumlar->fetch_assoc()): ?>
                <div class="yorum-item" style="border-bottom: 1px solid #1e2d45; padding: 10px 0;">
                    <p>
                        <?php 
                        // Veritabanında zararlı kod olsa bile eğer güvenli mod aktifse htmlspecialchars ekrana basarken kodu etkisiz kılar!
                        if (!$guvenli_mod) {
                            echo $y['yorum']; 
                        } else {
                            echo htmlspecialchars($y['yorum'], ENT_QUOTES, 'UTF-8');
                        }
                        ?>
                    </p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="bos-metin">Henüz hiç yorum yapılmamış.</p>
        <?php endif; ?>
    </div>

    <div class="panel">
        <a href="upload.php" class="btn btn-sari">Dosya Yükleme Laboratuvarına Git →</a>
    </div>
</div>
</body>
</html>