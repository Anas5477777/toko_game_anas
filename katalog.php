<?php
  require_once "includes/koneksi.php";
  require_once "includes/functions.php";

  // Ambil parameter kategori dari URL ($_GET['kategori'])
  $kategori = trim($_GET["kategori"] ?? "");

  if ($kategori !== "") {
    $stmt = $pdo->prepare("SELECT * FROM produk WHERE kategori = ? ORDER BY id ASC");
    $stmt->execute([$kategori]);
  } else {
    $stmt = $pdo->query("SELECT * FROM produk ORDER BY id ASC");
  }
  $produk = $stmt->fetchAll(PDO::FETCH_ASSOC);

  $judul = "Katalog";
  $halaman_aktif = "katalog";
  $base = "";
  require "includes/header.php";
?>

    <main id="konten-utama" class="mx-auto w-full max-w-6xl flex-1 px-4 py-8">
      <section id="produk">
        <h2 class="mb-5 text-2xl font-bold">Daftar Games</h2>

        <!-- Filter kategori produk lewat URL ($_GET['kategori']) -->
        <div class="mb-4 flex flex-wrap gap-2">
          <a
            href="katalog.php"
            aria-pressed="<?= $kategori === '' ? 'true' : 'false' ?>"
            class="rounded-full border border-gray-300 px-4 py-2 text-sm font-semibold aria-pressed:bg-merah aria-pressed:text-white dark:border-slate-600"
          >
            Semua
          </a>
          <a
            href="katalog.php?kategori=PS4"
            aria-pressed="<?= $kategori === 'PS4' ? 'true' : 'false' ?>"
            class="rounded-full border border-gray-300 px-4 py-2 text-sm font-semibold aria-pressed:bg-merah aria-pressed:text-white dark:border-slate-600"
          >
            PS4
          </a>
          <a
            href="katalog.php?kategori=<?= urlencode('Nintendo Switch') ?>"
            aria-pressed="<?= $kategori === 'Nintendo Switch' ? 'true' : 'false' ?>"
            class="rounded-full border border-gray-300 px-4 py-2 text-sm font-semibold aria-pressed:bg-merah aria-pressed:text-white dark:border-slate-600"
          >
            Nintendo Switch
          </a>
        </div>

        <!-- Filter urut harga produk dari murah ke mahal dan sebaliknya -->
        <select
          id="urutkan"
          aria-label="Urutkan harga"
          class="mb-4 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-slate-600 dark:bg-slate-900"
        >
          <option value="">Urutan awal</option>
          <option value="termurah">Harga termurah</option>
          <option value="termahal">Harga termahal</option>
        </select>

        <?php if (count($produk) === 0): ?>
          <p class="text-gray-600 dark:text-slate-300">Produk dengan kategori tersebut tidak ditemukan.</p>
        <?php else: ?>
          <div id="daftar-produk" class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
            <?php foreach ($produk as $urut => $p): ?>
              <?php $link = "detail/detail.php?id=" . $p["id"]; ?>
              <article
                data-urut="<?= $urut ?>"
                data-nama="<?= htmlspecialchars($p["nama"]) ?>"
                data-kategori="<?= htmlspecialchars($p["kategori"]) ?>"
                data-harga="<?= $p["harga"] ?>"
                class="relative flex flex-col rounded-lg border border-gray-200 bg-white p-3 shadow-sm transition duration-500 hover:-translate-y-2 hover:shadow-md hover:bg-gray-100 dark:border-slate-700 dark:bg-slate-900"
              >
                <?php if ($p["terlaris"]): ?>
                  <span class="absolute left-2 top-2 rounded-full bg-merah/90 px-2 py-0.5 text-xs font-semibold text-white">Terlaris</span>
                <?php endif; ?>
                <a href="<?= $link ?>" data-galeri aria-haspopup="dialog">
                  <img
                    src="assets/img/<?= htmlspecialchars($p["gambar"]) ?>"
                    alt="<?= htmlspecialchars($p["nama"]) ?>"
                    class="mx-auto h-48 w-full rounded-md object-contain sm:h-60"
                  />
                </a>
                <h3 class="mb-2 mt-3 text-sm font-semibold leading-snug sm:text-base">
                  <a href="<?= $link ?>" class="hover:text-merah hover:underline"><?= htmlspecialchars($p["nama"]) ?></a>
                </h3>
                <p class="mb-2 w-fit rounded-full border border-gray-300 px-3 py-0.5 text-xs font-semibold text-gray-500 dark:border-slate-600 dark:text-slate-400">
                  <?= htmlspecialchars($p["kategori"]) ?>
                </p>
                <p class="mb-3 font-bold text-merah dark:text-green-400"><?= formatRupiah($p["harga"]) ?></p>
                <p class="mb-3 text-xs text-gray-600 dark:text-slate-300"><?= singkatDeskripsi($p["deskripsi"], 50) ?></p>
                <a href="<?= $link ?>" class="mt-auto rounded-full bg-merah py-2 text-center text-white transition hover:bg-merah-tua">Lihat Detail</a>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <p id="pesan-kosong" class="hidden text-gray-600 dark:text-slate-300">Produk tidak ditemukan.</p>
      </section>
    </main>

    <div
      id="modal-galeri"
      role="dialog"
      aria-modal="true"
      aria-labelledby="galeri-judul"
      class="fixed inset-0 z-50 hidden items-center justify-center p-4"
    >
      <div class="absolute inset-0 bg-black/70" data-modal-tutup></div>

      <div
        class="relative flex max-h-full w-full max-w-md flex-col overflow-y-auto rounded-lg bg-white p-5 shadow-xl dark:bg-slate-900"
      >
        <button
          type="button"
          data-modal-tutup
          data-modal-fokus
          aria-label="Tutup"
          class="absolute right-3 top-3 rounded-full bg-gray-100 px-2.5 py-1 text-sm font-semibold hover:bg-gray-200 dark:bg-slate-800 dark:hover:bg-slate-700"
        >
          ✕
        </button>

        <img
          data-isi="gambar"
          src=""
          alt=""
          class="mx-auto max-h-80 w-auto rounded-md object-contain"
        />
        <h2
          id="galeri-judul"
          data-isi="nama"
          class="mt-4 pr-6 text-lg font-bold"
        ></h2>
        <p
          data-isi="platform"
          class="text-sm text-gray-600 dark:text-slate-300"
        ></p>
        <p
          data-isi="harga"
          class="mt-1 text-xl font-bold text-merah dark:text-green-400"
        ></p>
        <a
          data-isi="detail"
          href="#"
          class="mt-4 rounded-full bg-merah py-2 text-center font-semibold text-white transition hover:bg-merah-tua"
          >Lihat Detail Produk</a
        >
      </div>
    </div>
    <?php require "includes/footer.php"; ?>