// ===== 1. Konstanta dan helper =====
const KUNCI_TEMA = "tema-toko"; // harus sama dengan skrip kecil di <head>

// Menjalankan satu bagian dengan aman: kalau satu bagian error,
// bagian lain tetap jalan dan penyebabnya tercatat di Console.
function jalankanAman(nama, fungsi) {
  try {
    fungsi();
  } catch (error) {
    console.error(`[main.js] Bagian "${nama}" gagal:`, error);
  }
}

// ===== 2. Modal (dipakai bersama oleh modal hapus dan modal galeri) =====
let modalAktif = null;
let pemicuModal = null; // elemen yang diklik untuk membuka modal

function bukaModal(modal, pemicu) {
  modalAktif = modal;
  pemicuModal = pemicu || null;
  modal.classList.remove("hidden");
  modal.classList.add("flex");
  document.body.classList.add("overflow-hidden");

  const fokusAwal =
    modal.querySelector("[data-modal-fokus]") ||
    modal.querySelector("button, a");
  if (fokusAwal) fokusAwal.focus();
}

function tutupModal() {
  if (!modalAktif) return;
  modalAktif.classList.add("hidden");
  modalAktif.classList.remove("flex");
  document.body.classList.remove("overflow-hidden");
  if (pemicuModal) pemicuModal.focus(); // kembalikan fokus ke pemicu
  modalAktif = null;
  pemicuModal = null;
}

function initModal() {
  // Satu pendengar untuk semua elemen penutup: tombol X, Batal, dan overlay
  document.addEventListener("click", (e) => {
    if (e.target.closest("[data-modal-tutup]")) tutupModal();
  });
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") tutupModal();
  });
}

// ===== 3. Tema terang/gelap =====
function bacaTema() {
  try {
    return localStorage.getItem(KUNCI_TEMA);
  } catch (error) {
    return null; // localStorage bisa diblokir (mode privat, pengaturan browser)
  }
}

function simpanTema(tema) {
  try {
    localStorage.setItem(KUNCI_TEMA, tema);
  } catch (error) {
    console.error("Tema tidak bisa disimpan:", error);
  }
}

function terapkanTema(tema) {
  const gelap = tema === "gelap";
  document.documentElement.classList.toggle("dark", gelap);

  document.querySelectorAll("[data-tema-tombol]").forEach((tombol) => {
    tombol.setAttribute("aria-pressed", gelap);
    const ikon = tombol.querySelector("[data-tema-ikon]");
    if (ikon) ikon.textContent = gelap ? "☀️" : "🌙";
  });
}

function initTema() {
  terapkanTema(bacaTema() === "gelap" ? "gelap" : "terang");

  document.querySelectorAll("[data-tema-tombol]").forEach((tombol) => {
    tombol.addEventListener("click", () => {
      const sedangGelap = document.documentElement.classList.contains("dark");
      const temaBaru = sedangGelap ? "terang" : "gelap";
      terapkanTema(temaBaru);
      simpanTema(temaBaru);
    });
  });
}

// ===== 4. Menu hamburger (halaman publik) =====
function initMenuMobile() {
  const tombol = document.querySelector("#tombol-menu");
  const menu = document.querySelector("#menu-utama");
  if (!tombol || !menu) return;

  function aturMenu(buka) {
    menu.classList.toggle("hidden", !buka);
    tombol.setAttribute("aria-expanded", buka);
  }

  tombol.addEventListener("click", () => {
    aturMenu(tombol.getAttribute("aria-expanded") !== "true");
  });

  menu.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => aturMenu(false)); // tutup otomatis
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") aturMenu(false);
  });
}

// ===== 5. Accordion eksklusif (FAQ di index.html) =====
function initAccordion() {
  const semuaTombol = document.querySelectorAll(".faq-tombol");
  if (semuaTombol.length === 0) return;

  function aturPanel(tombol, buka) {
    const panel = document.getElementById(tombol.getAttribute("aria-controls"));
    const ikon = tombol.querySelector(".faq-ikon");
    tombol.setAttribute("aria-expanded", buka);
    if (panel) panel.classList.toggle("hidden", !buka);
    if (ikon) ikon.textContent = buka ? "−" : "+";
  }

  semuaTombol.forEach((tombol) => {
    tombol.addEventListener("click", () => {
      // URUTAN PENTING:
      // 1) catat dulu apakah item ini terbuka,
      const sedangTerbuka = tombol.getAttribute("aria-expanded") === "true";
      // 2) tutup semua,
      semuaTombol.forEach((t) => aturPanel(t, false));
      // 3) baru buka item ini kalau tadinya tertutup.
      if (!sedangTerbuka) aturPanel(tombol, true);
    });
  });
}

