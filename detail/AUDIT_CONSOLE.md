# Audit Console - Minggu 9

Cara: buka tiap halaman dengan Live Server, Ctrl+Shift+R, lakukan semua
interaksi di halaman itu, lalu baca tab Console.

| Halaman                  | Interaksi yang diuji              | Error merah   |
| ------------------------ | --------------------------------- | ------------- |
| index.html               | menu, tema, FAQ, modal galeri     | [tidak error] |
| katalog.html             | menu, tema, modal galeri x6       | [tidak error] |
| tentang.html             | menu, tema                        | [tidak error] |
| kontak.html              | menu, tema, kirim form            | [tidak error] |
| detail/\*.html (6)       | menu, tema, tab                   | [tidak error] |
| admin/login.html         | tema (mengikuti pilihan terakhir) | [tidak error] |
| admin/dashboard.html     | tema                              | [tidak error] |
| admin/produk.html        | tema, modal hapus                 | [tidak error] |
| admin/tambah-produk.html | tema                              | [tidak error] |
| admin/edit-produk.html   | tema                              | [tidak error] |

Peringatan kuning dari Tailwind CDN diabaikan (normal untuk CDN).

## Keterbatasan

- Hapus produk hanya di tampilan, belum tersimpan.
- Form kontak dan login belum terhubung ke server.
- Menu admin berupa baris yang bisa digeser di HP tanpa menu hamburger.
