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
    'portfolio' => [
        ['title' => 'Landing page jasa servis', 'type' => 'Landing'],
        ['title' => 'Company profile kontraktor', 'type' => 'Company'],
        ['title' => 'Toko aksesoris online', 'type' => 'Premium'],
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
];
