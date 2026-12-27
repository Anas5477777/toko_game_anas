<?php
  $judul = "Tentang Kami";
  $halaman_aktif = "tentang";
  $base = "";
  require "includes/header.php";
?>

    <main id="konten-utama" class="mx-auto w-full max-w-6xl flex-1 px-4 py-8">
      <section class="max-w-3xl">
        <h2 class="text-3xl font-bold">Tentang Toko Game Anas</h2>
        <p class="mt-4 text-gray-600 dark:text-slate-300">
          Toko ini hadir karena saya ingin menjual game fisik untuk konsol. Toko
          yang khusus menjual game fisik masih sangat jarang.
        </p>
        <p class="mt-3 text-gray-600 dark:text-slate-300">
          Koleksi saat ini baru mencakup game PS4 dan Nintendo Switch saja.
        </p>
      </section>

      <section class="mt-12" aria-labelledby="judul-nilai">
        <h2 id="judul-nilai" class="mb-6 text-2xl font-bold">
          Kenapa Belanja di Sini?
        </h2>

        <div class="grid gap-4 md:grid-cols-3">
          <div
            class="rounded-lg border border-gray-200 bg-white p-5 text-center transition duration-500 hover:-translate-y-2 shadow-md dark:border-slate-700 dark:bg-slate-900"
          >
            <div class="text-4xl" aria-hidden="true">✅</div>
            <h3 class="mt-3 font-semibold">Produk Original</h3>
          </div>

          <div
            class="rounded-lg border border-gray-200 bg-white p-5 text-center transition duration-500 hover:-translate-y-2 shadow-md dark:border-slate-700 dark:bg-slate-900"
          >
            <div class="text-4xl" aria-hidden="true">📦</div>
            <h3 class="mt-3 font-semibold">Pengemasan Produk Aman</h3>
          </div>

          <div
            class="rounded-lg border border-gray-200 bg-white p-5 text-center transition duration-500 hover:-translate-y-2 shadow-md dark:border-slate-700 dark:bg-slate-900"
          >
            <div class="text-4xl" aria-hidden="true">💬</div>
            <h3 class="mt-3 font-semibold">Respon Balasan Cepat</h3>
          </div>
        </div>
      </section>
    </main>

    <?php require "includes/footer.php"; ?>
