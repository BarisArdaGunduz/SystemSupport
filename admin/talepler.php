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
        t.talep_id,
        t.baslik,
        t.aciklama,
        t.olusturma_tarihi,
        t.oncelik_durumu,

        td.durum_adi,

        d.departman_adi,

        k.ad,
        k.soyad,

        CONCAT(
            p.ad,
            ' ',
            p.soyad
        ) AS personel_adi

    FROM talepler t

    LEFT JOIN talep_durumlari td
        ON t.durum_id = td.durum_id

    LEFT JOIN departmanlar d
        ON t.hedef_departman_id = d.departman_id

    LEFT JOIN kullanicilar k
        ON t.musteri_id = k.kullanici_id

    LEFT JOIN talep_atamalari ta
        ON t.talep_id = ta.talep_id

    LEFT JOIN kullanicilar p
        ON ta.personel_id = p.kullanici_id

    ORDER BY t.olusturma_tarihi DESC
";

$talepler = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>

    <meta charset="UTF-8">

    <title>Talepler | Barış Arda Gündüz Destek</title>

    <link rel="stylesheet" href="panel.css">

    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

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
                <i class="fa-solid fa-chart-line"></i>
                Kontrol Paneli
            </a>

            <a href="talepler.php" class="active">
                <i class="fa-solid fa-ticket"></i>
                Talepler
            </a>

        </nav>

        <div class="sidebar-footer">

            <p>Giriş yapan admin</p>

            <strong>
                <?php echo htmlspecialchars($ad_soyad); ?>
            </strong>

        </div>

    </aside>

    <main class="main">

        <section class="hero">

            <div>

                <span class="badge">
                    Admin Yönetim Paneli
                </span>

                <h1>Destek Talepleri</h1>

                <p>
                    Müşteriler tarafından oluşturulan tüm destek
                    taleplerini görüntüleyebilir ve takip edebilirsiniz.
                </p>

            </div>

            <div class="hero-card">

                <i class="fa-solid fa-ticket"></i>

                <h3>
                    <?php echo $talepler->num_rows; ?>
                </h3>

                <p>Toplam Talep</p>

            </div>

        </section>

        <section class="table-box" style="margin-top: 28px;">

            <div class="section-title">

                <div>

                    <h2>Tüm Talepler</h2>

                    <p>
                        Veritabanındaki müşteri destek talepleri
                    </p>

                </div>

            </div>

            <div class="table-responsive">

                <table>

                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>Müşteri</th>

                            <th>Başlık</th>

                            <th>Açıklama</th>

                            <th>Departman</th>

                            <th>Atanan Personel</th>

                            <th>Öncelik</th>

                            <th>Durum</th>

                            <th>Tarih</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php if ($talepler && $talepler->num_rows > 0) { ?>

                            <?php while ($talep = $talepler->fetch_assoc()) { ?>

                                <tr>

                                    <td>
                                        <?php echo $talep["talep_id"]; ?>
                                    </td>

                                    <td>

                                        <?php 
                                        echo htmlspecialchars(
                                            $talep["ad"] . " " . $talep["soyad"]
                                        ); 
                                        ?>

                                    </td>

                                    <td>

                                        <?php 
                                        echo htmlspecialchars(
                                            $talep["baslik"]
                                        ); 
                                        ?>

                                    </td>

                                    <td>

                                        <?php 
                                        echo htmlspecialchars(
                                            $talep["aciklama"]
                                        ); 
                                        ?>

                                    </td>

                                    <td>

                                        <?php 
                                        echo htmlspecialchars(
                                            $talep["departman_adi"] ?? "-"
                                        ); 
                                        ?>

                                    </td>

                                    <td>

                                        <?php 
                                        echo htmlspecialchars(
                                            $talep["personel_adi"] ?? "Atanmadı"
                                        ); 
                                        ?>

                                    </td>

                                    <td>

                                        <span class="status">

                                            <?php 
                                            echo htmlspecialchars(
                                                $talep["oncelik_durumu"]
                                            ); 
                                            ?>

                                        </span>

                                    </td>

                                    <td>

                                        <span class="status">

                                            <?php 
                                            echo htmlspecialchars(
                                                $talep["durum_adi"]
                                            ); 
                                            ?>

                                        </span>

                                    </td>

                                    <td>

                                        <?php 
                                        echo date(
                                            "d.m.Y H:i",
                                            strtotime($talep["olusturma_tarihi"])
                                        ); 
                                        ?>

                                    </td>

                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>

                                <td colspan="9">
                                    Kayıtlı talep bulunamadı.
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