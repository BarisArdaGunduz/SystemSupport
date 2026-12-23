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
        gb.geri_bildirim_id,
        gb.puan,
        gb.yorum,
        gb.tarih,

        t.baslik,

        m.ad AS musteri_ad,
        m.soyad AS musteri_soyad,

        p.ad AS personel_ad,
        p.soyad AS personel_soyad

    FROM geri_bildirimler gb

    LEFT JOIN talepler t
        ON gb.talep_id = t.talep_id

    LEFT JOIN kullanicilar m
        ON t.musteri_id = m.kullanici_id

    LEFT JOIN talep_atamalari ta
        ON t.talep_id = ta.talep_id

    LEFT JOIN kullanicilar p
        ON ta.personel_id = p.kullanici_id

    ORDER BY gb.tarih DESC
";

$geri_bildirimler = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">

    <title>Geri Bildirimler |Barış Arda Gündüz Destek</title>

    <link rel="stylesheet" href="panel.css">

    <<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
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
                <i class="fa-solid fa-chart-line"></i>Kontrol Paneli
            </a>

            <a href="geri_bildirimler.php" class="active">
                <i class="ri-star-smile-fill"></i> Geri Bildirimler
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

                <h1>Geri Bildirim Yönetimi</h1>

                <p>
                    Müşterilerin personellere yaptığı puanlamaları,
                    yorumları ve talep bazlı geri bildirimleri görüntüleyebilirsiniz.
                </p>

            </div>

            <div class="hero-card">

                <i class="fa-solid fa-star"></i>

                <h3>Geri Bildirimler</h3>

                <p>Müşteri memnuniyet kayıtları</p>

            </div>

        </section>

        <section class="table-box" style="margin-top: 28px;">

            <div class="section-title">

                <div>
                    <h2>Müşteri Geri Bildirimleri</h2>

                    <p>
                        Sistemde bulunan tüm geri bildirim kayıtları
                    </p>
                </div>

            </div>

            <div class="table-responsive">

                <table>

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Müşteri</th>
                            <th>Personel</th>
                            <th>Talep</th>
                            <th>Puan</th>
                            <th>Yorum</th>
                            <th>Tarih</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php if ($geri_bildirimler && $geri_bildirimler->num_rows > 0) { ?>

                            <?php while ($gb = $geri_bildirimler->fetch_assoc()) { ?>

                                <tr>

                                    <td>
                                        <?php echo $gb["geri_bildirim_id"]; ?>
                                    </td>

                                    <td>

                                        <?php
                                            echo $gb["musteri_ad"] . " " .
                                            $gb["musteri_soyad"];
                                        ?>

                                    </td>

                                    <td>

                                        <?php
                                            echo $gb["personel_ad"] . " " .
                                            $gb["personel_soyad"];
                                        ?>

                                    </td>

                                    <td>
                                        <?php echo $gb["baslik"] ?? "-"; ?>
                                    </td>

                                    <td>

                                        <span class="status">
                                            ⭐ <?php echo $gb["puan"]; ?>/5
                                        </span>

                                    </td>

                                    <td>
                                        <?php echo $gb["yorum"]; ?>
                                    </td>

                                    <td>
                                        <?php echo $gb["tarih"]; ?>
                                    </td>

                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>

                                <td colspan="7">
                                    Kayıtlı geri bildirim bulunamadı.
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