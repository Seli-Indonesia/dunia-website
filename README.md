<div align="center">

<img src="public/images/logo.png" alt="Dunia Website Logo" width="160">

# Dunia Website

Jasa pembuatan website untuk UMKM, klinik, properti, kuliner, hingga toko online dengan payment gateway Midtrans.
Dibangun dengan **Laravel 12**, diekspor menjadi static site di **Vercel Edge CDN**, dan terhubung langsung ke backend **Supabase (PostgreSQL + Auth + RLS + Storage)**.

<p>
  <a href="https://xar.biz.id"><img src="https://img.shields.io/badge/Live-xar.biz.id-0F6BFF?style=for-the-badge&logo=vercel&logoColor=white" alt="Live Site"></a>
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/Database-Supabase%20PostgreSQL-3ECF8E?style=for-the-badge&logo=supabase&logoColor=white" alt="Supabase">
  <img src="https://img.shields.io/badge/Portofolio-44%20Demo%20Live-14B8A6?style=for-the-badge" alt="44 Portofolio">
</p>

<p>
  <a href="https://xar.biz.id">Buka Website Live</a> ·
  <a href="https://xar.biz.id/portofolio">Galeri 44 Portofolio</a> ·
  <a href="https://xar.biz.id/layanan-paket">Paket &amp; Harga</a> ·
  <a href="https://xar.biz.id/kontak">Kontak</a> ·
  <a href="#arsitektur-sistem">Arsitektur</a> ·
  <a href="#setup-lokal">Setup Lokal</a>
</p>

</div>

---

## Pratinjau Tampilan

<div align="center">
  <a href="https://xar.biz.id">
    <img src="docs/preview-home.png" alt="Tampilan Beranda Dunia Website di xar.biz.id" width="100%">
  </a>
</div>

<br>

<table>
  <tr>
    <td width="33.3%" align="center">
      <a href="https://fitness-club-green.vercel.app">
        <img src="public/images/portofolio/pulse-fitness-club.webp" alt="PULSE Fitness Club" width="100%">
      </a>
      <br><sub><b>PULSE Fitness Club</b> · Paket Company</sub>
    </td>
    <td width="33.3%" align="center">
      <a href="https://kencana-dining.vercel.app">
        <img src="public/images/portofolio/kencana-dining.webp" alt="Kencana Dining" width="100%">
      </a>
      <br><sub><b>Kencana Dining</b> · Paket Premium</sub>
    </td>
    <td width="33.3%" align="center">
      <a href="https://01-kinetix.vercel.app">
        <img src="public/images/portofolio/kinetix.webp" alt="Kinetix" width="100%">
      </a>
      <br><sub><b>Kinetix</b> · Paket Pro</sub>
    </td>
  </tr>
</table>

---

## Fitur Utama

- **Sumber Data Tunggal:** Seluruh konten paket, 44 portofolio, 5 mobile `phone_shots`, FAQ, blog, SEO JSON-LD, dan testimoni terpusat di [`config/dunia.php`](config/dunia.php).
- **Hero Slideshow Interaktif:** Frame laptop dan ponsel di beranda memutar contoh portofolio nyata secara bergantian lengkap dengan URL domain masing-masing demo.
- **Pencari Paket & Filter Kategori:** Kalkulator rekomendasi kebutuhan di `/layanan-paket` serta filter kategori paket interaktif di `/portofolio`.
- **Form Kontak WhatsApp & Email (`/kontak`):** Pengunjung dapat langsung menghubungi Dunia Website lewat **WhatsApp** atau **Email** tanpa kirim pesan ke database web.
- **Testimoni & Bukti Proyek Bergaya Ulasan Maps (`/#testimoni`):** Ringkasan rating rata-rata, filter kategori bukti (`Semua`, `Bukti TF`, `Chat WA`, `Web Jadi`), kartu ulasan dengan grid foto `4:3`, tautan proyek, dan lightbox keyboard-accessible (`Escape`/panah/swipe) yang disinkronkan dari Supabase & bucket `dw-media`.
- **Static Export SEO-Ready:** Skrip [`scripts/build-static.php`](scripts/build-static.php) merender semua rute Laravel ke HTML statis berkecepatan CDN lengkap dengan `canonical`, Open Graph, `ProfessionalService` + `FAQPage` JSON-LD, `sitemap.xml`, dan `robots.txt`.

