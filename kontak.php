
<?php
  $judul = "Kontak";
  $halaman_aktif = "kontak";
  $base = "";
  require "includes/header.php";
?>
    <main id="konten-utama" class="mx-auto w-full max-w-6xl flex-1 px-4 py-8">
      <h2 class="text-3xl font-bold">Hubungi Kami</h2>
      <p class="mt-2 max-w-2xl text-gray-600 dark:text-slate-300">
        Jika ingin memesan produk, hubungi kami di bawah.
      </p>

      <div class="mt-8 grid items-start gap-8 md:grid-cols-2">
        <!-- Kolom kiri: info + peta -->
        <div class="space-y-6">
          <section
            aria-labelledby="judul-info"
            class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-900"
          >
            <h3 id="judul-info" class="mb-4 text-lg font-semibold">
              Informasi Toko
            </h3>
            <ul class="space-y-3 text-sm">
              <li class="flex gap-3">
                <span aria-hidden="true">📍</span
                ><span
                  >Jl. Rahadi Ismail Ds. Padang, Kec. Benua Kayong, Kab.
                  Ketapang.</span
                >
              </li>
              <li class="flex gap-3">
                <span aria-hidden="true">📞</span
                ><span
                  ><a
                    href="https://wa.me/6289635985485"
                    class="hover:text-merah hover:underline"
                    >089635985485</a
                  ></span
                >
              </li>
              <li class="flex gap-3">
                <span aria-hidden="true">✉️</span
                ><span
                  ><a
                    href="mailto:anasshaufi123@gmail.com"
                    class="hover:text-merah hover:underline"
                    >anasshaufi123@gmail.com</a
                  ></span
                >
              </li>
              <li class="flex gap-3">
                <span aria-hidden="true">🕒</span
                ><span>Senin-Sabtu: 09.00-20.00</span>
              </li>
            </ul>
          </section>

          <div
            role="img"
            aria-label="Placeholder peta lokasi toko"
            class="flex aspect-video w-full items-center justify-center rounded-lg border border-dashed border-gray-300 bg-gray-200 text-sm text-gray-500 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-400"
          >
            🗺️ Peta lokasi
          </div>
        </div>

        <form
          data-form-demo
          action="#"
          method="POST"
          class="space-y-4 rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-900"
        >
          <div>
            <label for="nama" class="mb-1 block text-sm font-semibold"
              >Nama</label
            >
            <input
              type="text"
              id="nama"
              name="nama"
              required
              minlength="3"
              placeholder="contoh: Voyevoda"
              class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-merah focus:outline-none focus:ring-2 focus:ring-merah/30 dark:border-slate-600 dark:bg-slate-800"
            />
          </div>

          <div>
            <label for="email" class="mb-1 block text-sm font-semibold"
              >Email</label
            >
            <input
              type="email"
              id="email"
              name="email"
              required
              placeholder="contoh: nama@contoh.com"
              class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-merah focus:outline-none focus:ring-2 focus:ring-merah/30 dark:border-slate-600 dark:bg-slate-800"
            />
          </div>

          <div>
            <label for="hp" class="mb-1 block text-sm font-semibold"
              >No. HP</label
            >
            <input
              type="tel"
              id="hp"
              name="hp"
              required
              pattern="[0-9]{10,13}"
              title="Masukkan 10-13 digit angka tanpa spasi"
              placeholder="contoh: 08123xxxxx"
              class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-merah focus:outline-none focus:ring-2 focus:ring-merah/30 dark:border-slate-600 dark:bg-slate-800"
            />
          </div>

          <fieldset
            class="rounded-md border border-gray-300 p-3 dark:border-slate-600"
          >
            <legend class="px-1 text-sm font-semibold">Topik Pesan</legend>
            <div class="flex flex-wrap gap-x-5 gap-y-1">
              <div class="flex items-center gap-2">
                <input
                  type="radio"
                  id="tanya"
                  name="topik"
                  value="tanya"
                  class="accent-merah"
                />
                <label for="tanya">Pertanyaan</label>
              </div>
              <div class="flex items-center gap-2">
                <input
                  type="radio"
                  id="saran"
                  name="topik"
                  value="saran"
                  class="accent-merah"
                />
                <label for="saran">Saran</label>
              </div>
              <div class="flex items-center gap-2">
                <input
                  type="radio"
                  id="komplain"
                  name="topik"
                  value="komplain"
                  class="accent-merah"
                />
                <label for="komplain">Komplain</label>
              </div>
            </div>
          </fieldset>

          <div>
            <label for="pesan" class="mb-1 block text-sm font-semibold"
              >Pesan</label
            >
            <textarea
              id="pesan"
              name="pesan"
              rows="4"
              required
              minlength="10"
              class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-merah focus:outline-none focus:ring-2 focus:ring-merah/30 dark:border-slate-600 dark:bg-slate-800"
            ></textarea>
          </div>

          <div class="flex gap-2">
            <button
              type="submit"
              class="rounded-full bg-merah px-5 py-2 text-white transition hover:bg-merah-tua"
            >
              Kirim Pesan
            </button>
            <button
              type="reset"
              class="rounded-full border border-gray-300 px-5 py-2 transition hover:bg-gray-100 dark:border-slate-600 dark:hover:bg-slate-800"
            >
              Kosongkan
            </button>
          </div>
          <p
            data-form-status
            role="status"
            class="text-sm text-gray-600 dark:text-slate-300"
          ></p>
        </form>
      </div>
    </main>
     <?php require "includes/footer.php"; ?>

   