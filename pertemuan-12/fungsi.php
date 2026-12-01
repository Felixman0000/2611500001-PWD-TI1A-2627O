<?php

// Fungsi untuk membersihkan teks dari karakter HTML berbahaya.
function bersihkan($teks)
{
    return htmlspecialchars(
        $teks ?? "",
        ENT_QUOTES,
        "UTF-8"
    );
}

// Menghitung jumlah karakter dengan aman untuk teks UTF-8.
function panjangTeks($teks)
{
    $teks = (string) ($teks ?? "");

    return function_exists("mb_strlen")
        ? mb_strlen($teks, "UTF-8")
        : strlen($teks);
}

// Fungsi untuk menampilkan teks dengan format tebal.
function tebal($teks)
{
    return "<strong>" . bersihkan($teks) . "</strong>";
}

