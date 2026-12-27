<?php
  $judul = "Beranda";
  $halaman_aktif = "index";
  $base = "";
  require "includes/header.php";
?>

    <main id="konten-utama" class="mx-auto w-full max-w-6xl flex-1 px-4 py-8">
      <section id="produk">
        <h2 class="mb-5 text-2xl font-bold">Game Terlaris</h2>

        <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
          <article
            class="flex flex-col rounded-lg border border-gray-200 bg-white p-3 shadow-sm transition duration-500 hover:-translate-y-2 hover:shadow-md hover:bg-gray-100 dark:border-slate-700 dark:bg-slate-900"
          >
            <a
              href="detail/detail-reddeadredemption2.php"
              data-galeri
              aria-haspopup="dialog"
            >
              <img
                src="assets/img/PS4/Red_Dead_Redemtion_2/RDR2_front_cover.jpg"
                alt="Red Dead Redemption 2"
                width="200"
                height="200"
                class="mx-auto h-48 w-full rounded-md object-contain sm:h-60"
              />
            </a>
            <h3
              class="mb-2 mt-3 text-sm font-semibold leading-snug sm:text-base"
            >
              <a
                href="detail/detail-reddeadredemption2.php"
                class="hover:text-merah hover:underline"
                >Red Dead Redemption 2</a
              >
            </h3>
            <p
              class="mb-2 w-fit rounded-full border border-gray-300 px-3 py-0.5 text-xs font-semibold text-gray-500 dark:border-slate-600 dark:text-slate-400"
            >
              PS4
            </p>
            <p class="mb-3 font-bold text-merah dark:text-green-400">
              Rp. 320.000
            </p>
            <a
              href="detail/detail-reddeadredemption2.php"
              class="mt-auto rounded-full bg-merah py-2 text-center text-white transition hover:bg-merah-tua"
              >Lihat Detail</a
            >
          </article>

          <article
            class="flex flex-col rounded-lg border border-gray-200 bg-white p-3 shadow-sm transition duration-500 hover:-translate-y-2 hover:shadow-md hover:bg-gray-100 dark:border-slate-700 dark:bg-slate-900"
          >
            <a
              href="detail/detail-zeldabreathofthewild.php"
              data-galeri
              aria-haspopup="dialog"
            >
              <img
                src="assets/img/NS1/Zelda_BOTW/ZeldaBOTW_front_cover.jpg"
                alt="The Legend Of Zelda: Breath Of The Wild"
                width="200"
                height="200"
                class="mx-auto h-48 w-full rounded-md object-contain sm:h-60"
              />
            </a>
            <h3
              class="mb-2 mt-3 text-sm font-semibold leading-snug sm:text-base"
            >
              <a
                href="detail/detail-zeldabreathofthewild.php"
                class="hover:text-merah hover:underline"
                >The Legend Of Zelda: Breath Of The Wild</a
              >
            </h3>
            <p
              class="mb-2 w-fit rounded-full border border-gray-300 px-3 py-0.5 text-xs font-semibold text-gray-500 dark:border-slate-600 dark:text-slate-400"
            >
              Nintendo Switch
            </p>
            <p class="mb-3 font-bold text-merah dark:text-green-400">
              Rp. 540.000
            </p>
            <a
              href="detail/detail-zeldabreathofthewild.php"
              class="mt-auto rounded-full bg-merah py-2 text-center text-white transition hover:bg-merah-tua"
              >Lihat Detail</a
            >
          </article>
        </div>
      </section>

      <section id="bundel" class="mt-12" aria-labelledby="judul-bundel">
        <h2 id="judul-bundel" class="text-2xl font-bold">Paket Hemat</h2>
        <p class="mt-1 text-sm text-gray-600 dark:text-slate-300">
          Beli beberapa game sekaligus, bisa lebih murah.
        </p>

        <div class="mt-8 grid max-w-3xl items-stretch gap-6 md:grid-cols-2">
          <!-- Kartu biasa -->
          <article
            class="flex flex-col rounded-lg border border-gray-200 bg-white p-5 transition duration-500 hover:-translate-y-2 shadow-sm dark:border-slate-700 dark:bg-slate-900"
          >
            <h3 class="text-lg font-semibold">2 Rockstar Games</h3>
            <ul
              class="mt-3 space-y-1 text-sm text-gray-600 dark:text-slate-300"
            >
              <li><span aria-hidden="true">-</span> Red Dead Redemption 2</li>
              <li><span aria-hidden="true">-</span> Grand Theft Auto 5</li>
            </ul>
            <p
              class="mt-5 text-sm text-gray-500 line-through dark:text-slate-400"
            >
              <span class="sr-only">Harga normal</span>Rp. 590.000
            </p>
            <p class="text-3xl font-bold text-merah dark:text-green-400">
              Rp. 500.000
            </p>
            <p class="mb-5 text-sm font-semibold">Hemat Rp. 90.000</p>
            <a
              href="https://wa.me/6289635985485?text=Halo%20Toko%20Game%20Anas%2C%20saya%20mau%20pesan%20Paket%202%20Rockstar%20Games"
              target="_blank"
              rel="noopener"
              class="mt-auto rounded-full border border-merah py-2 text-center font-semibold text-merah transition hover:bg-merah hover:text-white dark:border-red-400 dark:text-red-300"
              >Pesan Produk Paket</a
            >
          </article>
          <article
            class="relative flex flex-col rounded-lg border-2 border-merah bg-white p-5 transition duration-500 hover:-translate-y-2 shadow-lg md:scale-105 dark:bg-slate-900"
          >
            <span
              class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-merah px-3 py-1 text-xs font-semibold text-white"
            >
              Paling Hemat
            </span>
            <h3 class="text-lg font-semibold">3 Game Open-world</h3>
            <ul
              class="mt-3 space-y-1 text-sm text-gray-600 dark:text-slate-300"
            >
              <li><span aria-hidden="true">-</span> Ghost Of Tsushima</li>
              <li><span aria-hidden="true">-</span> Red Dead Redemption 2</li>
              <li><span aria-hidden="true">-</span> Grand Theft Auto 5</li>
            </ul>
            <p
              class="mt-5 text-sm text-gray-500 line-through dark:text-slate-400"
            >
              <span class="sr-only">Harga normal</span>Rp. 950.000
            </p>
            <p class="text-3xl font-bold text-merah dark:text-green-400">
              Rp. 800.000
            </p>
            <p class="mb-5 text-sm font-semibold">Hemat Rp. 150.000</p>
            <a
              href="https://wa.me/6289635985485?text=Halo%20Toko%20Game%20Anas%2C%20saya%20mau%20pesan%20Paket%203%20Game%20Open-world"
              target="_blank"
              rel="noopener"
              class="mt-auto rounded-full bg-merah py-2 text-center font-semibold text-white transition hover:bg-merah-tua"
              >Pesan Produk Paket</a
            >
          </article>
        </div>
      </section>

      <section id="ulasan" class="mt-12" aria-labelledby="judul-ulasan">
        <h2 id="judul-ulasan" class="text-2xl font-bold">Apa Kata Pelanggan</h2>
        <p class="mt-1 text-sm text-gray-600 dark:text-slate-300">
          Ulasan ini hanya contoh, bukan ulasan asli dari pelanggan.
        </p>

        <div class="mt-6 grid gap-4 md:grid-cols-3">
          <figure
            class="flex flex-col rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-900"
          >
            <p
              role="img"
              aria-label="Rating 5 dari 5 bintang"
              class="text-xl text-amber-500"
            >
              <span aria-hidden="true">★★★★★</span>
            </p>
            <blockquote
              class="mt-3 flex-1 text-sm text-gray-600 dark:text-slate-300"
            >
              <p>
                “Kemasan barang rapi dan kondisinya sesuai sama yang
                dideskripsi.”
              </p>
            </blockquote>
            <figcaption class="mt-4 text-sm">
              <span class="font-semibold">Udin</span>
              <span class="text-gray-500 dark:text-slate-400">
                · contoh ulasan
              </span>
            </figcaption>
          </figure>

          <figure
            class="flex flex-col rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-900"
          >
            <p
              role="img"
              aria-label="Rating 4 dari 5 bintang"
              class="text-xl text-amber-500"
            >
              <span aria-hidden="true"
                >★★★★<span class="text-gray-300 dark:text-slate-600"
                  >★</span
                ></span
              >
            </p>
            <blockquote
              class="mt-3 flex-1 text-sm text-gray-600 dark:text-slate-300"
            >
              <p>“Penjelasan di halaman detail jelas, jadi mudah memilih.”</p>
            </blockquote>
            <figcaption class="mt-4 text-sm">
              <span class="font-semibold">Aladin</span>
              <span class="text-gray-500 dark:text-slate-400"
                >· contoh ulasan</span
              >
            </figcaption>
          </figure>
        </div>
      </section>

      <section id="faq" class="mt-12" aria-labelledby="judul-faq">
        <h2 id="judul-faq" class="text-2xl font-bold">
          Pertanyaan yang Sering Diajukan
        </h2>

        <div
          class="mt-6 max-w-3xl divide-y divide-gray-200 rounded-lg border border-gray-200 bg-white shadow-sm dark:divide-slate-700 dark:border-slate-700 dark:bg-slate-900"
        >
          <div>
            <h3>
              <button
                type="button"
                aria-expanded="false"
                aria-controls="faq-1"
                class="faq-tombol flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-semibold"
              >
                <span>Bagaimana cara memesan game?</span>
                <span class="faq-ikon text-xl" aria-hidden="true">+</span>
              </button>
            </h3>
            <div
              id="faq-1"
              class="hidden px-5 pb-4 text-sm text-gray-600 dark:text-slate-300"
            >
              <p>
                Pilih game di halaman Katalog, buka halaman detailnya, lalu klik
                tombol Pesan untuk menghubungi kami lewat WhatsApp.
              </p>
            </div>
          </div>

          <div>
            <h3>
              <button
                type="button"
                aria-expanded="false"
                aria-controls="faq-2"
                class="faq-tombol flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-semibold"
              >
                <span>Jam berapa toko buka?</span>
                <span class="faq-ikon text-xl" aria-hidden="true">+</span>
              </button>
            </h3>
            <div
              id="faq-2"
              class="hidden px-5 pb-4 text-sm text-gray-600 dark:text-slate-300"
            >
              <p>Kami buka Senin sampai Sabtu, pukul 09.00-20.00.</p>
            </div>
          </div>

          <div>
            <h3>
              <button
                type="button"
                aria-expanded="false"
                aria-controls="faq-3"
                class="faq-tombol flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-semibold"
              >
                <span>Game konsol apa saja yang dijual?</span>
                <span class="faq-ikon text-xl" aria-hidden="true">+</span>
              </button>
            </h3>
            <div
              id="faq-3"
              class="hidden px-5 pb-4 text-sm text-gray-600 dark:text-slate-300"
            >
              <p>
                Saat ini kami menjual game fisik untuk PS4 dan Nintendo Switch.
              </p>
            </div>
          </div>
        </div>
      </section>

      <section
        class="mt-12 rounded-lg bg-merah p-8 text-center text-white"
        aria-labelledby="judul-cta"
      >
        <h2 id="judul-cta" class="text-2xl font-bold">
          Mau pesan game favoritmu?
        </h2>
        <p class="mx-auto mt-2 max-w-xl text-sm text-red-100">
          Tanyakan stok dan harga langsung lewat WhatsApp. Jam buka 09.00-20.00.
        </p>
        <div
          class="mt-6 flex flex-col items-center justify-center gap-3 sm:flex-row"
        >
          <a
            href="https://wa.me/6289635985485?text=Halo%20Toko%20Game%20Anas%2C%20saya%20mau%20tanya%20stok%20game"
            target="_blank"
            rel="noopener"
            class="rounded-full bg-white px-6 py-3 font-semibold text-merah transition hover:bg-red-100"
            >Chat via WhatsApp</a
          >
          <a
            href="katalog.php"
            class="rounded-full border border-white px-6 py-3 text-white transition hover:bg-white/10"
            >Lihat Semua Game</a
          >
        </div>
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
  