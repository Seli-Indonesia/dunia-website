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
  <img src="https://img.shields.io/badge/Portofolio-42%20Proyek%20Live-14B8A6?style=for-the-badge" alt="42 Portofolio">
</p>

<p>
  <a href="https://xar.biz.id">Buka Website Live</a> ·
  <a href="https://xar.biz.id/portofolio">Galeri 42 Portofolio</a> ·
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
      <br><sub><b>PULSE Fitness Club</b> · Paket Starter</sub>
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

- **Sumber Data Tunggal:** Seluruh konten 5 paket (termasuk info pengerjaan, revisi, domain, admin, & garansi), 53 portofolio terklasifikasi dalam 11 kategori bisnis, 13 logo payment gateway & metode pembayaran lokal, Cara Order 7 langkah, `phone_shots`, 6 FAQ, 15 artikel blog, SEO/GEO JSON-LD, dan testimoni carousel terpusat di [`config/dunia.php`](config/dunia.php).
- **Hero Slideshow & Showcase 5 Layanan:** Frame laptop dan ponsel di beranda memutar proyek portofolio nyata (`aspect-ratio: 16/10`, `object-cover object-top`), ditambah showcase 5 tab layanan lengkap (**Landing Page**, **Website Starter**, **Website Usaha**, **Online Shop**, **Toko Online Otomatis**) beserta modal **Live Preview** interaktif (`#dw-preview`).
- **Carousel 5 Paket + Payment Gateway:** Pencari kebutuhan + horizontal scroll-snap carousel 5 paket (`Prev`/`Next` & indikator) lengkap dengan detail operasional transparan serta grid 2 kolom (`2x2` + `4x3`) berisi 16 logo resmi lokal **Midtrans, Xendit, Duitku, Tripay, QRIS, Virtual Account (BCA, Mandiri, BNI, BRI, BSI), E-Wallet (GoPay, OVO, DANA, ShopeePay), dan Gerai Retail (Alfamart, Indomaret)**.
- **Cara Order 7 Langkah & Portofolio Filter Ganda:** Ringkasan grid 4x2 (7 langkah Cara Order + kartu CTA) di beranda, panduan lengkap 7 tahap di `/cara-order` dengan label *"Dari Anda"* & *"Yang Anda Dapat"*, serta `/portofolio` dengan filter utama **11 Kategori Bisnis** + dropdown sekunder **Kelas Paket** dan pagination kelipatan 3 (`9` kartu/halaman).
- **Form Kontak WhatsApp & Email (`/kontak`):** Pengunjung dapat langsung menghubungi Dunia Website lewat **WhatsApp** atau **Email**, dilengkapi informasi jam layanan & alamat kantor Mantrijeron Yogyakarta.
- **Testimoni & Bukti Proyek (`/#testimoni`):** Ringkasan rating rata-rata, filter kategori bukti (`Semua`, `Bukti TF`, `Chat WA`, `Web Jadi`), kartu seragam dengan grid foto `4:3`, tautan proyek, dan lightbox keyboard-accessible yang disinkronkan dari Supabase & bucket `dw-media`.
- **Static Export SEO & GEO-Ready:** Skrip [`scripts/build-static.php`](scripts/build-static.php) merender semua rute Laravel ke HTML statis berkecepatan CDN lengkap dengan `canonical`, Open Graph, Twitter Card, `LocalBusiness`/`ProfessionalService` + `OfferCatalog` + `FAQPage` + `BlogPosting` + `BreadcrumbList` JSON-LD, `sitemap.xml`, `robots.txt` (izin crawler AI), `llms.txt`, dan `pricing.md`.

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

