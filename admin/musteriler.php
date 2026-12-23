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
        k.kullanici_id,
        k.ad,
        k.soyad,
        k.e_posta,
        k.telefon,
        k.kayit_tarihi,
        r.rol_adi
    FROM kullanicilar k
    INNER JOIN kullanici_rolleri kr
        ON k.kullanici_id = kr.kullanici_id
    INNER JOIN roller r
        ON kr.rol_id = r.rol_id
    WHERE kr.rol_id = 1
    ORDER BY k.kayit_tarihi DESC
";

$musteriler = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Müşteriler | Barış Arda Gündüz Destek</title>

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

            <a href="musteriler.php" class="active">
                <i class="fa-solid fa-user-group"></i> Müşteriler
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
                <span class="badge">Admin Yönetim Paneli</span>

                <h1>Müşteri Listesi</h1>

                <p>
                    Sistemde müşteri rolüne sahip kullanıcıları veritabanından
                    görüntüleyebilirsiniz. Bu listede sadece rol_id değeri 1 olan kullanıcılar yer alır.
                </p>
            </div>

            <div class="hero-card">
                <i class="fa-solid fa-user-group"></i>
                <h3>Müşteriler</h3>
                <p>Rol ID: 1</p>
            </div>

        </section>

        <section class="table-box" style="margin-top: 28px;">

            <div class="section-title">
                <div>
                    <h2>Kayıtlı Müşteriler</h2>
                    <p>Veritabanındaki müşteri kullanıcıları listelenir.</p>
                </div>
            </div>

            <div class="table-responsive">

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Ad Soyad</th>
                            <th>E-posta</th>
                            <th>Telefon</th>
                            <th>Rol</th>
                            <th>Kayıt Tarihi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if ($musteriler && $musteriler->num_rows > 0) { ?>
                            <?php while ($musteri = $musteriler->fetch_assoc()) { ?>
                                <tr>
                                    <td><?php echo $musteri["kullanici_id"]; ?></td>

                                    <td><?php echo $musteri["ad"] . " " . $musteri["soyad"]; ?></td>

                                    <td><?php echo $musteri["e_posta"]; ?></td>

                                    <td><?php echo $musteri["telefon"] ?? "-"; ?></td>

                                    <td>
                                        <span class="status">
                                            <?php echo $musteri["rol_adi"]; ?>
                                        </span>
                                    </td>

                                    <td><?php echo $musteri["kayit_tarihi"]; ?></td>
                                </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="6">Kayıtlı müşteri bulunamadı.</td>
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