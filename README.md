# Dunia Website

Website resmi **Dunia Website**, layanan jasa pembuatan website untuk UMKM hingga perusahaan di Yogyakarta dan seluruh Indonesia. Dibangun dengan **Laravel 12** sebagai sumber template & data terpusat (`config/dunia.php`), diekspor menjadi situs statis berkecepatan tinggi di **Vercel Edge CDN**, dan terhubung langsung ke backend **Supabase (PostgreSQL, Auth, RLS, Storage)**.

- **Domain Production:** `https://xar.biz.id` (dan `https://www.xar.biz.id`)
- **Panel Admin:** `https://xar.biz.id/admin`
- **Repository:** `https://github.com/Seli-Indonesia/dunia-website`
- **Lokasi Kantor:** Jln. Ngadinegaran MJ III No. 144, Mantrijeron, Kota Yogyakarta, DIY 55143
- **Kontak:** WhatsApp `+62 878-1065-6600` · Instagram `@duniawebsite.official` · Email `duniawebsite02@gmail.com`

---

## Ringkasan Fitur & Konten Website

### 1. Daftar Rute & Halaman

| Rute | Output Statis | Fungsi |
|---|---|---|
| `/` | `dist/index.html` | Beranda: hero slideshow laptop & HP, ringkasan 4 metrik, tab layanan, keunggulan, marquee teknologi, pencari paket + 5 paket harga, alur 4 langkah, carousel portofolio, testimoni klien, dan FAQ. |
| `/tentang-kami` | `dist/tentang-kami.html` | Profil Dunia Website, visi, 4 misi berikon SVG, dan marquee teknologi. |
| `/layanan-paket` | `dist/layanan-paket.html` | Detail 4 jenis layanan, 5 kartu paket harga, kalkulator pencari paket interaktif, dan FAQ. |
| `/portofolio` | `dist/portofolio.html` | Galeri **35 contoh website** lintas 5 paket dengan filter kategori interaktif (`Semua`, `Landing`, `Company`, `Medium`, `Premium`, `Pro`) dan tautan langsung ke demo live. |
| `/cara-order` | `dist/cara-order.html` | Panduan 4 langkah pemesanan, checklist materi yang perlu disiapkan klien, dan kanal konsultasi. |
| `/blog` | `dist/blog.html` | Daftar artikel edukasi website usaha. |
| `/blog/{slug}` | `dist/blog/*.html` | Halaman detail artikel (`kenapa-usaha-kecil-perlu-website`, `landing-page-atau-company-profile`, `apa-itu-payment-gateway`). |
| `/kontak` | `dist/kontak.html` | Informasi kontak, Google Maps embed, serta form pesan multi-kanal (**WhatsApp**, **simpan langsung ke Supabase**, dan **Email**). |
| `/admin` | `dist/admin.html` | Panel admin internal (dilindungi `noindex, nofollow` & Supabase Auth RLS) untuk kelola pesan masuk, harga paket, dan testimoni. |
| `/layanan`, `/paket` | HTTP 308 -> `/layanan-paket` | Redirect permanen kompatibilitas rute lama. |
| `/testimoni` | HTTP 308 -> `/cara-order` | Redirect permanen kompatibilitas rute lama. |
| `/sitemap.xml`, `/robots.txt` | Root XML & TXT | Peta situs dan aturan crawler SEO untuk domain `xar.biz.id`. |

### 2. Paket Layanan & Harga (`config/dunia.php` + `dw_packages`)

| Paket | Harga | Cakupan Utama |
|---|---|---|
| **Landing** | Rp 100.000 | 1 halaman promosi, rapi di HP, tanpa domain bawaan. |
| **Company** | Rp 500.000 | 1 halaman lengkap profil usaha, sudah termasuk domain, rapi di HP. |
| **Medium** *(Paling dipilih)* | Rp 1.500.000 | Halaman bebas sesuai kebutuhan, termasuk domain dan panel admin untuk ubah konten mandiri. |
| **Premium** | Rp 3.500.000 | Semua fitur Medium + katalog produk & sistem pemesanan toko online (`Online shop`). |
| **Pro** | Rp 5.000.000 | Semua fitur Premium + payment gateway Midtrans, integrasi ongkos kirim otomatis, dan live chat. |

### 3. Portofolio, Testimoni, Teknologi & FAQ

