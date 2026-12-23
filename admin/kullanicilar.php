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
        d.departman_adi,
        r.rol_adi
    FROM kullanicilar k
    LEFT JOIN departmanlar d
        ON k.departman_id = d.departman_id
    LEFT JOIN kullanici_rolleri kr
        ON k.kullanici_id = kr.kullanici_id
    LEFT JOIN roller r
        ON kr.rol_id = r.rol_id
    ORDER BY k.kayit_tarihi DESC
";

$kullanicilar = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kullanıcılar | Barış Arda Gündüz Destek </title>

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

            <a href="kullanicilar.php" class="active">
                <i class="ri-user-3-fill"></i> Kullanıcılar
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
                <h1>Kullanıcı Yönetimi</h1>
                <p>
                    Sisteme kayıtlı müşteri, personel ve admin kullanıcılarını
                    veritabanından görüntüleyebilirsiniz.
                </p>
            </div>

            <div class="hero-card">
                <i class="fa-solid fa-users-gear"></i>
                <h3>Kullanıcılar</h3>
                <p>Rol ve departman bilgileri</p>
            </div>
        </section>

        <section class="table-box" style="margin-top: 28px;">

            <div class="section-title">
                <div>
                    <h2>Kayıtlı Kullanıcılar</h2>
                    <p>Veritabanındaki kullanıcı bilgileri listelenir.</p>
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
                            <th>Departman</th>
                            <th>Kayıt Tarihi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if ($kullanicilar && $kullanicilar->num_rows > 0) { ?>
                            <?php while ($kullanici = $kullanicilar->fetch_assoc()) { ?>
                                <tr>
                                    <td><?php echo $kullanici["kullanici_id"]; ?></td>

                                    <td>
                                        <?php echo $kullanici["ad"] . " " . $kullanici["soyad"]; ?>
                                    </td>

                                    <td><?php echo $kullanici["e_posta"]; ?></td>

                                    <td>
                                        <?php echo $kullanici["telefon"] ?? "-"; ?>
                                    </td>

                                    <td>
                                        <span class="status">
                                            <?php echo $kullanici["rol_adi"] ?? "Rol Yok"; ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php echo $kullanici["departman_adi"] ?? "-"; ?>
                                    </td>

                                    <td>
                                        <?php echo $kullanici["kayit_tarihi"]; ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="7">Kayıtlı kullanıcı bulunamadı.</td>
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