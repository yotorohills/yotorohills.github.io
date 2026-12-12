# Yotoro Hills — Adventures & Outdoors

Website resmi Yotoro Hills, destinasi wisata alam Bukit Yotoro di Kampung Kwadeware, Distrik Waibu, Kabupaten Jayapura, Papua.

🌐 https://yotorohills.id

## Fitur Utama

- **Beranda minimalis**: slider foto layar penuh dengan efek zoom.
- **Paket wisata**: tiga kategori (Trekking, Tour Waibu, Bermalam) dengan lima tingkat paket. Setiap paket punya tombol **Pesan via WhatsApp** dengan pesan yang sudah terisi otomatis. Dilengkapi **Layanan Tambahan** (makan, dokumentasi & drone, pre-wedding, foto atribut budaya, sewa tempat & peralatan) dan penawaran **rombongan & mitra**.
- **Tentang**: nilai Yotoro Hills, lokasi & fasilitas, daftar mitra, dan ajakan kerja sama.
- **Galeri**: foto dengan tampilan perbesar (lightbox).
- **Testimoni**: ulasan Google dan QR code untuk memberi ulasan.
- **Liputan media**: kartu artikel dari media yang bisa diklik.
- **Aturan & tata tertib**: ketentuan pengunjung dan nilai Sapta Pesona.
- **Donasi**: rincian kebutuhan pembangunan glamping dan nomor rekening yang bisa disalin dengan satu klik.
- **Kontak & lokasi**: formulir yang dikirim ke WhatsApp, serta peta Google Maps.
- **Navigasi mobile ala aplikasi**: bottom bar dengan tombol WhatsApp di tengah.

## Halaman

| File | Halaman |
|---|---|
| `index.html` | Beranda |
| `tentang.html` | Tentang, fasilitas & mitra |
| `paket.html` | Paket & harga |
| `galeri.html` | Galeri |
| `testimoni.html` | Testimoni |
| `liputan.html` | Liputan media |
| `aturan.html` | Aturan & tata tertib |
| `cenderamata.html` | Cenderamata (kaos & pin) |
| `donasi.html` | Donasi |
| `kontak.html` | Kontak & lokasi |

## Spesifikasi

| Aspek | Detail |
|---|---|
| Jenis | Website statis multi-halaman (HTML) |
| Hosting | Server nginx + PHP di belakang Cloudflare (yotorohills.id), diperbarui lewat `git pull` |
| Styling | Tailwind CSS 3.4 (sudah di-compile ke `assets/css/app.css`) |
| Interaksi | Alpine.js 3.14 (CDN) |
| Ikon & font | Font Awesome 6.6, Google Fonts (Playfair Display, Inter) |
| Bahasa | Indonesia (`lang="id"`) |
| Responsif | Mobile-first dengan bottom navigation di HP |
| SEO | Title & meta description unik per halaman, canonical, Open Graph/Twitter Card, data terstruktur JSON-LD (TouristAttraction, Offer, Review, BreadcrumbList), `sitemap.xml`, `robots.txt` |
| Performa | CSS ter-compile (±24 KB), thumbnail galeri, gambar dimuat saat discroll (lazy-load), ikon dimuat tanpa menahan tampilan halaman |
| Pemesanan | Lewat WhatsApp (+62 813-4429-6053), tanpa backend |

## Struktur Folder

```
├── *.html                 # halaman website
├── assets/
│   ├── css/input.css      # sumber CSS (Tailwind + gaya kustom)
│   ├── css/app.css        # hasil compile (jangan diedit langsung)
│   └── js/main.js         # slider, form WhatsApp, salin rekening, back to top
├── images/
│   └── gallery/thumb/     # thumbnail galeri
├── sitemap.xml
├── robots.txt
└── tailwind.config.js
```

## Pengembangan

Jalankan secara lokal dengan server statis apa pun, misalnya VS Code Live Server atau:

```bash
npx http-server .
```

Setelah menambah atau mengubah kelas Tailwind di HTML, atau mengedit `assets/css/input.css`, compile ulang CSS:

```bash
npx tailwindcss@3.4.17 -i assets/css/input.css -o assets/css/app.css --minify
```

**Penting (cache Cloudflare):** `yotorohills.id` berada di belakang Cloudflare yang menyimpan cache CSS/JS dalam waktu sangat lama. Setiap kali `assets/css/app.css` atau `assets/js/main.js` berubah, naikkan nomor versi di semua file HTML, misalnya `app.css?v=20261116` → `app.css?v=20261120`. Tanpa ini, pengunjung tetap mendapat CSS lama dan tampilan bisa rusak.

Jika menambah halaman baru, daftarkan juga di `sitemap.xml`.

## Visitor Counter

Footer menampilkan jumlah pengunjung **hari ini | bulan ini | tahun ini** (zona waktu WIT).

- Endpoint: `api/visitor.php` (butuh PHP 7.4+ di server). Setiap halaman memanggilnya sekali saat dibuka.
- Data dibuat otomatis oleh server dan ada di `.gitignore`, jadi `git push` / `git pull` tidak menimpa atau menghapusnya. Jangan jalankan `git clean -x` di server, karena perintah itu menghapus file yang di-ignore.
  - `data/visitors.json`: jumlah pengunjung per hari (aman dibaca publik).
  - `data/visitors-private.php`: salt rahasia dan hash IP hari ini. Berekstensi `.php` dan diawali `exit`, jadi isinya tidak pernah tampil di browser.
- Satu IP dihitung satu kali per hari. IP tidak disimpan mentah, hanya hash-nya, dan daftar hash dibuang tiap ganti hari. Bot/crawler tidak dihitung.
- Di server tanpa PHP (misalnya GitHub Pages) atau saat dibuka lokal, counter otomatis disembunyikan.

Setup opsional di server production (nginx), sebagai lapisan pengaman tambahan:

```nginx
# Blokir akses langsung ke file data
location ^~ /data/ { deny all; }
```

Pastikan folder `data/` bisa ditulis oleh user PHP, misalnya `chown www-data:www-data data && chmod 775 data`. Lokasi file bisa dipindah ke luar folder web dengan environment variable `YOTORO_COUNTER_FILE`.

---

Bagian dari POKDARWIS Kampung Adat Kwadeware, Distrik Waibu. Dikembangkan oleh [Nokensoft](https://nokensoft.com).


## Git Commands

```bash
git add .
git commit -m "modify: hidden hero buttons on mobile"
git push origin main
```

Awalan pesan commit: `feature:` (fitur baru), `fix:` (perbaikan), `update:` (konten/gambar), `docs:` (dokumentasi).

Setelah push, jalankan `git pull` di server production. Jika `assets/css/app.css` atau `assets/js/main.js` ikut berubah, naikkan dulu nomor `?v=` di semua file HTML sebelum commit.