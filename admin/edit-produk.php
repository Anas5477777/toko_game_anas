<?php
require_once __DIR__ . "/includes/proteksi.php";
require_once "../includes/koneksi.php";
$error = [];
$id = (int) ($_GET["id"] ?? 0);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama       = trim($_POST["nama"] ?? "");
    $kategori   = $_POST["platform"] ?? "";
    $harga      = $_POST["harga"] ?? "";
    $stok       = $_POST["stok"] ?? "";
    $kondisi    = $_POST["kondisi"] ?? "";
    $genre      = trim($_POST["genre"] ?? "");
    $pengembang = trim($_POST["pengembang"] ?? "");
    $deskripsi  = trim($_POST["deskripsi"] ?? "");

    if (strlen($nama) < 3 || strlen($nama) > 100) $error[] = "Nama harus 3-100 karakter.";
    if ($kategori !== "PS4" && $kategori !== "Nintendo Switch") $error[] = "Platform tidak valid.";
    if (!is_numeric($harga) || $harga < 0) $error[] = "Harga harus angka, minimal 0.";
    if (!is_numeric($stok) || $stok < 0) $error[] = "Stok harus angka, minimal 0.";
    if ($kondisi !== "Baru" && $kondisi !== "Bekas") $error[] = "Kondisi tidak valid.";
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM produk WHERE nama = ? AND id <> ?");
    $stmt->execute([$nama, $id]);
    if ($stmt->fetchColumn() > 0) {
        $error[] = "Nama produk sudah dipakai, gunakan nama lain.";
    }

    $gambar = null; // null berarti gambar lama dipakai
    $file = $_FILES["gambar"] ?? null;
    if ($file && $file["error"] !== UPLOAD_ERR_NO_FILE) {
        $ekstensi = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        if ($file["error"] !== UPLOAD_ERR_OK || !in_array($ekstensi, ["jpg", "jpeg", "png", "webp"]) || !getimagesize($file["tmp_name"])) {
            $error[] = "File harus gambar JPG, PNG, atau WEBP.";
        } elseif (count($error) === 0) {
            if (!is_dir("../assets/img/upload")) mkdir("../assets/img/upload", 0777, true);
            $gambar = "upload/" . uniqid() . "." . $ekstensi;
            if (!move_uploaded_file($file["tmp_name"], "../assets/img/" . $gambar)) $error[] = "Gambar gagal disimpan.";
        }
    }

    if (count($error) === 0) {
        $stmt = $pdo->prepare("UPDATE produk SET nama = ?, kategori = ?, harga = ?, stok = ?, kondisi = ?, genre = ?, pengembang = ?, deskripsi = ?, gambar = COALESCE(?, gambar) WHERE id = ?");
        $stmt->execute([$nama, $kategori, $harga, $stok, $kondisi, $genre, $pengembang, $deskripsi, $gambar, $id]);
        header("Location: produk.php?sukses=ubah");
        exit;
    }
}

$stmt = $pdo->prepare("SELECT * FROM produk WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$p) {
    header("Location: produk.php");
    exit;
}

$judul = "Edit Produk";
$halaman_aktif = "produk";
require "../includes/header-admin.php";
?>
    <main id="konten-utama" class="min-w-0 flex-1 p-4 md:p-8">
      <h1 class="text-2xl font-bold">Edit Produk</h1>
      <p class="mt-1 text-sm text-gray-600 dark:text-slate-300">
        Mengubah data: <?= htmlspecialchars($p["nama"]) ?>
      </p>
      
      <?php foreach ($error as $e): ?>
  <p class="mt-3 text-sm font-semibold text-red-700 dark:text-red-300"><?= $e ?></p>