| Paket | Harga | Layanan Utama & Estimasi | Serah Terima & Support |
|---|---|---|---|
| **Landing** | **Rp 100.000** | Setup web promo fokus konversi siap pakai · 1–2 hari kerja | 1x revisi minor · domain/hosting opsional · link siap pakai + WA · garansi bug 7 hari |
| **Starter** | **Rp 500.000** | Web profil bisnis resmi + aktivasi domain · 2-3 hari kerja | 2x revisi · gratis domain (`.com`/`.id`/`.my.id`) & hosting thn 1 · garansi 14 hari |
| **Medium** *(★ Paling Dipilih)* | **Rp 1.500.000** | Web bisnis dinamis + instalasi Panel Admin CMS · 4–6 hari kerja | 3x revisi · domain, hosting, SSL thn 1 · akses admin + panduan · garansi & support 30 hari |
| **Premium** | **Rp 3.500.000** | Medium + Katalog & Keranjang · 7–10 hari kerja | 3x revisi · manajemen produk & pesanan · training admin + garansi 30 hari |
| **Pro** | **Rp 5.000.000** | Premium + Payment Gateway, ongkir & Live Chat · 10–14 hari kerja | 4x revisi · Midtrans/Xendit/Duitku/Tripay · training operasional + support prioritas 60 hari |

---

## Galeri 42 Portofolio Live

Total **42 website proyek klien** (`public/images/portofolio/*.webp`) terbagi dalam 5 paket, plus **3 screenshot tampilan ponsel** (`phone_shots`) di hero beranda.

<details>
<summary><b>Landing (6)</b> · klik untuk lihat daftar</summary>

| Nama Proyek | Website Live | Thumbnail |
|---|---|---|
| Kala Roastery | https://kala-roastery-cyan.vercel.app | `public/images/portofolio/kala-roastery.webp` |
| AI Proyeka | https://neza.biz.id | `public/images/portofolio/ai-proyeka.webp` |
| 9Router AI Gateway | https://router.kyo.biz.id | `public/images/portofolio/9router.webp` |
| Kyyoa Reach | https://reach.kyo.biz.id | `public/images/portofolio/kyyoa-reach.webp` |
| DLHub Downloader | https://dl.kyo.biz.id | `public/images/portofolio/dlhub.webp` |
| Kyyoa Destroy | https://vul.web.id | `public/images/portofolio/kyyoa-destroy.webp` |

</details>

<details>
<summary><b>Starter (13)</b> · klik untuk lihat daftar</summary>

| Nama Proyek | Website Live | Thumbnail |
|---|---|---|
| PULSE Fitness Club | https://fitness-club-green.vercel.app | `public/images/portofolio/pulse-fitness-club.webp` |
| IRONWORKS Gym Center | https://gym-center-wheat.vercel.app | `public/images/portofolio/ironworks-gym-center.webp` |
| Coach Dedi | https://personal-trainer-ivory-two.vercel.app | `public/images/portofolio/coach-dedi.webp` |
| Lumiere Pilates Studio | https://studio-pilates-sepia.vercel.app | `public/images/portofolio/lumiere-pilates.webp` |
| Shanti Yoga | https://studio-yoga-wine.vercel.app | `public/images/portofolio/shanti-yoga.webp` |
| Arta Dental Studio | https://klinikgigi-nine.vercel.app | `public/images/portofolio/arta-dental-studio.webp` |
| Rumah Bunda | https://rumah-bunda-pusat-kesehatan.vercel.app | `public/images/portofolio/rumah-bunda.webp` |
| Karya Bumi Konstruksi | https://1-kontraktor-bangunan.vercel.app | `public/images/portofolio/karya-bumi.webp` |
| Nusantara Marga | https://2-infrastruktur.vercel.app | `public/images/portofolio/nusantara-marga.webp` |
| Rumahku Baru | https://3-jasa-renovasi.vercel.app | `public/images/portofolio/rumahku-baru.webp` |
| Dalam Studio | https://4-kontraktor-interior.vercel.app | `public/images/portofolio/dalam-studio.webp` |
| Menara Utama | https://5-konstruksi-komersial.vercel.app | `public/images/portofolio/menara-utama.webp` |
| Kencana Dining | https://kencana-dining.vercel.app | `public/images/portofolio/kencana-dining.webp` |

</details>

<details>
<summary><b>Medium (18)</b> · klik untuk lihat daftar</summary>

