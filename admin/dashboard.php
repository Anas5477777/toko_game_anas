<?php
 require_once __DIR__ . "/includes/proteksi.php";
 require_once "../includes/functions.php";
 require_once "../includes/data-produk.php";
 $judul = "Dashboard";
 $halaman_aktif = "dashboard";

 $total_produk = count($produk);
 $total_tersedia = 0;
 $total_menipis = 0;
 $total_habis = 0;

 foreach ($produk as $p) {
   $status = tentukanStatusStok($p["stok"]);
   if ($status === "Tersedia") {
     $total_tersedia++;
   } elseif ($status === "Menipis") {
     $total_menipis++;
   } else {
     $total_habis++;
   }
 }


 require "../includes/header-admin.php";
?>
  
    <main id="konten-utama" class="min-w-0 flex-1 p-4 md:p-8">
      <h1 class="text-2xl font-bold">Dashboard</h1>
      <p class="mt-1 text-sm text-gray-600 dark:text-slate-300">
        Ringkasan stok Toko Game Anas.
      </p>

      <section aria-labelledby="judul-ringkasan" class="mt-6">
        <h2 id="judul-ringkasan" class="sr-only">Ringkasan produk</h2>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
          <article
            class="flex items-center gap-4 rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-5 shadow-sm"
          >
            <div
              class="flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-2xl"
              aria-hidden="true"
            >
              🎮
            </div>
            <div>
              <p class="text-sm text-gray-600 dark:text-slate-300">
                Total Produk
              </p>
              <p class="text-2xl font-bold"><?= $total_produk ?></p>
            </div>
          </article>

          <article
            class="flex items-center gap-4 rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-5 shadow-sm"
          >
            <div
              class="flex h-12 w-12 items-center justify-center rounded-full bg-green-100 text-2xl"
              aria-hidden="true"
            >
              ✅
            </div>
            <div>
              <p class="text-sm text-gray-600 dark:text-slate-300">Tersedia</p>
              <p class="text-2xl font-bold"><?= $total_tersedia ?></p>
            </div>
          </article>

          <article
            class="flex items-center gap-4 rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-5 shadow-sm"
          >
            <div
              class="flex h-12 w-12 items-center justify-center rounded-full bg-yellow-100 text-2xl"
              aria-hidden="true"
            >
              ⚠️
            </div>
            <div>
              <p class="text-sm text-gray-600 dark:text-slate-300">
                Stok Menipis
              </p>
              <p class="text-2xl font-bold"><?= $total_menipis ?></p>
            </div>
          </article>

          <article
            class="flex items-center gap-4 rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-5 shadow-sm"
          >
            <div
              class="flex h-12 w-12 items-center justify-center rounded-full bg-red-100 text-2xl"
              aria-hidden="true"
            >
              ⛔
            </div>
            <div>
              <p class="text-sm text-gray-600 dark:text-slate-300">Habis</p>
              <p class="text-2xl font-bold"><?= $total_habis ?></p>
            </div>
          </article>
        </div>
      </section>

      <section class="mt-8" aria-labelledby="judul-aksi">
        <h2 id="judul-aksi" class="text-lg font-semibold">Aksi Cepat</h2>
        <div class="mt-3 flex flex-wrap gap-3">
          <a
            href="produk.php"
            class="rounded-full bg-merah px-5 py-2 text-sm font-semibold text-white transition hover:bg-merah-tua"
            >Kelola Produk</a
          >
          <a
            href="tambah-produk.php"
            class="rounded-full border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-5 py-2 text-sm font-semibold transition hover:bg-gray-100 dark:hover:bg-slate-800"
            >+ Tambah Produk</a
          >
        </div>
      </section>
    </main>
   
<?php require "../includes/footer-admin.php"; ?>