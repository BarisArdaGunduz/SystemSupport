<?php
session_start();

include "yapilandirma/veritabani.php";

$hata = "";

$tip = $_GET["tip"] ?? "musteri";

$izinli_roller = [
    "admin" => "Admin",
    "personel" => "Personel",
    "musteri" => "Musteri"
];

$beklenen_rol = $izinli_roller[$tip] ?? "Musteri";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $e_posta = trim($_POST["e_posta"]);
    $sifre = $_POST["sifre"];

    $sql = "
        SELECT 
            k.kullanici_id,
            k.ad,
            k.soyad,
            k.e_posta,
            k.sifre_hash,
            r.rol_adi
        FROM kullanicilar k
        INNER JOIN kullanici_rolleri kr 
            ON k.kullanici_id = kr.kullanici_id
        INNER JOIN roller r 
            ON kr.rol_id = r.rol_id
        WHERE k.e_posta = ?
        LIMIT 1
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $e_posta);
    $stmt->execute();

    $sonuc = $stmt->get_result();

    if ($sonuc->num_rows > 0) {

        $kullanici = $sonuc->fetch_assoc();

        if (password_verify($sifre, $kullanici["sifre_hash"])) {

            if ($kullanici["rol_adi"] != $beklenen_rol) {

                $hata = "Bu giriş ekranı sizin rolünüz için uygun değil!";

            } else {

                $_SESSION["kullanici_id"] = $kullanici["kullanici_id"];
                $_SESSION["ad_soyad"] = $kullanici["ad"] . " " . $kullanici["soyad"];
                $_SESSION["rol"] = $kullanici["rol_adi"];

                if ($kullanici["rol_adi"] == "Admin") {

                    header("Location: admin/panel.php");
                    exit();

                } elseif ($kullanici["rol_adi"] == "Personel") {

                    header("Location: personel/panel.php");
                    exit();

                } else {

                    header("Location: musteri/panel.php");
                    exit();
                }
            }

        } else {

            $hata = "E-posta veya şifre hatalı!";
        }

    } else {

        $hata = "E-posta veya şifre hatalı!";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Destek Merkezi</title>


<link rel="stylesheet" href="giris.css">
</head>

<body>

<div class="container">

<div class="left">

<h1>
Barış Arda Gündüz <br>
Çağrı Merkezi<br>
Destek Sistemi
</h1>

<p>
Modern Barış Arda Gündüz Destek Sistemi ile müşteri memnuniyetini artırın, talepleri hızlıca yönetin ve destek süreçlerinizi kolaylaştırın.
</p>

<div class="icons">

<div class="icon">🎧</div>
<div class="icon">💬</div>
<div class="icon">📞</div>

</div>

</div>

<div class="right">

<div class="roles">

<a href="giris.php?tip=admin"
class="<?php echo $tip == 'admin' ? 'active' : ''; ?>">
Admin
</a>

<a href="giris.php?tip=personel"
class="<?php echo $tip == 'personel' ? 'active' : ''; ?>">
Personel
</a>

<a href="giris.php?tip=musteri"
class="<?php echo $tip == 'musteri' ? 'active' : ''; ?>">
Müşteri
</a>

</div>

<h2>
<?php echo $beklenen_rol; ?> Girişi
</h2>

<?php if(!empty($hata)) { ?>

<div class="error">
<?php echo $hata; ?>
</div>

<?php } ?>

<form method="POST"
action="giris.php?tip=<?php echo $tip; ?>">

<div class="form-group">

<label>E-posta</label>

<input
type="email"
name="e_posta"
placeholder="ornek@mail.com"
required>

</div>

<div class="form-group">

<label>Şifre</label>

<input
type="password"
name="sifre"
placeholder="Şifrenizi giriniz"
required>

</div>

<div class="forgot">
 <a href="/cagri_destek_sistemi/sifremi_unuttum.php">
        Şifremi Unuttum
    </a>
</div>

<button type="submit" class="login-btn">
Giriş Yap
</button>

</form>

<?php if($tip == "musteri") { ?>

<div class="register">

Hesabınız yok mu?

<a href="kayit_ol.php">Kayıt Ol</a>

</div>

<?php } ?>

</div>

</div>

</body>
</html>