// ===== 6. Tab (halaman detail) =====
function initTab() {
  document.querySelectorAll("[data-tabs]").forEach((grup) => {
    const semuaTab = grup.querySelectorAll("[data-tab]");
    const semuaPanel = grup.querySelectorAll("[data-panel]");

    function aktifkan(tabAktif) {
      // Pola: reset semua, lalu aktifkan satu
      semuaTab.forEach((tab) => {
        tab.setAttribute("aria-selected", tab === tabAktif);
      });
      semuaPanel.forEach((panel) => {
        panel.classList.toggle("hidden", panel.id !== tabAktif.dataset.tab);
      });
    }

    semuaTab.forEach((tab) => {
      tab.addEventListener("click", () => aktifkan(tab));
    });
  });
}

// ===== 7. Modal hapus produk (admin/produk.html) =====
function initHapusProduk() {
  const modal = document.querySelector("#modal-hapus");
  const tombolKonfirmasi = document.querySelector("#konfirmasi-hapus");
  const semuaHapus = document.querySelectorAll('[data-aksi="hapus"]');
  if (!modal || !tombolKonfirmasi || semuaHapus.length === 0) return;

  const slotNama = modal.querySelector('[data-isi="nama"]');
  const status = document.querySelector("#status-hapus");
  let barisDipilih = null;
  let namaDipilih = "";

  semuaHapus.forEach((tombol) => {
    tombol.addEventListener("click", () => {
      barisDipilih = tombol.closest("tr");
      namaDipilih = barisDipilih.querySelector("th").textContent.trim();
      slotNama.textContent = namaDipilih; // textContent: aman dari XSS
      bukaModal(modal, tombol);
    });
  });

  tombolKonfirmasi.addEventListener("click", () => {
    tutupModal();
    if (!barisDipilih) return;

    barisDipilih.remove();
    if (status) {
      status.textContent = `"${namaDipilih}" dihapus dari tampilan (belum tersimpan, menunggu PHP dan database).`;
    }
    barisDipilih = null;
  });
}

// ===== 8. Modal galeri produk (index.html dan katalog.html) =====
function initGaleri() {
  const modal = document.querySelector("#modal-galeri");
  if (!modal) return;

  const slot = (nama) => modal.querySelector(`[data-isi="${nama}"]`);

  document.addEventListener("click", (e) => {
    const link = e.target.closest("[data-galeri]");
    if (!link) return;
    e.preventDefault(); // jangan pindah ke halaman detail

    const kartu = link.closest("article");
    const gambar = link.querySelector("img");
    const teks = kartu.querySelectorAll("p"); // [0] platform, [1] harga

    // Isi ulang modal dengan data produk yang diklik
    slot("gambar").src = gambar.getAttribute("src");
    slot("gambar").alt = gambar.alt;
    slot("nama").textContent = kartu.querySelector("h3").textContent.trim();
    slot("platform").textContent = teks[0].textContent.trim();
    slot("harga").textContent = teks[1].textContent.trim();
    slot("detail").href = link.getAttribute("href");

    bukaModal(modal, link);
  });
}

// ===== 9. Form kontak: submit tanpa reload =====
function initFormDemo() {
  document.querySelectorAll("[data-form-demo]").forEach((form) => {
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      const status = form.querySelector("[data-form-status]");
      if (status) {
        status.textContent =
          "Data lolos validasi. Mode demo: pesan belum dikirim ke server (menunggu PHP).";
      }
      form.reset();
    });
  });
}

