<?php
session_start();
include "../yapilandirma/veritabani.php";

$conn->set_charset("utf8mb4");

if (!isset($_SESSION["kullanici_id"]) || $_SESSION["rol"] != "Musteri") {
    header("Location: ../giris.php");
    exit();
}

$musteri_id = $_SESSION["kullanici_id"];
$ad_soyad = $_SESSION["ad_soyad"];

/* Aktif duyurular */
$duyurular = $conn->query("
    SELECT 
        d.duyuru_id,
        d.baslik,
        d.icerik,
        d.baslangic_tarihi,
        d.bitis_tarihi,
        u.ad,
        u.soyad
    FROM duyurular d
    LEFT JOIN kullanicilar u ON d.yayinlayan_admin_id = u.kullanici_id
    WHERE d.aktif_mi = 1
    ORDER BY d.baslangic_tarihi DESC
");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Duyurular</title>

    <link rel="stylesheet" href="panel.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
                <span>Müşteri Paneli</span>
            </div>
        </div>


        <nav>
            <a href="panel.php">
                <i class="fa-solid fa-chart-line"></i> Kontrol Paneli
            </a>

            <a href="duyurular.php" class="active">
                <i class="fa-solid fa-bullhorn"></i> Duyurular
            </a>

            <a href="../cikis.php" class="cikis-link">
                <i class="fa-solid fa-right-from-bracket"></i> Çıkış Yap
            </a>
        </nav>

    </aside>

    <!-- MAIN -->
    <main class="main">

        <!-- HERO -->
        <section class="hero">

            <div>
                <span class="badge">Sistem Duyuruları</span>

                <h1>Merhaba, <?php echo htmlspecialchars($ad_soyad); ?></h1>

                <p>
                    Sistem yöneticileri tarafından paylaşılan tüm duyuruları buradan takip edebilirsiniz.
                </p>
            </div>

            <div class="hero-card">
                <i class="fa-solid fa-bullhorn"></i>
                <h3><?php echo $duyurular->num_rows; ?></h3>
                <p>Aktif Duyuru</p>
            </div>

        </section>

        <!-- DUYURULAR -->
        <section class="table-box">

            <div class="section-title">
                <div>
                    <h2>Duyurular</h2>
                    <p>Güncel sistem bilgilendirmeleri</p>
                </div>
            </div>

            <div class="table-responsive">

                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Başlık</th>
                            <th>İçerik</th>
                            <th>Yayınlayan</th>
                            <th>Başlangıç</th>
                            <th>Bitiş</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($duyurular->num_rows > 0) { ?>

                        <?php while ($d = $duyurular->fetch_assoc()) { ?>

                            <tr>

                                <td>#<?php echo $d["duyuru_id"]; ?></td>

                                <td>
                                    <?php echo htmlspecialchars($d["baslik"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars(mb_substr($d["icerik"], 0, 80)) . "..."; ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($d["ad"] . " " . $d["soyad"]); ?>
                                </td>

                                <td>
                                    <?php echo date("d.m.Y", strtotime($d["baslangic_tarihi"])); ?>
                                </td>

                                <td>
                                    <?php echo date("d.m.Y", strtotime($d["bitis_tarihi"])); ?>
                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="6">
                                <div class="empty-table">
                                    <i class="fa-solid fa-bell-slash"></i>
                                    <p>Henüz duyuru bulunmuyor.</p>
                                </div>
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