| Nama Proyek | Website Live | Thumbnail |
|---|---|---|
| Atelier Kubus | https://1-studio-arsitektur-1.vercel.app | `public/images/portofolio/atelier-kubus.webp` |
| Rumah Lembut | https://2-desain-interior-1.vercel.app | `public/images/portofolio/rumah-lembut.webp` |
| Taman Lestari | https://3-landscape-architecture-roan.vercel.app | `public/images/portofolio/taman-lestari.webp` |
| Pradana & Partners | https://4-konsultan-arsitektur-1.vercel.app | `public/images/portofolio/pradana-partners.webp` |
| minimalis.id | https://5-desain-rumah-minimalis-indol.vercel.app | `public/images/portofolio/minimalis-id.webp` |
| Kinetix | https://01-kinetix.vercel.app | `public/images/portofolio/kinetix.webp` |
| KasBuku | https://02-kasbuku.vercel.app | `public/images/portofolio/kasbuku.webp` |
| RuangKerja | https://03-ruangkerja.vercel.app | `public/images/portofolio/ruangkerja.webp` |
| Sorot | https://04-sorot.vercel.app | `public/images/portofolio/sorot.webp` |
| LacakPro | https://05-lacakpro.vercel.app/demo | `public/images/portofolio/lacakpro.webp` |
| Verdant Kitchen | https://verdant-kitchen-two.vercel.app | `public/images/portofolio/verdant-kitchen.webp` |
| Kreasia | https://websubkategori1.vercel.app/ | `public/images/portofolio/kreasia.webp` |
| CodeCraft | https://websubkategori2.vercel.app | `public/images/portofolio/codecraft.webp` |
| Nara Writing Hub | https://websubkategori3.vercel.app/ | `public/images/portofolio/nara-writing-hub.webp` |
| DevExpert | https://websubkategori4.vercel.app/ | `public/images/portofolio/devexpert.webp` |
| ProNet | https://websubkategori5.vercel.app/ | `public/images/portofolio/pronet.webp` |
| KyoFile | https://file.kyo.biz.id | `public/images/portofolio/kyofile.webp` |
| KYYOA AM Gateway | https://am.kyo.biz.id | `public/images/portofolio/kyyoa-am.webp` |

</details>

<details>
<summary><b>Premium (3)</b> · klik untuk lihat daftar</summary>

| Nama Proyek | Website Live | Thumbnail |
|---|---|---|
| Crumb & Co | https://crumb-and-co-sable.vercel.app | `public/images/portofolio/crumb-and-co.webp` |
| Kuroi Ramen | https://kuroi-ramen.vercel.app | `public/images/portofolio/kuroi-ramen.webp` |
| WarungOnline | https://zumi.biz.id | `public/images/portofolio/warungonline.webp` |

</details>

<details>
<summary><b>Pro (2)</b> · klik untuk lihat daftar</summary>

| Nama Proyek | Website Live | Thumbnail |
|---|---|---|
| Guntur Geni Gym | https://galora.web.id | `public/images/portofolio/guntur-geni.webp` |
| Vaygor Futsal | https://vaygor.page.gd | `public/images/portofolio/vaygor.webp` |

</details>

---

## Peta Rute & Konten

