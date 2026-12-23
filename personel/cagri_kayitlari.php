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
    ck.kayit_id,
    ck.cagri_turu,
    ck.cagri_suresi,
    ck.cagri_tarihi,

    t.talep_id,
    t.baslik,

    g.ad AS gonderen_ad,
    g.soyad AS gonderen_soyad,

    a.ad AS alici_ad,
    a.soyad AS alici_soyad

FROM cagri_kayitlari ck

INNER JOIN talepler t 
    ON ck.talep_id = t.talep_id

INNER JOIN kullanicilar g 
    ON ck.gonderen_id = g.kullanici_id

INNER JOIN kullanicilar a 
    ON ck.alici_id = a.kullanici_id

INNER JOIN talep_atamalari ta
    ON t.talep_id = ta.talep_id

WHERE ta.personel_id = ?

ORDER BY ck.cagri_tarihi DESC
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
<title>Çağrı Kayıtları</title>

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

            <a href="cagri_kayitlari.php" class="active">
                <i class="ri-phone-fill"></i> Çağrı Kayıtları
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

        <!-- HEADER -->
        <div class="hero page-header">

            <div>
                <span class="badge">Barış Arda Gündüz Destek</span>

                <h1>Çağrı Kayıtları</h1>

                <p>Size atanmış taleplerin çağrı geçmişi</p>
            </div>

        </div>

        <!-- TABLE -->
        <div class="table-box">

            <?php if ($result->num_rows > 0) { ?>

            <table>

                <thead>
                    <tr>
                        <th>Talep</th>
                        <th>Gönderen</th>
                        <th>Alıcı</th>
                        <th>Tür</th>
                        <th>Süre</th>
                        <th>Tarih</th>
                    </tr>
                </thead>

                <tbody>

                <?php while ($row = $result->fetch_assoc()) { ?>

                    <tr>

                        <td>
                            <?php echo $row["baslik"]; ?>
                        </td>

                        <td>
                            <?php echo $row["gonderen_ad"] . " " . $row["gonderen_soyad"]; ?>
                        </td>

                        <td>
                            <?php echo $row["alici_ad"] . " " . $row["alici_soyad"]; ?>
                        </td>

                        <td>
                            <span class="status">
                                <?php echo $row["cagri_turu"]; ?>
                            </span>
                        </td>

                        <td>
                            <span class="priority">
                                <?php echo $row["cagri_suresi"]; ?> sn
                            </span>
                        </td>

                        <td>
                            <?php echo $row["cagri_tarihi"]; ?>
                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

            <?php } else { ?>

            <div style="padding:30px; text-align:center;">
                <h3 style="color:#111827;">Çağrı kaydı bulunamadı</h3>
                <p style="color:#6b7280;">Sisteme düşen çağrılar burada listelenecek</p>
            </div>

            <?php } ?>

        </div>

    </main>

</div>

</body>
</html>