<?php

// Konfigurasi koneksi ke basis data MySQL (Laragon).
$host = "localhost";
$user = "root";
$password = "";
$database = "db_pwd_2611500001";
$port = 3306;

// Menangani kegagalan koneksi dengan pesan yang jelas.
mysqli_report(MYSQLI_REPORT_OFF);

$koneksi = mysqli_connect($host, $user, $password, $database, $port);

if (!$koneksi) {
    die(
        "Koneksi ke basis data gagal (" . mysqli_connect_errno() . "): " .
        htmlspecialchars(mysqli_connect_error(), ENT_QUOTES, "UTF-8")
    );
}

if (!mysqli_set_charset($koneksi, "utf8mb4")) {
    die(
        "Gagal mengatur charset database: " .
        htmlspecialchars(mysqli_error($koneksi), ENT_QUOTES, "UTF-8")
    );
}
