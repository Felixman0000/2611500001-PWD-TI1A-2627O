<?php

// Konfigurasi koneksi ke basis data MySQL.
$host = "localhost";
$user = "root";
$password = "";
$database = "db_pwd_nim";
$port = 3306;

// Mengatur pelaporan error MySQLi.
mysqli_report(MYSQLI_REPORT_OFF);

// Membuat koneksi PHP dengan MySQL.
$koneksi = mysqli_connect(
    $host,
    $user,
    $password,
    $database
);

// Memeriksa keberhasilan koneksi.
if (!$koneksi) {
    die("Koneksi ke basis data gagal.");
}

// Mengatur charset koneksi ke UTF-8.
if (!mysqli_set_charset($koneksi, "utf8mb4")) {
    die("Gagal mengatur charset database.");
}

