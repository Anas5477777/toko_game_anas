<footer class="mt-12 bg-merah-tua text-white">
      <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 md:grid-cols-3">
        <div>
          <p class="text-lg font-bold">Toko Game Anas</p>
          <p class="mt-2 text-sm text-red-100">
            Toko game fisik untuk konsol PS4 dan Nintendo Switch.
          </p>
        </div>

        <nav aria-label="navigasi footer">
          <h2 class="font-semibold">Navigasi</h2>
          <ul class="mt-3 space-y-2 text-sm text-red-100">
            <li>
              <a href="<?= $base ?>index.php" class="hover:text-white hover:underline"
                >Beranda</a
              >
            </li>
            <li>
              <a href="<?= $base ?>katalog.php" class="hover:text-white hover:underline"
                >Katalog</a
              >
            </li>
            <li>
              <a href="<?= $base ?>tentang.php" class="hover:text-white hover:underline"
                >Tentang Kami</a
              >
            </li>
            <li>
              <a href="<?= $base ?>kontak.php" class="hover:text-white hover:underline"
                >Kontak</a
              >
            </li>
          </ul>
        </nav>
        <div>
          <h2 class="font-semibold">Kontak</h2>
          <address class="mt-3 space-y-2 text-sm not-italic text-red-100">
            <p>
              <span aria-hidden="true">📍</span> Jl. Rahadi Ismail Ds. Padang,
              Kec. Benua Kayong, Kab. Ketapang.
            </p>
            <p>
              <span aria-hidden="true">📞</span>
              <a
                href="https://wa.me/6289635985485"
                class="hover:text-white hover:underline"
                >089635985485</a
              >
            </p>
            <p>
              <span aria-hidden="true">✉️</span>
              <a
                href="mailto:anasshaufi123@gmail.com"
                class="hover:text-white hover:underline"
                >anasshaufi123@gmail.com</a
              >
            </p>
            <p><span aria-hidden="true">🕒</span> Senin-Sabtu: 09.00-20.00</p>
          </address>
        </div>

        <div
          class="border-t border-white/20 py-4 text-center text-sm text-red-100 md:col-span-3"
        >
          <p>&copy; 2026 Toko Game Anas</p>
        </div>
      </div>
    </footer>
        <script src="<?= $base ?>assets/js/main.js"></script>
  </body>
</html>