# Toko Game Anas

Website toko game fisik PS4 dan Nintendo Switch (PHP, PDO, MySQL, Tailwind CSS).

## Identitas

- Nama : Anas Shaufi
- NIM : 3042026001
- Kelas : 1A

## Fitur

- Beranda, Katalog (cari, filter, urut harga), dan Detail Produk dari database
- Halaman Tentang Kami dan Kontak (form dengan validasi, mode demo: pesan tidak dikirim)
- Login admin dengan `password_verify()`, proteksi session, dan logout
- Tambah, edit, dan hapus produk dengan PDO Prepared Statement

## Cara Instalasi (Laragon)

1. Salin folder `toko_game_anas` ke folder root web Laragon.
2. Jalankan Laragon, klik **Start All**.
3. Buka phpMyAdmin, buat database `toko_game_anas`.
4. Pilih database itu, buka tab **Import**, pilih `database/toko_game_anas.sql`.
5. Cek pengaturan di `includes/koneksi.php` (bawaan: user `root`, tanpa password).
6. Buka `http://localhost/toko_game_anas/`.

Koneksi internet diperlukan untuk memuat Tailwind CSS dan font.

## Login Admin (akun demo)

- Alamat : `http://localhost/toko_game_anas/admin/login.php`
- Username : `anas`
- Password : `kocak`

## Skema Database

### Tabel `produk`

| Kolom      | Tipe         | Keterangan                    |
| ---------- | ------------ | ----------------------------- |
| id         | INT          | Primary key, auto increment   |
| nama       | VARCHAR(100) | Nama game                     |
| kategori   | VARCHAR(30)  | PS4 / Nintendo Switch         |
| harga      | INT          | Harga dalam rupiah            |
| gambar     | VARCHAR(255) | Path gambar di `assets/img/`  |
| detail     | VARCHAR(100) | Sisa dari halaman detail lama |
| terlaris   | TINYINT(1)   | 1 = terlaris                  |
| deskripsi  | TEXT         | Deskripsi game                |
| stok       | INT          | Jumlah stok                   |
| pengembang | VARCHAR(100) | Pengembang game               |
| genre      | VARCHAR(100) | Genre                         |
| kondisi    | VARCHAR(20)  | Baru / Bekas                  |

### Tabel `admin`

| Kolom    | Tipe         | Keterangan                  |
| -------- | ------------ | --------------------------- |
| id       | INT          | Primary key, auto increment |
| username | VARCHAR(50)  | Unik                        |
| password | VARCHAR(255) | Hash dari `password_hash()` |

## Struktur Folder

```
admin/      halaman admin dan includes/proteksi.php
assets/     gambar dan JavaScript
database/   file .sql
detail/     halaman detail produk
includes/   koneksi, fungsi, header, footer
```
