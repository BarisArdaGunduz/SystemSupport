<?php
session_start();

include "yapilandirma/veritabani.php";

$hata = "";
$basarili = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $e_posta = trim($_POST["e_posta"]);
    $yeni_sifre = $_POST["yeni_sifre"];
    $yeni_sifre_tekrar = $_POST["yeni_sifre_tekrar"];

    if ($e_posta == "" || $yeni_sifre == "" || $yeni_sifre_tekrar == "") {
        $hata = "Lütfen tüm alanları doldurunuz.";
    } elseif ($yeni_sifre != $yeni_sifre_tekrar) {
        $hata = "Şifreler eşleşmiyor.";
    } else {

        $kontrol_sql = "
            SELECT kullanici_id
            FROM kullanicilar
            WHERE e_posta = ?
            LIMIT 1
        ";

        $stmt = $conn->prepare($kontrol_sql);
        $stmt->bind_param("s", $e_posta);
        $stmt->execute();
        $sonuc = $stmt->get_result();

        if ($sonuc->num_rows == 0) {
            $hata = "Bu e-posta adresi sistemde kayıtlı değil.";
        } else {

            $sifre_hash = password_hash($yeni_sifre, PASSWORD_DEFAULT);

            $guncelle_sql = "
                UPDATE kullanicilar
                SET sifre_hash = ?
                WHERE e_posta = ?
            ";

            $stmt = $conn->prepare($guncelle_sql);
            $stmt->bind_param("ss", $sifre_hash, $e_posta);

            if ($stmt->execute()) {
                $basarili = "Şifreniz başarıyla güncellendi. Giriş sayfasına yönlendiriliyorsunuz.";
                header("refresh:2;url=giris.php");
            } else {
                $hata = "Şifre güncellenirken hata oluştu.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Şifremi Unuttum | Barış Arda Gündüz Destek</title>
    <link rel="stylesheet" href="kayit_ol_sifre_unut.css">
</head>
<body>

<div class="kayit-sayfasi">

    <div class="kayit-kutusu">

        <div class="logo">
            <div class="logo-icon">D</div>
            <div>
                <h2>Barış Arda Gündüz Destek</h2>
                <span>Şifre Yenileme</span>
            </div>
        </div>

        <h1>Şifremi Unuttum</h1>

        <p class="aciklama">
            Sistemde kayıtlı e-posta adresinizi girerek yeni şifrenizi belirleyebilirsiniz.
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

            <div class="form-grup">
                <label>E-posta Adresi</label>
                <input type="email" name="e_posta" required>
            </div>

            <div class="form-grup">
                <label>Yeni Şifre</label>
                <input type="password" name="yeni_sifre" required>
            </div>

            <div class="form-grup">
                <label>Yeni Şifre Tekrar</label>
                <input type="password" name="yeni_sifre_tekrar" required>
            </div>

            <button type="submit">Şifreyi Güncelle</button>

        </form>

        <div class="giris-link">
            Şifrenizi hatırladınız mı?
            <a href="giris.php">Giriş yap</a>
        </div>

    </div>

</div>

</body>
</html>