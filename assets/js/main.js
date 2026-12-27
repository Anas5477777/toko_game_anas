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

// ===== 5. Accordion eksklusif (FAQ di index.php) =====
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

// ===== 7. Modal hapus produk (admin/produk.php) =====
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

// ===== 8. Modal galeri produk (index.php dan katalog.php) =====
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

// ===== 10. Search, filter, sort (kartu dibuat PHP) =====
function perbarui() {
  const wadah = document.querySelector("#daftar-produk");
  const kata = document.querySelector("#cari").value.toLowerCase();
  const kategori = document.querySelector('[data-filter][aria-pressed="true"]')
    .dataset.filter;
  const pilihan = document.querySelector("#urutkan").value;

  const kartu = [...wadah.querySelectorAll("article")];
  kartu.sort((a, b) => {
    if (pilihan === "termurah") return a.dataset.harga - b.dataset.harga;
    if (pilihan === "termahal") return b.dataset.harga - a.dataset.harga;
    return a.dataset.urut - b.dataset.urut;
  });

  let jumlah = 0;
  kartu.forEach((k) => {
    const cocok =
      k.dataset.nama.toLowerCase().includes(kata) &&
      (kategori === "Semua" || k.dataset.kategori === kategori);
    k.classList.toggle("hidden", !cocok);
    if (cocok) jumlah++;
    wadah.appendChild(k); // susun ulang sesuai urutan
  });

  document
    .querySelector("#pesan-kosong")
    .classList.toggle("hidden", jumlah > 0);
}

function initSearch() {
  const input = document.querySelector("#cari");
  if (!input) return;
  input.addEventListener("input", perbarui);
  document
    .querySelector("#form-cari")
    .addEventListener("submit", (e) => e.preventDefault());
}

function initFilter() {
  const semuaTombol = document.querySelectorAll("[data-filter]");
  semuaTombol.forEach((tombol) => {
    tombol.addEventListener("click", () => {
      semuaTombol.forEach((t) => t.setAttribute("aria-pressed", t === tombol));
      perbarui();
    });
  });
}

function initSort() {
  const pilih = document.querySelector("#urutkan");
  if (pilih) pilih.addEventListener("change", perbarui);
}

// ===== 11. Jalankan semuanya =====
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
