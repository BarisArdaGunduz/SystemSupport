<?php
session_start();

include "../yapilandirma/veritabani.php";

if (!isset($_SESSION["kullanici_id"]) || $_SESSION["rol"] != "Admin") {
    header("Location: ../giris.php?tip=admin");
    exit();
}

$admin_id = $_SESSION["kullanici_id"];
$ad_soyad = $_SESSION["ad_soyad"];

$mesaj = "";

/*
|--------------------------------------------------------------------------
| DUYURU DURUM GÜNCELLE
|--------------------------------------------------------------------------
*/

if (isset($_GET["durum_degistir"])) {

    $duyuru_id = intval($_GET["durum_degistir"]);

    $durumSorgu = $conn->prepare("
        SELECT aktif_mi
        FROM duyurular
        WHERE duyuru_id = ?
    ");

    $durumSorgu->bind_param("i", $duyuru_id);
    $durumSorgu->execute();

    $sonuc = $durumSorgu->get_result();

    if ($sonuc->num_rows > 0) {

        $duyuru = $sonuc->fetch_assoc();

        $yeniDurum = ($duyuru["aktif_mi"] == 1) ? 0 : 1;

        $guncelle = $conn->prepare("
            UPDATE duyurular
            SET aktif_mi = ?
            WHERE duyuru_id = ?
        ");

        $guncelle->bind_param("ii", $yeniDurum, $duyuru_id);

        if ($guncelle->execute()) {

            header("Location: duyurular.php?guncellendi=1");
            exit();

        } else {

            $mesaj = "Durum güncellenemedi.";
        }
    }
}

/*
|--------------------------------------------------------------------------
| DUYURU EKLE
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $baslik = trim($_POST["baslik"]);
    $icerik = trim($_POST["icerik"]);
    $baslangic_tarihi = $_POST["baslangic_tarihi"];
    $bitis_tarihi = $_POST["bitis_tarihi"];

    $aktif_mi = isset($_POST["aktif_mi"]) ? 1 : 0;

    $sql = "
        INSERT INTO duyurular
        (
            yayinlayan_admin_id,
            baslik,
            icerik,
            baslangic_tarihi,
            bitis_tarihi,
            aktif_mi
        )
        VALUES (?, ?, ?, ?, ?, ?)
    ";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "issssi",
        $admin_id,
        $baslik,
        $icerik,
        $baslangic_tarihi,
        $bitis_tarihi,
        $aktif_mi
    );

    if ($stmt->execute()) {

        header("Location: duyurular.php?durum=eklendi");
        exit();

    } else {

        $mesaj = "Duyuru eklenirken hata oluştu : " . $stmt->error;
    }
}

/*
|--------------------------------------------------------------------------
| DUYURULARI ÇEK
|--------------------------------------------------------------------------
*/

$sql_duyurular = "
    SELECT 
        d.duyuru_id,
        d.baslik,
        d.icerik,
        d.baslangic_tarihi,
        d.bitis_tarihi,
        d.aktif_mi,

        k.ad,
        k.soyad

    FROM duyurular d

    LEFT JOIN kullanicilar k
        ON d.yayinlayan_admin_id = k.kullanici_id

    ORDER BY d.baslangic_tarihi DESC
";

$duyurular = $conn->query($sql_duyurular);
?>

<!DOCTYPE html>
<html lang="tr">

<head>

    <meta charset="UTF-8">

    <title>Duyurular | Barış Arda Gündüz Destek</title>

    <link rel="stylesheet" href="panel.css?v=25">

    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
                <span>Admin Paneli</span>
            </div>
        </div>

        <nav>

            <a href="panel.php">
                <i class="fa-solid fa-chart-line"></i>Kontrol Paneli
            </a>

            <a href="duyurular.php" class="active">
                <i class="fa-solid fa-bullhorn"></i> Duyurular
            </a>

            <a href="../cikis.php" class="cikis-link">
                <i class="fa-solid fa-right-from-bracket"></i> Çıkış Yap
            </a>

        </nav>

        <div class="sidebar-footer">

            <p>Giriş yapan admin</p>

            <strong>
                <?php echo $ad_soyad; ?>
            </strong>

        </div>

    </aside>

    <!-- MAIN -->

    <main class="main">

        <!-- HERO -->

        <section class="hero">

            <div>

                <span class="badge">
                    Admin Yönetim Paneli
                </span>

                <h1>
                    Duyuru Yönetimi
                </h1>

                <p>
                    Kullanıcılara sistem duyuruları oluşturabilir
                    ve mevcut duyuruları yönetebilirsiniz.
                </p>

            </div>

            <div class="hero-card">

                <i class="fa-solid fa-bullhorn"></i>

                <h3>Duyurular</h3>

                <p>Sistem bilgilendirmeleri</p>

            </div>

        </section>

        <!-- DUYURU EKLE -->

        <section class="table-box" style="margin-top:28px;">

            <?php if (isset($_GET["durum"])) { ?>

                <div class="success-box">
                    Duyuru başarıyla oluşturuldu.
                </div>

            <?php } ?>

            <?php if (isset($_GET["guncellendi"])) { ?>

                <div class="success-box">
                    Duyuru durumu başarıyla güncellendi.
                </div>

            <?php } ?>

            <?php if ($mesaj != "") { ?>

                <div class="error-box">
                    <?php echo $mesaj; ?>
                </div>

            <?php } ?>

            <div class="section-title">

                <div>

                    <h2>
                        Yeni Duyuru Oluştur
                    </h2>

                    <p>
                        Sistemde yayınlanacak yeni duyuru bilgileri
                    </p>

                </div>

            </div>

            <form method="POST">

                <div class="form-grid">

                    <div class="form-group">

                        <label>Başlık</label>

                        <input
                            type="text"
                            name="baslik"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label>Başlangıç Tarihi</label>

                        <input
                            type="date"
                            name="baslangic_tarihi"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label>Bitiş Tarihi</label>

                        <input
                            type="date"
                            name="bitis_tarihi"
                            required
                        >

                    </div>

                </div>

                <div class="form-group" style="margin-top:20px;">

                    <label>İçerik</label>

                    <textarea
                        name="icerik"
                        required
                        style="
                            width:100%;
                            min-height:150px;
                            padding:16px;
                            border-radius:18px;
                            border:1px solid #dbe2ea;
                            margin-top:8px;
                            resize:vertical;
                        "
                    ></textarea>

                </div>

                <div style="margin-top:20px; margin-bottom:22px;">

                    <label style="display:flex; align-items:center; gap:10px;">

                        <input type="checkbox" name="aktif_mi" checked>

                        Duyuru aktif olarak yayınlansın

                    </label>

                </div>

                <button type="submit" class="submit-btn">

                    <i class="fa-solid fa-plus"></i>

                    Duyuruyu Yayınla

                </button>

            </form>

        </section>

        <!-- DUYURU TABLOSU -->

        <section class="table-box" style="margin-top:28px;">

            <div class="section-title">

                <div>

                    <h2>
                        Yayınlanan Duyurular
                    </h2>

                    <p>
                        Sistemde bulunan mevcut duyurular
                    </p>

                </div>

            </div>

            <div class="table-responsive">

                <table>

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Başlık</th>
                            <th>İçerik</th>
                            <th>Yayınlayan</th>
                            <th>Başlangıç</th>
                            <th>Bitiş</th>
                            <th>Durum</th>
                            <th>İşlem</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php if ($duyurular && $duyurular->num_rows > 0) { ?>

                        <?php while ($duyuru = $duyurular->fetch_assoc()) { ?>

                            <tr>

                                <td>
                                    <?php echo $duyuru["duyuru_id"]; ?>
                                </td>

                                <td>
                                    <?php echo $duyuru["baslik"]; ?>
                                </td>

                                <td>
                                    <?php echo $duyuru["icerik"]; ?>
                                </td>

                                <td>

                                    <?php
                                    echo $duyuru["ad"] . " " . $duyuru["soyad"];
                                    ?>

                                </td>

                                <td>
                                    <?php echo $duyuru["baslangic_tarihi"]; ?>
                                </td>

                                <td>
                                    <?php echo $duyuru["bitis_tarihi"]; ?>
                                </td>

                                <td>

                                    <?php if ($duyuru["aktif_mi"] == 1) { ?>

                                        <span class="status">
                                            Aktif
                                        </span>

                                    <?php } else { ?>

                                        <span class="status">
                                            Pasif
                                        </span>

                                    <?php } ?>

                                </td>

                                <td>

                                    <?php if ($duyuru["aktif_mi"] == 1) { ?>

                                        <a
                                            href="?durum_degistir=<?php echo $duyuru["duyuru_id"]; ?>"
                                            class="pasif-btn"
                                            onclick="return confirm('Duyuruyu pasif yapmak istiyor musunuz?')"
                                        >

                                            <i class="fa-solid fa-toggle-off"></i>

                                            Pasif Yap

                                        </a>

                                    <?php } else { ?>

                                        <a
                                            href="?durum_degistir=<?php echo $duyuru["duyuru_id"]; ?>"
                                            class="aktif-btn"
                                            onclick="return confirm('Duyuruyu aktif yapmak istiyor musunuz?')"
                                        >

                                            <i class="fa-solid fa-toggle-on"></i>

                                            Aktif Yap

                                        </a>

                                    <?php } ?>

                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>

                            <td colspan="8">
                                Henüz duyuru bulunmamaktadır.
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