<?php endforeach; ?>

      <form
        action="edit-produk.php?id=<?= $id ?>"
        method="post"
        enctype="multipart/form-data"
        class="mt-6 max-w-2xl space-y-4 rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-6 shadow-sm"
      >
        <div>
          <label for="nama" class="mb-1 block text-sm font-semibold"
            >Nama Game</label
          >
          <input
            type="text"
            id="nama"
            name="nama"
            required
            minlength="3"
            value="<?= htmlspecialchars($p["nama"]) ?>"
            class="w-full rounded-md border border-gray-300 dark:border-slate-600 px-3 py-2 dark:bg-slate-800 focus:border-merah focus:outline-none focus:ring-2 focus:ring-merah/30"
          />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label for="platform" class="mb-1 block text-sm font-semibold"
              >Platform</label
            >
            <select
              id="platform"
              name="platform"
              required
              class="w-full rounded-md border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-3 py-2 focus:border-merah focus:outline-none focus:ring-2 focus:ring-merah/30"
            >
              <option value="">Pilih platform</option>
              <option value="PS4" <?= $p["kategori"] === "PS4" ? "selected" : "" ?>>PS4</option>
              <option value="Nintendo Switch" <?= $p["kategori"] === "Nintendo Switch" ? "selected" : "" ?>>Nintendo Switch</option>
            </select>
          </div>
          <div>
            <label for="kondisi" class="mb-1 block text-sm font-semibold"
              >Kondisi</label
            >
            <select
              id="kondisi"
              name="kondisi"
              required
              class="w-full rounded-md border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-900 px-3 py-2 focus:border-merah focus:outline-none focus:ring-2 focus:ring-merah/30"
            >
              <option value="Baru" <?= $p["kondisi"] === "Baru" ? "selected" : "" ?>>Baru</option>
              <option value="Bekas" <?= $p["kondisi"] === "Bekas" ? "selected" : "" ?>>Bekas</option>
            </select>
          </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label for="harga" class="mb-1 block text-sm font-semibold"
              >Harga (Rp)</label
            >
            <input
              type="number"
              id="harga"
              name="harga"
              min="0"
              step="1000"
              required
              value="<?= $p["harga"] ?>"
              aria-describedby="hint-harga"
              class="w-full rounded-md border border-gray-300 dark:border-slate-600 px-3 py-2 dark:bg-slate-800 focus:border-merah focus:outline-none focus:ring-2 focus:ring-merah/30"
            />
            <p
              id="hint-harga"
              class="mt-1 text-xs text-gray-600 dark:text-slate-300"
            >
              Isi angka saja, tanpa titik. Contoh: 250000
            </p>
          </div>
          <div>
            <label for="stok" class="mb-1 block text-sm font-semibold"
              >Stok</label
            >
            <input
              type="number"
              id="stok"
              name="stok"
              min="0"
              step="1"
              required
              value="<?= $p["stok"] ?>"
              class="w-full rounded-md border border-gray-300 dark:border-slate-600 px-3 py-2 dark:bg-slate-800 focus:border-merah focus:outline-none focus:ring-2 focus:ring-merah/30"
            />
          </div>
        </div>

        <div>
          <label for="genre" class="mb-1 block text-sm font-semibold"
            >Genre</label
          >
          <input
            type="text"
            id="genre"
            name="genre"
            value="<?= htmlspecialchars($p["genre"]) ?>"
            class="w-full rounded-md border border-gray-300 dark:border-slate-600 px-3 py-2 dark:bg-slate-800 focus:border-merah focus:outline-none focus:ring-2 focus:ring-merah/30"
          />
        </div>

          <div>
          <label for="pengembang" class="mb-1 block text-sm font-semibold"
            >pengembang</label
          >
          <input
            type="text"
            id="pengembang"
            name="pengembang"
            value="<?= htmlspecialchars($p["pengembang"] ?? "") ?>"
            class="w-full rounded-md border border-gray-300 dark:border-slate-600 px-3 py-2 dark:bg-slate-800 focus:border-merah focus:outline-none focus:ring-2 focus:ring-merah/30"
          />
        </div>


        <div>
          <label for="deskripsi" class="mb-1 block text-sm font-semibold"
            >Deskripsi</label
          >
          <textarea
            id="deskripsi"
            name="deskripsi"
            rows="4"
            class="w-full rounded-md border border-gray-300 dark:border-slate-600 px-3 py-2 dark:bg-slate-800 focus:border-merah focus:outline-none focus:ring-2 focus:ring-merah/30"
          ><?= htmlspecialchars($p["deskripsi"]) ?></textarea
          >
        </div>

        <div>
          <label for="gambar" class="mb-1 block text-sm font-semibold"
            >Gambar Sampul</label
          >
          <img
            src="../assets/img/<?= htmlspecialchars($p["gambar"]) ?>"
            alt="Sampul saat ini"
            class="mb-2 h-28 w-auto rounded-md border border-gray-200 dark:border-slate-700"
          />
          <input
            type="file"
            id="gambar"
            name="gambar"
            accept="image/*"
            aria-describedby="hint-gambar"
            class="block w-full text-sm file:mr-3 file:rounded-md file:border-0 file:bg-merah file:px-4 file:py-2 file:text-white hover:file:bg-merah-tua"
          />
          <p
            id="hint-gambar"
            class="mt-1 text-xs text-gray-600 dark:text-slate-300"
          >
            Kosongkan jika tidak ingin mengganti gambar.
          </p>
        </div>

        <div class="flex flex-wrap gap-3 pt-2">
          <button
            type="submit"
            class="rounded-full bg-merah px-6 py-2 font-semibold text-white transition hover:bg-merah-tua"
          >
            Simpan Perubahan
          </button>
          <a
            href="produk.php"
            class="rounded-full border border-gray-300 dark:border-slate-600 px-6 py-2 transition hover:bg-gray-100 dark:hover:bg-slate-800"
            >Batal</a
          >
        </div>
      </form>
    </main>
    <?php require "../includes/footer-admin.php"; ?>