//==== 10. Data Produk =====
let dataProduk = []; // diisi dari produk.json
function buatKartu(p) {
  const link = `detail/detail-${p.detail}.html`;
  const label = p.terlaris
    ? `<span class="absolute left-2 top-2 rounded-full bg-merah/90 px-2 py-0.5 text-xs font-semibold text-white">Terlaris</span>`
    : "";

  return `
    <article class="relative flex flex-col rounded-lg border border-gray-200 bg-white p-3 shadow-sm transition duration-500 hover:-translate-y-2 hover:shadow-md hover:bg-gray-100 dark:border-slate-700 dark:bg-slate-900">
      ${label}
      <a href="${link}" data-galeri aria-haspopup="dialog">
        <img src="assets/img/${p.gambar}" alt="${p.nama}" class="mx-auto h-48 w-full rounded-md object-contain sm:h-60" />
      </a>
      <h3 class="mb-2 mt-3 text-sm font-semibold leading-snug sm:text-base">
        <a href="${link}" class="hover:text-merah hover:underline">${p.nama}</a>
      </h3>
      <p class="mb-2 w-fit rounded-full border border-gray-300 px-3 py-0.5 text-xs font-semibold text-gray-500 dark:border-slate-600 dark:text-slate-400">${p.kategori}</p>
      <p class="mb-3 font-bold text-merah dark:text-green-400">Rp. ${p.harga.toLocaleString("id-ID")}</p>
      <a href="${link}" class="mt-auto rounded-full bg-merah py-2 text-center text-white transition hover:bg-merah-tua">Lihat Detail</a>
    </article>`;
}

let daftarAktif = dataProduk; // daftar yang sedang tampil

function renderProduk(daftar) {
  const wadah = document.querySelector("#daftar-produk");
  if (!wadah) return;
  daftarAktif = daftar;

  const urut = [...daftar]; // salin dulu, data asli tidak berubah
  const pilihan = document.querySelector("#urutkan").value;
  if (pilihan === "termurah") urut.sort((a, b) => a.harga - b.harga);
  if (pilihan === "termahal") urut.sort((a, b) => b.harga - a.harga);

  wadah.innerHTML = urut.map(buatKartu).join("");

  if (urut.length === 0) {
    wadah.innerHTML = `<p class="col-span-full text-gray-600 dark:text-slate-300">Produk tidak ditemukan.</p>`;
  }
}

async function muatProduk() {
  const wadah = document.querySelector("#daftar-produk");
  if (!wadah) return; // hanya untuk halaman katalog

  try {
    const respons = await fetch("assets/data/produk.json");
    if (!respons.ok) throw new Error(`HTTP ${respons.status}`);
    dataProduk = await respons.json();
    console.table(dataProduk);
    renderProduk(dataProduk);
  } catch (error) {
    console.error("Gagal memuat produk:", error);
    wadah.innerHTML = `<p class="col-span-full">Produk gagal dimuat.</p>`;
  }
}

muatProduk();

// ==== 11. Gabungan search dan filter ====
function perbarui() {
  const kata = document.querySelector("#cari").value.toLowerCase();
  const tombolAktif = document.querySelector(
    '[data-filter][aria-pressed="true"]',
  );
  const kategori = tombolAktif.dataset.filter;

  const hasil = dataProduk
    .filter((p) => p.nama.toLowerCase().includes(kata)) // cocok kata
    .filter((p) => kategori === "Semua" || p.kategori === kategori); // cocok platform

  renderProduk(hasil);
}

function initSearch() {
  const input = document.querySelector("#cari");
  if (!input) return;

  input.addEventListener("input", perbarui);
  document.querySelector("#form-cari").addEventListener("submit", (e) => {
    e.preventDefault();
  });
}

// ==== 12. Fitur filter kategori produk ====
function initFilter() {
  const semuaTombol = document.querySelectorAll("[data-filter]");

  semuaTombol.forEach((tombol) => {
    tombol.addEventListener("click", () => {
      semuaTombol.forEach((t) => t.setAttribute("aria-pressed", t === tombol));
      perbarui();
    });
  });
}

// ==== 13. Fitur sort harga ====
function initSort() {
  const pilih = document.querySelector("#urutkan");
  if (!pilih) return;
  pilih.addEventListener("change", () => renderProduk(daftarAktif));
}

// ===== 14. Jalankan semuanya =====
jalankanAman("tema", initTema);
jalankanAman("modal", initModal);
jalankanAman("menu mobile", initMenuMobile);
jalankanAman("accordion FAQ", initAccordion);
jalankanAman("tab", initTab);
jalankanAman("hapus produk", initHapusProduk);
jalankanAman("galeri produk", initGaleri);
jalankanAman("form demo", initFormDemo);
jalankanAman("search", initSearch);
jalankanAman("filter", initFilter);
jalankanAman("sort", initSort);
