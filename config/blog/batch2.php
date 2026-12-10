<?php

return [
    // 6. Toko Online
    [
        'title'        => 'Integrasi Ongkos Kirim Otomatis dan Notifikasi Pesanan untuk Pengiriman Seluruh Indonesia',
        'cat'          => 'Toko Online',
        'date'         => '2026-12-02',
        'date_label'   => '02 Des 2026',
        'author'       => 'Tim Dunia Website',
        'read_time'    => '6 menit baca',
        'img'          => 'images/blog/integrasi-ongkos-kirim-otomatis-dan-notifikasi-pesanan-untuk-pengiriman-seluruh-indonesia.webp',
        'photo_credit' => 'Foto dokumentasi stok bebas royalti Pexels',
        'alt'          => 'Pelaku usaha mengemas paket kardus pengiriman pesanan toko online dengan lakban di meja operasional',
        'text'         => 'Pangkas risiko pembeli batal checkout akibat lambatnya balas tarif kurir manual. Pahami alur cek ongkir otomatis per kecamatan dan notifikasi status order di Paket Pro.',
        'takeaways'    => [
            'Menanyakan ongkos kirim secara manual di chat memutus momentum pembelian; perhitungan tarif otomatis di halaman checkout menjaga pembeli menyelesaikan transaksi saat itu juga.',
            'Akurasi berat produk dalam gram serta penetapan gudang asal per kota/kecamatan mencegah selisih ongkos kirim yang merugikan penjual.',
            'Penggabungan cek ongkir otomatis, payment gateway, dan notifikasi pesanan otomatis sudah menjadi satu kesatuan di Paket Pro Rp 5.000.000.',
            'Notifikasi status pesanan dari dibayar hingga nomor resi dikirim menurunkan beban chat "paket saya sudah sampai mana" kepada admin toko.',
        ],
        'lead'         => 'Banyak toko online UMKM di Instagram atau WhatsApp Business sebenarnya sudah memiliki produk menarik dan tingkat kunjungan harian yang tinggi, tetapi angka transaksi selesai tertahan di tahap terakhir: menghitung ongkos kirim. Setiap kali calon pembeli berasal dari luar kota, admin harus membuka aplikasi cek ongkir, mencari kecamatan tujuan, menanyakan perkiraan berat paket ke bagian gudang, lalu mengetik balasan manual. Jika balasan tertunda lima belas menit saja, antusiasme pembeli keburu dingin atau berpindah ke toko lain yang menampilkan total biaya secara instan.',
        'sections'     => [
            [
                'h'    => 'Mengapa Hitung Ongkir Otomatis Menentukan Angka Checkout Selesai',
                'p'    => 'Di pasar belanja online Indonesia, jarak antar kabupaten dalam satu provinsi saja dapat memiliki perbedaan tarif yang cukup terasa antar layanan reguler, kargo, maupun ekspres satu hari sampai. Pembeli masa kini terbiasa melihat angka total barang ditambah biaya pengiriman sebelum memutuskan metode pembayaran.',
                'p2'   => 'Ketika website toko online Anda menghitung ongkir secara otomatis hingga level kecamatan tujuan, pembeli memiliki kendali penuh memilih kurir yang paling sesuai dengan anggaran dan urgensi waktu pengiriman tanpa menunggu jam kerja admin.',
            ],
            [
                'h'     => 'Alur Checkout Terpadu dari Keranjang hingga Pengemasan Gudang',
                'p'     => 'Pada implementasi toko online otomatis di Paket Pro (Rp 5.000.000), modul pengiriman bekerja beriringan dengan keranjang belanja dan payment gateway.',
                'table' => [
                    'caption' => 'Urutan proses otomatis pada toko online terintegrasi ongkir dan notifikasi',
                    'headers' => ['Tahap Transaksi', 'Aksi Pembeli / Sistem', 'Data yang Diproses Otomatis'],
                    'rows'    => [
                        ['1. Pilih Produk', 'Menambah varian & jumlah barang ke keranjang', 'Total harga barang & akumulasi berat gram keseluruhan'],
                        ['2. Isi Alamat', 'Memilih provinsi, kota & kecamatan tujuan kirim', 'Menarik tarif real-time dari titik asal gudang toko'],
                        ['3. Pilih Kurir', 'Memilih layanan reguler, kilat, atau kargo', 'Menjumlahkan harga produk + ongkos kirim sebagai total bayar'],
                        ['4. Bayar Otomatis', 'Membayar lewat QRIS, VA bank, atau e-wallet', 'Mengubah status order lunas & mengirim notif ke admin/pembeli'],
                        ['5. Kirim & Lacak', 'Admin mengemas & menginput nomor resi pengiriman', 'Pembeli menerima notifikasi pembaruan status pengiriman'],
                    ],
                ],
            ],
            [
                'h'    => 'Memastikan Akurasi Berat Produk dan Kemasan agar Tidak Selisih Tarif',
                'p'    => 'Kendala teknis yang paling sering dialami toko online baru bukanlah kegagalan sistem, melainkan data berat produk yang diisi asal-asalan. Banyak penjual hanya memasukkan berat bersih makanan atau baju, padahal kardus pelapis, bubble wrap, serta botol kemasan ikut terhitung saat ditimbang di agen ekspedisi.',
                'sub'  => [
                    [
                        'h3' => 'Panduan menimbang berat kemasan standar toko',
                        'p'  => 'Lakukan penimbangan satu kali untuk setiap kategori ukuran kemasan sebelum mengunggah katalog agar margin keuntungan tetap terjaga.',
                        'list' => [
                            'Tambahkan toleransi berat kemasan sekitar 50 hingga 150 gram di setiap SKU produk tergantung pemakaian kardus atau plastik polymailer.',
                            'Untuk produk besar namun ringan (seperti kerupuk, bantal, atau kotak kado kosong), perhitungkan rumus volume dimensi agar tidak terkena selisih volume kurir.',
                            'Atur titik asal pengiriman secara tepat sesuai lokasi gudang utama, misalnya Mantrijeron, Kota Yogyakarta, atau kota tempat stok tersimpan.',
                        ],
                    ],
                ],
            ],
            [
                'h'    => 'Peran Notifikasi Pesanan Otomatis untuk Pembeli dan Tim Gudang',
                'p'    => 'Begitu pembayaran terkonfirmasi oleh Midtrans, Xendit, Duitku, atau Tripay, sistem segera mengirim tanda terima pesanan baru ke dashboard admin dan pemberitahuan transaksi berhasil kepada pembeli. Pembeli tidak perlu lagi bertanya apakah uang transfer mereka sudah masuk atau belum.',
                'case' => [
                    'title' => 'Simulasi Efisiensi Admin untuk Pengiriman Luar Pulau',
                    'body'  => 'Misalkan toko Anda melayani pembelian oleh-oleh kering, buku belajar seperti model WarungOnline, atau perlengkapan usaha ke kota-kota luar Jawa. Dengan tarif kecamatan otomatis serta status lunas instan, order yang masuk pukul 21.00 WIB otomatis masuk antrean kemas keesokan paginya saat toko mulai beroperasi tanpa bolak-balik chat di pagi hari.',
                ],
                'link' => [
                    'before' => 'Lihat contoh ekosistem fitur toko online otomatis beserta dukungan payment gateway lengkap di ',
                    'text'   => 'Halaman Layanan & Paket',
                    'path'   => '/layanan-paket',
                    'after'  => ' atau bandingkan terlebih dahulu dengan Paket Premium.',
                ],
            ],
            [
                'h'    => 'Mengatur Opsi Kurir Lokal dan Pengambilan di Toko (Pickup)',
                'p'    => 'Selain ekspedisi reguler antar kota seperti JNE, J&T, SiCepat, atau Pos Indonesia, bisnis kuliner maupun toko fisik di dalam kota sering membutuhkan opsi pengiriman lokal atau ambil langsung di tempat tanpa dikenai ongkos kurir eksternal. Dalam Paket Pro, alur checkout dapat dilengkapi pilihan ambil langsung di lokasi toko sehingga pelanggan sekitar kota tetap bisa membayar lebih dulu lewat website sebelum menjemput pesanan.',
                'link' => [
                    'before' => 'Ingin tahu bagaimana alur pengerjaan dari konsultasi hingga fitur checkout toko online Anda diuji? Cek ',
                    'text'   => 'Alur Cara Order Dunia Website',
                    'path'   => '/cara-order',
                    'after'  => ' sebelum memulai proyek.',
                ],
            ],
        ],
        'faq'          => [
            [
                'q' => 'Apakah cek ongkos kirim otomatis mendukung pengiriman sampai tingkat kecamatan?',
                'a' => 'Ya. Pemilihan tujuan pada Paket Pro disusun bertingkat mulai dari provinsi, kabupaten atau kota, hingga kecamatan agar tarif ekspedisi lebih presisi di seluruh wilayah Indonesia.',
            ],
            [
                'q' => 'Apakah saya bisa memilih ekspedisi tertentu saja yang tampil di halaman checkout?',
                'a' => 'Bisa. Saat setup toko online berlangsung, Anda menentukan kurir mana saja yang memang mudah dijangkau atau sering digunakan oleh tim gudang Anda sehingga daftar pilihannya tidak membingungkan pembeli.',
            ],
            [
                'q' => 'Apakah Paket Pro Rp 5.000.000 sudah termasuk bimbingan cara kelola pesanan dan ongkir?',
                'a' => 'Sudah termasuk. Paket Pro mencakup domain dan hosting tahun pertama, integrasi payment gateway lengkap, ongkir otomatis, Live Chat, training operasional admin, serta support prioritas 60 hari.',
            ],
        ],
        'cta'          => [
            'title'          => 'Ingin toko online Anda siap menerima order dari seluruh Indonesia secara otomatis?',
            'body'           => 'Diskusikan jenis produk, lokasi gudang pengiriman, dan pilihan kurir toko Anda dengan tim Dunia Website.',
            'primary_text'   => 'Konsultasi Paket Pro via WA',
            'primary_wa'     => 'Halo Dunia Website, saya mau konsultasi Paket Pro untuk toko online dengan cek ongkir otomatis dan payment gateway.',
            'secondary_text' => 'Bandingkan Paket Premium & Pro',
            'secondary_path' => '/layanan-paket',
        ],
    ],

    // 7. Website UMKM
    [
        'title'        => 'Kenapa UMKM Membutuhkan Website Sendiri di Samping Media Sosial',
        'cat'          => 'Website UMKM',
        'date'         => '2026-12-01',
        'date_label'   => '01 Des 2026',
        'author'       => 'Tim Dunia Website',
        'read_time'    => '6 menit baca',
        'img'          => 'images/blog/kenapa-umkm-membutuhkan-website-sendiri-di-samping-media-sosial.webp',
        'photo_credit' => 'Foto dokumentasi stok bebas royalti Pexels',
        'alt'          => 'Pemilik usaha kecil membaca catatan bisnis di meja kerja dilengkapi laptop di ruangan terang',
        'text'         => 'Media sosial sangat kuat untuk menjangkau audiens harian, namun website memberi rumah resmi yang stabil di Google, katalog rapi, dan kendali aset sepenuhnya.',
        'takeaways'    => [
            'Media sosial adalah etalase pinjaman dengan aturan algoritma yang terus berubah, sedangkan website dengan domain resmi adalah rumah digital yang Anda kendalikan penuh.',
            'Pelanggan serius, calon mitra B2B, hingga pasien klinik mencari ulasan, daftar tarif, dan keaslian usaha lewat pencarian Google sebelum mempercayakan transaksi.',
            'Dengan website terstruktur, calon pembeli dari iklan atau bio Instagram langsung menemukan katalog, jam buka, dan tombol WhatsApp tanpa menggulir puluhan postingan lama.',
            'Biaya memiliki website profesional kini sangat terjangkau bagi UMKM, mulai Paket Landing Rp 100.000 hingga Starter Rp 500.000 sudah termasuk domain dan hosting tahun pertama.',
        ],
        'lead'         => 'Pertanyaan yang paling sering diucapkan pelaku UMKM ketika diajak membangun website adalah, "Usaha saya sudah ramai di Instagram dan TikTok, apakah masih perlu website sendiri?" Pertanyaan tersebut wajar karena media sosial memang cepat mendatangkan interaksi awal tanpa biaya awal. Namun menyandarkan seluruh aktivitas jualan, katalog harga, dan arsip kepercayaan bisnis pada satu akun media sosial menyimpan risiko besar yang kerap baru disadari ketika akun mengalami pembatasan jangkauan, diretas, atau saat calon pembeli besar meminta profil resmi perusahaan.',
        'sections'     => [
            [
                'h'    => 'Ketergantungan Algoritma Media Sosial vs Stabilitas Alamat Web Sendiri',
                'p'    => 'Di platform media sosial, unggahan daftar menu lengkap atau katalog layanan bulan lalu sangat cepat tenggelam tertimbun konten harian baru. Calon pelanggan baru yang mampir ke profil Anda sering kali malas menggulir puluhan foto hanya untuk mencari tahu harga paket atau alamat kantor yang jelas.',
                'p2'   => 'Sebaliknya, website berfungsi layaknya ruang pamer yang tertata rapi selama dua puluh empat jam sehari. Menu navigasi memandu pengunjung langsung menuju layanan yang relevan, lengkap dengan tombol WhatsApp yang tinggal ditekan satu kali tanpa mengetik ulang nomor ponsel.',
                'table' => [
                    'caption' => 'Perbandingan peran media sosial dan website resmi untuk pertumbuhan usaha UMKM',
                    'headers' => ['Aspek Operasional', 'Akun Media Sosial', 'Website Resmi Bisnis'],
                    'rows'    => [
                        ['Kepemilikan Platform', 'Mengikuti kebijakan pihak platform setiap saat', 'Domain & data berada di bawah kendali bisnis Anda'],
                        ['Pencarian Informasi Lama', 'Informasi harga dan layanan tenggelam di feed', 'Menu, katalog & FAQ terstruktur mudah diakses kapan saja'],
                        ['Sumber Trafik Pencarian', 'Terbatas di dalam aplikasi media sosial', 'Terindeks di Google Search, Google Maps & AI Search (GEO)'],
                        ['Kesan Kredibilitas B2B', 'Terlihat sebagai penjual perorangan/kasual', 'Meningkatkan keyakinan instansi, mitra proyek & pasien baru'],
                    ],
                ],
            ],
            [
                'h'    => 'Sinergi Iklan, Bio Media Sosial, dan Halaman Konversi Website',
                'p'    => 'Website tidak menggantikan peran Instagram, TikTok, maupun WhatsApp Business. Justru sebaliknya, ketiga kanal tersebut paling efektif ketika disatukan sebagai corong penjualan yang jelas: media sosial bertugas menarik perhatian lewat konten singkat, lalu tautan di bio atau iklan diarahkan ke website resmi yang menampung detail lengkap beserta formulir atau tombol chat.',
                'sub'  => [
                    [
                        'h3' => 'Dampak kejelasan halaman tujuan terhadap biaya iklan',
                        'p'  => 'Ketika Anda memasang iklan berbayar di Meta Ads atau Google Ads, mengarahkan klik ke website yang memuat dengan cepat dan langsung menjawab isi iklan jauh lebih efisien dibanding membuat calon pembeli kebingungan mencari nomor admin di kolom komentar.',
                    ],
                ],
            ],
            [
                'h'    => 'Kesan Profesional di Mata Pelanggan Baru dan Klien Korporat',
                'p'    => 'Banyak klinik, layanan kontraktor, bengkel, maupun bisnis katering kehilangan proyek besar bukan karena kualitas produk kurang bagus, melainkan karena mitra pengadaan atau calon pasien memeriksa nama brand di Google dan tidak menemukan halaman resmi apa pun. Domain dengan nama merek sendiri (.com atau .id) serta email kontak resmi memberi sinyal keseriusan bahwa usaha Anda berdiri kokoh dan mudah dimintai pertanggungjawaban.',
                'case' => [
                    'title' => 'Pengalaman Nyata Klien Berbagai Sektor UMKM',
                    'body'  => 'Dalam praktik proyek Dunia Website mulai dari kafe seperti Kala Roastery, arena olahraga Guntur Geni Gym dan Vaygor Futsal, hingga bisnis kontraktor dan klinik, website langsung berperan sebagai kartu nama digital lengkap saat link-nya dibagikan ke calon pelanggan di WhatsApp.',
                ],
            ],
            [
                'h'    => 'Menjawab Keraguan Klasik: Mahal dan Susah Diurus',
                'p'    => 'Stigma bahwa membuat website harus menyiapkan dana belasan juta rupiah serta memiliki karyawan IT khusus sudah lama tidak relevan. Untuk tahap awal, UMKM dapat memilih Paket Landing (Rp 100.000) khusus satu penawaran promo atau Paket Starter (Rp 500.000) yang sudah mencakup domain (.com, .id, atau .my.id) dan hosting tahun pertama.',
                'p2'   => 'Jika usaha Anda rutin mengubah katalog dan promo, Paket Medium (Rp 1.500.000) sudah dilengkapi panel admin berbahasa Indonesia agar pemilik atau staf non-teknis dapat menyunting teks maupun foto sendiri kapan saja.',
                'link' => [
                    'before' => 'Tinjau seluruh pilihan paket dan contoh proyek lintas industri melalui ',
                    'text'   => 'Halaman Layanan & Paket',
                    'path'   => '/layanan-paket',
                    'after'  => ' untuk melihat kecocokan anggaran usaha Anda.',
                ],
            ],
            [
                'h'    => 'Tiga Langkah Memulai Website Tanpa Mengganggu Operasional Harian',
                'p'    => 'Anda tidak perlu menunggu seluruh materi promosi sempurna berbulan-bulan sebelum website diluncurkan. Mulailah dengan langkah terukur agar aset digital segera bekerja mendukung penjualan.',
                'list' => [
                    'Kumpulkan poin layanan utama, foto produk paling laris, jam buka, dan alamat Google Maps.',
                    'Diskusikan tujuan website bersama tim pengembang lewat WhatsApp untuk memilih desain referensi di portofolio.',
                    'Tayangkan versi awal dalam 1 sampai 6 hari kerja sesuai paket, lalu sematkan alamat website di profil Instagram, Google Maps, kemasan produk, dan status WhatsApp.',
                ],
                'link' => [
                    'before' => 'Lihat contoh tampilan desain website UMKM aktif pada ',
                    'text'   => 'Halaman Portofolio Dunia Website',
                    'path'   => '/portofolio',
                    'after'  => ' agar mendapat gambaran visual sebelum konsultasi.',
                ],
            ],
        ],
        'faq'          => [
            [
                'q' => 'Jika jumlah pengikut media sosial saya masih sedikit, apakah tetap bermanfaat membuat website?',
                'a' => 'Justru sangat membantu. Website menangkap calon pelanggan dari pencarian Google dan Google Maps yang sedang aktif membutuhkan produk atau jasa Anda saat ini juga, meskipun mereka belum pernah melihat akun media sosial Anda.',
            ],
            [
                'q' => 'Berapa modal awal paling hemat untuk UMKM yang ingin punya website sendiri?',
                'a' => 'Anda bisa mulai dari Paket Landing Rp 100.000 untuk penawaran spesifik, atau Paket Starter Rp 500.000 yang sudah menyertakan nama domain resmi (.com/.id/.my.id) dan hosting tahun pertama.',
            ],
            [
                'q' => 'Bagaimana kalau nanti usaha saya berkembang dan butuh fitur jualan otomatis?',
                'a' => 'Anda bisa menaikkan paket kapan saja ke Paket Medium (panel admin), Premium (katalog & keranjang), atau Pro (ongkir & payment gateway otomatis) tanpa perlu mengulang identitas brand dari nol.',
            ],
        ],
        'cta'          => [
            'title'          => 'Saatnya usaha Anda punya rumah digital resmi di Google',
            'body'           => 'Mulai dari Paket Landing Rp 100rb hingga Website Starter Rp 500rb berdomain resmi. Konsultasikan kebutuhan usaha Anda sekarang.',
            'primary_text'   => 'Konsultasi Website UMKM via WA',
            'primary_wa'     => 'Halo Dunia Website, saya pelaku UMKM dan ingin membuat website resmi usaha saya.',
            'secondary_text' => 'Lihat Daftar Paket Harga',
            'secondary_path' => '/layanan-paket',
        ],
    ],

    // 8. Panduan Teknis
    [
        'title'        => 'Panduan Mengelola Konten Website Sendiri lewat Panel Admin di Paket Medium',
        'cat'          => 'Panduan Teknis',
        'date'         => '2026-11-30',
        'date_label'   => '30 Nov 2026',
        'author'       => 'Tim Dunia Website',
        'read_time'    => '6 menit baca',
        'img'          => 'images/blog/panduan-mengelola-konten-website-sendiri-lewat-panel-admin-di-paket-medium.webp',
        'photo_credit' => 'Foto dokumentasi stok bebas royalti Pexels',
        'alt'          => 'Pengguna mengetik dan memperbarui konten halaman website lewat panel admin di layar laptop',
        'text'         => 'Tanpa menyentuh kode pemrograman, pelajari cara pemilik usaha atau admin toko mengedit layanan, tarif promo, foto produk, hingga artikel blog lewat panel admin.',
        'takeaways'    => [
            'Panel admin pada Paket Medium (Rp 1.500.000) dirancang memakai antarmuka berbahasa Indonesia yang akrab seperti mengisi formulir dokumen biasa.',
            'Staf non-teknis dapat mengganti harga, menonaktifkan promo lama, menambah foto proyek terbaru, dan menerbitkan artikel blog secara mandiri kapan saja.',
            'Setiap serah terima Paket Medium sudah disertai panduan pemakaian terstruktur dan garansi dukungan teknis selama 30 hari pasca-tayang.',
            'Kebiasaan menjaga ukuran foto ringan (< 200 KB) sebelum unggah menjaga kecepatan akses website tetap kencang dari waktu ke waktu.',
        ],
        'lead'         => 'Ketakutan terbesar banyak pemilik usaha setelah website selesai dibuat adalah merasa terkunci dan terus bergantung pada jasa developer setiap kali hanya ingin mengganti satu angka harga atau mengunggah foto produk musiman. Akibatnya, promo lebaran yang sudah berakhir dua bulan lalu masih terpampang di halaman depan, atau tarif paket terbaru belum sempat diperbarui. Paket Medium Rp 1.500.000 di Dunia Website memang hadir untuk menjawab kebutuhan kemandirian pengelolaan tersebut melalui panel admin yang praktis bagi pengguna non-IT.',
        'sections'     => [
            [
                'h'    => 'Mengenal Struktur Panel Admin yang Ramah Pengguna Awam',
                'p'    => 'Anda tidak perlu memahami bahasa kode HTML, CSS, atau database untuk mengubah isi website. Panel admin memisahkan tampilan desain yang sudah terkunci rapi dari data isi di dalamnya. Anda cukup login melalui URL rahasia menggunakan email dan kata sandi, lalu memilih menu bagian konten yang ingin disesuaikan.',
                'sub'  => [
                    [
                        'h3' => 'Empat bagian isi yang paling rutin diperbarui pemilik usaha',
                        'p'  => 'Menu di dalam panel admin disesuaikan dengan struktur website usaha Anda agar tidak penuh tombol membingungkan.',
                        'list' => [
                            'Bagian Promo & Banner Utama: mengubah judul penawaran bulanan, keterangan singkat, serta tanggal berlaku promo.',
                            'Daftar Layanan & Produk: menambah item baru, mengubah harga, menandai produk habis atau sedang diskon.',
                            'Galeri Portofolio / Hasil Proyek: mengunggah dokumentasi proyek terbaru agar calon klien melihat aktivitas usaha yang masih segar.',
                            'Artikel Blog & Pengumuman: menulis panduan bermanfaat atau pengumuman libur operasional untuk memperkuat SEO dan GEO.',
                        ],
                    ],
                ],
            ],
            [
                'h'     => 'Kapan Usaha Perlu Panel Admin vs Cukup Pengelolaan Statis',
                'p'     => 'Tidak semua bisnis membutuhkan panel admin di awal. Memahami frekuensi pembaruan konten di perusahaan Anda membantu memilih paket yang paling efisien secara anggaran.',
                'table' => [
                    'caption' => 'Panduan memilih kebutuhan pengelolaan mandiri antara Starter, Medium, dan Premium',
                    'headers' => ['Karakter Usaha', 'Frekuensi Perubahan Isi', 'Paket yang Disarankan'],
                    'rows'    => [
                        ['Satu penawaran promo iklan singkat', 'Hanya sesekali bila kampanye berganti', 'Paket Landing (Rp 100.000)'],
                        ['Profil bisnis tetap (kontraktor/jasa inti)', 'Perubahan jarang (setiap beberapa bulan)', 'Paket Starter (Rp 500.000)'],
                        ['Rutin update proyek, jadwal, promo atau artikel', 'Mingguan atau bulanan oleh staf internal', 'Paket Medium (Rp 1.500.000) + Panel Admin'],
                        ['Menjual banyak SKU & terima pesanan rutin', 'Stok & status pesanan berubah setiap hari', 'Paket Premium / Pro + Training Admin'],
                    ],
                ],
            ],
            [
                'h'    => 'Kebiasaan Baik Saat Mengedit Sendiri agar Website Tetap Cepat dan Rapi',
                'p'    => 'Sering kali website yang awalnya sangat cepat mendadak menjadi lambat beberapa bulan kemudian karena admin mengunggah foto asli jepretan kamera berkapasitas 5 MB sampai 8 MB langsung tanpa diperkecil. File foto terlalu besar membebani kuota paket data pengunjung di ponsel.',
                'list' => [
                    'Kompresi foto lebih dulu ke format WebP atau JPG lebar sekitar 1200 piksel agar ukuran tetap di bawah 150 KB tanpa mengurangi ketajaman di layar HP.',
                    'Isi kolom deskripsi singkat gambar (alt text) memakai kalimat wajar berbahasa Indonesia supaya foto mudah dikenali Google.',
                    'Jaga panjang judul kartu agar sejajar dengan kartu sebelahnya sehingga tata letak grid tetap seragam dan seimbang.',
                ],
                'case' => [
                    'title' => 'Pendampingan Serah Terima dari Dunia Website',
                    'body'  => 'Saat Paket Medium (4-6 hari kerja) rampung diuji, tim Dunia Website menyerahkan akses panel admin lengkap beserta panduan praktis langkah demi langkah. Bila Anda memesan Paket Premium atau Pro untuk toko online, sesi training admin tatap layar ikut disediakan agar staf Anda percaya diri mengelola pesanan harian.',
                ],
            ],
            [
                'h'    => 'Menjaga Keamanan Akses Login Panel Admin Bisnis Anda',
                'p'    => 'Setelah website beroperasi penuh, jaga keamanan panel admin dengan menggunakan kata sandi unik minimal dua belas karakter kombinasi huruf, angka, dan simbol. Hindari memakai kata sandi yang sama dengan akun email pribadi atau media sosial toko, serta segera perbarui kata sandi apabila ada perubahan staf admin yang memegang akses.',
                'link' => [
                    'before' => 'Ingin melihat perbedaan lengkap antara fitur Paket Medium, Premium, dan Pro? Kunjungi ',
                    'text'   => 'Halaman Layanan & Paket',
                    'path'   => '/layanan-paket',
                    'after'  => ' untuk meninjau daftar operasional masing-masing paket.',
                ],
            ],
            [
                'h'    => 'Dukungan Garansi dan Support 30 Hari Setelah Website Tayang',
                'p'    => 'Belajar sistem baru kadang memunculkan pertanyaan kecil saat praktik di minggu pertama. Karena itu Paket Medium sudah mengikutsertakan garansi perbaikan bug serta dukungan teknis selama 30 hari pasca-tayang pada jam kerja Senin - Jumat, 08.00 - 16.00 WIB, sehingga Anda selalu punya tempat bertanya saat staf internal membiasakan diri memperbarui isi website.',
                'link' => [
                    'before' => 'Jika masih ragu bagaimana proses pendampingan sejak hari pertama order, baca alur kerjanya di ',
                    'text'   => 'Halaman Cara Order',
                    'path'   => '/cara-order',
                    'after'  => ' sebelum menghubungi WhatsApp kami.',
                ],
            ],
        ],
        'faq'          => [
            [
                'q' => 'Apakah saya bisa mengedit isi website lewat HP atau harus dari laptop?',
                'a' => 'Panel admin bisa diakses lewat browser laptop maupun ponsel, namun untuk mengunggah beberapa foto atau merapikan teks panjang sangat disarankan menggunakan layar laptop agar lebih nyaman.',
            ],
            [
                'q' => 'Apakah Paket Starter Rp 500.000 sudah memiliki panel admin seperti Paket Medium?',
                'a' => 'Paket Starter Rp 500.000 dirancang untuk profil bisnis inti dengan domain dan hosting tahun pertama (2x revisi saat pembuatan), sedangkan fitur panel admin ubah isi sendiri tersedia mulai dari Paket Medium Rp 1.500.000.',
            ],
            [
                'q' => 'Bagaimana jika nanti staf saya tidak sengaja menghapus suatu konten?',
                'a' => 'Tim kami menyarankan selalu menyimpan salinan cadangan teks penting sebelum perubahan besar, dan pada masa garansi support Anda dapat menghubungi tim kami lewat WhatsApp di jam operasional untuk bantuan pengecekan.',
            ],
        ],
        'cta'          => [
            'title'          => 'Mau website usaha yang bebas diperbarui sendiri kapan saja?',
            'body'           => 'Paket Medium (Rp 1.500.000) hadir dengan panel admin, domain, hosting, SSL tahun pertama, 3x revisi, dan garansi support 30 hari.',
            'primary_text'   => 'Pesan Paket Medium via WA',
            'primary_wa'     => 'Halo Dunia Website, saya tertarik memesan Paket Medium Rp 1.500.000 yang ada panel adminnya.',
            'secondary_text' => 'Lihat Detail Paket Medium',
            'secondary_path' => '/layanan-paket',
        ],
    ],

    // 9. Website UMKM
    [
        'title'        => 'Perbedaan Landing Page dan Company Profile untuk Bisnis Baru',
        'cat'          => 'Website UMKM',
        'date'         => '2026-11-28',
        'date_label'   => '28 Nov 2026',
        'author'       => 'Tim Dunia Website',
        'read_time'    => '6 menit baca',
        'img'          => 'images/blog/perbedaan-landing-page-dan-company-profile-untuk-bisnis-baru.webp',
        'photo_credit' => 'Foto dokumentasi stok bebas royalti Pexels',
        'alt'          => 'Meja kerja modern dengan laptop, ponsel, dan kamera sebagai simbol materi profil perusahaan dan halaman promo',
        'text'         => 'Pahami perbedaan tujuan, struktur konten, dan efisiensi biaya antara Landing Page fokus kampanye Rp 100.000 vs website Company Profile Starter Rp 500.000.',
        'takeaways'    => [
            'Landing Page berfokus pada satu penawaran atau satu kampanye spesifik agar pengunjung langsung menekan tombol CTA tanpa terdistraksi menu lain.',
            'Website Company Profile (seperti Paket Starter Rp 500.000) mempresentasikan identitas perusahaan secara menyeluruh: profil bisnis, seluruh lini layanan, portofolio, lokasi, dan kontak resmi.',
            'Gunakan Landing Page saat mengetes iklan promo produk baru; pilih Company Profile atau Website Starter saat membangun kredibilitas jangka panjang di Google dan mitra B2B.',
            'Keduanya tetap dapat bertumbuh menuju Paket Medium, Premium, atau Pro sesuai penambahan kebutuhan bisnis Anda.',
        ],
        'lead'         => 'Pemilik bisnis yang baru merintis sering bimbang di persimpangan awal: cukup membuat Landing Page yang hemat, atau langsung membangun website Company Profile perusahaan lengkap? Kesalahan memilih format dapat membuat anggaran promosi kurang optimal. Jika Anda memasang iklan promo produk diskon tetapi mengarahkannya ke profil perusahaan yang terlalu umum, calon pembeli bisa kebingungan mencari tombol belinya. Sebaliknya, apabila perusahaan jasa konstruksi mengirim link promo satu produk ke direktur pengadaan proyek, profil bisnis terasa kurang berwibawa.',
        'sections'     => [
            [
                'h'    => 'Memahami Fungsi Inti Landing Page untuk Konversi Terfokus',
                'p'    => 'Landing Page adalah halaman web tunggal yang didesain khusus untuk melayani satu tujuan spesifik. Semua susunan judul, penjelasan manfaat, bukti ulasan, hingga tombol kontak diarahkan ke satu tindakan tunggal, misalnya daftar kelas trial, klaim promo servis bulan ini, atau pesan produk unggulan lewat WhatsApp.',
                'p2'   => 'Oleh karena fokus tersebut, Landing Page biasanya meminimalkan tautan keluar ke halaman-halaman lain yang dapat mengalihkan perhatian pengunjung iklan. Pada Paket Landing Rp 100.000 di Dunia Website, proses pengerjaan berlangsung cepat hanya 1-2 hari kerja dengan 1x revisi minor dan garansi bug 7 hari.',
            ],
            [
                'h'    => 'Memahami Fungsi Website Company Profile bagi Identitas Perusahaan',
                'p'    => 'Website Company Profile (tersedia mulai dari Paket Starter Rp 500.000 atau Paket Medium Rp 1.500.000 dengan panel admin) bertindak sebagai kantor pusat digital perusahaan di internet. Tujuannya bukan hanya mengejar klik iklan hari ini, melainkan meyakinkan calon klien jangka panjang bahwa usaha Anda resmi, kompeten, dan berpengalaman.',
                'p2'   => 'Di dalamnya tertata struktur profil usaha, seluruh daftar layanan atau katalog utama, galeri hasil karya atau portofolio, halaman Kontak beralamat lengkap beserta Google Maps, serta identitas domain resmi (.com, .id, atau .my.id) tahun pertama.',
            ],
            [
                'h'     => 'Tabel Perbandingan Landing Page vs Website Company Profile Starter',
                'p'     => 'Gunakan perbandingan konkret di bawah ini sebelum menentukan jenis website pertama untuk bisnis Anda.',
                'table' => [
                    'caption' => 'Perbandingan karakteristik Landing Page (Paket Landing) dan Company Profile (Paket Starter)',
                    'headers' => ['Parameter', 'Landing Page (Paket Landing Rp 100rb)', 'Company Profile (Paket Starter Rp 500rb)'],
                    'rows'    => [
                        ['Tujuan Utama', 'Satu kampanye promo, uji produk, atau penawaran jasa tunggal', 'Profil bisnis menyeluruh untuk klien, pasien & mitra'],
                        ['Struktur Navigasi', 'Ringkas fokus menuju satu CTA WhatsApp / formulir', 'Struktur profil lengkap dengan alur layanan, bukti & kontak'],
                        ['Domain & Hosting', 'Opsional (belum termasuk paket dasar)', 'Termasuk domain (.com/.id/.my.id) & hosting tahun ke-1'],
                        ['Waktu & Revisi', '1-2 hari kerja | 1x revisi minor | garansi bug 7 hari', '2-3 hari kerja | 2x revisi | garansi bug 14 hari'],
                    ],
                ],
            ],
            [
                'h'    => 'Contoh Skenario Praktis Memilih antara Keduanya',
                'p'    => 'Keputusan menjadi jauh lebih mudah ketika kita melihat situasi nyata jenis usaha yang dijalankan.',
                'sub'  => [
                    [
                        'h3' => 'Kapan memilih Paket Landing Rp 100.000?',
                        'p'  => 'Pilih Landing Page apabila Anda sedang menjalankan kondisi berikut ini.',
                        'list' => [
                            'Meluncurkan produk baru atau kelas pelatihan singkat yang dipromosikan lewat iklan Instagram/TikTok.',
                            'Menawarkan satu jasa spesifik seperti utilitas digital atau paket promo terbatas sebelum membangun situs besar.',
                            'Butuh tautan halaman resmi yang rapi di bio media sosial dalam waktu pengerjaan 1-2 hari kerja.',
                        ],
                    ],
                    [
                        'h3' => 'Kapan langsung mengambil Paket Starter Rp 500.000 atau Medium Rp 1.500.000?',
                        'p'  => 'Pilih profil bisnis berdomain resmi sejak hari pertama untuk situasi berikut.',
                        'list' => [
                            'Bisnis Anda berbentuk klinik kesehatan, restoran, bengkel, studio desain, sekolah, atau kontraktor dengan beberapa jenis layanan.',
                            'Sering mengirim proposal penawaran ke perusahaan atau instansi yang terbiasa mengecek alamat domain resmi (.com atau .id).',
                            'Ingin mulai membangun visibilitas jangka panjang di Google Search, Google Maps, serta AI Search (GEO).',
                        ],
                    ],
                ],
                'link' => [
                    'before' => 'Bandingkan proyek Landing Page dan Company Profile yang telah aktif di ',
                    'text'   => 'Halaman Portofolio Dunia Website',
                    'path'   => '/portofolio',
                    'after'  => ' menggunakan filter Paket Landing maupun Starter.',
                ],
            ],
            [
                'h'    => 'Bolehkah Memiliki Company Profile Sekaligus Halaman Landing Promo?',
                'p'    => 'Tentu saja boleh, dan kombinasi tersebut justru menjadi strategi agensi yang paling matang saat omzet bertumbuh. Company profile berdomain resmi menjaga reputasi utama usaha Anda di mesin pencari, sedangkan landing page khusus dipakai saat meluncurkan kampanye musiman agar performa iklannya terukur jernih.',
                'link' => [
                    'before' => 'Konsultasikan mana titik awal paling hemat bagi tahap usaha Anda saat ini lewat ',
                    'text'   => 'Daftar Paket Layanan Dunia Website',
                    'path'   => '/layanan-paket',
                    'after'  => ' sebelum memulai pemesanan.',
                ],
            ],
        ],
        'faq'          => [
            [
                'q' => 'Apakah Landing Page Rp 100.000 tampilannya tetap rapi di layar ponsel?',
                'a' => 'Tetap rapi dan responsif penuh di ponsel, tablet, maupun desktop. Ukuran tombol WhatsApp, keterbacaan huruf, serta tata letak antar blok dibuat khusus tanpa terpotong di layar HP.',
            ],
            [
                'q' => 'Jika sudah mengambil Paket Starter Rp 500.000, perlukah membeli domain sendiri lagi?',
                'a' => 'Tidak perlu. Biaya registrasi domain (.com, .id, atau .my.id) dan hosting untuk tahun pertama sudah termasuk di dalam harga Paket Starter Rp 500.000.',
            ],
            [
                'q' => 'Bagaimana kalau di tengah jalan saya ternyata butuh fitur edit isi sendiri?',
                'a' => 'Anda dapat berkonsultasi untuk meningkatkan paket ke Paket Medium Rp 1.500.000 yang sudah menyediakan panel admin berbahasa Indonesia dan garansi support 30 hari.',
            ],
        ],
        'cta'          => [
            'title'          => 'Masih menimbang antara Paket Landing atau Starter untuk bisnis baru Anda?',
            'body'           => 'Ceritakan model usaha dan tujuan website Anda lewat WhatsApp; tim kami bantu pilihkan opsi yang paling hemat dan tepat guna.',
            'primary_text'   => 'Tanya Rekomendasi Paket via WA',
            'primary_wa'     => 'Halo Dunia Website, saya ingin tanya kecocokan antara Paket Landing Rp 100rb dan Paket Starter Rp 500rb untuk usaha baru saya.',
            'secondary_text' => 'Buka Galeri Portofolio',
            'secondary_path' => '/portofolio',
        ],
    ],

    // 10. Strategi Bisnis
    [
        'title'        => 'Strategi Upgrade Website Bertahap dari Landing Rp100rb hingga Toko Online Otomatis',
        'cat'          => 'Strategi Bisnis',
        'date'         => '2026-11-26',
        'date_label'   => '26 Nov 2026',
        'author'       => 'Tim Dunia Website',
        'read_time'    => '6 menit baca',
        'img'          => 'images/blog/strategi-upgrade-website-bertahap-dari-landing-rp100rb-hingga-toko-online-otomatis.webp',
        'photo_credit' => 'Foto dokumentasi stok bebas royalti Pexels',
        'alt'          => 'Tim pemilik usaha berdiskusi merencanakan pertumbuhan bisnis bertahap mengelilingi laptop dan catatan kerja',
        'text'         => 'Anda tidak harus mengeluarkan investasi besar sekaligus di awal. Pelajari peta jalan memilih dan menaikkan level website mengikuti perkembangan omzet usaha.',
        'takeaways'    => [
            'Kesalahan umum pemilik bisnis rintisan adalah langsung memesan sistem toko online kompleks saat produk dan alur pasarnya belum tervalidasi.',
            'Strategi bertahap menjaga arus kas usaha tetap sehat sambil memastikan setiap fase pertumbuhan didukung fasilitas website yang pas.',
            'Jalur 5 paket Dunia Website (Landing Rp 100rb, Starter Rp 500rb, Medium Rp 1,5jt, Premium Rp 3,5jt, dan Pro Rp 5jt) dirancang saling terhubung untuk skema naik kelas.',
            'Setiap upgrade melanjutkan fondasi brand, domain, dan aset konten yang sudah ada tanpa membongkar ulang dari awal.',
        ],
        'lead'         => 'Banyak calon wirausaha berhenti melangkah membuat website karena merasa modal idealnya harus langsung jutaan rupiah demi meniru toko online besar. Padahal dalam praktik bisnis UMKM, membangun infrastruktur digital paling aman adalah menyesuaikannya dengan volume transaksi saat ini. Mengeluarkan dana besar sebelum produk benar-benar diuji di pasar hanya membuat anggaran promosi menipis, sementara menunda hadir secara online sampai produk sempurna justru membuang peluang pelanggan potensial setiap hari.',
        'sections'     => [
            [
                'h'    => 'Mengapa Pendekatan Bertahap Jauh Lebih Sehat untuk Arus Kas UMKM',
                'p'    => 'Pada fase awal rintisan, prioritas utama pemilik bisnis bukanlah otomasi canggih di balik layar, melainkan membuktikan bahwa orang mau membayar produk atau jasa yang ditawarkan. Kebutuhan website pada hari ke-1 sangat berbeda dibandingkan kebutuhan pada bulan ke-12 saat pesanan mencapai puluhan paket setiap hari.',
                'p2'   => 'Memilih paket sesuai fase pertumbuhan membuat anggaran modal tetap leluasa untuk belanja stok barang, perbaikan kualitas kemasan, serta uji coba materi promosi. Ketika omzet dan frekuensi order mulai padat, website cukup dinaikkan kelasnya.',
            ],
            [
                'h'     => 'Peta Jalan 5 Paket Dunia Website Mengikuti Siklus Omzet Usaha',
                'p'     => 'Berikut pemetaan konkret yang dapat Anda jadikan patokan sejak minggu pertama merintis hingga tahap otomasi toko penuh.',
                'table' => [
                    'caption' => 'Tahapan pemilihan paket website Dunia Website berdasarkan fase pertumbuhan bisnis',
                    'headers' => ['Fase Bisnis', 'Paket & Biaya', 'Fokus Operasional Utama'],
                    'rows'    => [
                        ['1. Uji Promo / Validasi Penawaran', 'Paket Landing (Rp 100.000)', 'Satu penawaran fokus, 1-2 hari kerja, arahkan klik ke chat WhatsApp'],
                        ['2. Bangun Identitas Resmi Pertama', 'Paket Starter (Rp 500.000)', 'Domain resmi (.com/.id/.my.id) + hosting tahun ke-1, profil lengkap'],
                        ['3. Aktif Update Konten & Artikel', 'Paket Medium (Rp 1.500.000)', 'Panel admin edit mandiri + garansi support 30 hari, paling dipilih UMKM'],
                        ['4. Katalog & Keranjang Banyak SKU', 'Paket Premium (Rp 3.500.000)', 'Katalog terstruktur + keranjang belanja + manajemen pesanan + training admin'],
                        ['5. Otomasi Penuh Seluruh Indonesia', 'Paket Pro (Rp 5.000.000)', 'Payment gateway + cek ongkir otomatis + Live Chat + support prioritas 60 hari'],
                    ],
                ],
                'link' => [
                    'before' => 'Tinjau perbandingan lengkap estimasi hari kerja, kuota revisi, dan garansi setiap kelas pada ',
                    'text'   => 'Halaman Layanan & Paket',
                    'path'   => '/layanan-paket',
                    'after'  => ' untuk mencocokkan posisi bisnis Anda saat ini.',
                ],
            ],
            [
                'h'    => 'Sinyal Operasional Bahwa Website Anda Sudah Saatnya Naik Paket',
                'p'    => 'Anda tidak perlu menebak-nebak kapan waktu tepat untuk naik tingkat dari satu paket ke paket berikutnya. Biasanya sinyal tersebut muncul langsung dari kerepotan tim internal sehari-hari.',
                'sub'  => [
                    [
                        'h3' => 'Indikator konkret naik ke Medium, Premium, atau Pro',
                        'p'  => 'Perhatikan beberapa tanda operasional berikut di bisnis Anda.',
                        'list' => [
                            'Saat Anda mulai sering mengirim pesan ke developer sekadar untuk mengubah harga paket, menambah portofolio proyek, atau jadwal klinik: saatnya pindah ke Paket Medium (Rp 1.500.000) agar bisa mengedit mandiri via panel admin.',
                            'Saat variasi produk melewati belasan hingga puluhan SKU dan pembeli sering kesulitan merekap pesanan varian di chat: saatnya beralih ke Paket Premium (Rp 3.500.000) berfitur katalog dan keranjang.',
                            'Saat admin kewalahan membalas chat tanya ongkos kirim luar kota dan mencocokkan bukti transfer satu per satu di luar jam kerja: saatnya mengaktifkan Paket Pro (Rp 5.000.000) atau add-on payment gateway.',
                        ],
                    ],
                ],
            ],
            [
                'h'    => 'Bagaimana Nasib Domain, Konten, dan Pengunjung Lama Saat Upgrade?',
                'p'    => 'Salah satu pertimbangan penting ketika naik paket adalah memastikan pengunjung lama dan indeks pencarian Google yang sudah terbentuk tidak terputus. Karena website di Dunia Website dibangun menggunakan kode terstruktur di domain atas nama Anda sendiri, struktur alamat URL utama, foto produk, teks profil usaha, hingga catatan kontak tetap dipertahankan dan dilanjutkan ke sistem baru.',
                'case' => [
                    'title' => 'Menambahkan Payment Gateway Tanpa Langsung Mengambil Paket Pro',
                    'body'  => 'Misalnya sebuah studio kelas kebugaran atau klinik memakai Paket Medium Rp 1.500.000, lalu ingin mulai menerima pembayaran DP reservasi via QRIS atau Virtual Account secara otomatis. Di Dunia Website, integrasi Payment Gateway (Midtrans, Xendit, Duitku, Tripay) bisa ditambahkan sebagai add-on ke paket berjalan tanpa memaksa Anda membangun ulang toko online ritel penuh.',
                ],
            ],
            [
                'h'    => 'Langkah Menyiapkan Ekosistem Website Agar Siap Berkembang Jangka Panjang',
                'p'    => 'Agar proses naik kelas di masa depan berlangsung mulus, jaga kerapian aset bisnis Anda sejak langkah pertama. Simpan salinan file logo beresolusi tinggi, catat akses login domain yang terdaftar atas nama Anda, dan biasakan menulis deskripsi layanan serta foto produk secara konsisten.',
                'link' => [
                    'before' => 'Lihat contoh beragam paket yang sudah aktif dari level Landing hingga Pro di ',
                    'text'   => 'Portofolio Klien Dunia Website',
                    'path'   => '/portofolio',
                    'after'  => ' atau jadwalkan diskusi awal bersama tim kami.',
                ],
            ],
        ],
        'faq'          => [
            [
                'q' => 'Apakah jika saya mulai dari Paket Landing Rp 100.000 lalu naik ke Starter Rp 500.000 prosesnya sulit?',
                'a' => 'Tidak sulit. Materi promo, foto, dan teks yang sudah disusun pada tahap Landing bisa langsung dikembangkan ke dalam struktur Website Starter dengan pendaftaran domain resmi atas nama usaha Anda.',
            ],
            [
                'q' => 'Jika sudah memakai Paket Medium Rp 1.500.000, apakah nanti bisa ditambah keranjang atau payment gateway?',
                'a' => 'Bisa kapan saja. Pengembangan katalog maupun add-on payment gateway dapat ditambahkan pada sistem yang sudah berjalan sesuai kesepakatan ruang lingkup fitur.',
            ],
            [
                'q' => 'Berapa lama rata-rata waktu pengerjaan bila melakukan upgrade fitur?',
                'a' => 'Durasi pengerjaan menyesuaikan jumlah modul yang ditambahkan, berkisar antara beberapa hari kerja hingga target estimasi paket tujuannya dan diinformasikan secara terbuka sebelum pengerjaan dimulai.',
            ],
        ],
        'cta'          => [
            'title'          => 'Mulai dari paket yang pas untuk hari ini, kembangkan seiring omzet bertumbuh',
            'body'           => 'Tim Dunia Website siap memetakan titik start paling masuk akal bagi usaha Anda pada jam konsultasi Senin - Jumat, 08.00 - 16.00 WIB.',
            'primary_text'   => 'Konsultasi Peta Website via WA',
            'primary_wa'     => 'Halo Dunia Website, saya mau konsultasi memilih paket awal yang bisa di-upgrade bertahap nanti.',
            'secondary_text' => 'Pelajari Alur Order',
            'secondary_path' => '/cara-order',
        ],
    ],
];
