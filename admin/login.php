<?php
session_start();
require_once "../includes/koneksi.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($password, $admin["password"])) {
        session_regenerate_id(true);
        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_username"] = $admin["username"];
        header("Location: dashboard.php");
        exit;
    }
    $error = "Username atau password salah.";
}

$judul = "Masuk";
require "../includes/head-admin.php";
?>

  <body
    class="flex min-h-screen items-center justify-center bg-gray-100 p-4 font-poppins dark:bg-slate-950 dark:text-slate-100 text-gray-800"
  >
    <main
      id="konten-utama"
      class="w-full max-w-sm rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-6 shadow-sm"
    >
      <h1 class="text-xl font-bold text-center">Masuk Admin</h1>
      <p class="mt-2 text-lg text-gray-600 dark:text-slate-300 text-center">
        Toko Game Anas
      </p>

     <?php if ($error): ?>
       <p class="mt-4 text-center text-sm font-semibold text-red-700 dark:text-red-300"><?= $error ?></p>
     <?php endif; ?>

      <form action="login.php" method="post" class="mt-6 space-y-4">
        <div>
          <label for="username" class="mb-1 block text-sm font-semibold"
            >Username</label
          >
          <input
            type="text"
            id="username"
            name="username"
            required
            autocomplete="username"
            class="w-full rounded-md border border-gray-300 dark:border-slate-600 px-3 py-2 dark:bg-slate-800 focus:border-merah focus:outline-none focus:ring-2 focus:ring-merah/30"
          />
        </div>

        <div>
          <label for="password" class="mb-1 block text-sm font-semibold"
            >Kata sandi</label
          >
          <input
            type="password"
            id="password"
            name="password"
            required
            autocomplete="current-password"
            class="w-full rounded-md border border-gray-300 dark:border-slate-600 px-3 py-2 dark:bg-slate-800 focus:border-merah focus:outline-none focus:ring-2 focus:ring-merah/30"
          />
        </div>

        <button
          type="submit"
          class="w-full rounded-full bg-merah py-2 font-semibold text-white transition hover:bg-merah-tua"
        >
          Masuk
        </button>
      </form>

    
      <a
        href="../index.php"
        class="mt-3 block text-center text-sm hover:text-merah hover:underline"
        >← Kembali ke toko</a
      >
    </main>
    <?php require "../includes/footer-admin.php"; ?>