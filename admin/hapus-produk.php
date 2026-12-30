<?php
require_once __DIR__ . "/includes/proteksi.php";
require_once "../includes/koneksi.php";

$id = (int) ($_GET["id"] ?? 0);

if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM produk WHERE id = ?");
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        header("Location: produk.php?sukses=hapus");
        exit;
    }
}


header("Location: produk.php");
exit;