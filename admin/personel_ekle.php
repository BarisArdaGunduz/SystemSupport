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

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $ad = trim($_POST["ad"]);
    $soyad = trim($_POST["soyad"]);
    $e_posta = trim($_POST["e_posta"]);
    $telefon = trim($_POST["telefon"]);
    $sifre = $_POST["sifre"];
    $departman_id = $_POST["departman_id"];

    $kontrol = "
        SELECT kullanici_id 
        FROM kullanicilar 
        WHERE e_posta = ?
    ";

    $stmt = $conn->prepare($kontrol);
    $stmt->bind_param("s", $e_posta);
    $stmt->execute();

    $sonuc = $stmt->get_result();

    if ($sonuc->num_rows > 0) {

        $hata = "Bu e-posta adresi zaten kayıtlı.";

    } else {

        $sifre_hash = password_hash($sifre, PASSWORD_DEFAULT);

        $sql = "
            INSERT INTO kullanicilar
            (
                ad,
                soyad,
                e_posta,
                sifre_hash,
                telefon,
                kayit_tarihi,
                departman_id
            )
            VALUES (?, ?, ?, ?, ?, NOW(), ?)
        ";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "sssssi",
            $ad,
            $soyad,
            $e_posta,
            $sifre_hash,
            $telefon,
            $departman_id
        );

        if ($stmt->execute()) {

            $kullanici_id = $stmt->insert_id;

            $rol_sql = "
                INSERT INTO kullanici_rolleri
                (kullanici_id, rol_id)
                VALUES (?, 2)
            ";

            $stmt2 = $conn->prepare($rol_sql);
            $stmt2->bind_param("i", $kullanici_id);

            if ($stmt2->execute()) {

                $mesaj = "Personel başarıyla oluşturuldu.";

            } else {

                $hata = "Rol ataması yapılamadı.";
            }

        } else {

            $hata = "Personel oluşturulamadı.";
        }
    }
}

$departmanlar = $conn->query("
    SELECT * FROM departmanlar
    ORDER BY departman_adi ASC
");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">

    <title>Personel Ekle | Barış Arda Gündüz Destek</title>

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

    </aside>

    <main class="main">

        <section class="hero">

            <div>

                <span class="badge">
                    Personel Yönetimi
                </span>

                <h1>
                    Yeni Personel Ekle
                </h1>

                <p>
                    Sisteme yeni personel hesabı oluşturabilir
                    ve departman ataması yapabilirsiniz.
                </p>

            </div>

            <div class="hero-card">

                <i class="fa-solid fa-user-plus"></i>

                <h3>Personel</h3>

                <p>Yeni kullanıcı oluştur</p>

            </div>

        </section>

        <section class="table-box" style="margin-top:28px;">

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

            <form method="POST" class="personel-form">

                <div class="form-grid">

                    <div class="form-group">
                        <label>Ad</label>
                        <input type="text" name="ad" required>
                    </div>

                    <div class="form-group">
                        <label>Soyad</label>
                        <input type="text" name="soyad" required>
                    </div>

                    <div class="form-group">
                        <label>E-posta</label>
                        <input type="email" name="e_posta" required>
                    </div>

                    <div class="form-group">
                        <label>Telefon</label>
                        <input type="text" name="telefon">
                    </div>

                    <div class="form-group">
                        <label>Şifre</label>
                        <input type="password" name="sifre" required>
                    </div>

                    <div class="form-group">
                        <label>Departman</label>

                        <select name="departman_id" required>

                            <?php while($d = $departmanlar->fetch_assoc()) { ?>

                                <option value="<?php echo $d["departman_id"]; ?>">
                                    <?php echo $d["departman_adi"]; ?>
                                </option>

                            <?php } ?>

                        </select>

                    </div>

                </div>

                <button type="submit" class="submit-btn">
                    <i class="fa-solid fa-plus"></i>
                    Personel Oluştur
                </button>

            </form>

        </section>

    </main>

</div>

</body>
</html> 