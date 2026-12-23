<?php
session_start();
include "../yapilandirma/veritabani.php";

if (!isset($_SESSION["kullanici_id"]) || $_SESSION["rol"] != "Admin") {
    header("Location: ../giris.php?tip=admin");
    exit();
}

$ad_soyad = $_SESSION["ad_soyad"];

function sayiGetir($conn, $sql) {
    $sonuc = $conn->query($sql);
    if ($sonuc && $satir = $sonuc->fetch_assoc()) {
        return $satir["sayi"] ?? 0;
    }
    return 0;
}

$toplam_kullanici = sayiGetir($conn, "SELECT COUNT(*) AS sayi FROM kullanicilar");
$toplam_musteri = sayiGetir($conn, "SELECT COUNT(*) AS sayi FROM kullanici_rolleri WHERE rol_id = 1");
$toplam_personel = sayiGetir($conn, "SELECT COUNT(*) AS sayi FROM kullanici_rolleri WHERE rol_id = 2");
$toplam_talep = sayiGetir($conn, "SELECT COUNT(*) AS sayi FROM talepler");
$toplam_departman = sayiGetir($conn, "SELECT COUNT(*) AS sayi FROM departmanlar");
$toplam_duyuru = sayiGetir($conn, "SELECT COUNT(*) AS sayi FROM duyurular");
$toplam_cagri = sayiGetir($conn, "SELECT COUNT(*) AS sayi FROM cagri_kayitlari");
$toplam_geri_bildirim = sayiGetir($conn, "SELECT COUNT(*) AS sayi FROM geri_bildirimler");

$ortalama_puan = 0;
$puan_sonuc = $conn->query("SELECT ROUND(AVG(puan), 2) AS ortalama FROM geri_bildirimler");
if ($puan_sonuc && $puan_satir = $puan_sonuc->fetch_assoc()) {
    $ortalama_puan = $puan_satir["ortalama"] ?? 0;
}

