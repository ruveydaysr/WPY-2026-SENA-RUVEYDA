<?php

require_once __DIR__ . "/yordam-sonuclari.php";

$baglanti = mysqli_connect("localhost", "root", "", "teknik_servis");

if (!$baglanti) {
    die("Veritabanı bağlantısı başarısız: " . mysqli_connect_error());
}

mysqli_set_charset($baglanti, "utf8mb4");