---

## Arsitektur Sistem

```mermaid
flowchart LR
  subgraph Build["Source & Build (Lokal / Dev)"]
    CFG["config/dunia.php + Blade Views"] --> GEN["scripts/build-static.php"]
    GEN --> DIST["dist/ Static HTML + Assets"]
  end

  subgraph Edge["Production Hosting"]
    CF["Cloudflare DNS (xar.biz.id)"] --> VERCEL["Vercel Edge CDN (vercel.json)"]
    DIST --> VERCEL
  end

  subgraph Backend["Supabase Backend (PostgreSQL + Auth + RLS)"]
    REST["PostgREST API (/rest/v1/*)"]
    AUTH["Supabase Auth (/auth/v1/token)"]
    DB[("dw_packages · dw_portfolio\ndw_testimonials · dw_inquiries\ndw_profiles")]
    RPC["RPC dw_health()"]
    ST["Bucket dw-media"]
    REST --> DB
    AUTH --> DB
    RPC --> DB
  end

  VERCEL -->|"Sinkron harga & testimoni"| REST
```

---

## Paket Layanan & Harga

| Paket | Harga | Tagline | Fitur Termasuk |
|---|---|---|---|
| **Landing** | **Rp 100.000** | Satu halaman untuk satu tujuan | 1 halaman, domain tidak termasuk, tampil rapi di HP |
| **Company** | **Rp 500.000** | Satu halaman lengkap dengan domain | 1 halaman, domain termasuk, tampil rapi di HP |
| **Medium** *(Populer)* | **Rp 1.500.000** | Isi website bisa Anda ubah sendiri | 5 halaman bebas, domain termasuk, panel admin |
| **Premium** | **Rp 3.500.000** | Mulai berjualan online | Semua fitur Medium, katalog & sistem online shop |
| **Pro** | **Rp 5.000.000** | Toko online pembayaran otomatis | Semua fitur Premium, payment gateway Midtrans, integrasi ongkir, live chat |

---

## Galeri 44 Portofolio Live

Total **44 contoh website** (`public/images/portofolio/*.webp`) terbagi dalam 5 paket, plus **5 screenshot tampilan ponsel** (`phone_shots`) di hero beranda.

<details>
<summary><b>Landing (4)</b> · klik untuk lihat daftar</summary>

| Nama Proyek | Demo Live | Thumbnail |
|---|---|---|
| Coach Dedi | https://personal-trainer-ivory-two.vercel.app | `public/images/portofolio/coach-dedi.webp` |
| Lumière Pilates Studio | https://studio-pilates-sepia.vercel.app | `public/images/portofolio/lumiere-pilates.webp` |
| Shanti Yoga | https://studio-yoga-wine.vercel.app | `public/images/portofolio/shanti-yoga.webp` |
| Kyyoa Destroy | https://kyyoa-destroy-web.vercel.app | `public/images/portofolio/kyyoa-destroy.webp` |

</details>

<details>
<summary><b>Company (7)</b> · klik untuk lihat daftar</summary>

| Nama Proyek | Demo Live | Thumbnail |
|---|---|---|
| PULSE Fitness Club | https://fitness-club-green.vercel.app | `public/images/portofolio/pulse-fitness-club.webp` |
| IRONWORKS Gym Center | https://gym-center-wheat.vercel.app | `public/images/portofolio/ironworks-gym-center.webp` |
| Karya Bumi Konstruksi | https://1-kontraktor-bangunan.vercel.app | `public/images/portofolio/karya-bumi.webp` |
| Nusantara Marga | https://2-infrastruktur.vercel.app | `public/images/portofolio/nusantara-marga.webp` |
| Rumahku Baru | https://3-jasa-renovasi.vercel.app | `public/images/portofolio/rumahku-baru.webp` |
| Dalam Studio | https://4-kontraktor-interior.vercel.app | `public/images/portofolio/dalam-studio.webp` |
| Menara Utama | https://5-konstruksi-komersial.vercel.app | `public/images/portofolio/menara-utama.webp` |

