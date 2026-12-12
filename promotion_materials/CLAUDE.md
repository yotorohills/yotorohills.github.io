# CLAUDE.md — Materi Promosi Yotoro Hill's

Panduan khusus folder `promotion_materials/`. Semua materi dibuat sebagai **HTML statis**, lalu dirender ke PNG/JPG/PDF dengan **headless Chrome**. Hasil render ikut di-commit.

Balas pengguna dalam **Bahasa Indonesia**. Di akhir setiap sesi, berikan blok commit siap tempel (jangan dijalankan):

```
git add .
git commit -m "feature|modify: <ringkas>"
git push origin main
```

## Identitas merek

- **Nama:** tulis "Yotoro Hill's" (kapital di awal kata, pakai apostrof). Di HTML gunakan `Hill&#39;s` di dalam atribut atau teks.
  - Alamat web tetap huruf kecil (`yotorohills.id`), termasuk saat memakai font brush.
- **Tagline:** `Camping • Trekking • Tour`, ditulis Title Case dengan bullet `&bull;` berwarna amber:
  `Camping<span>&bull;</span>Trekking<span>&bull;</span>Tour`. Jangan ada baris tagline ganda di bawahnya.
- **Kontak:** `yotorohills.id` (web) dan `@yotorohills` (IG). Urutannya selalu **web dulu, baru IG**.
- **Font:**
  - Judul dan heading memakai **Caveat Brush** (hanya weight 400). Tambahkan `html { font-synthesis-weight: none; }` supaya tidak muncul bold palsu.
  - Teks isi memakai **Inter**. Fredoka dipakai untuk label pin/kaos.
  - Kutipan miring (`.kutip`, `.quote::before`) tetap Playfair.
  - Link Google Fonts: `family=Caveat+Brush&family=Inter:wght@...`, tanpa parameter ganda.
- **Warna:**

  | Nama | Hex |
  |---|---|
  | `--hijau` | `#064e3b` |
  | `--hijau-tua` | `#022c22` |
  | `--amber` | `#f59e0b` (teks amber gelap `#b45309`) |
  | `--krem` | `#fafaf9` |
  | `--teks` | `#292524` |
  | `--abu` | `#78716c` |

- **Logo:** `assets/print/logo-flat.jpg`.
- **QR:** `assets/qr-website.svg` dan `assets/qr-whatsapp.svg`.

## Struktur

| Folder | Isi | Output |
|---|---|---|
| `assets/` | Foto bersama, logo, QR, `mock-desktop.jpg`/`mock-mobile.jpg` (screenshot web). `print/` berisi versi resolusi cetak, `square/` dan `pakar/` foto pendukung | — |
| `flyer/` | `flyer-trifold.html` (A4 lipat tiga) | `flyer-trifold-yotoro-hills-A4.pdf` |
| `kartu-nama/` | `kartu-nama.html` (90×55 mm, bolak-balik), `galeri/` | `kartu-nama-yotoro-hills-90x55.pdf` |
| `instagram/carousel/` | `carousel.html` (`#post-n`, `#story-n`) | `feed/yotoro-hills-post-n.jpg`, `story/yotoro-hills-story-n.jpg` |
| `instagram/carousel-ekowisata/` | `ekowisata.html` (`#post-1..10`), `caption.txt` | `feed/yotoro-hills-ekowisata-n.png` |
| `instagram/poster/` | `poster.html` (`#poster-n`, `#story-n`) | `feed/yotoro-hills-poster-n.jpg`, `story/yotoro-hills-poster-story-n.jpg` (+ `.txt` caption) |
| `instagram/brand-kit/` | `brand-kit.html` (`#feed`, `#story`): logo, warna, tipografi, visual | `feed/yotoro-hills-brand-kit.jpg`, `story/yotoro-hills-brand-kit-story.jpg` |
| `instagram/poster-budaya/` | `poster-budaya.html`: latar oranye + grid putih (seperti slide 7 ekowisata), model setinggi poster | `feed/yotoro-hills-poster-budaya.jpg` |
| `seo-og/` | `og.html#<halaman>`, 1200×630 | `../images/og/<halaman>.jpg` (8 halaman web) |
| `merchandise/gantungan-kunci/` | `mockup.html?foto=1..6`, `assets/rantai.png` | `mockup-gantungan-kunci-n.png` (1080×1350) |
| `merchandise/kaos/` | `mockup.html` | lihat bagian Kaos di bawah |

Untuk 8 halaman web, `og.html#<halaman>` memakai hash: aturan, beranda, donasi, galeri, kontak, liputan, paket, testimoni.

### Kaos (`merchandise/kaos/mockup.html`)

Parameter URL:

- **`sisi`**:
  - `depan` atau `belakang`: poster 4:5 satu sisi;
  - `sablon`: file cetak transparan 200×200 px CSS;
  - tanpa `sisi`: depan dan belakang sekaligus.
