<?php
session_start();

if (!isset($_SESSION["kullanici_id"]) || $_SESSION["rol"] != "Musteri") {
    header("Location: ../giris.php");
    exit();
}

include "../yapilandirma/veritabani.php";

$kullanici_id = $_SESSION["kullanici_id"];

/* =========================
   İSTATİSTİKLER
========================= */

$talep_sayisi = $conn->query("
    SELECT COUNT(*) AS toplam 
    FROM talepler 
    WHERE musteri_id = $kullanici_id
")->fetch_assoc()["toplam"];

$bekleyen_talep = $conn->query("
    SELECT COUNT(*) AS toplam 
    FROM talepler 
    WHERE musteri_id = $kullanici_id AND durum_id = 1
")->fetch_assoc()["toplam"];

$cevaplanan_talep = $conn->query("
    SELECT COUNT(*) AS toplam 
    FROM talepler 
    WHERE musteri_id = $kullanici_id AND durum_id = 3
")->fetch_assoc()["toplam"];

/* =========================
   TALEPLER
========================= */

$son_talepler = $conn->query("
    SELECT 
        t.talep_id,
        t.baslik,
        t.aciklama,
        t.olusturma_tarihi,
        t.oncelik_durumu,
        td.durum_adi
    FROM talepler t
    INNER JOIN talep_durumlari td ON t.durum_id = td.durum_id
    WHERE t.musteri_id = $kullanici_id
    ORDER BY t.olusturma_tarihi DESC
    LIMIT 5
");

/* =========================
   DUYURULAR (HATASIZ)
========================= */

$duyurular = $conn->query("
    SELECT 
        baslik,
        icerik,
        baslangic_tarihi
    FROM duyurular
    WHERE aktif_mi = 1
    ORDER BY baslangic_tarihi DESC
    LIMIT 5
");
$ortalama_puan = $conn->query("
    SELECT 
        ROUND(AVG(gb.puan), 2) AS ortalama
    FROM geri_bildirimler gb
    INNER JOIN talepler t ON gb.talep_id = t.talep_id
    WHERE t.musteri_id = $kullanici_id
")->fetch_assoc()["ortalama"] ?? 0;
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Müşteri Paneli</title>

<link rel="stylesheet" href="panel.css">
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
   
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
                <span>Müşteri Paneli</span>
            </div>
        </div>

    <nav>
        <a class="active" href="panel.php">
            <i class="ri-dashboard-fill"></i> Ana Sayfa
        </a>

        <a href="talep_olustur.php">
            <i class="ri-add-circle-fill"></i> Talep Oluştur
        </a>

        <a href="taleplerim.php">
            <i class="fa-solid fa-ticket"></i> Taleplerim
        </a>

        <a href="duyurular.php">
            <i class="fa-solid fa-bullhorn"></i> Duyurular
        </a>

        <a href="geri_bildirim.php">
            <i class="ri-star-smile-fill"></i> Geri Bildirim
        </a>

        <a href="../cikis.php" class="cikis-link">
            <i class="fa-solid fa-right-from-bracket"></i> Çıkış Yap
        </a>
    </nav>

</aside>

<!-- MAIN -->
<main class="main">

<header class="hero">
    <div>
        <span class="badge">Müşteri Paneli</span>
        <h1>Destek Taleplerinizi Yönetin</h1>

        <p>
            Hoş geldiniz,
            <strong><?php echo htmlspecialchars($_SESSION["ad_soyad"]); ?></strong>.
        </p>
    </div>
     <div class="hero-card">
                <i class="ri-user-heart-fill"></i>
                <h3>Müşteri</h3>
                <p> Müşteri Hizmet Paneli</p>
            </div>
</header>

<section class="cards">

    <div class="stat-card">
        <div class="icon"><i class="ri-file-list-3-fill"></i></div>
        <span>Toplam Talep</span>
        <h2><?php echo $talep_sayisi; ?></h2>
    </div>

    <div class="stat-card">
        <div class="icon"><i class="ri-time-fill"></i></div>
        <span>Bekleyen</span>
        <h2><?php echo $bekleyen_talep; ?></h2>
    </div>

    <div class="stat-card">
        <div class="icon"><i class="ri-check-double-fill"></i></div>
        <span>Cevaplanan</span>
        <h2><?php echo $cevaplanan_talep; ?></h2>
    </div>
    <div class="stat-card">
    <div class="icon">
        <i class="fa-solid fa-face-smile"></i>
    </div>

    <span>Personel Değerlendirme Ortalaması</span>

    <h2>
        <?php echo $ortalama_puan ? $ortalama_puan . " / 5" : "0 / 5"; ?>
    </h2>
</div>

</section>

<section class="table-box">

    <div class="section-title">
        <h2>Son Taleplerim</h2>

        <a href="talep_olustur.php" class="add-btn">
            <i class="ri-add-line"></i> Yeni Talep
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Başlık</th>
                <th>Durum</th>
                <th>Öncelik</th>
                <th>Tarih</th>
            </tr>
        </thead>

        <tbody>

        <?php while ($row = $son_talepler->fetch_assoc()) { ?>

            <tr>
                <td>#<?php echo $row["talep_id"]; ?></td>
                <td><?php echo htmlspecialchars($row["baslik"]); ?></td>
                <td><span class="status"><?php echo $row["durum_adi"]; ?></span></td>
                <td><?php echo $row["oncelik_durumu"]; ?></td>
                <td><?php echo $row["olusturma_tarihi"]; ?></td>
            </tr>

        <?php } ?>

        </tbody>
    </table>

</section>

<section class="table-box" style="margin-top:25px;">

    <div class="section-title">
        <h2>Duyurular</h2>
    </div>

    <table>
        <thead>
            <tr>
                <th>Başlık</th>
                <th>İçerik</th>
                <th>Tarih</th>
            </tr>
        </thead>

        <tbody>

        <?php while ($d = $duyurular->fetch_assoc()) { ?>

            <tr>
                <td><?php echo htmlspecialchars($d["baslik"]); ?></td>
                <td><?php echo htmlspecialchars($d["icerik"]); ?></td>
                <td><?php echo $d["baslangic_tarihi"]; ?></td>
            </tr>

        <?php } ?>

        </tbody>
    </table>

</section>

</main>
</div>

</body>
</html>