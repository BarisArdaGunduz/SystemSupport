<?php
session_start();

include "yapilandirma/veritabani.php";

$hata = "";
$basarili = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $ad = trim($_POST["ad"]);
    $soyad = trim($_POST["soyad"]);
    $e_posta = trim($_POST["e_posta"]);
    $telefon = trim($_POST["telefon"]);
    $sifre = $_POST["sifre"];
    $sifre_tekrar = $_POST["sifre_tekrar"];

    if ($ad == "" || $soyad == "" || $e_posta == "" || $sifre == "" || $sifre_tekrar == "") {
        $hata = "Lütfen zorunlu alanları doldurunuz.";
    } elseif ($sifre != $sifre_tekrar) {
        $hata = "Şifreler eşleşmiyor.";
    } else {

        $kontrol_sql = "SELECT kullanici_id FROM kullanicilar WHERE e_posta = ?";
        $stmt = $conn->prepare($kontrol_sql);
        $stmt->bind_param("s", $e_posta);
        $stmt->execute();
        $kontrol = $stmt->get_result();

        if ($kontrol->num_rows > 0) {
            $hata = "Bu e-posta adresi zaten kayıtlı.";
        } else {

            $sifre_hash = password_hash($sifre, PASSWORD_DEFAULT);

            $ekle_sql = "
                INSERT INTO kullanicilar
                (ad, soyad, e_posta, sifre_hash, telefon, kayit_tarihi, departman_id)
                VALUES (?, ?, ?, ?, ?, NOW(), NULL)
            ";

            $stmt = $conn->prepare($ekle_sql);
            $stmt->bind_param("sssss", $ad, $soyad, $e_posta, $sifre_hash, $telefon);

            if ($stmt->execute()) {

                $yeni_kullanici_id = $stmt->insert_id;

                $rol_sql = "SELECT rol_id FROM roller WHERE rol_adi = 'Musteri' LIMIT 1";
                $rol_sonuc = $conn->query($rol_sql);

                if ($rol_sonuc && $rol_sonuc->num_rows > 0) {

                    $rol = $rol_sonuc->fetch_assoc();
                    $rol_id = $rol["rol_id"];

                    $kr_sql = "
                        INSERT INTO kullanici_rolleri
                        (kullanici_id, rol_id)
                        VALUES (?, ?)
                    ";

                    $stmt = $conn->prepare($kr_sql);
                    $stmt->bind_param("ii", $yeni_kullanici_id, $rol_id);

                    if ($stmt->execute()) {
                        $basarili = "Kayıt başarılı. Giriş sayfasına yönlendiriliyorsunuz.";

                        header("refresh:2;url=giris.php?tip=musteri");
                    } else {
                        $hata = "Kullanıcı oluşturuldu fakat rol atanamadı.";
                    }

                } else {
                    $hata = "Musteri rolü bulunamadı. Roller tablosunu kontrol edin.";
                }

            } else {
                $hata = "Kayıt sırasında hata oluştu.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol | Barış Arda Gündüz Destek </title>
    <link rel="stylesheet" href="kayit_ol_sifre_unut.css">
</head>
<body>

<div class="kayit-sayfasi">

    <div class="kayit-kutusu">

        <div class="logo">
            <div class="logo-icon">D</div>
            <div>
                <h2>Barış Arda Gündüz Destek</h2>
                <span>Yeni Müşteri Kaydı</span>
            </div>
        </div>

        <h1>Kayıt Ol</h1>
        <p class="aciklama">
            Destek talebi oluşturmak ve taleplerinizi takip etmek için müşteri hesabı oluşturun.
        </p>

        <?php if ($hata != "") { ?>
            <div class="hata">
                <?php echo $hata; ?>
            </div>
        <?php } ?>

        <?php if ($basarili != "") { ?>
            <div class="basarili">
                <?php echo $basarili; ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="form-satir">
                <div class="form-grup">
                    <label>Ad</label>
                    <input type="text" name="ad" required>
                </div>

                <div class="form-grup">
                    <label>Soyad</label>
                    <input type="text" name="soyad" required>
                </div>
            </div>

            <div class="form-grup">
                <label>E-posta</label>
                <input type="email" name="e_posta" required>
            </div>

            <div class="form-grup">
                <label>Telefon</label>
                <input type="text" name="telefon" placeholder="05xx xxx xx xx">
            </div>

            <div class="form-grup">
                <label>Şifre</label>
                <input type="password" name="sifre" required>
            </div>

            <div class="form-grup">
                <label>Şifre Tekrar</label>
                <input type="password" name="sifre_tekrar" required>
            </div>

            <button type="submit">Müşteri Kaydı Oluştur</button>

        </form>

        <div class="giris-link">
            Zaten hesabınız var mı?
            <a href="giris.php?tip=musteri">Giriş yap</a>
        </div>

    </div>

</div>

</body>
</html>