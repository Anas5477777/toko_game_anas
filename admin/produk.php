<?php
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
            <tr>
              <th scope="row" class="px-4 py-3 text-left font-semibold">
                Metal Gear Solid 5: The Phantom Pain
              </th>
              <td class="px-4 py-3">PS4</td>
              <td class="px-4 py-3 text-right">Rp. 250.000</td>
              <td class="px-4 py-3 text-right">5</td>
              <td class="px-4 py-3">
                <span
                  class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800"
                  >Tersedia</span
                >
              </td>
              <td class="px-4 py-3">
                <div class="flex gap-2">
                  <a
                    href="edit-produk.php"
                    aria-label="Edit Metal Gear Solid 5: The Phantom Pain"
                    class="rounded-md border border-gray-300 dark:border-slate-600 px-3 py-1 text-xs font-semibold transition hover:bg-gray-100 dark:hover:bg-slate-800"
                    >Edit</a
                  >
                  <button
                    type="button"
                    data-aksi="hapus"
                    aria-label="Hapus Metal Gear Solid 5: The Phantom Pain"
                    class="rounded-md border border-red-300 px-3 py-1 text-xs font-semibold text-red-700 dark:text-red-300 transition hover:bg-red-50 dark:hover:bg-slate-800"
                  >
                    Hapus
                  </button>
                </div>
              </td>
            </tr>
            <tr>
              <th scope="row" class="px-4 py-3 text-left font-semibold">
                Death Stranding
              </th>
              <td class="px-4 py-3">PS4</td>
              <td class="px-4 py-3 text-right">Rp. 260.000</td>
              <td class="px-4 py-3 text-right">5</td>
              <td class="px-4 py-3">
                <span
                  class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800"
                  >Tersedia</span
                >
              </td>
              <td class="px-4 py-3">
                <div class="flex gap-2">
                  <a
                    href="edit-produk.php"
                    aria-label="Edit Death Stranding"
                    class="rounded-md border border-gray-300 dark:border-slate-600 px-3 py-1 text-xs font-semibold transition hover:bg-gray-100 dark:hover:bg-slate-800"
                    >Edit</a
                  >
                  <button
                    type="button"
                    data-aksi="hapus"
                    aria-label="Hapus Death Stranding"
                    class="rounded-md border border-red-300 px-3 py-1 text-xs font-semibold text-red-700 dark:text-red-300 transition hover:bg-red-50 dark:hover:bg-slate-800"
                  >
                    Hapus
                  </button>
                </div>
              </td>
            </tr>
            <tr>
              <th scope="row" class="px-4 py-3 text-left font-semibold">
                Red Dead Redemption 2
              </th>
              <td class="px-4 py-3">PS4</td>
              <td class="px-4 py-3 text-right">Rp. 320.000</td>
              <td class="px-4 py-3 text-right">0</td>
              <td class="px-4 py-3">
                <span
                  class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800"
                  >Habis</span
                >
              </td>
              <td class="px-4 py-3">
                <div class="flex gap-2">
                  <a
                    href="edit-produk.php"
                    aria-label="Edit Red Dead Redemption 2"
                    class="rounded-md border border-gray-300 dark:border-slate-600 px-3 py-1 text-xs font-semibold transition hover:bg-gray-100 dark:hover:bg-slate-800"
                    >Edit</a
                  >
                  <button
                    type="button"
                    data-aksi="hapus"
                    aria-label="Hapus Red Dead Redemption 2"
                    class="rounded-md border border-red-300 px-3 py-1 text-xs font-semibold text-red-700 dark:text-red-300 transition hover:bg-red-50 dark:hover:bg-slate-800"
                  >
                    Hapus
                  </button>
                </div>
              </td>
            </tr>
            <tr>
              <th scope="row" class="px-4 py-3 text-left font-semibold">
                Ghost Of Tsushima
              </th>
              <td class="px-4 py-3">PS4</td>
              <td class="px-4 py-3 text-right">Rp. 360.000</td>
              <td class="px-4 py-3 text-right">10</td>
              <td class="px-4 py-3">
                <span
                  class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800"
                  >Tersedia</span
                >
              </td>
              <td class="px-4 py-3">
                <div class="flex gap-2">
                  <a
                    href="edit-produk.php"
                    aria-label="Edit Ghost Of Tsushima"
                    class="rounded-md border border-gray-300 dark:border-slate-600 px-3 py-1 text-xs font-semibold transition hover:bg-gray-100 dark:hover:bg-slate-800"
                    >Edit</a
                  >
                  <button
                    type="button"
                    data-aksi="hapus"
                    aria-label="Hapus Ghost Of Tsushima"
                    class="rounded-md border border-red-300 px-3 py-1 text-xs font-semibold text-red-700 dark:text-red-300 transition hover:bg-red-50 dark:hover:bg-slate-800"
                  >
                    Hapus
                  </button>
                </div>
              </td>
            </tr>
            <tr>
              <th scope="row" class="px-4 py-3 text-left font-semibold">
                Grand Theft Auto 5
              </th>
              <td class="px-4 py-3">PS4</td>
              <td class="px-4 py-3 text-right">Rp. 270.000</td>
              <td class="px-4 py-3 text-right">3</td>
              <td class="px-4 py-3">
                <span
                  class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800"
                  >Menipis</span
                >
              </td>
              <td class="px-4 py-3">
                <div class="flex gap-2">
                  <a
                    href="edit-produk.php"
                    aria-label="Edit Grand Theft Auto 5"
                    class="rounded-md border border-gray-300 dark:border-slate-600 px-3 py-1 text-xs font-semibold transition hover:bg-gray-100 dark:hover:bg-slate-800"
                    >Edit</a
                  >
                  <button
                    type="button"
                    data-aksi="hapus"
                    aria-label="Hapus Grand Theft Auto 5"
                    class="rounded-md border border-red-300 px-3 py-1 text-xs font-semibold text-red-700 dark:text-red-300 transition hover:bg-red-50 dark:hover:bg-slate-800"
                  >
                    Hapus
                  </button>
                </div>
              </td>
            </tr>
            <tr>
              <th scope="row" class="px-4 py-3 text-left font-semibold">
                The Legend Of Zelda: Breath Of The Wild
              </th>
              <td class="px-4 py-3">Nintendo Switch</td>
              <td class="px-4 py-3 text-right">Rp. 540.000</td>
              <td class="px-4 py-3 text-right">1</td>
              <td class="px-4 py-3">
                <span
                  class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800"
                  >Menipis</span
                >
              </td>
              <td class="px-4 py-3">
                <div class="flex gap-2">
                  <a
                    href="edit-produk.php"
                    aria-label="Edit The Legend Of Zelda: Breath Of The Wild"
                    class="rounded-md border border-gray-300 dark:border-slate-600 px-3 py-1 text-xs font-semibold transition hover:bg-gray-100 dark:hover:bg-slate-800"
                    >Edit</a
                  >
                  <button
                    type="button"
                    data-aksi="hapus"
                    aria-label="Hapus The Legend Of Zelda: Breath Of The Wild"
                    class="rounded-md border border-red-300 px-3 py-1 text-xs font-semibold text-red-700 dark:text-red-300 transition hover:bg-red-50 dark:hover:bg-slate-800"
                  >
                    Hapus
                  </button>
                </div>
              </td>
            </tr>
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
