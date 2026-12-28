<?php
require_once __DIR__ . "/koneksi.php";

$stmt = $pdo->query("SELECT * FROM produk ORDER BY id ASC");
$produk = $stmt->fetchAll(PDO::FETCH_ASSOC);