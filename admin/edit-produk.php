<?php
 $judul = "Edit Produk";
 $halaman_aktif = "produk";
 require "../includes/header-admin.php";
?>

    <main id="konten-utama" class="min-w-0 flex-1 p-4 md:p-8">
      <h1 class="text-2xl font-bold">Edit Produk</h1>
      <p class="mt-1 text-sm text-gray-600 dark:text-slate-300">
        Mengubah data: Death Stranding
      </p>

      <form
        action="produk.php"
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
            value="Death Stranding"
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
              <option value="PS4" selected>PS4</option>
              <option value="Nintendo Switch">Nintendo Switch</option>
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
              <option value="Baru" selected>Baru</option>
              <option value="Bekas">Bekas</option>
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
              value="260000"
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
              value="5"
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
            value="Action-adventure"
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
          >
Game Death Stranding edisi fisik untuk PS4, kondisi baru.</textarea
          >
        </div>

        <div>
          <label for="gambar" class="mb-1 block text-sm font-semibold"
            >Gambar Sampul</label
          >
          <img
            src="../assets/img/PS4/Death_Stranding/DS_front_cover.jpg"
            alt="Sampul Death Stranding saat ini"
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