| Rute | Keterangan | Status / Redirect |
|---|---|---|
| `/` | Beranda lengkap: hero, metrik, 5 layanan showcase, carousel 5 paket + payment gateway, teknologi, alur 5 tahap, portofolio, testimoni, FAQ chevron, ringkasan GEO | `200 OK` |
| `/tentang-kami` | Profil Dunia Website, standar pengerjaan kode rapi, transparansi domain/biaya, jam support, visi & misi | `200 OK` |
| `/layanan-paket` | 5 tab layanan + modal Live Preview, pencari paket, scroll-snap carousel 5 paket, payment gateway, FAQ | `200 OK` |
| `/portofolio` | Galeri 42 portofolio, filter 10 kategori bisnis + dropdown kelas paket, pagination `9` kartu/halaman | `200 OK` |
| `/cara-order` | Panduan super detail 7 langkah dalam Grid 2x4 (*Dari Anda* & *Yang Anda Dapat*) + CTA penutup | `200 OK` |
| `/blog` & `/blog/{slug}` | 15 artikel edukasi tepat 3/kategori (`Website UMKM`, `SEO & GEO`, `Toko Online`, `Strategi Bisnis`, `Panduan Teknis`) | `200 OK` |
| `/kontak` | Kontak WA/IG/Email, Google Maps embed, jam operasional, form kirim lewat WA & Email | `200 OK` |
| `/syarat-ketentuan`, `/kebijakan-privasi` | Halaman ringkas ketentuan layanan, kepemilikan domain, revisi & privasi | `200 OK` |
| `/layanan`, `/paket` | Rute kompatibilitas versi awal | `308 -> /layanan-paket` |
| `/testimoni` | Rute kompatibilitas versi awal | `308 -> /#testimoni` |
| `/sitemap.xml`, `/robots.txt`, `/llms.txt`, `/pricing.md` | Peta situs XML, izin crawler & AI search, dan ringkasan harga terstruktur GEO | `200 OK` |

---

## Backend Supabase & Keamanan RLS

Skema lengkap tersedia di [`supabase/schema.sql`](supabase/schema.sql) (PostgreSQL + RLS + fungsi `SECURITY DEFINER`):

| Objek | Peran | Kebijakan RLS |
|---|---|---|
| `public.dw_profiles` | Profil user admin (`role`: `admin`, `staff`, `viewer`) | User baca profil sendiri atau `dw_role() = 'admin'` |
| `public.dw_packages` | Master 5 paket harga | `anon` baca `active = true`; `admin` akses penuh |
| `public.dw_portfolio` | Master 53 proyek portofolio (katalog arsip / seed) | `anon` baca `active = true`; `admin` akses penuh |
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
├── config/dunia.php              # Pusat data paket, 53 portofolio, FAQ, testimoni, blog, SEO, kontak, & config Supabase
├── DESIGN.md                     # Spesifikasi arah desain, palet WCAG AA, tipografi, & liveliness dials
├── docs/preview-home.png         # Screenshot pratinjau beranda live untuk README
├── public/
│   ├── css/dunia.css             # Stylesheet utama: carousel scroll-snap, 16:9 frame, grid Cara Order 7 langkah, logo tiles & filter
│   ├── js/dunia.js               # Interaksi UI, Live Preview modal, filter ganda, pagination, & window.DuniaSB
│   └── images/                   # Logo, OG, ikon teknologi SVG, 16 logo payment lokal, cover WebP blog, & .webp portofolio (16:9 + phone_shots)
├── resources/views/
│   ├── layouts/app.blade.php     # Layout utama, JSON-LD SEO/GEO, Live Preview modal, meta Supabase, navbar & footer
│   ├── errors/404.blade.php      # Halaman error 404 bahasa Indonesia
│   ├── home.blade.php            # Beranda utama + ringkasan Cara Order 7 langkah + blok GEO
│   ├── tentang.blade.php         # Profil, standar kode, transparansi aset, jam operasional, visi & misi
│   ├── layanan-paket.blade.php   # 5 layanan showcase, pencari paket, carousel 5 paket & payment gateway
│   ├── portofolio.blade.php      # Galeri 53 portofolio + filter kategori bisnis, dropdown paket & pagination 9/hal
│   ├── cara-order.blade.php      # Panduan pemesanan Cara Order 7 langkah lengkap + checklist materi
│   ├── blog.blade.php            # Indeks 9 artikel + filter kategori & pagination
│   ├── blog-show.blade.php       # Detail artikel + BlogPosting JSON-LD
│   ├── kontak.blade.php          # Form WhatsApp & Email + jam layanan + Google Maps
│   └── partials/                 # Komponen mock card, packages, showcase, steps, tech
├── routes/web.php                # Definisi rute web, sitemap.xml, robots.txt, llms.txt, & pricing.md
├── scripts/build-static.php      # Generator static export Laravel -> dist/ (21 target)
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
