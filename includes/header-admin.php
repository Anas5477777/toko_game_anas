<?php require __DIR__ . "/head-admin.php"; ?>

<body
    class="flex min-h-screen flex-col bg-gray-100 font-poppins dark:bg-slate-950 dark:text-slate-100 leading-relaxed text-gray-800 md:flex-row"
  >
    <a
      href="#konten-utama"
      class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:bg-white focus:p-2 focus:text-black"
    >
      Lompat ke konten utama
    </a>

    <aside class="bg-merah text-slate-100 md:w-64 md:shrink-0">
      <div class="px-4 py-4 md:py-6">
        <p class="text-lg font-bold">Admin</p>
        <p class="text-xs text-slate-300">Toko Game Anas</p>
        <p class="mt-2 text-sm">Halo, <strong><?= htmlspecialchars($_SESSION["admin_username"] ?? "") ?></strong></p>
        <button
          type="button"
          data-tema-tombol
          aria-pressed="false"
          aria-label="Tema gelap"
          class="mt-3 rounded-md bg-merah-tua px-3 py-1 text-sm text-white transition hover:bg-black"
        >
          <span aria-hidden="true" data-tema-ikon>🌙</span>
          <span class="text-xs">Tema</span>
        </button>
      </div>

      <nav aria-label="Menu admin" class="px-2 pb-3 md:px-4 md:pb-6">
        <ul class="flex gap-1 overflow-x-auto md:flex-col">
  <?php
  $menu = ["dashboard.php" => "Dashboard", "produk.php" => "Produk", "tambah-produk.php" => "Tambah Produk", "../index.php" => "Lihat Toko", "logout.php" => "Keluar"];
  foreach ($menu as $file => $label):
      $aktif = $file === $halaman_aktif . ".php";
  ?>
    <li>
      <a href="<?= $file ?>" <?php if ($aktif) echo 'aria-current="page"'; ?>
         class="block whitespace-nowrap rounded-md px-3 py-2 text-sm transition <?= $aktif ? "bg-slate-900 font-semibold" : "hover:bg-red-700" ?>"><?= $label ?></a>
    </li>
  <?php endforeach; ?>
</ul>
      </nav>
    </aside>