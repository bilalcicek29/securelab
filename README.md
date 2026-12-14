# SecureLab

Siber güvenlik akademik tez projesi. Kasıtlı olarak zafiyetli yazılmış bir PHP web uygulamasıdır.
Her zafiyetin yanında güvenli versiyonu da vardır, böylece aradaki fark karşılaştırılabilir.

## ⚠ Uyarı

Bu uygulama **bilerek açıklı** yazılmıştır. Sadece kendi bilgisayarında (localhost) çalıştır. 
İnternete açık bir sunucuya **asla** koyma, özellikle dosya yükleme kısmı sunucunu ele geçirmeye açıktır.

## Zafiyetler

| Sayfa | Zafiyet | Güvenli çözüm |
|---|---|---|
| `index.php` | SQL Injection | Prepared Statement |
| `user.php` | Stored XSS | htmlspecialchars |
| `upload.php` | Zararlı dosya yükleme | Uzantı + MIME (magic bytes) kontrolü |

Her sayfanın başındaki `$guvenli_mod` değişkeni `false` ise zafiyet aktif, `true` ise güvenli mod aktif olur.

## Kurulum

1. [XAMPP](https://www.apachefriends.org) kur, Apache ve MySQL'i başlat.
2. Proje dosyalarını `htdocs/securelab` klasörüne koy.
3. phpMyAdmin'i aç ve `setup.sql` dosyasını içe aktar (veritabanı otomatik oluşur).
4. Tarayıcıda şu adresi aç:

```text
http://localhost/securelab/index.php
```

## Test hesapları

| Kullanıcı | Şifre | Rol |
|---|---|---|
| admin | 123456 | admin |
| kullanici | 123456 | user |

## Dosya yapısı

```text
securelab/
├── index.php    # giriş (SQL Injection)
├── user.php     # yorum paneli (Stored XSS)
├── upload.php   # dosya yükleme
├── admin.php    # yönetici paneli
├── logout.php
├── config.php   # veritabanı bağlantısı
├── setup.sql    # veritabanı kurulumu
└── style.css
```

## Not

Bu proje sadece eğitim ve akademik amaçlıdır.