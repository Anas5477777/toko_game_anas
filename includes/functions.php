<?php
function formatRupiah($angka) {
    return "Rp. " . number_format($angka, 0, ",", ".");
}

function singkatDeskripsi($teks, $panjang) {
    if (strlen($teks) <= $panjang) {
        return $teks; // sudah pendek, tidak dipotong
    } 
    return substr($teks, 0, $panjang) . "...";
}

function tentukanStatusStok($stok) {
    if ($stok == 0) {
        return "Habis";
    } elseif ($stok < 5) {
        return "Menipis";
    }
    return "Tersedia";
}