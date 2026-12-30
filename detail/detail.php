<?php
  require_once "../includes/koneksi.php";
  require_once "../includes/functions.php";

  $id = (int) ($_GET["id"] ?? 0);

  $stmt = $pdo->prepare("SELECT * FROM produk WHERE id = ?");
  $stmt->execute([$id]);
  $p = $stmt->fetch(PDO::FETCH_ASSOC);

  $judul = $p ? $p["nama"] : "Produk tidak ditemukan";
  $halaman_aktif = "detail";
  $base = "../";
  require "../includes/header.php";

  if (!$p) {
    echo '<main id="konten-utama" class="mx-auto w-full max-w-6xl flex-1 px-4 py-8">';
    echo '<p class="mb-4">Produk tidak ditemukan.</p>';
    echo '<a href="../katalog.php" class="text-merah underline dark:text-red-300">Kembali ke Katalog</a>';
    echo '</main>';
    require "../includes/footer.php";
    exit;
  }
?>
  <main id="konten-utama" class="mx-auto w-full max-w-6xl flex-1 px-4 py-8">
      <!--Breadcrumb mulai-->
      <nav aria-label="Breadcrumb" class="mb-6 text-sm">
        <ol
          class="flex flex-wrap items-center gap-2 text-gray-500 dark:text-slate-400"
        >
          <li>
            <a href="../index.php" class="hover:text-merah hover:underline"
              >Beranda</a
            >
          </li>

          <li aria-hidden="true">&gt;</li>
          <li>
            <a href="../katalog.php" class="hover:text-merah hover:underline"
              >Katalog</a
            >
          </li>

          <li aria-hidden="true">&gt;</li>
          <li
            aria-current="page"
            class="font-semibold text-gray-800 dark:text-slate-100"
          >
            <?= htmlspecialchars($p["nama"]) ?>
          </li>
        </ol>
      </nav>
      <!--Breadcrumb selesai-->

      <div class="grid gap-8 md:grid-cols-2">
        <!-- Kolom kiri: gambar + badge -->
        <div
          class="relative rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-slate-700 dark:bg-slate-900"
        >
        <?php if ($p["terlaris"]): ?>
  <span class="absolute left-3 top-3 rounded-full bg-merah/90 px-3 py-1 text-xs font-semibold text-white">Terlaris</span>
