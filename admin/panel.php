<?php
session_start();

if (!isset($_SESSION["kullanici_id"]) || $_SESSION["rol"] != "Admin") {
    header("Location: ../giris.php");
    exit();
}

include "../yapilandirma/veritabani.php";

$kullanici_sayisi = $conn->query("
    SELECT COUNT(*) AS toplam 
    FROM kullanicilar
")->fetch_assoc()["toplam"];

$personel_sayisi = $conn->query("
    SELECT COUNT(*) AS toplam
    FROM kullanicilar k
    INNER JOIN kullanici_rolleri kr ON k.kullanici_id = kr.kullanici_id
    INNER JOIN roller r ON kr.rol_id = r.rol_id
    WHERE r.rol_adi = 'Personel'
")->fetch_assoc()["toplam"];

$musteri_sayisi = $conn->query("
    SELECT COUNT(*) AS toplam
    FROM kullanicilar k
    INNER JOIN kullanici_rolleri kr ON k.kullanici_id = kr.kullanici_id
    INNER JOIN roller r ON kr.rol_id = r.rol_id
    WHERE r.rol_adi = 'Musteri'
")->fetch_assoc()["toplam"];

$talep_sayisi = $conn->query("
    SELECT COUNT(*) AS toplam 
    FROM talepler
")->fetch_assoc()["toplam"];

$cagri_sayisi = $conn->query("
    SELECT COUNT(*) AS toplam 
    FROM cagri_kayitlari
")->fetch_assoc()["toplam"];

$geri_bildirim_sayisi = $conn->query("
    SELECT COUNT(*) AS toplam 
    FROM geri_bildirimler
")->fetch_assoc()["toplam"];

$aktif_duyuru_sayisi = $conn->query("
    SELECT COUNT(*) AS toplam 
    FROM duyurular 
    WHERE aktif_mi = 1
")->fetch_assoc()["toplam"];

$son_talepler = $conn->query("
    SELECT 
        t.talep_id,
        t.baslik,
        t.oncelik_durumu,
        t.olusturma_tarihi,
        td.durum_adi,
        k.ad,
        k.soyad,
        d.departman_adi
    FROM talepler t
    INNER JOIN kullanicilar k ON t.musteri_id = k.kullanici_id
    INNER JOIN talep_durumlari td ON t.durum_id = td.durum_id
    INNER JOIN departmanlar d ON t.hedef_departman_id = d.departman_id
    ORDER BY t.olusturma_tarihi DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Admin Paneli</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="admin_panel_style.css">
</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <div class="logo">
            <div class="logo-icon">
                <i class="ri-customer-service-2-fill"></i>
            </div>

            <div>
                <h2>Destek Merkezi</h2>
                <span>Admin Paneli</span>
            </div>
        </div>

        <nav>
            <a class="active" href="panel.php">
                <i class="ri-dashboard-fill"></i> Ana Sayfa
            </a>

            <a href="kullanicilar.php">
                <i class="ri-user-3-fill"></i> Kullanıcılar
            </a>

            <a href="personeller.php">
                <i class="ri-team-fill"></i> Personeller
            </a>

            <a href="musteriler.php">
                <i class="fa-solid fa-user-group"></i> Müşteriler
            </a>

            <a href="departmanlar.php">
                <i class="ri-building-2-fill"></i> Departmanlar
            </a>

            <a href="talepler.php">
                <i class="fa-solid fa-ticket"></i> Talepler
            </a>

            <a href="cagri_kayitlari.php">
                <i class="ri-phone-fill"></i> Çağrı Kayıtları
            </a>

            <a href="geri_bildirimler.php">
                <i class="ri-star-smile-fill"></i> Geri Bildirimler
            </a>

            <a href="duyurular.php">
                <i class="fa-solid fa-bullhorn"></i> Duyurular
            </a>

            <a href="raporlar.php">
                <i class="fa-solid fa-chart-pie"></i> Raporlar
            </a>

            <a href="../cikis.php" class="cikis-link">
                <i class="fa-solid fa-right-from-bracket"></i> Çıkış Yap
            </a>
    
        </nav>

    </aside>

    <main class="main">

        <header class="hero">

            <div>
                <h1>
                    Genel Destek Sistemi
                </h1>

                <p>
                    Hoş geldiniz, 
                    <strong>
                        <?php echo htmlspecialchars($_SESSION["ad_soyad"]); ?>
                    </strong>.
                    Destek taleplerini ve sistem işlemlerini bu panelden yönetebilirsiniz.
                </p>
            </div>

        </header>

        <section class="cards">

            <div class="stat-card">
                <div class="icon"><i class="ri-user-3-fill"></i></div>
                <span><b>Toplam Kullanıcı</b></span>
                <h2><?php echo $kullanici_sayisi; ?></h2>
            </div>

            <div class="stat-card">
                <div class="icon"><i class="ri-team-fill"></i></div>
                <span><b>Personel Sayısı</b></span>
                <h2><?php echo $personel_sayisi; ?></h2>
            </div>

            <div class="stat-card">
                <div class="icon"><i class="ri-user-heart-fill"></i></div>
                <span><b>Müşteri Sayısı</b></span>
                <h2><?php echo $musteri_sayisi; ?></h2>
            </div>

            <div class="stat-card">
                <div class="icon"><i class="ri-file-list-3-fill"></i></div>
                <span><b>Toplam Talep</b></span>
                <h2><?php echo $talep_sayisi; ?></h2>
            </div>

            <div class="stat-card">
                <div class="icon"><i class="ri-phone-fill"></i></div>
                <span><b>Çağrı Kaydı</b></span>
                <h2><?php echo $cagri_sayisi; ?></h2>
            </div>

            <div class="stat-card">
                <div class="icon"><i class="ri-star-smile-fill"></i></div>
                <span><b>Geri Bildirim</b></    span>
                <h2><?php echo $geri_bildirim_sayisi; ?></h2>
            </div>

            <div class="stat-card">
                <div class="icon"><i class="ri-megaphone-fill"></i></div>
                <span><b>Aktif Duyuru</b></span>
                <h2><?php echo $aktif_duyuru_sayisi; ?></h2>
            </div>

        </section>

        <section class="content-grid">

            <div class="table-box">

                <div class="section-title">
                    <div>
                        <h2> Son 5 Talep</h2>
                        
                    </div>

                    <a href="talepler.php">
                        <button>Detayları Gör</button>
                    </a>
                </div>

                <div class="table-responsive">

                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Başlık</th>
                                <th>Müşteri</th>
                                <th>Departman</th>
                                <th>Durum</th>
                                <th>Öncelik</th>
                                <th>Tarih</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if ($son_talepler->num_rows > 0) { ?>

                            <?php while ($row = $son_talepler->fetch_assoc()) { ?>

                                <tr>
                                    <td>#<?php echo $row["talep_id"]; ?></td>

                                    <td>
                                        <?php echo htmlspecialchars($row["baslik"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row["ad"] . " " . $row["soyad"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row["departman_adi"]); ?>
                                    </td>

                                    <td>
                                        <span class="status">
                                            <?php echo htmlspecialchars($row["durum_adi"]); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="priority">
                                            <?php echo htmlspecialchars($row["oncelik_durumu"]); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php echo $row["olusturma_tarihi"]; ?>
                                    </td>
                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td colspan="7">
                                    Henüz kayıtlı talep bulunmamaktadır.
                                </td>
                            </tr>

                        <?php } ?>

                        </tbody>
                    </table>

                </div>

            </div>

        </section>

    </main>

</div>
<script src="script.js"></script>

</body>
</html>