</details>

<details>
<summary><b>Medium (13)</b> · klik untuk lihat daftar</summary>

| Nama Proyek | Demo Live | Thumbnail |
|---|---|---|
| Harapan Medika Hospital | https://fitness-club-seven-xi.vercel.app | `public/images/portofolio/harapan-medika.webp` |
| Nala Family Clinic | https://gym-center-flame.vercel.app | `public/images/portofolio/nala-family-clinic.webp` |
| Arta Dental Studio | https://klinikgigi-nine.vercel.app | `public/images/portofolio/arta-dental-studio.webp` |
| Labolink Clinical Lab | https://studio-pilates-theta.vercel.app | `public/images/portofolio/labolink-clinical-lab.webp` |
| Rumah Bunda | https://rumah-bunda-pusat-kesehatan.vercel.app | `public/images/portofolio/rumah-bunda.webp` |
| Atelier Kubus | https://1-studio-arsitektur-1.vercel.app | `public/images/portofolio/atelier-kubus.webp` |
| Rumah Lembut | https://2-desain-interior-1.vercel.app | `public/images/portofolio/rumah-lembut.webp` |
| Taman Lestari | https://3-landscape-architecture-roan.vercel.app | `public/images/portofolio/taman-lestari.webp` |
| Pradana & Partners | https://4-konsultan-arsitektur-1.vercel.app | `public/images/portofolio/pradana-partners.webp` |
| minimalis.id | https://5-desain-rumah-minimalis-indol.vercel.app | `public/images/portofolio/minimalis-id.webp` |
| Kreasia | https://websubkategori1-6xhty77dd-porto101.vercel.app/ | `public/images/portofolio/kreasia.webp` |
| Nara Writing Hub | https://websubkategori3.vercel.app/ | `public/images/portofolio/nara-writing-hub.webp` |
| DLHub Downloader | https://dlhub-web.vercel.app | `public/images/portofolio/dlhub.webp` |

</details>

<details>
<summary><b>Premium (5)</b> · klik untuk lihat daftar</summary>

| Nama Proyek | Demo Live | Thumbnail |
|---|---|---|
| Kencana Dining | https://kencana-dining.vercel.app | `public/images/portofolio/kencana-dining.webp` |
| Kala Roastery | https://kala-roastery-cyan.vercel.app | `public/images/portofolio/kala-roastery.webp` |
| Crumb & Co | https://crumb-and-co-sable.vercel.app | `public/images/portofolio/crumb-and-co.webp` |
| Kuroi Ramen | https://kuroi-ramen.vercel.app | `public/images/portofolio/kuroi-ramen.webp` |
| Verdant Kitchen | https://verdant-kitchen-two.vercel.app | `public/images/portofolio/verdant-kitchen.webp` |

</details>

<details>
<summary><b>Pro (15)</b> · klik untuk lihat daftar</summary>