<?php endif; ?>
          <img
            src="../assets/img/<?= htmlspecialchars($p["gambar"]) ?>"
            alt="<?= htmlspecialchars($p["nama"]) ?>"
            class="mx-auto h-80 w-auto rounded-md object-contain md:h-96"
          />
        </div>

        <!-- Kolom kanan: informasi -->
        <div>
          <p
            class="mb-2 w-fit rounded-full border border-gray-300 px-3 py-0.5 text-xs font-semibold text-gray-500 dark:border-slate-600 dark:text-slate-400"
          >
            <?= htmlspecialchars($p["kategori"]) ?>
          </p>
          <h2 class="text-3xl font-bold leading-tight"><?= htmlspecialchars($p["nama"]) ?></h2>
          <p class="mt-2 text-2xl font-bold text-merah dark:text-green-400">
            <?= formatRupiah($p["harga"]) ?>
          </p>

          <dl
            class="mt-6 divide-y divide-gray-200 text-sm dark:divide-slate-700"
          >
            <div class="flex justify-between py-2">
              <dt class="text-gray-500 dark:text-slate-400">Platform</dt>
              <dd class="font-semibold"><?= htmlspecialchars($p["kategori"]) ?></dd>
            </div>
            <div class="flex justify-between py-2">
              <dt class="text-gray-500 dark:text-slate-400">Pengembang</dt>
              <dd class="font-semibold"><?= htmlspecialchars($p["pengembang"])?></dd>
            </div>
            <div class="flex justify-between py-2">
              <dt class="text-gray-500 dark:text-slate-400">Genre</dt>
              <dd class="font-semibold"><?= htmlspecialchars($p["genre"]) ?></dd>
            </div>
            <div class="flex justify-between py-2">
              <dt class="text-gray-500 dark:text-slate-400">Kondisi</dt>
              <dd class="font-semibold"><?= htmlspecialchars($p["kondisi"]) ?></dd>
            </div>
          </dl>

          <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <a
              href="https://wa.me/6289635985485?text=<?= rawurlencode("Halo Toko Game Anas, saya mau pesan " . $p["nama"]) ?>"
              target="_blank"
              rel="noopener"
              class="rounded-full bg-merah px-6 py-3 text-center font-semibold text-white transition hover:bg-merah-tua"
            >
              Pesan
            </a>
            <a
              href="../katalog.php"
              class="rounded-full border border-gray-300 px-6 py-3 text-center transition hover:bg-gray-100 dark:border-slate-600 dark:hover:bg-slate-800"
            >
              Kembali ke Katalog
            </a>
          </div>
        </div>
      </div>
      <section class="mt-12" aria-labelledby="judul-pemesanan">
        <h2 id="judul-pemesanan" class="text-xl font-bold">
          Informasi Pemesanan
        </h2>

        <div
          data-tabs
          class="mt-4 rounded-lg border border-gray-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-900"
        >
          <div
            role="tablist"
            aria-label="Informasi pemesanan"
            class="flex overflow-x-auto border-b border-gray-200 dark:border-slate-700"
          >
            <button
              type="button"
              role="tab"
              id="tab-cara"
              data-tab="panel-cara"
              aria-selected="true"
              aria-controls="panel-cara"
              class="whitespace-nowrap border-b-2 border-transparent px-4 py-3 text-sm font-semibold text-gray-600 transition hover:text-merah aria-selected:border-merah aria-selected:text-merah dark:text-slate-300 dark:hover:text-red-300 dark:aria-selected:border-red-300 dark:aria-selected:text-red-300"
            >
              Cara Memesan
            </button>
            <button
              type="button"
              role="tab"
              id="tab-jam"
              data-tab="panel-jam"
              aria-selected="false"
              aria-controls="panel-jam"
              class="whitespace-nowrap border-b-2 border-transparent px-4 py-3 text-sm font-semibold text-gray-600 transition hover:text-merah aria-selected:border-merah aria-selected:text-merah dark:text-slate-300 dark:hover:text-red-300 dark:aria-selected:border-red-300 dark:aria-selected:text-red-300"
            >
              Jam Buka
            </button>
            <button
              type="button"
              role="tab"
              id="tab-lokasi"
              data-tab="panel-lokasi"
              aria-selected="false"
              aria-controls="panel-lokasi"
              class="whitespace-nowrap border-b-2 border-transparent px-4 py-3 text-sm font-semibold text-gray-600 transition hover:text-merah aria-selected:border-merah aria-selected:text-merah dark:text-slate-300 dark:hover:text-red-300 dark:aria-selected:border-red-300 dark:aria-selected:text-red-300"
            >
              Lokasi
            </button>
          </div>

          <div
            id="panel-cara"
            role="tabpanel"
            aria-labelledby="tab-cara"
            data-panel
            class="p-5 text-sm"
          >
            <ol class="list-decimal space-y-1 pl-5">
              <li>Pilih game di halaman Katalog.</li>
              <li>Buka halaman detail untuk melihat harga dan spesifikasi.</li>
              <li>Klik tombol Pesan untuk menghubungi kami lewat WhatsApp.</li>
            </ol>
          </div>

          <div
            id="panel-jam"
            role="tabpanel"
            aria-labelledby="tab-jam"
            data-panel
            class="hidden p-5 text-sm"
          >
            <p>Senin-Sabtu, pukul 09.00-20.00.</p>
          </div>

          <div
            id="panel-lokasi"
            role="tabpanel"
            aria-labelledby="tab-lokasi"
            data-panel
            class="hidden p-5 text-sm"
          >
            <p>
              Jl. Rahadi Ismail Ds. Padang, Kec. Benua Kayong, Kab. Ketapang.
            </p>
          </div>
        </div>
      </section>
    </main>

    <?php require "../includes/footer.php" ?>