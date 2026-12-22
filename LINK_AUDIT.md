# Link Audit - Toko Game Anas (Minggu 5)

Tanggal audit: [22 Desember 2026]
Cara audit: pencarian pola di VS Code (regex), lalu klik manual semua link
dengan Live Server, dan pengecekan Network/Console di DevTools.

## 1. Link yang salah, ditemukan dan diperbaiki

| Halaman        | Masalah                                                                  | Perbaikan                                             |
| -------------- | ------------------------------------------------------------------------ | ----------------------------------------------------- |
| Semua halaman  | Menu "Bantuan" mengarah ke katalog.html                                  | Diganti menjadi "Kontak" dan diarahkan ke kontak.html |
| detail/\*.html | Link menu memakai jalur "/" di awal (/katalog.html)                      | Diganti jalur relatif ../katalog.html                 |
| detail/\*.html | Link menu tanpa ../ sehingga 404                                         | Ditambah ../                                          |
| Navigasi       | Link Tentang Kami tertulis dua versi (tentang.html dan tentangkami.html) | Disatukan menjadi tentang.html                        |
| tentang.html   | Nama file berhuruf besar (Tentang.html)                                  | Diubah menjadi huruf kecil                            |
| Semua halaman  | Nama folder gambar mengandung spasi                                      | Diganti garis bawah, jalur gambar disesuaikan         |
| detail/\*.html | Breadcrumb tidak seragam (sebagian tanpa "Beranda")                      | Disamakan menjadi Beranda > Katalog > Nama Game       |

## 2. Hasil pengecekan akhir

| Halaman            | Menu atas | Footer | Gambar | Console     |
| ------------------ | --------- | ------ | ------ | ----------- |
| index.html         | OK        | OK     | OK     | Tanpa error |
| katalog.html       | OK        | OK     | OK     | Tanpa error |
| tentang.html       | OK        | OK     | -      | Tanpa error |
| kontak.html        | OK        | OK     | -      | Tanpa error |
| detail (6 halaman) | OK        | OK     | OK     | Tanpa error |

Tombol Pesan di halaman detail: membuka WhatsApp dengan nama game yang benar (6 dari 6).

## 3. Catatan berkas

- asset/css/style.css: sisa CSS dari tahap awal sebelum migrasi ke Tailwind. Tidak ditautkan di halaman mana pun.
- tailwind.config.js: hanya untuk autocomplete di editor. Website memakai Tailwind CDN.
- Website membutuhkan koneksi internet (Tailwind CDN dan Google Fonts).

## 4. Keterbatasan saat ini

- Kolom pencarian dan form kontak belum berfungsi (menunggu JavaScript/PHP).
- Pemilih tema terang/gelap akan ditambahkan di tahap JavaScript.