| Nama Proyek | Demo Live | Thumbnail |
|---|---|---|
| Kinetix | https://01-kinetix.vercel.app | `public/images/portofolio/kinetix.webp` |
| KasBuku | https://02-kasbuku.vercel.app | `public/images/portofolio/kasbuku.webp` |
| RuangKerja | https://03-ruangkerja.vercel.app | `public/images/portofolio/ruangkerja.webp` |
| Sorot | https://04-sorot.vercel.app | `public/images/portofolio/sorot.webp` |
| LacakPro | https://05-lacakpro.vercel.app/demo | `public/images/portofolio/lacakpro.webp` |
| CodeCraft | https://websubkategori2.vercel.app | `public/images/portofolio/codecraft.webp` |
| DevExpert | https://websubkategori4.vercel.app/ | `public/images/portofolio/devexpert.webp` |
| ProNet | https://websubkategori5.vercel.app/ | `public/images/portofolio/pronet.webp` |
| Guntur Geni Gym | https://galora.web.id | `public/images/portofolio/guntur-geni.webp` |
| KyoFile | https://kyofile.galaci.my.id | `public/images/portofolio/kyofile.webp` |
| WarungOnline | https://warungonline-web.vercel.app | `public/images/portofolio/warungonline.webp` |
| AI Proyeka | https://ai-proyeka-web.vercel.app | `public/images/portofolio/ai-proyeka.webp` |
| 9Router AI Gateway | https://9router-web.vercel.app | `public/images/portofolio/9router.webp` |
| KYYOA AM Gateway | https://kyyoa-am-web.vercel.app | `public/images/portofolio/kyyoa-am.webp` |
| Kyyoa Reach | https://kyyoa-reach-web.vercel.app | `public/images/portofolio/kyyoa-reach.webp` |

</details>

---

## Peta Rute & Konten

| Rute | Keterangan | Status / Redirect |
|---|---|---|
| `/` | Beranda lengkap + hero slideshow, metrik, layanan, paket, cara kerja, carousel portofolio, testimoni, FAQ | `200 OK` |
| `/tentang-kami` | Profil Dunia Website, visi, 4 misi, marquee teknologi | `200 OK` |
| `/layanan-paket` | 4 tab layanan, 5 kartu paket, pencari paket, FAQ | `200 OK` |
| `/portofolio` | Galeri 44 portofolio + filter kategori (`Semua`, `Landing`, `Company`, `Medium`, `Premium`, `Pro`) | `200 OK` |
| `/cara-order` | 4 langkah pemesanan & checklist materi | `200 OK` |
| `/blog` & `/blog/{slug}` | 3 artikel edukasi usaha (`kenapa-usaha-kecil-perlu-website`, `landing-page-atau-company-profile`, `apa-itu-payment-gateway`) | `200 OK` |
| `/kontak` | Kontak langsung, Google Maps embed, form kirim lewat WhatsApp & Email | `200 OK` |
| `/layanan`, `/paket` | Rute kompatibilitas versi awal | `308 -> /layanan-paket` |
| `/testimoni` | Rute kompatibilitas versi awal | `308 -> /cara-order` |
| `/sitemap.xml`, `/robots.txt` | Peta situs XML & konfigurasi crawler SEO | `200 OK` |

---

## Backend Supabase & Keamanan RLS

Skema lengkap tersedia di [`supabase/schema.sql`](supabase/schema.sql) (PostgreSQL + RLS + fungsi `SECURITY DEFINER`):

| Objek | Peran | Kebijakan RLS |
|---|---|---|
| `public.dw_profiles` | Profil user admin (`role`: `admin`, `staff`, `viewer`) | User baca profil sendiri atau `dw_role() = 'admin'` |
| `public.dw_packages` | Master 5 paket harga | `anon` baca `active = true`; `admin` akses penuh |
| `public.dw_portfolio` | Master 44 proyek portofolio | `anon` baca `active = true`; `admin` akses penuh |
| `public.dw_testimonials` | Master testimoni, rating, tipe bukti, & galeri `proof_images` | `anon` baca `active = true`; `admin` akses penuh |
| `public.dw_inquiries` | Log pesan masuk dari `/kontak` (`baru` s.d. `arsip`) | `anon` **hanya boleh `INSERT`**; **`SELECT`/`UPDATE`/`DELETE` eksklusif `admin`** |
| `public.dw_health()` | RPC health check publik (`anon`) | Mengembalikan jumlah paket, portofolio, dan testimoni aktif |
| Bucket `dw-media` | Bucket Storage publik untuk bukti TF, chat WA, & screenshot web | `anon` baca publik; `INSERT`/`UPDATE`/`DELETE` khusus `dw_role() = 'admin'` |