- **Portofolio (35 Proyek Contoh):**
  - `Landing` (3): Coach Dedi, Lumière Pilates Studio, Shanti Yoga.
  - `Company` (7): PULSE Fitness Club, IRONWORKS Gym Center, Karya Bumi Konstruksi, Nusantara Marga, Rumahku Baru, Dalam Studio, Menara Utama.
  - `Medium` (12): Harapan Medika Hospital, Nala Family Clinic, Arta Dental Studio, Labolink Clinical Lab, Rumah Bunda, Atelier Kubus, Rumah Lembut, Taman Lestari, Pradana & Partners, minimalis.id, Kreasia, Nara Writing Hub.
  - `Premium` (5): Kencana Dining, Kala Roastery, Crumb & Co, Kuroi Ramen, Verdant Kitchen.
  - `Pro` (8): Kinetix, KasBuku, RuangKerja, Sorot, LacakPro, CodeCraft, DevExpert, ProNet.
  - Seluruh thumbnail tersimpan lokal di `public/images/portofolio/` (`.webp`) ditambah 5 screenshot mobile (`phone_shots`) untuk slider HP di hero beranda.
- **Testimoni (3 entri awal):** Riyan (Personal Trainer), Putra (Rumah Sakit/Klinik), Alif (Konstruksi), dapat dikelola dinamis dari panel `/admin`.
- **Teknologi:** PHP, Node.js, MySQL, HTML, CSS, JavaScript, Bootstrap, Git, Laravel (`public/images/tech/*.svg`).
- **FAQ (4 pertanyaan):** Lama pengerjaan, aturan domain pada paket Landing, akses ubah konten via panel admin, dan alur upgrade paket.

---

## Arsitektur Teknis & Backend Supabase

### 1. Stack Aplikasi

- **Template & Data Engine:** Laravel 12 (`routes/web.php`, `config/dunia.php`, `resources/views/*.blade.php`).
- **Frontend Styling & Script:** Vanilla CSS (`public/css/dunia.css`) + Vanilla JS (`public/js/dunia.js`), font `Plus Jakarta Sans`, cache-busting `?v={{ filemtime(...) }}`.
- **Static CDN Hosting:** Vercel (`vercel.json` + `dist/`), di-generate dari Blade + Laravel kernel oleh `scripts/build-static.php` agar 100% rute memiliki `<link rel="canonical">`, JSON-LD `ProfessionalService` + `FAQPage`, Open Graph, `sitemap.xml`, dan `robots.txt` mengarah ke `https://xar.biz.id`.
- **DNS & SSL:** Cloudflare DNS-only (`A xar.biz.id -> 76.76.21.21`, `CNAME www -> cname.vercel-dns.com`), HTTPS/TLS dikelola Vercel Edge, sementara record MX/SPF/DKIM email domain tetap dipertahankan.

### 2. Skema Database Supabase (`supabase/schema.sql`)

Database berjalan di Supabase PostgreSQL (dikonfigurasi melalui env `SUPABASE_URL` dan `SUPABASE_ANON_KEY`) dengan **Row Level Security (RLS)** aktif di semua tabel:

- `public.dw_profiles`: profil akun admin (`id`, `email`, `full_name`, `role`), dibaca lewat helper `public.dw_role()` (`SECURITY DEFINER`).
- `public.dw_packages`: daftar paket harga (`slug`, `name`, `price`, `subtitle`, `popular`, `features`, `sort_order`, `active`). Public (`anon`) hanya bisa `SELECT` data `active = true`; `admin` punya akses penuh.
- `public.dw_portfolio`: daftar 35 contoh website (`title`, `cat`, `url`, `img`, `sort_order`, `active`). Public `SELECT` aktif, `admin` CRUD penuh.
- `public.dw_testimonials`: daftar testimoni klien (`name`, `role`, `quote`, `sort_order`, `active`). Public `SELECT` aktif, `admin` CRUD penuh.
- `public.dw_inquiries`: penyimpanan pesan/order dari `/kontak` (`nama`, `usaha`, `paket`, `pesan`, `channel` `'whatsapp' | 'email' | 'web' | 'paket'`, `page_url`, `status` `'baru' | 'dihubungi' | 'diproses' | 'selesai' | 'arsip'`).
  - **Proteksi RLS:** Visitor `anon` diizinkan `INSERT` (mengirim pesan baru), namun **diblokir `SELECT`/`UPDATE`/`DELETE`** agar data calon klien tidak bocor ke publik. Hanya user login admin (`dw_role() = 'admin'`) yang bisa membaca, mengubah status, dan menghapus inquiry melalui `/admin`.
- **RPC & Storage:**
  - `public.dw_health()`: fungsi RPC publik (`anon`) yang mengembalikan ringkasan jumlah paket, portofolio, dan testimoni aktif (`{"ok":true,"packages":5,"portfolio":35,"testimonials":3}`).
  - Bucket publik `dw-media`: disiapkan untuk aset media tambahan tanpa mengganggu bucket lain di project.

### 3. Integrasi Client & Sinkronisasi Live (`public/js/dunia.js`)

