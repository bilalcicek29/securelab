<?php
// admin.php — Yönetici Paneli

require_once 'config.php';

// Oturum açılmamışsa ya da rolü 'admin' değilse buraya erişimi tamamen engelle ve index'e at
if (!isset($_SESSION['kullanici']) || $_SESSION['rol'] != 'admin') {
    header("Location: index.php");
    exit;
}

// Tüm veritabanı kayıtlarını istatistik amaçlı çekiyoruz
$kullanicilar = $conn->query("SELECT id, username, role FROM users");
$yorumlar     = $conn->query("SELECT * FROM yorumlar ORDER BY tarih DESC");
$dosyalar     = $conn->query("SELECT * FROM dosyalar ORDER BY tarih DESC");
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>SecureLab — Yönetim Merkezi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="sayfa">
    <div class="ustbar">
        <h1>SECURELAB YÖNETİCİ PANELİ (KONTROL MERKEZİ)</h1>
        <div class="ustbar-sag">
            <span>👑 SYSTEM_ADMIN: <?= htmlspecialchars($_SESSION['kullanici']) ?></span>
            <a href="logout.php" class="btn-cikis">Çıkış Yap</a>
        </div>
    </div>

    <div class="panel">
        <h2>// SİSTEMDEKİ KULLANICILAR</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Kullanıcı Adı</th>
                <th>Yetki Rolü</th>
            </tr>
            <?php while ($k = $kullanicilar->fetch_assoc()): ?>
            <tr>
                <td><?= $k['id'] ?></td>
                <td><?= htmlspecialchars($k['username']) ?></td>
                <td><span class="badge <?= $k['role'] == 'admin' ? 'badge-kirmizi' : 'badge-mavi' ?>"><?= strtoupper($k['role']) ?></span></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <div class="panel">
        <h2>// VERİTABANINA DÜŞEN TÜM YORUMLAR (XSS İZLEME)</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Yorum İçeriği</th>
                <th>Kayıt Tarihi</th>
            </tr>
            <?php if ($yorumlar && $yorumlar->num_rows > 0): ?>
                <?php while ($y = $yorumlar->fetch_assoc()): ?>
                <tr>
                    <td><?= $y['id'] ?></td>
                    <td><?= htmlspecialchars($y['yorum']) ?></td>
                    <td><?= $y['tarih'] ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="3" class="bos-metin">Veritabanında yorum bulunamadı.</td></tr>
            <?php endif; ?>
        </table>
    </div>

    <div class="panel">
        <h2>// YÜKLENEN DOSYALARIN LOG KAYITLARI</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Dosya Adı / Bağlantı</th>
                <th>Yüklenme Tarihi</th>
            </tr>
            <?php if ($dosyalar && $dosyalar->num_rows > 0): ?>
                <?php while ($d = $dosyalar->fetch_assoc()): ?>
                <tr>
                    <td><?= $d['id'] ?></td>
                    <td><a href="uploads/<?= htmlspecialchars($d['dosya']) ?>" target="_blank" style="color: #ffd166;"><?= htmlspecialchars($d['dosya']) ?></a></td>
                    <td><?= $d['tarih'] ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="3" class="bos-metin">Sisteme yüklenmiş dosya yok.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</div>
</body>
</html>