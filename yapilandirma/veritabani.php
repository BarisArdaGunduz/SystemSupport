<?php

$host = "localhost";
$kullanici = "root";
$sifre = "";
$veritabani = "cagri_merkezi_sistemi";

try {
    $conn = new mysqli($host, $kullanici, $sifre, $veritabani);
} catch (mysqli_sql_exception $e) {
    die("DB bağlantısı kurulamıyor.");
}

if ($conn->connect_error) {
    die("DB bağlantısı kurulamıyor.");
}

$conn->set_charset("utf8");

?>