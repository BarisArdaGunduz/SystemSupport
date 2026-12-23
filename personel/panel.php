<?php
session_start();

include "../yapilandirma/veritabani.php";

if (!isset($_SESSION["kullanici_id"]) || $_SESSION["rol"] != "Personel") {
    header("Location: ../giris.php?tip=personel");
    exit();
}

$personel_id = $_SESSION["kullanici_id"];
$ad_soyad = $_SESSION["ad_soyad"];

$toplam_talep = 0;
$acik_talep = 0;
$cozulen_talep = 0;
$personel_id = $_SESSION["kullanici_id"];

$ortalama_puan = $conn->query("
    SELECT 
        ROUND(AVG(gb.puan), 2) AS ortalama
    FROM geri_bildirimler gb
    INNER JOIN talepler t ON gb.talep_id = t.talep_id
    INNER JOIN talep_atamalari ta ON t.talep_id = ta.talep_id
    WHERE ta.personel_id = $personel_id
")->fetch_assoc()["ortalama"] ?? 0;

$sql_ozet = "
    SELECT 
        COUNT(*) AS toplam,
        SUM(CASE WHEN td.durum_adi = 'Açık' THEN 1 ELSE 0 END) AS acik,
        SUM(CASE WHEN td.durum_adi = 'Çözüldü' THEN 1 ELSE 0 END) AS cozulen
    FROM talepler t
    INNER JOIN talep_durumlari td
        ON t.durum_id = td.durum_id
    INNER JOIN talep_atamalari ta
        ON t.talep_id = ta.talep_id
    WHERE ta.personel_id = ?
";

$stmt = $conn->prepare($sql_ozet);
$stmt->bind_param("i", $personel_id);
$stmt->execute();
$ozet = $stmt->get_result()->fetch_assoc();

if ($ozet) {
    $toplam_talep = $ozet["toplam"] ?? 0;
    $acik_talep = $ozet["acik"] ?? 0;
    $cozulen_talep = $ozet["cozulen"] ?? 0;
}

$sql_talepler = "
    SELECT 
        t.talep_id,
        t.baslik,
        t.aciklama,
        t.oncelik_durumu,
        td.durum_adi,
        t.olusturma_tarihi,
        k.ad,
        k.soyad
    FROM talepler t
    INNER JOIN kullanicilar k 
        ON t.musteri_id = k.kullanici_id
    INNER JOIN talep_durumlari td
        ON t.durum_id = td.durum_id
    INNER JOIN talep_atamalari ta
        ON t.talep_id = ta.talep_id
    WHERE ta.personel_id = ?
    ORDER BY t.olusturma_tarihi DESC
";

$stmt = $conn->prepare($sql_talepler);
$stmt->bind_param("i", $personel_id);
$stmt->execute();
$talepler = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Personel Paneli | Barış Arda Gündüz Destek</title>

    <link rel="stylesheet" href="panel.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
   
</head>
<body>

<div class="layout">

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
            <a href="panel.php" class="active">
                <i class="fa-solid fa-chart-line"></i> Kontrol Paneli
            </a>

            <a href="taleplerim.php">
                <i class="fa-solid fa-ticket"></i> Atanan Talepler
            </a>

            <a href="geri_bildirimler.php">
                <i class="ri-star-smile-fill"></i> Geri Bildirimler
            </a>

            <a href="cagri_kayitlari.php">
                <i class="ri-phone-fill"></i> Çağrı Kayıtları
            </a>

            <a href="../cikis.php" class="cikis-link">
                <i class="fa-solid fa-right-from-bracket"></i> Çıkış Yap
            </a>

            <a href="../cikis.php" class="cikis-link">
                <i class="fa-solid fa-right-from-bracket"></i> Duyurular
            </a>
        </nav>

        <div class="sidebar-footer">
            <p>Giriş yapan personel</p>
            <strong><?php echo $ad_soyad; ?></strong>
        </div>

    </aside>

    <main class="main">

        <section class="hero">

            <div>
                <span class="badge">Personel Kontrol Paneli</span>

                <h1>Hoş geldiniz, <?php echo $ad_soyad; ?></h1>

                <p>
                    Size atanmış destek taleplerini görüntüleyebilir,
                    durumlarını takip edebilir ve müşteri geri bildirimlerini inceleyebilirsiniz.
                </p>
            </div>

            <div class="hero-card">
                <i class="fa-solid fa-user-gear"></i>
                <h3>Personel</h3>
                <p>Talep takip ekranı</p>
            </div>

        </section>

        <section class="cards">

            <div class="stat-card">
                <div class="icon">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <span>Toplam Talep</span>
                <h2><?php echo $toplam_talep; ?></h2>
            </div>

            <div class="stat-card">
                <div class="icon">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                <span>Açık Talepler</span>
                <h2><?php echo $acik_talep; ?></h2>
            </div>

            <div class="stat-card">
                <div class="icon">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <span>Çözülen Talepler</span>
                <h2><?php echo $cozulen_talep; ?></h2>
</div>
<div class="stat-card">
    <div class="icon">
        <i class="fa-solid fa-face-smile"></i>
    </div>

    <span>Personel Performans Puanı </span>

    <h2>
        <?php echo $ortalama_puan ? $ortalama_puan . " / 5" : "0 / 5"; ?>
    </h2>
</div>
        </section>

        <section class="table-box">

            <div class="section-title">
                <div>
                    <h2>Atanan Talepler</h2>
                    <p>Size atanmış müşteri destek talepleri</p>
                </div>
            </div>

            <div class="table-responsive">

                <table>
                    <thead>
                        <tr>
                            <th>Müşteri</th>
                            <th>Başlık</th>
                            <th>Öncelik</th>
                            <th>Durum</th>
                            <th>Tarih</th>
                            <th>İşlem</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if ($talepler->num_rows > 0) { ?>
                            <?php while ($talep = $talepler->fetch_assoc()) { ?>
                                <tr>
                                    <td>
                                        <?php echo $talep["ad"] . " " . $talep["soyad"]; ?>
                                    </td>

                                    <td>
                                        <?php echo $talep["baslik"]; ?>
                                    </td>

                                    <td>
                                        <span class="priority">
                                            <?php echo $talep["oncelik_durumu"]; ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="status">
                                            <?php echo $talep["durum_adi"]; ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php echo $talep["olusturma_tarihi"]; ?>
                                    </td>

                                    <td>
                                        <a class="detail-btn" href="talep_detay_guncelleme.php?id=<?php echo $talep["talep_id"]; ?>">
                                            Detay
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="6">
                                    Size atanmış talep bulunmamaktadır.
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>

            </div>

        </section>

    </main>

</div>

</body>
</html>