- **`foto=1..5`**: foto sablon depan, dari `assets/foto-n.jpg`.
- **`teks=atas|bawah`**: posisi judul dan web/IG di dalam foto.
  - Default **bawah** untuk foto 4 dan 5, supaya tidak menutupi wajah atau obyek utama.
  - Pergeseran crop per foto diatur di objek `posisi` (`{ "5": "50% 100%" }`).
- **Ilustrasi PNG transparan (stiker)**, misalnya `foto=6` tifa:
  - daftarkan di array `png` pada script, maka body mendapat class `ilustrasi`;
  - tata letaknya: judul di atas, kotak web/IG tepat di bawah judul, lalu ilustrasi tanpa bingkai (tinggi 240px);
  - daftarkan juga di array `tanpaTeks` (class `tanpa-teks`) kalau desainnya hanya gambar obyek tanpa judul & web/IG. Foto 6 memakai mode ini, ilustrasinya setinggi 290px;
  - file sablonnya tidak persegi: crop ke area yang berisi gambar (sisakan padding 60px) dan cantumkan ukurannya di nama file.
- **`v=1`**: versi lama (Fredoka). Defaultnya v2 (Caveat Brush).

Desain:

- **Depan:** foto persegi. Judul Caveat Brush diberi stroke putih. Web/IG ditaruh dalam kotak putih (rounded-0) berteks gelap.
- **Belakang:** hanya `yotorohills.id` (Caveat Brush, huruf kecil) dan `@yotorohills`.

Output:

- `mockup-kaos-depan-v2.png` (foto 1);
- `mockup-kaos-depan-foto-n.png`;
- `mockup-kaos-belakang.png`;
- `sablon/sablon-kaos-depan-*-3000px.png` (3000×3000, transparan).

Class body untuk mode sablon adalah `file-sablon`. **Jangan** pakai nama class `sablon`, karena bentrok dengan elemen `.sablon`.

## Render (Git Bash)

```bash
C="/c/Program Files/Google/Chrome/Application/chrome.exe"
B="file:///C:/Users/ASUS/Documents/Nokensoft%202026%20Projects/Yotoro%20Hill%27s/yotorohills.id/promotion_materials"
```

- Di URL file, apostrof di "Hill's" wajib ditulis `%27` dan spasi ditulis `%20`.
- **Screenshot 4:5:**
  ```bash
  "$C" --headless=new --disable-gpu --hide-scrollbars --window-size=1080,1350 --virtual-time-budget=8000 --screenshot="<out>.png" "$B/<file>.html?..."
  ```
- **PDF:**
  ```bash
  "$C" --headless=new --disable-gpu --no-pdf-header-footer --virtual-time-budget=10000 --print-to-pdf="<out>.pdf" "$B/<file>.html"
  ```
- **File sablon HD transparan:** jendela 500×500 dengan `--force-device-scale-factor=15 --default-background-color=00000000`, lalu crop (0,0,3000,3000) dengan PowerShell System.Drawing.
  - Lebar jendela minimum headless Chrome sekitar 500px.
  - Cek alfa: sudut harus 0, tengah harus 255.
- Headless Chrome **tidak bisa** menampilkan PDF untuk dicek. Untuk verifikasi, screenshot HTML-nya.
- Simpan preview dan file sementara di folder scratchpad, jangan di dalam repo.
- Script `.ps1` jalankan dengan `powershell -NoProfile -ExecutionPolicy Bypass -File ...`.

## Aturan penting

- **Jangan pakai gradasi atau overlay CSS semi-transparan di atas gambar pada materi PDF** (flyer, kartu nama). Di sebagian aplikasi PDF hasilnya tampil pink.
  - Satukan gradasi langsung ke file JPG-nya. Contoh: `assets/print/cover-perahu-senja-ungu-gradasi.jpg`.
  - Kalau membuat gradasi dengan System.Drawing, buat rectangle brush sedikit lebih besar dari area isi, supaya tidak muncul garis tipis di tepinya.
- Teks di atas foto tidak boleh menutupi wajah atau obyek utama. Pindahkan posisi teks atau geser crop (`object-position`).
- Setelah mengganti foto atau teks, **render ulang semua output** yang terdampak, lalu cek preview-nya.
- `mock-desktop.jpg`/`mock-mobile.jpg` (ada di `assets/` dan `assets/print/`) adalah screenshot website (1440×900 dan 500×1040). Perbarui kalau tampilan web berubah, karena dipakai flyer dan carousel.
- Halaman web `../cenderamata.html` memakai gambar produk `../images/cenderamata/kaos-n.jpg` dan `kaos-belakang.jpg`.
  - Gambarnya hasil crop (40,20,1000,1000) dari mockup kaos 1080×1350, di-resize ke 720×720, JPG q85.
  - Kalau mockup kaos berubah atau ada desain baru, perbarui gambar itu juga dan tambahkan kartunya di `cenderamata.html`.
  - OG halamannya: `og.html#cenderamata`.
- Gambar kartu nama untuk web (`../images/kartu-nama/kartu-nama-depan.jpg` dan `-belakang.jpg`, 1080×660) dirender dari `kartu-nama.html` dengan skala 4x, lalu di-crop.
