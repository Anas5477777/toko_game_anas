<!doctype html>
<html lang="id" class="darkMode">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($judul) ?> - Toko Game Anas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap"
      rel="stylesheet"
    />

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: { merah: "#a4161a", "merah-tua": "#7a1015" },
            fontFamily: { poppins: ["Poppins", "Arial", "sans-serif"] },
          },
        },
      };
    </script>
    <link
      rel="icon"
      href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E🎮%3C/text%3E%3C/svg%3E"
    />
    <script>
      try {
        if (localStorage.getItem("tema-toko") === "gelap") {
          document.documentElement.classList.add("dark");
        }
      } catch (error) {}
    </script>
  </head>
  <body
    class="flex min-h-screen flex-col bg-gray-100 font-poppins leading-relaxed text-gray-800 dark:bg-slate-950 dark:text-slate-100"
  >
    <a
      href="#konten-utama"
      class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:bg-white focus:p-2 focus:text-black"
      >Lompat ke konten utama
    </a>

    <header>
      <div class="bg-merah">
        <div
          class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-4 sm:flex-row sm:items-center sm:justify-between"
        >
          <h1 class="text-2xl font-bold tracking-wide text-center text-white">
            Toko Game Anas
          </h1>

          <div class="flex w-full items-center gap-2 sm:w-auto">
            <form <?php if ($halaman_aktif === "katalog") echo 'id="form-cari"'; ?> class="flex min-w-0 flex-1 gap-2 sm:flex-none">
              <input
                <?php if ($halaman_aktif === "katalog") echo 'id="cari"'; ?>
                type="search"
                aria-label="Cari produk"
                placeholder="Cari"
                class="w-full min-w-0 rounded-md px-3 py-2 text-gray-800 sm:w-60"
              />
              <button
                type="submit"
                class="rounded-md bg-merah-tua px-4 py-2 text-white transition hover:bg-black"
              >
                Cari
              </button>
            </form>
            <form>
              <button
                type="button"
                data-tema-tombol
                aria-pressed="false"
                aria-label="Tema gelap"
                class="rounded-md bg-merah-tua px-3 py-2 text-white transition hover:bg-black"
              >
                <span aria-hidden="true" data-tema-ikon>🌙</span>
              </button>
            </form>
          </div>
        </div>
      </div>

      <nav aria-label="navigasi utama" class="bg-merah-tua">
        <div class="mx-auto max-w-6xl px-4 py-2 sm:hidden">
          <button
            type="button"
            id="tombol-menu"
            aria-expanded="false"
            aria-controls="menu-utama"
            class="rounded-md border border-white/40 px-3 py-2 text-sm font-semibold text-white transition hover:bg-black/30"
          >
            <span aria-hidden="true">☰</span> Menu
          </button>
        </div>
        <ul id="menu-utama" class="mx-auto hidden max-w-6xl px-4 pb-2 text-sm sm:flex sm:justify-center sm:gap-6 sm:pb-0 sm:text-base">
  <?php
  $menu = ["index" => "Beranda", "katalog" => "Katalog", "tentang" => "Tentang Kami", "kontak" => "Kontak"];
  foreach ($menu as $file => $label): ?>
    <li>
      <a href="<?= $base . $file ?>.php"
         <?php if ($halaman_aktif === $file) echo 'aria-current="page"'; ?>
         class="block border-b-2 border-transparent py-4 text-white transition hover:border-white aria-[current=page]:border-white aria-[current=page]:font-semibold"><?= $label ?></a>
    </li>
  <?php endforeach; ?>
</ul>
      </nav>
    </header>