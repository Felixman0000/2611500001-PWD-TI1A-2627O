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

// Fungsi untuk menampilkan teks dengan format tebal.
function tebal($teks)
{
    return "<strong>" . bersihkan($teks) . "</strong>";
}

?>
