<?php
// upload.php — Dosya Yükleme Laboratuvarı (Veritabanı Destekli)
require_once 'config.php';

if (!isset($_SESSION['kullanici'])) {
    header("Location: index.php");
    exit;
}

// 🎛️ MOD SEÇİMİ: false = Zafiyet Aktif, true = Güvenli Mod Aktif
$guvenli_mod = false;
$mesaj = "";
$mesaj_tur = "mesaj-basari";
$hedef_klasor = "uploads/";

if (!file_exists($hedef_klasor)) {
    mkdir($hedef_klasor, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['dosya'])) {
    $dosya_adi = basename($_FILES['dosya']['name']);
    $uzanti = strtolower(pathinfo($dosya_adi, PATHINFO_EXTENSION));
    $gecici_yer = $_FILES['dosya']['tmp_name'];
    
    if (!$guvenli_mod) {
        // ❌ [ZAFİYETLİ MOD]: Uzantı listesinde 'php' var, içerik denetlenmez!
        $izin_verilenler = ['jpg', 'jpeg', 'png', 'gif', 'php'];
        
        if (in_array($uzanti, $izin_verilenler)) {
            $son_konum = $hedef_klasor . $dosya_adi;
            if (move_uploaded_file($gecici_yer, $son_konum)) {
                $conn->query("INSERT INTO dosyalar (dosya) VALUES ('$dosya_adi')");
                $mesaj = "Dosya başarıyla yüklendi (Uzantı Kontrolü Geçildi)!";
            } else {
                $mesaj = "Teknik bir hata oluştu. Klasör yazma izinlerini kontrol edin.";
                $mesaj_tur = "mesaj-hata";
            }
        } else {
            $mesaj = "Hata: Sadece resim formatlarına (JPG, PNG, GIF, PHP) izin verilir!";
            $mesaj_tur = "mesaj-hata";
        }
    } else {
        // ✅ [GÜVENLİ MOD]: PHP uzantısı yasak + Finfo ile Magic Bytes Kontrolü Aktif!
        $izin_verilen_uzantilar = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($uzanti, $izin_verilen_uzantilar)) {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $gercek_mime = $finfo->file($gecici_yer);
            $guvenli_resim_tipleri = ['image/jpeg', 'image/png', 'image/gif'];

            if (in_array($gercek_mime, $guvenli_resim_tipleri)) {
                // Güvenlik için dosya adını rastgele yapıyoruz
                $yeni_ad = md5(uniqid()) . "." . $uzanti;
                $son_konum = $hedef_klasor . $yeni_ad;
                
                if (move_uploaded_file($gecici_yer, $son_konum)) {
                    $conn->query("INSERT INTO dosyalar (dosya) VALUES ('$yeni_ad')");
                    $mesaj = "🛡 Güvenli Kontrol: Dosya içeriği doğrulandı ve başarıyla yüklendi!";
                }
            } else {
                $mesaj = "❌ Kritik Güvenlik Engeli: Dosya içeriği sahte! Gerçek bir resim değil.";
                $mesaj_tur = "mesaj-hata";
            }
        } else {
            $mesaj = "❌ Hata: Güvenli modda .php uzantılı dosya yükleyemezsiniz!";
            $mesaj_tur = "mesaj-hata";
        }
    }
}

// Yüklenen dosyaları listeleme sorgusu
$dosyalar = $conn->query("SELECT * FROM dosyalar ORDER BY tarih DESC");
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>SecureLab — Dosya Yükleme</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="sayfa">
    <div class="ustbar">
        <h1>DOSYA YÜKLEME LABORATUVARI</h1>
        <div class="ustbar-sag">
            <a href="user.php" class="btn-link">← Geri Dön</a>
        </div>
    </div>

    <div class="panel">
        <?php if (!$guvenli_mod): ?>
            <span class="badge badge-sari">⚠ FILE UPLOAD ZAFİYETİ AKTİF</span>
        <?php else: ?>
            <span class="badge badge-mavi" style="background:rgba(0,229,255,0.1); color:#00e5ff; border:1px solid #00e5ff;">🛡 GÜVENLİ MOD AKTİF (MAGIC BYTES VERIFICATION)</span>
        <?php endif; ?>
        <h2>// SUNUCUYA RESİM YÜKLE</h2>
        
        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="dosya" required>
            <br><br>
            <button type="submit" class="btn btn-sari">DOSYAYI SUNUCUYA YÜKLE</button>
        </form>

        <?php if ($mesaj): ?>
            <p class="<?= $mesaj_tur ?>"><?= $mesaj ?></p>
        <?php endif; ?>
    </div>

   <div class="panel">
        <h2>// YÜKLENEN DOSYALARIN LİSTESİ</h2>
        <?php if ($dosyalar && $dosyalar->num_rows > 0): ?>
            <?php while ($d = $dosyalar->fetch_assoc()): ?>
                <div class="dosya-item">
                    📎 <a href="uploads/<?= htmlspecialchars($d['dosya']) ?>" target="_blank" style="color: #00e5ff; font-weight: bold;"><?= htmlspecialchars($d['dosya']) ?></a>
                    <span class="tarih">⏱ <?= $d['tarih'] ?></span>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="bos-metin">Henüz hiçbir dosya yüklenmedi.</p>
        <?php endif; ?>
    </div>
</body>
</html>