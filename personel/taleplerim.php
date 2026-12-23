<?php
session_start();
include "../yapilandirma/veritabani.php";

if (!isset($_SESSION["kullanici_id"]) || $_SESSION["rol"] != "Personel") {
    header("Location: ../giris.php?tip=personel");
    exit();
}

$personel_id = $_SESSION["kullanici_id"];
$ad_soyad = $_SESSION["ad_soyad"];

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
WHERE ta.personel_id = ?
ORDER BY t.olusturma_tarihi DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $personel_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Atanan Talepler</title>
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

                <i class="fa-solid fa-chart-line"></i> Kontrol Paneli
            </a>

            <a href="taleplerim.php" class="active">
                <i class="fa-solid fa-ticket"></i> Atanan Talepler
            </a>

            <a href="../cikis.php" class="cikis-link">
                <i class="fa-solid fa-right-from-bracket"></i> Çıkış Yap
            </a>
        </nav>

        <div class="sidebar-footer">
            <p>Personel</p>
            <strong><?php echo $ad_soyad; ?></strong>
        </div>

    </aside>

    <!-- MAIN -->
    <main class="main">

        <!-- HEADER (SADECE MEVCUT SİSTEM) -->
        <div class="hero page-header">
    <div>
        <span class="badge">Barış Arda Gündüz Destek</span>

        <h1>Atanan Talepler</h1>

        <p>
            Size atanmış müşteri destek kayıtları
        </p>
    </div>
</div>

        <!-- TABLE -->
        <div class="table-box">

            <?php if ($result->num_rows > 0) { ?>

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

                <?php while ($row = $result->fetch_assoc()) { ?>

                    <tr>

                        <td>
                            <?php echo $row["ad"] . " " . $row["soyad"]; ?>
                        </td>

                        <td>
                            <?php echo $row["baslik"]; ?>
                        </td>

                        <td>
                            <span class="priority">
                                <?php echo $row["oncelik_durumu"]; ?>
                            </span>
                        </td>

                        <td>
                            <span class="status">
                                <?php echo $row["durum_adi"]; ?>
                            </span>
                        </td>

                        <td>
                            <?php echo $row["olusturma_tarihi"]; ?>
                        </td>

                        <td>
                            <a class="detail-btn" href="talep_detay_guncelleme.php?id=<?php echo $row["talep_id"]; ?>">
                                Güncelle
                            </a>
                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

            <?php } else { ?>

            <div style="padding:30px; text-align:center;">
                <h3 style="color:#111827;">Atanan talep bulunamadı</h3>
                <p style="color:#6b7280;">Yeni talepler burada görünecek</p>
            </div>

            <?php } ?>

        </div>

    </main>

</div>

</body>
</html>