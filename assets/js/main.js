//==== 1. Accordion FAQ ====
const tombolFaq = document.querySelectorAll(".faq-tombol");

tombolFaq.forEach((tombol) => {
  tombol.addEventListener("click", () => {
    const panel = document.getElementById(tombol.getAttribute("aria-controls"));
    const ikon = tombol.querySelector(".faq-ikon");
    const sedangTerbuka = tombol.getAttribute("aria-expanded") === "true";

    panel.classList.toggle("hidden");
    tombol.setAttribute("aria-expanded", !sedangTerbuka);
    ikon.textContent = sedangTerbuka ? "+" : "-";
  });
});

//==== 2. Konfirmasi hapus produk (admin/produk.html) ====
const tombolHapus = document.querySelectorAll('[data-aksi="hapus"]');

tombolHapus.forEach((tombol) => {
  tombol.addEventListener("click", () => {
    const baris = tombol.closest("tr");
    const namaGame = baris.querySelector("th").textContent.trim();

    const yakin = confirm(`Hapus "${namaGame}" dari daftar produk?`);

    if (yakin) {
      baris.remove();
    }
  });
});