> **Kebersihan Secret Repository:**
> File `.env`, `.env.*`, `/dist`, `/.vercel`, dan `database/*.sqlite` dikecualikan lewat `.gitignore`.
> Jangan pernah meng-commit `SUPABASE_SERVICE_ROLE_KEY`, Personal Access Token (`sbp_...`), API token cloud/registrar, atau password admin ke repository.

---

## Setup Lokal

### Prasyarat

- PHP >= 8.2 & Composer
- Ekstensi `pdo_sqlite` aktif untuk database dev lokal

### Menjalankan Server Development

```bash
git clone https://github.com/Seli-Indonesia/dunia-website.git
cd dunia-website
cp .env.example .env
mkdir -p database && touch database/database.sqlite
composer install --no-interaction
php artisan key:generate
php artisan migrate --force
```

Lengkapi konfigurasi `.env` lokal Anda:

```env
APP_URL=http://127.0.0.1:8000
SUPABASE_URL=https://<project-ref>.supabase.co
SUPABASE_ANON_KEY=<supabase-legacy-anon-jwt>
```

Jalankan server pengembangan Laravel:

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

---

## Build Statis & Deploy Vercel

Gunakan [`scripts/build-static.php`](scripts/build-static.php) untuk membangun folder `dist/` yang akan diunggah ke Vercel Edge CDN (dikontrol oleh [`vercel.json`](vercel.json) dan [`.vercelignore`](.vercelignore)):

```bash
APP_URL=https://xar.biz.id php scripts/build-static.php
vercel --prod --yes
```

<details>
<summary><b>Struktur Direktori Proyek</b></summary>

```text
dunia-website/
├── config/dunia.php              # Pusat data paket, 44 portofolio, FAQ, testimoni, blog, SEO, kontak, & config Supabase
├── docs/preview-home.png         # Screenshot pratinjau beranda live untuk README
├── public/
│   ├── css/dunia.css             # Stylesheet utama, slider hero, galeri filter, & kartu ulasan
│   ├── js/dunia.js               # Interaksi UI + window.DuniaSB (sinkron paket & testimoni live)
│   └── images/                   # Logo, OG, 9 ikon teknologi SVG, & 40 file .webp portofolio (desktop + phone_shots)
├── resources/views/
│   ├── layouts/app.blade.php     # Layout utama, JSON-LD SEO, meta Supabase, navbar & footer
│   ├── home.blade.php            # Beranda utama
│   ├── tentang.blade.php         # Profil, visi, misi berikon SVG, & teknologi
│   ├── layanan-paket.blade.php   # Layanan & pencari paket
│   ├── portofolio.blade.php      # Galeri 44 portofolio + filter interaktif
│   ├── cara-order.blade.php      # Panduan pemesanan 4 langkah
│   ├── blog.blade.php            # Indeks artikel
│   ├── blog-show.blade.php       # Detail artikel
│   ├── kontak.blade.php          # Form WhatsApp & Email + Google Maps
│   └── partials/                 # Komponen mock card, packages, services, steps, tech
├── routes/web.php                # Definisi rute web, sitemap.xml, & robots.txt
├── scripts/build-static.php      # Generator static export Laravel -> dist/
├── supabase/schema.sql           # DDL PostgreSQL, dw_role(), kebijakan RLS, & dw_health()
├── vercel.json                   # Konfigurasi cleanUrls & redirects 308
└── .vercelignore                 # Mengecualikan vendor/env/database saat upload ke Vercel
```

</details>

---

## Kontak & Informasi Usaha

| Kanal | Detail |
|---|---|
| **Website Live** | https://xar.biz.id |
| **WhatsApp** | +62 878-1065-6600 |
| **Instagram** | `@duniawebsite.official` |
| **Email** | `duniawebsite02@gmail.com` |
| **Alamat Kantor** | Jln. Ngadinegaran MJ III No. 144, Mantrijeron, Kota Yogyakarta, DIY 55143 |
