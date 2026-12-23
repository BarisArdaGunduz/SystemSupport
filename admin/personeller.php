<?php
session_start();

include "../yapilandirma/veritabani.php";

if (!isset($_SESSION["kullanici_id"]) || $_SESSION["rol"] != "Admin") {
    header("Location: ../giris.php?tip=admin");
    exit();
}

$ad_soyad = $_SESSION["ad_soyad"];

/*
|--------------------------------------------------------------------------
| PERSONEL SİLME
|--------------------------------------------------------------------------
| Önce personelin rol kaydı silinir
| Sonra kullanici kaydı silinir
|--------------------------------------------------------------------------
*/

if (isset($_GET["sil"])) {

    $sil_id = intval($_GET["sil"]);

    // PERSONEL KONTROL
    $kontrol = $conn->prepare("
        SELECT *
        FROM kullanici_rolleri
        WHERE kullanici_id = ?
        AND rol_id = 2
    ");

    $kontrol->bind_param("i", $sil_id);
    $kontrol->execute();

    $kontrolSonuc = $kontrol->get_result();

    if ($kontrolSonuc->num_rows > 0) {

        /*
        |--------------------------------------------------------------------------
        | ÖNCE ROL KAYDINI SİL
        |--------------------------------------------------------------------------
        */

        $silRol = $conn->prepare("
            DELETE FROM kullanici_rolleri
            WHERE kullanici_id = ?
        ");

        $silRol->bind_param("i", $sil_id);

        if ($silRol->execute()) {

            /*
            |--------------------------------------------------------------------------
            | SONRA KULLANICIYI SİL
            |--------------------------------------------------------------------------
            */

            $silKullanici = $conn->prepare("
                DELETE FROM kullanicilar
                WHERE kullanici_id = ?
            ");

            $silKullanici->bind_param("i", $sil_id);

            if ($silKullanici->execute()) {

                if ($silKullanici->affected_rows > 0) {

                    header("Location: personeller.php?silindi=1");
                    exit();

                } else {

                    echo "Kullanıcı silinemedi.";
                }

            } else {

                echo "KULLANICI SİLME HATASI : " . $silKullanici->error;
            }

        } else {

            echo "ROL SİLME HATASI : " . $silRol->error;
        }

    } else {

        echo "Bu kullanıcı personel değil.";
    }
}

/*
|--------------------------------------------------------------------------
| PERSONELLERİ ÇEK
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT 
        k.kullanici_id,
        k.ad,
        k.soyad,
        k.e_posta,
        k.telefon,
        k.kayit_tarihi,
        d.departman_adi,
        r.rol_adi

    FROM kullanicilar k

    INNER JOIN kullanici_rolleri kr
        ON k.kullanici_id = kr.kullanici_id

    INNER JOIN roller r
        ON kr.rol_id = r.rol_id

    LEFT JOIN departmanlar d
        ON k.departman_id = d.departman_id

    WHERE kr.rol_id = 2

    ORDER BY k.kayit_tarihi DESC
";

$personeller = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="tr">

<head>

    <meta charset="UTF-8">

    <title>Personeller | Barış Arda Gündüz Destek</title>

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
                <i class="fa-solid fa-chart-line"></i>
               Kontrol Paneli
            </a>

            <a href="personeller.php" class="active">
                <i class="ri-team-fill"></i> Personeller
            </a>

            <a href="../cikis.php" class="cikis-link">
                <i class="fa-solid fa-right-from-bracket"></i>
                Çıkış Yap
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
                    Personel Listesi
                </h1>

                <p>
                    Sistemde personel rolüne sahip kullanıcıları
                    görüntüleyebilirsiniz.
                </p>

            </div>

            <div class="hero-card">

                <i class="fa-solid fa-user-tie"></i>

                <h3>Personeller</h3>

                <p>Rol ID : 2</p>

            </div>

        </section>

        <!-- TABLO -->

        <section class="table-box" style="margin-top:28px;">

            <?php if (isset($_GET["silindi"])) { ?>

                <div class="success-box">
                    Personel başarıyla silindi.
                </div>

            <?php } ?>

            <div class="section-title">

                <div>

                    <h2>
                        Kayıtlı Personeller
                    </h2>

                    <p>
                        Veritabanındaki personel kullanıcıları listelenir.
                    </p>

                </div>

                <div class="action-buttons">

                    <a href="personel_ekle.php" class="add-btn">

                        <i class="fa-solid fa-plus"></i>

                        Yeni Personel Ekle

                    </a>

                </div>

            </div>

            <div class="table-responsive">

                <table>

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Ad Soyad</th>
                            <th>E-Posta</th>
                            <th>Telefon</th>
                            <th>Rol</th>
                            <th>Departman</th>
                            <th>Kayıt Tarihi</th>
                            <th>İşlem</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php if ($personeller && $personeller->num_rows > 0) { ?>

                        <?php while ($personel = $personeller->fetch_assoc()) { ?>

                            <tr>

                                <td>
                                    <?php echo $personel["kullanici_id"]; ?>
                                </td>

                                <td>
                                    <?php echo $personel["ad"] . " " . $personel["soyad"]; ?>
                                </td>

                                <td>
                                    <?php echo $personel["e_posta"]; ?>
                                </td>

                                <td>
                                    <?php echo $personel["telefon"] ?: "-"; ?>
                                </td>

                                <td>

                                    <span class="status">

                                        <?php echo $personel["rol_adi"]; ?>

                                    </span>

                                </td>

                                <td>
                                    <?php echo $personel["departman_adi"] ?: "-"; ?>
                                </td>

                                <td>
                                    <?php echo $personel["kayit_tarihi"]; ?>
                                </td>

                                <td>

                                    <a href="?sil=<?php echo $personel["kullanici_id"]; ?>"
                                    class="table-delete-btn"
                                    onclick="return confirm('Bu personeli silmek istiyor musunuz?')">

                                        <i class="fa-solid fa-trash"></i>

                                    </a>

                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>

                            <td colspan="8">

                                Kayıtlı personel bulunamadı.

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