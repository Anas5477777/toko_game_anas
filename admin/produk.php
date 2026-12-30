<?php
 require_once __DIR__ . "/includes/proteksi.php";
 require_once "../includes/functions.php";
 require_once "../includes/data-produk.php";
 $judul = "Produk";
 $halaman_aktif = "produk";
 require "../includes/header-admin.php";
?>
    <main id="konten-utama" class="min-w-0 flex-1 p-4 md:p-8">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
          <h1 class="text-2xl font-bold">Daftar Produk</h1>
          <p class="mt-1 text-sm text-gray-600 dark:text-slate-300">
            Kelola game yang dijual di Toko Game Anas
          </p>
        </div>
        <a
          href="tambah-produk.php"
          class="rounded-full bg-merah px-5 py-2 text-sm font-semibold text-white transition hover:bg-merah-tua"
          >Tambah Produk</a
        >
      </div>
      
      <?php
        $pesan = ["tambah" => "Produk berhasil ditambahkan.", "ubah" => "Produk berhasil diubah.", "hapus" => "Produk berhasil dihapus"];
        $sukses = $_GET["sukses"] ?? "";        
        ?>
        <?php if (isset($pesan[$sukses])): ?>
          <p role="status" class="mt-4 rounded-md bg-green-100 px-4 py-3 text-sm font-semibold text-green-800"><?= $pesan[$sukses] ?></p>
        <?php endif; ?>

      <div
        class="relative mt-6 overflow-x-auto rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-sm"
      >
        <table class="w-full min-w-[40rem] text-sm">
          <caption class="sr-only">
            Daftar game beserta platform, harga, stok, dan status ketersediaan
          </caption>
          <thead
            class="bg-gray-50 dark:bg-slate-800 text-xs uppercase tracking-wide text-gray-600 dark:text-slate-300"
          >
            <tr>
              <th scope="col" class="px-4 py-3 text-left">Nama Game</th>
              <th scope="col" class="px-4 py-3 text-left">Platform</th>
              <th scope="col" class="px-4 py-3 text-right">Harga</th>
              <th scope="col" class="px-4 py-3 text-right">Stok</th>
              <th scope="col" class="px-4 py-3 text-left">Status</th>
              <th scope="col" class="px-4 py-3 text-left">
                <span class="sr-only">Aksi</span>
              </th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 dark:divide-slate-700">
          <?php foreach ($produk as $p): ?>
             <?php
               $status = tentukanStatusStok($p["stok"]);
               $warna = [
                 "Tersedia" => "bg-green-100 text-green-800",
                 "Menipis"  => "bg-yellow-100 text-yellow-800",
                 "Habis"    => "bg-red-100 text-red-800",
              ];
            ?>  

            <tr>
              <th scope="row" class="px-4 py-3 text-left font-semibold">
                <?= htmlspecialchars($p["nama"]) ?>
              </th>
              <td class="px-4 py-3"><?= htmlspecialchars($p["kategori"]) ?></td>
              <td class="px-4 py-3 text-right"><?= formatRupiah($p["harga"]) ?></td>
              <td class="px-4 py-3 text-right"><?= $p["stok"] ?></td>
              <td class="px-4 py-3">
                <span class="rounded-full px-3 py-1 text-xs font-semibold <?= $warna[$status] ?>"><?= $status ?></span>
              </td>
              <td class="px-4 py-3">
                <div class="flex gap-2">
                  <a
                    href="edit-produk.php?id=<?= $p["id"] ?>"
                    aria-label="Edit <?= htmlspecialchars($p["nama"]) ?>"
                    class="rounded-md border border-gray-300 dark:border-slate-600 px-3 py-1 text-xs font-semibold transition hover:bg-gray-100 dark:hover:bg-slate-800"
                    >Edit</a
                  >
                  <button
                    type="button"
                    data-aksi="hapus"
                    data-id="<?= $p["id"] ?>"
                    aria-label="Hapus <?= htmlspecialchars($p["nama"]) ?>"
                    class="rounded-md border border-red-300 px-3 py-1 text-xs font-semibold text-red-700 dark:text-red-300 transition hover:bg-red-50 dark:hover:bg-slate-800"
                  >
                    Hapus
                  </button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
            
          
          </tbody>
        </table>
      </div>
      <p
        id="status-hapus"
        role="status"
        class="mt-3 text-sm text-gray-600 dark:text-slate-300"
      ></p>
    </main>
    <div
      id="modal-hapus"
      role="dialog"
      aria-modal="true"
      aria-labelledby="judul-modal-hapus"
      class="fixed inset-0 z-50 hidden items-center justify-center p-4"
    >
      <div class="absolute inset-0 bg-black/60" data-modal-tutup></div>

      <div
        class="relative w-full max-w-sm rounded-lg bg-white p-6 shadow-xl dark:bg-slate-900"
      >
        <button
          type="button"
          data-modal-tutup
          aria-label="Tutup"
          class="absolute right-3 top-3 rounded-full px-2.5 py-1 text-sm font-semibold hover:bg-gray-100 dark:hover:bg-slate-800"
        >
          ✕
        </button>

        <h2 id="judul-modal-hapus" class="pr-8 text-lg font-bold">
          Hapus produk?
        </h2>
        <p class="mt-2 text-sm text-gray-600 dark:text-slate-300">
          Kamu akan menghapus <strong data-isi="nama"></strong> dari daftar
          produk.
        </p>

        <div class="mt-6 flex justify-end gap-3">
          <button
            type="button"
            data-modal-tutup
            data-modal-fokus
            class="rounded-full border border-gray-300 px-5 py-2 text-sm font-semibold transition hover:bg-gray-100 dark:border-slate-600 dark:hover:bg-slate-800"
          >
            Batal
          </button>
          <button
            type="button"
            id="konfirmasi-hapus"
            class="rounded-full bg-red-700 px-5 py-2 text-sm font-semibold text-white transition hover:bg-red-800"
          >
            Ya, hapus
          </button>
        </div>
      </div>
    </div>

<?php require "../includes/footer-admin.php"; ?>
