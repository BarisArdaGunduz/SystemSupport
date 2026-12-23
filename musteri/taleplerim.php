<?php
session_start();

include "../yapilandirma/veritabani.php";

if (
    !isset($_SESSION["kullanici_id"]) ||
    $_SESSION["rol"] != "Musteri"
) {
    header("Location: ../giris.php");
    exit();
}

$musteri_id = (int)$_SESSION["kullanici_id"];
$ad_soyad = $_SESSION["ad_soyad"];

/* Talepleri çek */
$talepler = $conn->query("
    SELECT 
        t.talep_id,
        t.baslik,
        t.oncelik_durumu,
        t.olusturma_tarihi,

        d.departman_adi,
        td.durum_adi,

        CONCAT(
            p.ad,
            ' ',
            p.soyad
        ) AS personel_adi

    FROM talepler t

    LEFT JOIN departmanlar d 
        ON t.hedef_departman_id = d.departman_id

    LEFT JOIN talep_durumlari td 
        ON t.durum_id = td.durum_id

    LEFT JOIN talep_atamalari ta
        ON t.talep_id = ta.talep_id

    LEFT JOIN kullanicilar p
        ON ta.personel_id = p.kullanici_id

    WHERE t.musteri_id = $musteri_id

    ORDER BY t.olusturma_tarihi DESC
");

/* Öncelik renk/map fonksiyonu */
function oncelikText($val){

    if (!$val) {
        return '<span class="priority unknown">Belirsiz</span>';
    }

    switch($val){

        case "Dusuk":
            return '<span class="priority low">Düşük</span>';

        case "Orta":
            return '<span class="priority medium">Orta</span>';

        case "Yuksek":
            return '<span class="priority high">Yüksek</span>';

        case "Acil":
            return '<span class="priority urgent">Acil</span>';

        default:
            return '<span class="priority unknown">Belirsiz</span>';
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>

    <meta charset="UTF-8">
    <title>Taleplerim</title>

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
                <i class="fa-solid fa-chart-line"></i>
                Kontrol Paneli
            </a>

            <a href="talep_olustur.php">
                <i class="ri-add-circle-fill"></i>
                Talep Oluştur
            </a>

            <a href="taleplerim.php" class="active">
                <i class="fa-solid fa-ticket"></i>
                Taleplerim
            </a>

            <a href="../cikis.php" class="cikis-link">
                <i class="fa-solid fa-right-from-bracket"></i>
                Çıkış Yap
            </a>

        </nav>

    </aside>

    <!-- MAIN -->
    <main class="main">

        <!-- HERO -->
        <section class="hero">

            <div>

                <span class="badge">
                    Destek Talepleriniz
                </span>

                <h1>
                    Merhaba,
                    <?php echo htmlspecialchars($ad_soyad); ?>
                </h1>

                <p>
                    Oluşturduğunuz tüm destek taleplerini bu ekrandan görüntüleyebilirsiniz.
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

        <!-- TABLE -->
        <section class="table-box talepler-box">

            <div class="section-title">

                <div>

                    <h2>Taleplerim</h2>

                    <p>
                        Sistemde oluşturduğunuz destek kayıtları
                    </p>

                </div>

                <a href="talep_olustur.php" class="add-btn">

                    <i class="fa-solid fa-plus"></i>

                    Yeni Talep

                </a>

            </div>

            <div class="table-responsive">

                <table>

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>Başlık</th>

                            <th>Departman</th>

                            <th>Öncelik</th>

                            <th>Durum</th>

                            <th>Atanan Personel</th>

                            <th>Tarih</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php if($talepler && $talepler->num_rows > 0){ ?>

                        <?php while($talep = $talepler->fetch_assoc()){ ?>

                        <tr>

                            <td>
                                #<?php echo $talep["talep_id"]; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($talep["baslik"]); ?>
                            </td>

                            <td>

                                <span class="department-badge">

                                    <?php 
                                    echo htmlspecialchars(
                                        $talep["departman_adi"] ?? ''
                                    ); 
                                    ?>

                                </span>

                            </td>

                            <td>
                                <?php echo oncelikText($talep["oncelik_durumu"] ?? null); ?>
                            </td>

                            <td>

                                <span class="status">

                                    <?php 
                                    echo htmlspecialchars(
                                        $talep["durum_adi"] ?? 'Beklemede'
                                    ); 
                                    ?>

                                </span>

                            </td>

                            <td>

                                <?php 
                                echo htmlspecialchars(
                                    $talep["personel_adi"] ?? "Atanmadı"
                                ); 
                                ?>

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

                            <td colspan="7">

                                <div class="empty-table">

                                    <i class="fa-solid fa-inbox"></i>

                                    <p>
                                        Henüz oluşturulmuş talebiniz yok.
                                    </p>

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