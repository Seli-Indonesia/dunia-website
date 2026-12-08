<?php

// Semua data paket & kontak ada di sini. Ubah harga/fitur cukup di file ini.
return [
    'brand' => 'Dunia Website',
    'wa'    => '6287810656600', // +62 878-1065-6600

    'packages' => [
        ['name' => 'Landing', 'price' => 100000, 'desc' => 'Satu halaman untuk satu tujuan.',
         'features' => ['1 halaman', 'Domain tidak termasuk', 'Tampil rapi di HP']],
        ['name' => 'Company', 'price' => 500000, 'desc' => 'Satu halaman lengkap dengan domain.',
         'features' => ['1 halaman', 'Domain termasuk', 'Tampil rapi di HP']],
        ['name' => 'Medium', 'price' => 1500000, 'desc' => 'Isi website bisa Anda ubah sendiri.', 'popular' => true,
         'features' => ['5 halaman bebas', 'Domain termasuk', 'Panel admin']],
        ['name' => 'Premium', 'price' => 3500000, 'desc' => 'Mulai berjualan online.',
         'features' => ['Semua fitur Medium', 'Online shop']],
        ['name' => 'Pro', 'price' => 5000000, 'desc' => 'Toko online dengan pembayaran otomatis.',
         'features' => ['Semua fitur Premium', 'Payment gateway Midtrans', 'Integrasi pengiriman', 'Live chat']],
    ],

    // Contoh desain. Ganti dengan proyek asli klien begitu ada.
    // Screenshot tampilan HP untuk layar HP di bagian atas beranda
    'phone_shots' => [
        'images/portofolio/m-rumah-bunda.webp',
        'images/portofolio/m-arta-dental.webp',
        'images/portofolio/m-minimalis-id.webp',
    ],
    'portfolio_categories' => [
        'landing' => 'Landing',
        'company' => 'Company',
        'medium' => 'Medium',
        'premium' => 'Premium',
        'pro' => 'Pro',
    ],
    'portfolio' => [
        ['title' => 'PULSE Fitness Club', 'cat' => 'company', 'url' => 'https://fitness-club-green.vercel.app', 'img' => 'images/portofolio/pulse-fitness-club.webp'],
        ['title' => 'IRONWORKS Gym Center', 'cat' => 'company', 'url' => 'https://gym-center-wheat.vercel.app', 'img' => 'images/portofolio/ironworks-gym-center.webp'],
        ['title' => 'Coach Dedi', 'cat' => 'company', 'url' => 'https://personal-trainer-ivory-two.vercel.app', 'img' => 'images/portofolio/coach-dedi.webp'],
        ['title' => 'Lumière Pilates Studio', 'cat' => 'company', 'url' => 'https://studio-pilates-sepia.vercel.app', 'img' => 'images/portofolio/lumiere-pilates.webp'],
        ['title' => 'Shanti Yoga', 'cat' => 'company', 'url' => 'https://studio-yoga-wine.vercel.app', 'img' => 'images/portofolio/shanti-yoga.webp'],
        ['title' => 'Arta Dental Studio', 'cat' => 'company', 'url' => 'https://klinikgigi-nine.vercel.app', 'img' => 'images/portofolio/arta-dental-studio.webp'],
        ['title' => 'Rumah Bunda', 'cat' => 'company', 'url' => 'https://rumah-bunda-pusat-kesehatan.vercel.app', 'img' => 'images/portofolio/rumah-bunda.webp'],
        ['title' => 'Atelier Kubus', 'cat' => 'medium', 'url' => 'https://1-studio-arsitektur-1.vercel.app', 'img' => 'images/portofolio/atelier-kubus.webp'],
        ['title' => 'Rumah Lembut', 'cat' => 'medium', 'url' => 'https://2-desain-interior-1.vercel.app', 'img' => 'images/portofolio/rumah-lembut.webp'],
        ['title' => 'Taman Lestari', 'cat' => 'medium', 'url' => 'https://3-landscape-architecture-roan.vercel.app', 'img' => 'images/portofolio/taman-lestari.webp'],
        ['title' => 'Pradana & Partners', 'cat' => 'medium', 'url' => 'https://4-konsultan-arsitektur-1.vercel.app', 'img' => 'images/portofolio/pradana-partners.webp'],
        ['title' => 'minimalis.id', 'cat' => 'medium', 'url' => 'https://5-desain-rumah-minimalis-indol.vercel.app', 'img' => 'images/portofolio/minimalis-id.webp'],
        ['title' => 'Kinetix', 'cat' => 'medium', 'url' => 'https://01-kinetix.vercel.app', 'img' => 'images/portofolio/kinetix.webp'],
        ['title' => 'KasBuku', 'cat' => 'medium', 'url' => 'https://02-kasbuku.vercel.app', 'img' => 'images/portofolio/kasbuku.webp'],
        ['title' => 'RuangKerja', 'cat' => 'medium', 'url' => 'https://03-ruangkerja.vercel.app', 'img' => 'images/portofolio/ruangkerja.webp'],
        ['title' => 'Sorot', 'cat' => 'medium', 'url' => 'https://04-sorot.vercel.app', 'img' => 'images/portofolio/sorot.webp'],
        ['title' => 'LacakPro', 'cat' => 'medium', 'url' => 'https://05-lacakpro.vercel.app/demo', 'img' => 'images/portofolio/lacakpro.webp'],
        ['title' => 'Karya Bumi Konstruksi', 'cat' => 'company', 'url' => 'https://1-kontraktor-bangunan.vercel.app', 'img' => 'images/portofolio/karya-bumi.webp'],
        ['title' => 'Nusantara Marga', 'cat' => 'company', 'url' => 'https://2-infrastruktur.vercel.app', 'img' => 'images/portofolio/nusantara-marga.webp'],
        ['title' => 'Rumahku Baru', 'cat' => 'company', 'url' => 'https://3-jasa-renovasi.vercel.app', 'img' => 'images/portofolio/rumahku-baru.webp'],
        ['title' => 'Dalam Studio', 'cat' => 'company', 'url' => 'https://4-kontraktor-interior.vercel.app', 'img' => 'images/portofolio/dalam-studio.webp'],
        ['title' => 'Menara Utama', 'cat' => 'company', 'url' => 'https://5-konstruksi-komersial.vercel.app', 'img' => 'images/portofolio/menara-utama.webp'],
        ['title' => 'Kencana Dining', 'cat' => 'company', 'url' => 'https://kencana-dining.vercel.app', 'img' => 'images/portofolio/kencana-dining.webp'],
        ['title' => 'Kala Roastery', 'cat' => 'company', 'url' => 'https://kala-roastery-cyan.vercel.app', 'img' => 'images/portofolio/kala-roastery.webp'],
        ['title' => 'Crumb & Co', 'cat' => 'premium', 'url' => 'https://crumb-and-co-sable.vercel.app', 'img' => 'images/portofolio/crumb-and-co.webp'],
        ['title' => 'Kuroi Ramen', 'cat' => 'premium', 'url' => 'https://kuroi-ramen.vercel.app', 'img' => 'images/portofolio/kuroi-ramen.webp'],
        ['title' => 'Verdant Kitchen', 'cat' => 'medium', 'url' => 'https://verdant-kitchen-two.vercel.app', 'img' => 'images/portofolio/verdant-kitchen.webp'],
        ['title' => 'Kreasia', 'cat' => 'medium', 'url' => 'https://websubkategori1.vercel.app/', 'img' => 'images/portofolio/kreasia.webp'],
        ['title' => 'CodeCraft', 'cat' => 'medium', 'url' => 'https://websubkategori2.vercel.app', 'img' => 'images/portofolio/codecraft.webp'],
        ['title' => 'Nara Writing Hub', 'cat' => 'medium', 'url' => 'https://websubkategori3.vercel.app/', 'img' => 'images/portofolio/nara-writing-hub.webp'],
        ['title' => 'DevExpert', 'cat' => 'medium', 'url' => 'https://websubkategori4.vercel.app/', 'img' => 'images/portofolio/devexpert.webp'],
        ['title' => 'ProNet', 'cat' => 'medium', 'url' => 'https://websubkategori5.vercel.app/', 'img' => 'images/portofolio/pronet.webp'],
        ['title' => 'Guntur Geni Gym', 'cat' => 'pro', 'url' => 'https://galora.web.id', 'img' => 'images/portofolio/guntur-geni.webp'],
        ['title' => 'Vaygor Futsal', 'cat' => 'pro', 'url' => 'https://vaygor.page.gd', 'img' => 'images/portofolio/vaygor.webp'],
        ['title' => 'KyoFile', 'cat' => 'medium', 'url' => 'https://file.kyo.biz.id', 'img' => 'images/portofolio/kyofile.webp'],
        ['title' => 'WarungOnline', 'cat' => 'landing', 'url' => 'https://zumi.biz.id', 'img' => 'images/portofolio/warungonline.webp'],
        ['title' => 'AI Proyeka', 'cat' => 'landing', 'url' => 'https://neza.biz.id', 'img' => 'images/portofolio/ai-proyeka.webp'],
        ['title' => '9Router AI Gateway', 'cat' => 'landing', 'url' => 'https://router.kyo.biz.id', 'img' => 'images/portofolio/9router.webp'],
        ['title' => 'KYYOA AM Gateway', 'cat' => 'medium', 'url' => 'https://am.kyo.biz.id', 'img' => 'images/portofolio/kyyoa-am.webp'],
        ['title' => 'Kyyoa Reach', 'cat' => 'landing', 'url' => 'https://reach.kyo.biz.id', 'img' => 'images/portofolio/kyyoa-reach.webp'],
        ['title' => 'DLHub Downloader', 'cat' => 'landing', 'url' => 'https://dl.kyo.biz.id', 'img' => 'images/portofolio/dlhub.webp'],
        ['title' => 'Kyyoa Destroy', 'cat' => 'landing', 'url' => 'https://vul.web.id', 'img' => 'images/portofolio/kyyoa-destroy.webp'],
    ],


    'blog' => [
        ['title' => 'Kenapa usaha kecil perlu website?', 'text' => 'Pelanggan baru biasanya mencari di Google dulu sebelum menghubungi. Website membuat usaha Anda ditemukan, terlihat serius, dan bisa dihubungi kapan saja lewat satu tombol WhatsApp.'],
        ['title' => 'Landing page atau company profile?', 'text' => 'Landing page cocok untuk satu penawaran, misalnya promo atau satu jenis jasa. Company profile cocok bila Anda ingin memperkenalkan usaha secara menyeluruh.'],
        ['title' => 'Apa itu payment gateway?', 'text' => 'Payment gateway seperti Midtrans memungkinkan pembeli membayar lewat transfer, e-wallet, atau kartu langsung di website, dan pesanan tercatat otomatis tanpa konfirmasi manual.'],
    ],

    // SEO, iklan, dan pelacakan. Kosongkan (null) bila belum dipakai.
    'seo' => [
        'city'     => 'Yogyakarta',          // contoh: 'Yogyakarta'. Muncul di data bisnis Google.
        'area'     => 'Indonesia',   // area layanan
        'ga_id'    => null,          // Google Analytics: 'G-XXXXXXXXXX'
        'ads_id'   => null,          // Google Ads: 'AW-XXXXXXXXX'
        'pixel_id' => null,          // Meta Pixel: angka ID pixel
        'og_image' => null,          // URL gambar 1200x630 untuk pratinjau link
    ],

    // Redaksi & bukti ulasan klien (fallback SSR sebelum sinkronisasi Supabase)
    'testimonials' => [
        ['name' => 'Giga (Guntur Geni Gym)', 'role' => 'Fitness Center', 'proof_type' => 'tf', 'project_label' => 'Paket Pro - Web Gym + QR Check-in', 'project_url' => 'https://galora.web.id', 'review_date' => '2026', 'text' => 'Pembayaran fleksibel bisa dicicil, respon cepat, dan website Guntur Geni plus fitur absen QR & panel member langsung jalan.'],
        ['name' => 'Raka - Kala Roastery', 'role' => 'Kafe & Roastery', 'proof_type' => 'wa', 'project_label' => 'Paket Premium - Katalog & Order WA', 'project_url' => 'https://kala-roastery-cyan.vercel.app/', 'review_date' => 'Des 2026', 'text' => 'Cepat jadinya, menu kopi di HP enak dilihat dan tombol order langsung masuk WhatsApp.'],
        ['name' => 'Kencana Dining', 'role' => 'Restoran & Culinary', 'proof_type' => 'web', 'project_label' => 'Paket Premium - Reservasi Meja', 'project_url' => 'https://kencana-dining.vercel.app/', 'review_date' => 'Des 2026', 'text' => 'Halaman reservasi dan menu langsung live sesuai arahan brand kami. Klien makin percaya.'],
        ['name' => 'Riyan', 'role' => 'Personal Trainer', 'proof_type' => 'review', 'text' => 'Websitenya rapi dan enak dilihat, juga nyaman dibuka di HP. Prosesnya jelas dan hasilnya sesuai kebutuhan usaha saya.'],
        ['name' => 'Putra', 'role' => 'Rumah Sakit/Klinik', 'proof_type' => 'review', 'text' => 'Tampilannya profesional dan informasinya mudah dipahami pasien. Kami puas dengan hasil dan pelayanannya.'],
        ['name' => 'Alif', 'role' => 'Konstruksi', 'proof_type' => 'review', 'text' => 'Website jadi sesuai harapan, tampilannya meyakinkan untuk calon klien proyek. Komunikasinya enak dan responsif.'],
    ],
    'faq' => [
        ['q' => 'Berapa lama website selesai?', 'a' => 'Tergantung paket dan fitur. Perkiraan waktunya kami sampaikan setelah konsultasi.'],
        ['q' => 'Paket Landing belum termasuk domain?', 'a' => 'Benar. Domain termasuk mulai paket Company. Untuk Landing, domain bisa dipasang terpisah.'],
        ['q' => 'Bisakah saya mengubah isi website sendiri?', 'a' => 'Bisa lewat panel admin, tersedia mulai paket Medium.'],
        ['q' => 'Bisa naik paket nanti?', 'a' => 'Bisa. Website dikembangkan dari yang sudah ada, sehingga Anda cukup membayar selisih kebutuhan barunya.'],
    ],

    // Teknologi yang ditampilkan di beranda & Tentang Kami. Ubah/hapus sesuai yang benar-benar Anda pakai.
    // 'logo' = nama file di public/images/tech/ ; 'cat' = kategori filter.
    'tech' => [
        ['name' => 'Laravel',    'logo' => 'laravel.svg',    'cat' => 'Backend',  'note' => 'Framework PHP'],
        ['name' => 'PHP',        'logo' => 'php.svg',        'cat' => 'Backend',  'note' => 'Bahasa server'],
        ['name' => 'Node.js',    'logo' => 'nodejs.svg',     'cat' => 'Backend',  'note' => 'JavaScript runtime'],
        ['name' => 'MySQL',      'logo' => 'mysql.svg',      'cat' => 'Database', 'note' => 'Database'],
        ['name' => 'HTML',       'logo' => 'html5.svg',      'cat' => 'Frontend', 'note' => 'Struktur halaman'],
        ['name' => 'CSS',        'logo' => 'css3.svg',       'cat' => 'Frontend', 'note' => 'Tampilan'],
        ['name' => 'JavaScript', 'logo' => 'javascript.svg', 'cat' => 'Frontend', 'note' => 'Interaksi'],
        ['name' => 'Bootstrap',  'logo' => 'bootstrap.svg',  'cat' => 'Frontend', 'note' => 'UI framework'],
        ['name' => 'Git',        'logo' => 'git.svg',        'cat' => 'Tools',    'note' => 'Version control'],
    ],

    // Kontak & alamat (tampil di halaman Kontak, footer, dan data bisnis Google)
    'contact' => [
        'ig'      => 'duniawebsite.official',
        'email'   => 'duniawebsite02@gmail.com',
        'street'  => 'Jln. Ngadinegaran MJ III No. 144, Mantrijeron',
        'city'    => 'Kota Yogyakarta',
        'region'  => 'Daerah Istimewa Yogyakarta',
        'postal'  => '55143',
    ],
    'supabase' => [
        'url'      => env('SUPABASE_URL', ''),
        'anon_key' => env('SUPABASE_ANON_KEY', ''),
    ],
];
