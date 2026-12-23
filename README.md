# System Support

PHP tabanlı çok rollü (Yönetici, Personel, Müşteri) destek ve çağrı kayıt ve kontrol sistemi.

## Genel Bakış

Uygulama oturum/rol bazlı üç ana panelden oluşuyor: müşteri talep ve geri bildirim akışı, personel çağrı/talep güncelleme ekranları ve yönetici raporlama/tanımlama modülleri.

## Dizin ve Dosya Yapısı

- `giris.php`, `kayit_ol.php`, `sifremi_unuttum.php`, `cikis.php` — Kimlik doğrulama ve oturum akışı
- `yapilandirma/veritabani.php` — Veritabanı yapılandırma dosyası
- `admin/` — Yönetici modülleri (`panel.php`, `talepler.php`, `cagri_kayitlari.php`, `departmanlar.php`, `duyurular.php`, `geri_bildirimler.php`, `kullanicilar.php`, `musteriler.php`, `personeller.php`, `personel_ekle.php`, `raporlar.php`, `script.js`, CSS dosyaları)
- `personel/` — Personel modülleri (`panel.php`, `taleplerim.php`, `talep_detay_guncelleme.php`, `cagri_kayitlari.php`, `geri_bildirimler.php`, `panel.css`)
- `musteri/` — Müşteri modülleri (`panel.php`, `talep_olustur.php`, `taleplerim.php`, `duyurular.php`, `geri_bildirim.php`, `panel.css`)

## Kurulum ve Çalıştırma

1. Arşivi açın ve `SystemCallSupport/SystemSupport/` dizinini PHP destekleyen bir sunucuya yerleştirin.
2. `yapilandirma/veritabani.php` içindeki veritabanı ayarlarını yapılandırın.
3. Gerekli veritabanı şemasını içe aktarın ve `giris.php` üzerinden uygulamayı açın.

## Notlar

- Yayın ortamına almadan önce `yapilandirma/veritabani.php` dosyasındaki kimlik bilgilerini ve rol/yetki kontrollerini gözden geçirin.