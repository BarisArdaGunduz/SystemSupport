<?php
session_start();

include "../yapilandirma/veritabani.php";
$conn->set_charset("utf8mb4");

if (!isset($_SESSION["kullanici_id"]) || $_SESSION["rol"] != "Musteri") {
    header("Location: ../giris.php");
    exit();
}

$musteri_id = $_SESSION["kullanici_id"];
$mesaj = "";

/* Departmanları çek */
$departmanlar = $conn->query("
    SELECT * FROM departmanlar
    ORDER BY departman_adi ASC
");

/* Form gönderildi */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $baslik = trim($_POST["baslik"]);
    $aciklama = trim($_POST["aciklama"]);
    $departman_id = (int)$_POST["departman_id"];
    $oncelik_durumu = trim($_POST["oncelik_durumu"]);

    $durum_id = 1;

    if (!empty($baslik) && !empty($aciklama) && !empty($oncelik_durumu)) {

    /* EN AZ YOĞUN PERSONELİ BUL */

    $personelSorgu = $conn->prepare("
        SELECT 
            k.kullanici_id,

            COUNT(ta.atama_id) AS aktif_talep

        FROM kullanicilar k

        INNER JOIN kullanici_rolleri kr
            ON k.kullanici_id = kr.kullanici_id

        INNER JOIN roller r
            ON kr.rol_id = r.rol_id

        LEFT JOIN talep_atamalari ta
            ON k.kullanici_id = ta.personel_id

        LEFT JOIN talepler t
            ON ta.talep_id = t.talep_id
            AND t.durum_id != 3

        WHERE
            r.rol_adi = 'Personel'
            AND k.departman_id = ?

        GROUP BY k.kullanici_id

        ORDER BY aktif_talep ASC, k.kullanici_id ASC

        LIMIT 1
    ");

    $personelSorgu->bind_param("i", $departman_id);

    $personelSorgu->execute();

    $personelSonuc = $personelSorgu->get_result();

    /* PERSONEL YOKSA */

    if ($personelSonuc->num_rows <= 0) {

        $mesaj = "Bu departmanda atanacak personel bulunamadı.";

    } else {

        $personel = $personelSonuc->fetch_assoc();

$personel_id = $personel["kullanici_id"];

/* PERSONEL ADINI ÇEK */

$personelBilgi = $conn->prepare("
    SELECT ad, soyad
    FROM kullanicilar
    WHERE kullanici_id = ?
");

$personelBilgi->bind_param("i", $personel_id);

$personelBilgi->execute();

$personelSonucBilgi = $personelBilgi->get_result();

$personelVeri = $personelSonucBilgi->fetch_assoc();

$personel_adi = $personelVeri["ad"] . " " . $personelVeri["soyad"];

        /* TALEP OLUŞTUR */

        $sorgu = $conn->prepare("
            INSERT INTO talepler
            (
                musteri_id,
                hedef_departman_id,
                durum_id,
                baslik,
                aciklama,
                oncelik_durumu,
                olusturma_tarihi
           )
            VALUES (?, ?, ?, ?, ?, ?, NOW())
      ");

        $sorgu->bind_param(
            "iiisss",
            $musteri_id,
            $departman_id,
            $durum_id,
            $baslik,
            $aciklama,
            $oncelik_durumu
       );

        /* TALEP EKLENDİYSE*/

        if ($sorgu->execute()) {

            $talep_id = $conn->insert_id;

            /* PERSONEL ATA */

            $atama = $conn->prepare("
                INSERT INTO talep_atamalari
                (
                    talep_id,
                    personel_id,
                    atama_tarihi
                )
                VALUES (?, ?, NOW())
           ");

            $atama->bind_param(
                "ii",
                $talep_id,
                $personel_id
            );

            if ($atama->execute()) {

                $mesaj = "Talep başarıyla oluşturuldu ve <b>" . htmlspecialchars($personel_adi) . "</b> adlı personele atandı.";

            } else {

                $mesaj = "Talep oluşturuldu fakat atama yapılamadı.";
           }

        } else {

            $mesaj = "Talep oluşturulurken hata oluştu.";
        }
    }

    } else {
        $mesaj = "Lütfen tüm alanları doldurun.";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Talep Oluştur</title>

    <link rel="stylesheet" href="panel.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            min-height: 100vh;
            margin: 0;
            padding: 40px 20px;
            background: linear-gradient(135deg, #450a0a, #7f1d1d, #dc2626);
            overflow-x: hidden;
        }
    </style>
</head>

<body>

<div class="form-box">
    <a href="taleplerim.php" class="back-btn">
    <i class="fa-solid fa-arrow-left"></i>
    Geri Dön
</a>

    <h1>
        <i class="fa-solid fa-ticket"></i>
        Talep Oluştur
    </h1>

    <?php if($mesaj != "") { ?>
        <div class="mesaj">
            <?php echo $mesaj; ?>
        </div>
    <?php } ?>

    <form method="POST">

        <div class="input-group">
            <label>Talep Başlığı</label>
            <input type="text" name="baslik" required>
        </div>

        <div class="input-group">
            <label>Talep Açıklaması</label>
            <textarea name="aciklama" required></textarea>
        </div>

        <div class="input-group">
            <label>Departman</label>
            <select name="departman_id" required>
                <option value="">Seçiniz</option>

                <?php while($departman = $departmanlar->fetch_assoc()) { ?>
                    <option value="<?php echo $departman["departman_id"]; ?>">
                        <?php echo htmlspecialchars($departman["departman_adi"]); ?>
                    </option>
                <?php } ?>

            </select>
        </div>

        <div class="input-group">
            <label>Öncelik Durumu</label>

            <select name="oncelik_durumu" required>
                <option value="Dusuk">Düşük</option>
                <option value="Orta">Orta</option>
                <option value="Yuksek">Yüksek</option>
                <option value="Acil">Acil</option>
            </select>
        </div>

        <button type="submit">
            Talep Oluştur
        </button>

    </form>

</div>

</body>
</html>