$rol_verileri = [];
$rol_sorgu = $conn->query("
    SELECT r.rol_adi, COUNT(*) AS sayi
    FROM kullanici_rolleri kr
    INNER JOIN roller r ON kr.rol_id = r.rol_id
    GROUP BY r.rol_adi
");
while ($rol_sorgu && $row = $rol_sorgu->fetch_assoc()) {
    $rol_verileri[] = $row;
}

$departman_verileri = [];
$departman_sorgu = $conn->query("
    SELECT d.departman_adi, COUNT(k.kullanici_id) AS sayi
    FROM departmanlar d
    LEFT JOIN kullanicilar k ON d.departman_id = k.departman_id
    GROUP BY d.departman_id, d.departman_adi
");
while ($departman_sorgu && $row = $departman_sorgu->fetch_assoc()) {
    $departman_verileri[] = $row;
}

$talep_durum_verileri = [];
$durum_sorgu = $conn->query("
    SELECT td.durum_adi, COUNT(t.talep_id) AS sayi
    FROM talep_durumlari td
    LEFT JOIN talepler t ON td.durum_id = t.durum_id
    GROUP BY td.durum_id, td.durum_adi
");
while ($durum_sorgu && $row = $durum_sorgu->fetch_assoc()) {
    $talep_durum_verileri[] = $row;
}

$oncelik_verileri = [];
$oncelik_sorgu = $conn->query("
    SELECT oncelik_durumu, COUNT(*) AS sayi
    FROM talepler
    GROUP BY oncelik_durumu
");
while ($oncelik_sorgu && $row = $oncelik_sorgu->fetch_assoc()) {
    $oncelik_verileri[] = $row;
}

$talep_departman_verileri = [];
$talep_departman_sorgu = $conn->query("
    SELECT d.departman_adi, COUNT(t.talep_id) AS sayi
    FROM departmanlar d
    LEFT JOIN talepler t ON d.departman_id = t.hedef_departman_id
    GROUP BY d.departman_id, d.departman_adi
");
while ($talep_departman_sorgu && $row = $talep_departman_sorgu->fetch_assoc()) {
    $talep_departman_verileri[] = $row;
}

$puan_verileri = [];
$puan_sorgu = $conn->query("
    SELECT puan, COUNT(*) AS sayi
    FROM geri_bildirimler
    GROUP BY puan
    ORDER BY puan ASC
");
while ($puan_sorgu && $row = $puan_sorgu->fetch_assoc()) {
    $puan_verileri[] = $row;
}

$cagri_turu_verileri = [];
$cagri_sorgu = $conn->query("
    SELECT cagri_turu, COUNT(*) AS sayi
    FROM cagri_kayitlari
    GROUP BY cagri_turu
");
while ($cagri_sorgu && $row = $cagri_sorgu->fetch_assoc()) {
    $cagri_turu_verileri[] = $row;
}

$aylik_talep_verileri = [];
$aylik_sorgu = $conn->query("
    SELECT DATE_FORMAT(olusturma_tarihi, '%Y-%m') AS ay, COUNT(*) AS sayi
    FROM talepler
    GROUP BY DATE_FORMAT(olusturma_tarihi, '%Y-%m')
    ORDER BY ay ASC
");
while ($aylik_sorgu && $row = $aylik_sorgu->fetch_assoc()) {
    $aylik_talep_verileri[] = $row;
}

$cinsiyet_var_mi = false;
$cinsiyet_kontrol = $conn->query("
    SHOW COLUMNS FROM kullanicilar LIKE 'cinsiyet'
");


$personel_performans = [];
$performans_sorgu = $conn->query("
    SELECT 
        k.ad,
        k.soyad,
        COUNT(ta.talep_id) AS atanan_talep,
        SUM(CASE WHEN td.durum_adi = 'Çözüldü' THEN 1 ELSE 0 END) AS cozulen_talep
    FROM kullanicilar k
    INNER JOIN kullanici_rolleri kr ON k.kullanici_id = kr.kullanici_id
    LEFT JOIN talep_atamalari ta ON k.kullanici_id = ta.personel_id
    LEFT JOIN talepler t ON ta.talep_id = t.talep_id
    LEFT JOIN talep_durumlari td ON t.durum_id = td.durum_id
    WHERE kr.rol_id = 2
    GROUP BY k.kullanici_id, k.ad, k.soyad
");
while ($performans_sorgu && $row = $performans_sorgu->fetch_assoc()) {
    $personel_performans[] = $row;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Raporlar | Barış Arda Gündüz Destek</title>

    <link rel="stylesheet" href="panel.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

            <a href="kullanicilar.php">
                <i class="ri-user-3-fill"></i> Kullanıcılar
            </a>

            <a href="musteriler.php">
                <i class="fa-solid fa-user-group"></i> Müşteriler
            </a>

            <a href="personeller.php">
                <i class="ri-team-fill"></i> Personeller
            </a>

            <a href="departmanlar.php">
                <i class="ri-building-2-fill"></i> Departmanlar
            </a>

            <a href="talepler.php">
                <i class="fa-solid fa-ticket"></i> Talepler
            </a>

            <a href="cagri_kayitlari.php">
                <i class="ri-phone-fill"></i> Çağrı Kayıtları
            </a>

            <a href="geri_bildirimler.php">
                <i class="ri-star-smile-fill"></i> Geri Bildirimler
            </a>

            <a href="raporlar.php" class="active">
                <i class="fa-solid fa-chart-pie"></i> Raporlar
            </a>

            <a href="duyurular.php">
                <i class="fa-solid fa-bullhorn"></i> Duyurular
            </a>

            <a href="../cikis.php" class="cikis-link">
                <i class="fa-solid fa-right-from-bracket"></i> Çıkış Yap
            </a>

        </nav>

        
    </aside>
   

    <main class="main">

        <section class="hero">
            <div>
                <span class="badge">Admin Raporlama Paneli</span>
                <h1>Sistem Analiz ve Raporları</h1>
                <p>
                    Kullanıcı, müşteri, personel, talep, departman, çağrı ve memnuniyet verileri
                    veritabanından alınarak grafiksel ve sayısal olarak raporlanır.
                </p>
            </div>

            <div class="hero-card">
                <i class="fa-solid fa-chart-pie"></i>
                <h3>Raporlar</h3>
                <p>Canlı veritabanı analizi</p>
            </div>
        </section>

        <section class="cards">
            <div class="stat-card"><div class="icon"><i class="fa-solid fa-users"></i></div><span>Toplam Kullanıcı</span><h2><?php echo $toplam_kullanici; ?></h2></div>
            <div class="stat-card"><div class="icon"><i class="fa-solid fa-user-group"></i></div><span>Müşteri</span><h2><?php echo $toplam_musteri; ?></h2></div>
            <div class="stat-card"><div class="icon"><i class="fa-solid fa-user-tie"></i></div><span>Personel</span><h2><?php echo $toplam_personel; ?></h2></div>
            <div class="stat-card"><div class="icon"><i class="fa-solid fa-ticket"></i></div><span>Toplam Talep</span><h2><?php echo $toplam_talep; ?></h2></div>
            <div class="stat-card"><div class="icon"><i class="fa-solid fa-building"></i></div><span>Departman</span><h2><?php echo $toplam_departman; ?></h2></div>
            <div class="stat-card"><div class="icon"><i class="fa-solid fa-phone"></i></div><span>Çağrı Kaydı</span><h2><?php echo $toplam_cagri; ?></h2></div>
            <div class="stat-card"><div class="icon"><i class="fa-solid fa-star"></i></div><span>Geri Bildirim</span><h2><?php echo $toplam_geri_bildirim; ?></h2></div>
            <div class="stat-card"><div class="icon"><i class="fa-solid fa-face-smile"></i></div><span>Ortalama Puan</span><h2><?php echo $ortalama_puan; ?></h2></div>
        </section>

        <section class="report-grid">

            <div class="chart-box">
                <h2>Kullanıcı Rol Dağılımı</h2>
                <p>Admin, müşteri ve personel rollerine göre kullanıcı dağılımı</p>
                <canvas id="rolChart"></canvas>
            </div>

            <div class="chart-box">
                <h2>Departman Personel Dağılımı</h2>
                <p>Departmanlara bağlı kullanıcı/personel yoğunluğu</p>
                <canvas id="departmanChart"></canvas>
            </div>

            <div class="chart-box">
                <h2>Talep Durum Dağılımı</h2>
                <p>Açık, çözüldü ve diğer durumlara göre talepler</p>
                <canvas id="durumChart"></canvas>
            </div>

            <div class="chart-box">
                <h2>Talep Öncelik Dağılımı</h2>
                <p>Düşük, orta, yüksek gibi öncelik durumlarının dağılımı</p>
                <canvas id="oncelikChart"></canvas>
            </div>

            <div class="chart-box">
                <h2>Departmanlara Göre Talep Sayısı</h2>
                <p>Hangi departmana ne kadar talep geldiği</p>
                <canvas id="talepDepartmanChart"></canvas>
            </div>

            <div class="chart-box">
                <h2>Müşteri Memnuniyet Puanları</h2>
                <p>1-5 yıldız arası puan dağılımı</p>
                <canvas id="puanChart"></canvas>
            </div>

            <div class="chart-box">
                <h2>Çağrı Türü Dağılımı</h2>
                <p>Çağrı kayıtlarının türlerine göre dağılımı</p>
                <canvas id="cagriChart"></canvas>
            </div>

            <div class="chart-box">
                <h2>Aylık Talep Trendi</h2>
                <p>Aylara göre oluşturulan destek talepleri</p>
                <canvas id="aylikTalepChart"></canvas>
            </div>

           

        </section>

        <section class="table-box" style="margin-top: 28px;">
            <div class="section-title">
                <div>
                    <h2>Personel Performans Raporu</h2>
                    <p>Personellere atanan ve çözülen talep sayıları</p>
                </div>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Personel</th>
                            <th>Atanan Talep</th>
                            <th>Çözülen Talep</th>
                            <th>Çözüm Oranı</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($personel_performans) > 0) { ?>
                            <?php foreach ($personel_performans as $p) { 
                                $atanan = $p["atanan_talep"] ?? 0;
                                $cozulen = $p["cozulen_talep"] ?? 0;
                                $oran = $atanan > 0 ? round(($cozulen / $atanan) * 100, 2) : 0;
                            ?>
                                <tr>
                                    <td><?php echo $p["ad"] . " " . $p["soyad"]; ?></td>
                                    <td><?php echo $atanan; ?></td>
                                    <td><?php echo $cozulen; ?></td>
                                    <td><span class="status">%<?php echo $oran; ?></span></td>
                                </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr><td colspan="4">Personel performans verisi bulunamadı.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>

    </main>

</div>

<script>
function labels(data, key) {
    return data.map(item => item[key] ?? "Belirtilmedi");
}

function values(data) {
    return data.map(item => Number(item.sayi));
}

const chartColors = [
    "#dc2626", "#ef4444", "#f87171", "#991b1b",
    "#22C55E", "#F59E0B", "#EF4444", "#14B8A6"
];

function pieChart(id, labelsData, valuesData) {
    new Chart(document.getElementById(id), {
        type: "doughnut",
        data: {
            labels: labelsData,
            datasets: [{
                data: valuesData,
                backgroundColor: chartColors,
                borderWidth: 2,
                borderColor: "#ffffff"
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: "bottom"
                }
            }
        }
    });
}

function barChart(id, labelsData, valuesData) {
    new Chart(document.getElementById(id), {
        type: "bar",
        data: {
            labels: labelsData,
            datasets: [{
                label: "Sayı",
                data: valuesData,
                backgroundColor: "#dc2626",
                borderRadius: 10
            }]
        },
        options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: false
        }
    },
    scales: {
        x: {
            ticks: {
                color: "#111827"
            }
        },
        y: {
            beginAtZero: true,
            ticks: {
                color: "#111827"
            }
        }
    }

        }
    });
}

const rolData = <?php echo json_encode($rol_verileri, JSON_UNESCAPED_UNICODE); ?>;
const departmanData = <?php echo json_encode($departman_verileri, JSON_UNESCAPED_UNICODE); ?>;
const durumData = <?php echo json_encode($talep_durum_verileri, JSON_UNESCAPED_UNICODE); ?>;
const oncelikData = <?php echo json_encode($oncelik_verileri, JSON_UNESCAPED_UNICODE); ?>;
const talepDepartmanData = <?php echo json_encode($talep_departman_verileri, JSON_UNESCAPED_UNICODE); ?>;
const puanData = <?php echo json_encode($puan_verileri, JSON_UNESCAPED_UNICODE); ?>;
const cagriData = <?php echo json_encode($cagri_turu_verileri, JSON_UNESCAPED_UNICODE); ?>;
const aylikTalepData = <?php echo json_encode($aylik_talep_verileri, JSON_UNESCAPED_UNICODE); ?>;


pieChart("rolChart", labels(rolData, "rol_adi"), values(rolData));
pieChart("departmanChart", labels(departmanData, "departman_adi"), values(departmanData));
pieChart("durumChart", labels(durumData, "durum_adi"), values(durumData));
pieChart("oncelikChart", labels(oncelikData, "oncelik_durumu"), values(oncelikData));
barChart("talepDepartmanChart", labels(talepDepartmanData, "departman_adi"), values(talepDepartmanData));
pieChart("puanChart", labels(puanData, "puan"), values(puanData));
pieChart("cagriChart", labels(cagriData, "cagri_turu"), values(cagriData));
barChart("aylikTalepChart", labels(aylikTalepData, "ay"), values(aylikTalepData));


</script>

</body>
</html>