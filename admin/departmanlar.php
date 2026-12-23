<?php
session_start();

include "../yapilandirma/veritabani.php";

if (!isset($_SESSION["kullanici_id"]) || $_SESSION["rol"] != "Admin") {
    header("Location: ../giris.php?tip=admin");
    exit();
}

$ad_soyad = $_SESSION["ad_soyad"];

$mesaj = "";
$hata = "";

/*
|--------------------------------------------------------------------------
| DEPARTMAN EKLE
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $departman_adi = trim($_POST["departman_adi"]);

    if ($departman_adi == "") {

        $hata = "Departman adı boş bırakılamaz.";

    } else {

        $kontrol = $conn->prepare("
            SELECT *
            FROM departmanlar
            WHERE departman_adi = ?
        ");

        $kontrol->bind_param("s", $departman_adi);
        $kontrol->execute();

        $sonuc = $kontrol->get_result();

        if ($sonuc->num_rows > 0) {

            $hata = "Bu departman zaten mevcut.";

        } else {

            $ekle = $conn->prepare("
                INSERT INTO departmanlar
                (
                    departman_adi,
                    olusturulma_tarihi
                )
                VALUES (?, NOW())
            ");

            $ekle->bind_param("s", $departman_adi);

            if ($ekle->execute()) {

                $mesaj = "Departman başarıyla eklendi.";

            } else {

                $hata = "Departman eklenemedi.";
            }
        }
    }
}

/*
|--------------------------------------------------------------------------
| DEPARTMAN SİL
|--------------------------------------------------------------------------
*/

if (isset($_GET["sil"])) {

    $sil_id = intval($_GET["sil"]);

    // Bu departmana bağlı kullanıcı var mı
    $kontrol = $conn->prepare("
        SELECT *
        FROM kullanicilar
        WHERE departman_id = ?
    ");

    $kontrol->bind_param("i", $sil_id);
    $kontrol->execute();

    $sonuc = $kontrol->get_result();

    if ($sonuc->num_rows > 0) {

        $hata = "Bu departmana bağlı kullanıcılar olduğu için silinemez.";

    } else {

        $sil = $conn->prepare("
            DELETE FROM departmanlar
            WHERE departman_id = ?
        ");

        $sil->bind_param("i", $sil_id);

        if ($sil->execute()) {

            header("Location: departmanlar.php?silindi=1");
            exit();

        } else {

            $hata = "Departman silinemedi.";
        }
    }
}

/*
|--------------------------------------------------------------------------
| DEPARTMANLARI GETİR
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT 
        departman_id,
        departman_adi,
        olusturulma_tarihi
    FROM departmanlar
    ORDER BY olusturulma_tarihi DESC
";

$departmanlar = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>

    <meta charset="UTF-8">

    <title>Departmanlar | Barış Arda Gündüz Destek</title>

    <link rel="stylesheet" href="panel.css?v=25">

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
                <i class="fa-solid fa-chart-line"></i>Kontrol Paneli
            </a>

            <a href="departmanlar.php" class="active">
                <i class="ri-building-2-fill"></i> Departmanlar
            </a>

        </nav>

        <div class="sidebar-footer">

            <p>Giriş yapan admin</p>

            <strong>
                <?php echo $ad_soyad; ?>
            </strong>

        </div>

    </aside>

    <main class="main">

        <section class="hero">

            <div>

                <span class="badge">
                    Admin Yönetim Paneli
                </span>

                <h1>
                    Departman Yönetimi
                </h1>

                <p>
                    Sistemde bulunan destek departmanlarını
                    görüntüleyebilir ve yönetebilirsiniz.
                </p>

            </div>

            <div class="hero-card">

                <i class="fa-solid fa-building"></i>

                <h3>Departmanlar</h3>

                <p>Departman listesi</p>

            </div>

        </section>

        <section class="table-box" style="margin-top: 28px;">

            <?php if ($mesaj != "") { ?>

                <div class="success-box">
                    <?php echo $mesaj; ?>
                </div>

            <?php } ?>

            <?php if ($hata != "") { ?>

                <div class="error-box">
                    <?php echo $hata; ?>
                </div>

            <?php } ?>

            <?php if (isset($_GET["silindi"])) { ?>

                <div class="success-box">
                    Departman başarıyla silindi.
                </div>

            <?php } ?>

            <div class="section-title">

                <div>

                    <h2>
                        Kayıtlı Departmanlar
                    </h2>

                    <p>
                        Veritabanındaki tüm departman bilgileri
                    </p>

                </div>

            </div>

            <!-- DEPARTMAN EKLE -->

            <form method="POST" class="personel-form" style="margin-bottom:25px;">

                <div class="form-grid">

                    <div class="form-group">

                        <label>Departman Adı</label>

                        <input
                        type="text"
                        name="departman_adi"
                        required>

                    </div>

                </div>

                <button type="submit" class="submit-btn">

                    <i class="fa-solid fa-plus"></i>

                    Departman Ekle

                </button>

            </form>

            <!-- TABLO -->

            <div class="table-responsive">

                <table>

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Departman Adı</th>
                            <th>Oluşturulma Tarihi</th>
                            <th>İşlem</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php if ($departmanlar && $departmanlar->num_rows > 0) { ?>

                        <?php while ($departman = $departmanlar->fetch_assoc()) { ?>

                            <tr>

                                <td>
                                    <?php echo $departman["departman_id"]; ?>
                                </td>

                                <td>

                                    <span class="status">

                                        <?php echo $departman["departman_adi"]; ?>

                                    </span>

                                </td>

                                <td>
                                    <?php echo $departman["olusturulma_tarihi"]; ?>
                                </td>

                                <td>

                                    <a href="?sil=<?php echo $departman["departman_id"]; ?>"
                                    class="table-delete-btn"
                                    onclick="return confirm('Bu departmanı silmek istiyor musunuz?')">

                                        <i class="fa-solid fa-trash"></i>

                                    </a>

                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>

                            <td colspan="4">

                                Kayıtlı departman bulunamadı.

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