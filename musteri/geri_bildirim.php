<?php
session_start();
include "../yapilandirma/veritabani.php";

$conn->set_charset("utf8mb4");

/* Giriş kontrol */
if (!isset($_SESSION["kullanici_id"]) || $_SESSION["rol"] != "Musteri") {
    header("Location: ../giris.php");
    exit();
}

$musteri_id = $_SESSION["kullanici_id"];
$ad_soyad = $_SESSION["ad_soyad"];

$mesaj = "";

/* =========================
   GERİ BİLDİRİM GÜNCELLE
========================= */
if (isset($_POST["guncelle"])) {

    $geri_bildirim_id = (int)$_POST["geri_bildirim_id"];
    $puan = (int)$_POST["puan"];
    $yorum = trim($_POST["yorum"]);

    if ($puan >= 1 && $puan <= 5 && !empty($yorum)) {

        $stmt = $conn->prepare("
            UPDATE geri_bildirimler
            SET puan = ?, yorum = ?
            WHERE geri_bildirim_id = ? AND talep_id IN (
                SELECT talep_id FROM talepler WHERE musteri_id = ?
            )
        ");

        $stmt->bind_param("isii", $puan, $yorum, $geri_bildirim_id, $musteri_id);

        if ($stmt->execute()) {
            $mesaj = "Geri bildirim başarıyla güncellendi.";
        } else {
            $mesaj = "Hata oluştu.";
        }

    } else {
        $mesaj = "Lütfen puan ve yorum girin.";
    }
}

if (isset($_POST["ekle"])) {

    $talep_id = (int)$_POST["talep_id"];
    $puan = (int)$_POST["puan"];
    $yorum = trim($_POST["yorum"]);

    if ($puan >= 1 && $puan <= 5 && !empty($yorum)) {

        /* Talep gerçekten bu müşteriye ait mi */
        $kontrol = $conn->prepare("
            SELECT talep_id
            FROM talepler
            WHERE talep_id = ?
            AND musteri_id = ?
        ");

        $kontrol->bind_param("ii", $talep_id, $musteri_id);
        $kontrol->execute();

        $kontrolSonuc = $kontrol->get_result();

        if ($kontrolSonuc->num_rows > 0) {

            /* Daha önce geri bildirim verilmiş mi */
            $geriKontrol = $conn->prepare("
                SELECT geri_bildirim_id
                FROM geri_bildirimler
                WHERE talep_id = ?
            ");

            $geriKontrol->bind_param("i", $talep_id);
            $geriKontrol->execute();

            $geriSonuc = $geriKontrol->get_result();

            if ($geriSonuc->num_rows == 0) {

                $ekle = $conn->prepare("
                    INSERT INTO geri_bildirimler
                    (
                        talep_id,
                        puan,
                        yorum
                    )
                    VALUES (?, ?, ?)
                ");

                $ekle->bind_param(
                    "iis",
                    $talep_id,
                    $puan,
                    $yorum
                );

                if ($ekle->execute()) {

                    header("Location: geri_bildirim.php?durum=eklendi");
                    exit();

                } else {

                    $mesaj = "Geri bildirim eklenemedi.";
                }

            } else {

                $mesaj = "Bu talep için zaten geri bildirim verilmiş.";
            }

        } else {

            $mesaj = "Geçersiz talep.";
        }

    } else {

        $mesaj = "Lütfen tüm alanları doldurun.";
    }
}

/* =========================
   GERİ BİLDİRİMLERİ ÇEK
========================= */
$geri_bildirimler = $conn->query("
    SELECT 
        g.geri_bildirim_id,
        g.puan,
        g.yorum,
        g.tarih,
        t.baslik
    FROM geri_bildirimler g
    INNER JOIN talepler t ON g.talep_id = t.talep_id
    WHERE t.musteri_id = $musteri_id
    ORDER BY g.tarih DESC
");

$uygun_talepler = $conn->query("
    SELECT 
        t.talep_id,
        t.baslik
    FROM talepler t
    WHERE t.musteri_id = $musteri_id

    AND NOT EXISTS (
        SELECT 1
        FROM geri_bildirimler g
        WHERE g.talep_id = t.talep_id
    )

    ORDER BY t.talep_id DESC
");

/* Düzenlenecek kayıt */
$edit_id = isset($_GET["edit"]) ? (int)$_GET["edit"] : 0;

$edit_data = null;

if ($edit_id > 0) {

    $stmt = $conn->prepare("
        SELECT g.*
        FROM geri_bildirimler g
        INNER JOIN talepler t ON g.talep_id = t.talep_id
        WHERE g.geri_bildirim_id = ? AND t.musteri_id = ?
    ");

    $stmt->bind_param("ii", $edit_id, $musteri_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $edit_data = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Geri Bildirimler</title>

<link rel="stylesheet" href="panel.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
                <span>MüşteriPaneli</span>
            </div>
        </div>

        <nav>
            <a href="panel.php">
                <i class="fa-solid fa-chart-line"></i> Kontrol Paneli
            </a>
           
            <a href="geri_bildirim.php" class="active">
                <i class="ri-star-smile-fill"></i> Geri Bildirimler
            </a>

            <a href="../cikis.php" class="cikis-link">
                <i class="fa-solid fa-right-from-bracket"></i> Çıkış
            </a>
        </nav>
    </aside>

    <!-- MAIN -->
    <main class="main">

        <section class="hero">
            <div>
                <span class="badge">Geri Bildirimler</span>
                <h1>Merhaba, <?php echo htmlspecialchars($ad_soyad); ?></h1>
                <p>Verdiğiniz geri bildirimleri güncelleyebilirsiniz.</p>
            </div>
        </section>


        <?php if(isset($_GET["durum"])) { ?>

    <div class="success-box">
        Geri bildirim başarıyla oluşturuldu.
    </div>

<?php } ?>

        <!-- MESAJ -->
        <?php if($mesaj != "") { ?>
            <div class="mesaj">
                <?php echo $mesaj; ?>
            </div>
        <?php } ?>

        <!-- GERİ BİLDİRİM EKLE -->

<?php if ($uygun_talepler->num_rows > 0) { ?>

<div class="form-box">

    <h1>
        <i class="fa-solid fa-star"></i>
        Yeni Geri Bildirim Oluştur
    </h1>

    <form method="POST">

        <div class="input-group">

            <label>Talep Seç</label>

            <select name="talep_id" required>

                <option value="">
                    Talep seçiniz
                </option>

                <?php while($talep = $uygun_talepler->fetch_assoc()) { ?>

                    <option value="<?php echo $talep["talep_id"]; ?>">

                        #<?php echo $talep["talep_id"]; ?>
                        -
                        <?php echo htmlspecialchars($talep["baslik"]); ?>

                    </option>

                <?php } ?>

            </select>

        </div>

        <div class="input-group">

            <label>Puan (1-5)</label>

            <input
                type="number"
                name="puan"
                min="1"
                max="5"
                required
            >

        </div>

        <div class="input-group">

            <label>Yorum</label>

            <textarea
                name="yorum"
                required
            ></textarea>

        </div>

        <button type="submit" name="ekle">

            <i class="fa-solid fa-paper-plane"></i>

            Geri Bildirim Gönder

        </button>

    </form>

</div>

<?php } ?>


        <!-- FORM (EDIT) -->
        <?php if ($edit_data) { ?>

        <div class="form-box">
            <h1><i class="fa-solid fa-pen"></i> Geri Bildirim Güncelle</h1>

            <form method="POST">

                <input type="hidden" name="geri_bildirim_id"
                       value="<?php echo $edit_data["geri_bildirim_id"]; ?>">

                <div class="input-group">
                    <label>Puan (1-5)</label>
                    <input type="number" name="puan" min="1" max="5"
                           value="<?php echo $edit_data["puan"]; ?>" required>
                </div>

                <div class="input-group">
                    <label>Yorum</label>
                    <textarea name="yorum" required><?php echo htmlspecialchars($edit_data["yorum"]); ?></textarea>
                </div>

                <button type="submit" name="guncelle">
                    Güncelle
                </button>

            </form>
        </div>

        <?php } ?>

        <!-- TABLE -->
        <section class="table-box" style="margin-top:30px;">

            <div class="section-title">
                <h2>Geri Bildirimlerim</h2>
            </div>

            <div class="table-responsive">

                <table>

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Talep</th>
                            <th>Puan</th>
                            <th>Yorum</th>
                            <th>Tarih</th>
                            <th>İşlem</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($geri_bildirimler->num_rows > 0) { ?>

                        <?php while ($g = $geri_bildirimler->fetch_assoc()) { ?>

                        <tr>
                            <td>#<?php echo $g["geri_bildirim_id"]; ?></td>

                            <td><?php echo htmlspecialchars($g["baslik"]); ?></td>

                            <td>

                                <span class="star-badge">

                                    <i class="fa-solid fa-star"></i>

                                   <?php echo $g["puan"]; ?>/5

                                </span>

                            </td>

                            <td><?php echo htmlspecialchars($g["yorum"]); ?></td>

                            <td>
                                <?php echo date("d.m.Y H:i", strtotime($g["tarih"])); ?>
                            </td>

                            <td>
                                <a class="add-btn"
                                   href="geri_bildirim.php?edit=<?php echo $g["geri_bildirim_id"]; ?>">
                                    <i class="fa-solid fa-pen"></i> Güncelle
                                </a>
                            </td>
                        </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="6">
                                <div class="empty-table">
                                    <i class="fa-solid fa-star"></i>
                                    <p>Henüz geri bildirim yok.</p>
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