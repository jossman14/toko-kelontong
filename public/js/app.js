const $ = (id) => document.getElementById(id);
const rupiah = (n) => "Rp" + n.toLocaleString("id-ID");

// Menu ponsel; tanpa skrip menunya selalu terlihat.
const buka = $("buka-menu");
if (buka) {
  document.documentElement.classList.add("js");
  buka.hidden = false;
  const atur = (terbuka) => {
    buka.setAttribute("aria-expanded", String(terbuka));
    $("menu").classList.toggle("terbuka", terbuka);
  };
  buka.addEventListener("click", () => atur(buka.getAttribute("aria-expanded") !== "true"));
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && $("menu").classList.contains("terbuka")) {
      atur(false);
      buka.focus();
    }
  });
}

document.addEventListener("submit", (e) => {
  const { tanya } = e.target.dataset;
  if (tanya && !confirm(tanya)) e.preventDefault();
});

if ($("cetak")) {
  $("cetak").hidden = false;
  $("cetak").addEventListener("click", () => print());
}

if ($("kasir")) kasir();

function kasir() {
  const { barang, lama } = JSON.parse($("data-kasir").textContent);
  const menurutId = new Map(barang.map((b) => [b.id, b]));
  const nota = new Map(); // id barang -> jumlah
  const TAMPIL = 60;

  const el = (tag, isi = {}, ...anak) => {
    const e = Object.assign(document.createElement(tag), isi);
    e.append(...anak);
    return e;
  };

  const gambarRak = () => {
    const kata = $("cari-barang").value.trim().toLowerCase().split(/\s+/);
    const cocok = barang.filter((b) => kata.every((k) => b.nama.toLowerCase().includes(k)));
    $("rak").replaceChildren(
      ...cocok.slice(0, TAMPIL).map((b) => {
        const sisa = b.stok - (nota.get(b.id) ?? 0);
        const tombol = el(
          "button",
          { type: "button", disabled: sisa < 1 },
          el("span", { textContent: b.nama }),
          el("b", { textContent: rupiah(b.harga) }),
          el("small", { textContent: sisa > 0 ? `sisa ${sisa}` : "habis" }),
        );
        tombol.dataset.id = b.id;
        return el("li", {}, tombol);
      }),
    );
    $("rak-kosong").hidden = cocok.length > 0;
    $("rak-lebih").hidden = cocok.length <= TAMPIL;
    $("rak-lebih").textContent = `${cocok.length - TAMPIL} barang lain tidak ditampilkan. Ketik namanya untuk mencari.`;
  };

  const total = () => [...nota].reduce((t, [id, n]) => t + menurutId.get(id).harga * n, 0);

  const hitung = () => {
    const t = total();
    $("total").textContent = rupiah(t);
    $("nota-kosong").hidden = nota.size > 0;
    $("simpan").disabled = nota.size === 0;
    const isi = $("bayar").value;
    const beda = Number(isi) - t;
    $("selisih").textContent =
      nota.size === 0 || isi === "" ? "" : beda >= 0 ? `Kembali ${rupiah(beda)}` : `Kurang ${rupiah(-beda)}, dicatat sebagai utang`;
    $("selisih").classList.toggle("kurang", isi !== "" && beda < 0);
  };

  const gambarNota = () => {
    $("nota-isi").replaceChildren(
      ...[...nota].map(([id, n], i) => {
        const b = menurutId.get(id);
        const jumlah = el("input", { type: "number", name: `item[${i}][jumlah]`, value: n, min: 1, max: b.stok, step: 1, required: true, inputMode: "numeric" });
        jumlah.setAttribute("aria-label", `Jumlah ${b.nama}`);
        const harga = el("b", { textContent: rupiah(b.harga * n) });
        jumlah.addEventListener("input", () => {
          const baru = Math.trunc(Number(jumlah.value));
          if (baru < 1) return;
          nota.set(id, baru);
          harga.textContent = rupiah(b.harga * baru);
          hitung();
          gambarRak();
        });
        const buang = el("button", { type: "button", className: "tautan bahaya", textContent: "Hapus" });
        buang.setAttribute("aria-label", `Hapus ${b.nama} dari nota`);
        buang.addEventListener("click", () => {
          nota.delete(id);
          gambarSemua();
          $("cari-barang").focus();
        });
        return el(
          "li",
          {},
          el("input", { type: "hidden", name: `item[${i}][id_barang]`, value: id }),
          el("span", {}, b.nama, el("small", { textContent: `@ ${rupiah(b.harga)}` })),
          jumlah,
          harga,
          buang,
        );
      }),
    );
  };

  const gambarSemua = () => {
    gambarNota();
    gambarRak();
    hitung();
  };

  const tambah = (id) => {
    const b = menurutId.get(id);
    const n = (nota.get(id) ?? 0) + 1;
    if (!b || n > b.stok) return;
    nota.set(id, n);
    $("kabar").textContent = `${b.nama}, ${n} di nota`;
    gambarSemua();
  };

  $("rak").addEventListener("click", (e) => {
    const tombol = e.target.closest("button");
    if (!tombol) return;
    const id = Number(tombol.dataset.id);
    tambah(id);
    // Rak digambar ulang, jadi fokus dikembalikan ke tombol yang sama.
    ($("rak").querySelector(`[data-id="${id}"]:not(:disabled)`) ?? $("cari-barang")).focus();
  });
  $("cari-barang").addEventListener("input", gambarRak);
  $("cari-barang").addEventListener("keydown", (e) => {
    if (e.key !== "Enter") return;
    e.preventDefault();
    const pertama = $("rak").querySelector("button:not(:disabled)");
    if (!pertama || !e.target.value.trim()) return;
    tambah(Number(pertama.dataset.id));
    e.target.value = "";
    gambarRak();
  });
  $("bayar").addEventListener("input", hitung);
  $("uang-pas").addEventListener("click", () => {
    $("bayar").value = total();
    hitung();
  });
  $("nota").addEventListener("submit", () => {
    $("simpan").disabled = true;
    $("simpan").textContent = "Menyimpan...";
  });
  // Tombol kembali bisa memulihkan halaman dengan tombol yang masih terkunci.
  addEventListener("pageshow", (e) => {
    if (e.persisted) location.reload();
  });

  for (const { id_barang, jumlah } of lama) {
    if (menurutId.has(Number(id_barang)) && Number(jumlah) >= 1) nota.set(Number(id_barang), Math.trunc(Number(jumlah)));
  }
  gambarSemua();
}
