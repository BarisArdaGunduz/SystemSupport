<?php
session_start();

include "../yapilandirma/veritabani.php";

if (!isset($_SESSION["kullanici_id"]) || $_SESSION["rol"] != "Admin") {
    header("Location: ../giris.php?tip=admin");
    exit();
}

$ad_soyad = $_SESSION["ad_soyad"];

$sql = "
    SELECT 
        ck.kayit_id,
        ck.cagri_turu,
        ck.cagri_suresi,
        ck.cagri_tarihi,

        t.baslik,

        g.ad AS gonderen_ad,
        g.soyad AS gonderen_soyad,

        a.ad AS alici_ad,
        a.soyad AS alici_soyad

    FROM cagri_kayitlari ck

    LEFT JOIN talepler t
        ON ck.talep_id = t.talep_id

    LEFT JOIN kullanicilar g
        ON ck.gonderen_id = g.kullanici_id

    LEFT JOIN kullanicilar a
        ON ck.alici_id = a.kullanici_id

    ORDER BY ck.cagri_tarihi DESC
";

$cagri_kayitlari = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">

    <title>Çağrı Kayıtları | Barış Arda Gündüz Destek</title>

    <link rel="stylesheet" href="panel.css">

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
                <h2>Barış Arda Gündüz Destek</h2>
                <span>Admin Paneli</span>
            </div>
        </div>

        <nav>
            <a href="panel.php">
                <i class="fa-solid fa-chart-line"></i> Kontrol Paneli
            </a>            

            <a href="cagri_kayitlari.php" class="active">
                <i class="ri-phone-fill"></i> Çağrı Kayıtları
            </a>  
        </nav>

        <div class="sidebar-footer">
            <p>Giriş yapan admin</p>
            <strong><?php echo $ad_soyad; ?></strong>
        </div>

    </aside>

    <main class="main">

        <section class="hero">

            <div>

                <span class="badge">
                    Admin Yönetim Paneli
                </span>

                <h1>Çağrı Kayıtları</h1>

                <p>
                    Sistem içerisindeki müşteri-personel çağrı kayıtlarını,
                    çağrı türlerini ve süre bilgilerini görüntüleyebilirsiniz.
                </p>

            </div>

            <div class="hero-card">

                <i class="fa-solid fa-phone"></i>

                <h3>Çağrılar</h3>

                <p>Çağrı geçmişi kayıtları</p>

            </div>

        </section>

        <section class="table-box" style="margin-top: 28px;">

            <div class="section-title">

                <div>
                    <h2>Çağrı Geçmişi</h2>

                    <p>
                        Veritabanındaki çağrı kayıtları listelenmektedir.
                    </p>
                </div>

            </div>

            <div class="table-responsive">

                <table>

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Talep</th>
                            <th>Gönderen</th>
                            <th>Alıcı</th>
                            <th>Çağrı Türü</th>
                            <th>Süre</th>
                            <th>Tarih</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php if ($cagri_kayitlari && $cagri_kayitlari->num_rows > 0) { ?>

                            <?php while ($kayit = $cagri_kayitlari->fetch_assoc()) { ?>

                                <tr>

                                    <td>
                                        <?php echo $kayit["kayit_id"]; ?>
                                    </td>

                                    <td>
                                        <?php echo $kayit["baslik"] ?? "-"; ?>
                                    </td>

                                    <td>

                                        <?php
                                            echo $kayit["gonderen_ad"] . " " .
                                            $kayit["gonderen_soyad"];
                                        ?>

                                    </td>

                                    <td>

                                        <?php
                                            echo $kayit["alici_ad"] . " " .
                                            $kayit["alici_soyad"];
                                        ?>

                                    </td>

                                    <td>

                                        <span class="status">
                                            <?php echo $kayit["cagri_turu"]; ?>
                                        </span>

                                    </td>

                                    <td>
                                        <?php echo $kayit["cagri_suresi"]; ?> dk
                                    </td>

                                    <td>
                                        <?php echo $kayit["cagri_tarihi"]; ?>
                                    </td>

                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>

                                <td colspan="7">
                                    Kayıtlı çağrı kaydı bulunamadı.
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