- Blade menyuntikkan `<meta name="dw-sb-url">` dan `<meta name="dw-sb-key">` (hanya `anon` public key, tanpa `service_role`) dari `config('dunia.supabase')`.
- Saat halaman dimuat, `window.DuniaSB` melakukan sinkronisasi latar belakang ke PostgREST (`dw_packages` & `dw_testimonials`) sehingga perubahan harga/testimoni dari `/admin` langsung muncul di frontend tanpa redeploy.
- Halaman `/kontak` mencatat setiap pengiriman form (**Kirim lewat WhatsApp**, **Kirim pesan di web**, maupun **Kirim lewat email**) ke `POST /rest/v1/dw_inquiries`.
- Panel `/admin` mendukung login email/password Supabase Auth, auto-refresh JWT token saat HTTP 401/406, filter status pesan, ubah status realtime, konfirmasi hapus 2-klik, edit harga/status aktif paket, serta tambah/hapus testimoni.

---

## Panduan Menjalankan Secara Lokal

### Prasyarat

- PHP >= 8.2 & Composer
- Ekstensi SQLite aktif (untuk dev Laravel standar)

### Menjalankan Mode Laravel Dev

```bash
cp .env.example .env
mkdir -p database && touch database/database.sqlite
composer install --no-interaction
php artisan key:generate
php artisan migrate --force
```

Tambahkan variabel berikut di `.env` lokal:

```env
APP_URL=http://127.0.0.1:8000
SUPABASE_URL=https://<project-ref>.supabase.co
SUPABASE_ANON_KEY=<supabase-legacy-anon-jwt>
```

Lalu jalankan server lokal:

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Buka `http://127.0.0.1:8000` (beranda) atau `http://127.0.0.1:8000/admin` (panel admin).

---

## Build Statis & Deploy ke Vercel

Proyek menyediakan skrip `scripts/build-static.php` untuk mengekspor seluruh rute Laravel + aset `public/` ke folder `dist/` yang siap dilayani CDN statis Vercel sesuai `vercel.json`:

```bash
APP_URL=https://xar.biz.id php scripts/build-static.php
vercel --prod --yes
```

File konfigurasi Vercel (`vercel.json`) mengatur:
- `outputDirectory: "dist"`, `cleanUrls: true`, `trailingSlash: false`
- Redirect permanen `/layanan`, `/paket` -> `/layanan-paket` dan `/testimoni` -> `/cara-order`
- Header `X-Robots-Tag: noindex, nofollow` pada `/admin`

---

## Struktur Direktori Penting

```text
dunia-website/
├── config/dunia.php              # Data utama brand, layanan, paket, 35 portofolio, FAQ, testimoni, kontak, env Supabase
├── public/
│   ├── css/dunia.css             # Stylesheet utama + gaya panel admin responsif
│   ├── js/dunia.js               # Interaksi UI (tab, pencari paket, filter portofolio, slider) + DuniaSB Supabase client
│   └── images/                   # Logo, OG, ikon teknologi SVG, dan 40 file .webp portofolio (desktop & phone_shots)
├── resources/views/
│   ├── layouts/app.blade.php     # Layout utama, SEO JSON-LD, meta Supabase, navbar & footer
│   ├── home.blade.php            # Beranda utama
│   ├── kontak.blade.php          # Halaman kontak multi-kanal + Supabase inquiry insert
│   ├── admin.blade.php           # Panel admin Supabase Auth + manajemen pesan/paket/testimoni
│   ├── portofolio.blade.php      # Galeri 35 portofolio + filter interaktif
│   └── partials/                 # Komponen mock card, packages, services, steps, tech
├── routes/web.php                # Definisi seluruh rute halaman, sitemap.xml, robots.txt
├── scripts/build-static.php      # Generator static export Laravel -> dist/
├── supabase/schema.sql           # Skema PostgreSQL, fungsi SECURITY DEFINER, RLS policies, & RPC dw_health()
├── vercel.json                   # Konfigurasi static CDN, cleanUrls, redirects, dan header Vercel
└── .vercelignore                 # Pengecualian file backend/vendor saat upload deployment Vercel
```

---

## Catatan Keamanan

- **Jangan pernah** menaruh `SUPABASE_SERVICE_ROLE_KEY`, Personal Access Token (`sbp_...`), password admin, atau `.env` ke dalam repository Git.
- Hanya `SUPABASE_URL` dan `SUPABASE_ANON_KEY` yang terekspos di client, sedangkan akses baca/tulis sensitif (`dw_inquiries` SELECT/UPDATE/DELETE serta perubahan `dw_packages`/`dw_testimonials`) dibatasi oleh RLS khusus role `admin` di `dw_profiles`.
