<?php
session_start();
include "../yapilandirma/veritabani.php";

if (!isset($_SESSION["kullanici_id"]) || $_SESSION["rol"] != "Personel") {
    header("Location: ../giris.php?tip=personel");
    exit();
}

$personel_id = $_SESSION["kullanici_id"];
$ad_soyad = $_SESSION["ad_soyad"];

$talep_id = $_GET["id"] ?? 0;

$durumlar = $conn->query("SELECT * FROM talep_durumlari");

$sql = "
SELECT 
    t.talep_id,
    t.baslik,
    t.aciklama,
    t.oncelik_durumu,
    t.olusturma_tarihi,
    td.durum_adi,
    k.ad,
    k.soyad
FROM talepler t
INNER JOIN talep_atamalari ta ON t.talep_id = ta.talep_id
INNER JOIN kullanicilar k ON t.musteri_id = k.kullanici_id
INNER JOIN talep_durumlari td ON t.durum_id = td.durum_id
WHERE t.talep_id = ? AND ta.personel_id = ?
LIMIT 1
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $talep_id, $personel_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Talep bulunamadı.";
    exit();
}

$row = $result->fetch_assoc();

// GÜNCELLEME İŞLEMİ
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $yeni_durum = $_POST["durum"];
    $yeni_oncelik = $_POST["oncelik"];

    $update = $conn->prepare("
        UPDATE talepler 
        SET durum_id = ?, oncelik_durumu = ?
        WHERE talep_id = ?
    ");

    $update->bind_param("isi", $yeni_durum, $yeni_oncelik, $talep_id);
    $update->execute();

    // MESAJI SESSION'A AT
    $_SESSION["basari"] = "Talep başarıyla güncellendi.";

    header("Location: talep_detay_guncelleme.php?id=" . $talep_id);
    exit();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Talep Detayı</title>
<link rel="stylesheet" href="panel.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

       <div class="logo">
            <div class="logo-icon">
                <i class="ri-customer-service-2-fill"></i>
            </div>

            <div>
                <h2>Barış Arda Gündüz Destek</h2>
                <span>Personel Paneli</span>
            </div>
        </div>

        <nav>
            <a href="panel.php">
                <i class="fa-solid fa-chart-line"></i>
                Kontrol Paneli
            </a>

            <a href="taleplerim.php" class="active">
                <i class="fa-solid fa-ticket"></i>
                Atanan Talepler
            </a>

            <a href="../cikis.php" class="cikis-link">
                <i class="fa-solid fa-right-from-bracket"></i>
                Çıkış Yap
            </a>
        </nav>

        <div class="sidebar-footer">
            <p>Personel</p>
            <strong><?php echo $ad_soyad; ?></strong>
        </div>

    </aside>

    <!-- MAIN -->
    <main class="main">

        <!-- HERO -->
        <div class="hero page-header">

            <div>
                <span class="badge">Talep Detayı</span>

                <h1><?php echo $row["baslik"]; ?></h1>

                <p>
                    Müşteri: <?php echo $row["ad"] . " " . $row["soyad"]; ?>
                </p>
            </div>

        </div>

        <?php if (isset($_SESSION["basari"])) { ?>
    <div class="alert-success">
        <?php 
            echo $_SESSION["basari"]; 
            unset($_SESSION["basari"]); 
        ?>
    </div>
<?php } ?>

        <!-- INFO CARDS -->
        <section class="cards">

            <div class="stat-card">
                <div class="icon">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <span>Durum</span>
                <h2 style="font-size:20px;">
                    <?php echo $row["durum_adi"]; ?>
                </h2>
            </div>

            <div class="stat-card">
                <div class="icon">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <span>Öncelik</span>
                <h2 style="font-size:20px;">
                    <?php echo $row["oncelik_durumu"]; ?>
                </h2>
            </div>

            <div class="stat-card">
                <div class="icon">
                    <i class="fa-solid fa-calendar"></i>
                </div>
                <span>Oluşturulma</span>
                <h2 style="font-size:20px;">
                    <?php echo $row["olusturma_tarihi"]; ?>
                </h2>
            </div>

        </section>

        <form method="POST" class="update-form">

    <div class="section-title">
        <h2>Talep Güncelle</h2>
    </div>

    <div class="form-grid">

        <!-- DURUM -->
        <div class="form-group">
            <label>Durum</label>
            <select name="durum">
                <?php while($d = $durumlar->fetch_assoc()) { ?>
                    <option value="<?php echo $d["durum_id"]; ?>"
                        <?php if($d["durum_adi"] == $row["durum_adi"]) echo "selected"; ?>>
                        <?php echo $d["durum_adi"]; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <!-- ÖNCELİK -->
        <div class="form-group">
            <label>Öncelik</label>
            <select name="oncelik">
                <option value="Düşük" <?php if($row["oncelik_durumu"]=="Düşük") echo "selected"; ?>>Düşük</option>
                <option value="Orta" <?php if($row["oncelik_durumu"]=="Orta") echo "selected"; ?>>Orta</option>
                <option value="Yüksek" <?php if($row["oncelik_durumu"]=="Yüksek") echo "selected"; ?>>Yüksek</option>
            </select>
        </div>

    </div>

    <button type="submit" class="detail-btn">
        Güncelle
    </button>

</form>

        <!-- DESCRIPTION -->
        <div class="table-box">

            <div class="section-title">
                <h2>Açıklama</h2>
            </div>

            <p style="color:#374151; line-height:1.7; font-size:15px;">
                <?php echo nl2br($row["aciklama"]); ?>
            </p>

        </div>

    </main>

</div>

</body>
</html>