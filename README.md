# Website Campus Expo SMAN 1 Kandanghaur 2027

Pusat informasi Campus Expo SMA Negeri 1 Kandanghaur (Rabu–Kamis, 13–14 Januari 2027), tema **CAMPUSCAPE: Explore the Landscape of Your Future** dengan konsep *Secret Garden*. Siswa bisa melihat konsep acara, rundown dua hari, kampus yang hadir, alumni yang mewakilinya, dan membuat foto Instagram Story di fotobooth, langsung dari HP. Semua konten diubah lewat panel admin, tanpa menyentuh kode.

Tampilan disusun dengan skill UI UX Pro Max untuk audiens siswa SMA di HP: gaya *Neubrutalism* yang fun (garis tegas, bayangan keras, stiker miring) dengan hiasan bintang, bunga, dan daun, font **Fredoka** (judul) + **Nunito** (isi), dan tiga warna logo Campus Expo: hijau zaitun `#4B5425`, magenta `#C35077`, dan oranye `#F7921C` (plus pink muda `#FEB6C1`). Tidak ada animasi hiasan yang berjalan terus-menerus, jadi tetap ringan di HP kelas bawah.

## Fitur versi 1

Situs publik berbentuk **one page**: semua bagian ada di satu halaman dan menu di atas langsung menggulir ke bagiannya (menu yang sedang dibaca ikut ditandai). Daftar yang panjang (pengumuman, kampus, anggota, divisi, foto galeri) tampil satu baris yang digeser ke samping: di HP tinggal diusap, ada tombol panah kiri/kanan, dan daftar mengalir pelan sendiri (bolak-balik). Geser otomatis berhenti saat pengunjung menyentuh daftar (lanjut lagi 4 detik kemudian), mengarahkan mouse, atau menekan tombol jeda, dan mati kalau HP memakai mode "kurangi gerakan". Kecepatannya diatur lewat atribut `kecepatan` di komponen `<x-geser>` (piksel per detik, bawaan 70). Kampus dan anggota punya tombol "Lihat semua" untuk membuka semuanya sebagai grid. Tombol "kembali ke atas" muncul setelah pengunjung menggulir lebih dari satu layar. Bagian "Ikuti update Campus Expo" menampilkan Instagram dan TikTok panitia (diatur di admin → Pengaturan; yang dikosongkan otomatis disembunyikan), dan bagian lokasi memakai ilustrasi peta yang ringan sebelum peta Google dimuat. Panel admin tetap per halaman.

| Situs publik (tanpa login, satu halaman) | Panel admin (`/admin`) |
| --- | --- |
| Beranda: logo Campus Expo di "gerbang taman", tema CAMPUSCAPE, hitung mundur ke hari pertama. Selama hari H tampil "sedang berlangsung" (hari ke-1/ke-2), setelah hari terakhir diganti foto dokumentasi. | Dashboard dengan penanda data yang belum lengkap |
| Konsep acara: Secret Garden, lima keseruan (Campscape Goes to Class, Future Horizon, Campscape Booth, Seeds of Hope, Campscape Talks), dan tujuan acara | Jadwal per tanggal (rundown dua hari) |
| Jadwal: rundown dua hari dalam tab "Hari 1 / Hari 2" (otomatis membuka hari ini saat hari H), acara utama ditandai | Pengaturan: tanggal mulai dan selesai acara |
| Panitia: kartu khusus Project Officer dan Vice Project Officer, kartu sekretaris dan bendahara, lalu semua anggota dan divisi | Anggota boleh tanpa kampus ("Belum diketahui") |
| Fotobooth: 9 bingkai (5 untuk foto sendiri, 4 untuk ramean), kamera dengan hitung mundur dan aba-aba pose atau foto dari galeri, hasil 1080 × 1920 (9:16) untuk Instagram Story | |
| Pesan anonim (seperti NGL): pengunjung mengirim pertanyaan atau pesan tanpa nama, dengan tombol "Ide acak" | Pesan anonim: kotak masuk, tandai dibaca/penting, gambar Story 9:16 untuk menjawab di Instagram |
| Pengumuman: kartu digeser ke samping, isi lengkap terbuka di pop-up | Anggota: tambah, ubah, hapus, cari, filter, upload foto, tampil/sembunyi |
| Kampus: cari, filter jenis (PTN, PTS, Politeknik; kampus kedinasan seperti Poltek PU, Poltekkes, dan Poltekesos masuk Politeknik) dan provinsi tanpa memuat ulang halaman. Ketuk kartu untuk membuka detail di pop-up: profil, jurusan, jalur masuk, biaya, beasiswa, link resmi, alumni, tombol bagikan ke WhatsApp | Kampus dan jurusan |
| Anggota: cari, filter kampus dan divisi; kartu dengan ikon Instagram/LinkedIn (muncul hanya kalau diisi) | Divisi, Jadwal, Pengumuman (draf/terbit, sematkan), Galeri (upload banyak foto), FAQ |
| Divisi (tombol "Lihat anggota divisi" langsung menyaring daftar anggota), Jadwal, Galeri, FAQ, dan Lokasi SMAN 1 Kandanghaur (peta Google Maps + petunjuk arah) | Pengaturan acara dan Akun admin (khusus super admin) |

Pop-up punya alamat sendiri, jadi bisa dibagikan: `/#kampus/politeknik-negeri-indramayu` langsung membuka detail Polindra, `/#pengumuman/<slug>` membuka pengumumannya. Alamat lama seperti `/kampus`, `/kampus/<slug>`, `/anggota`, atau `/faq` otomatis dialihkan ke bagian yang sama di halaman utama, jadi link yang sudah tersebar tetap jalan.

### Hak akses dua role

| Hak akses | Super admin | Koordinator divisi |
| --- | --- | --- |
| Akun admin, pengaturan acara | Kelola | Tidak ada akses |
| Kampus dan jurusan | Tambah, ubah, hapus | Lihat saja |
| Divisi | Tambah, ubah, hapus | Ubah deskripsi divisinya sendiri |
| Anggota | Semua anggota | Hanya anggota divisinya |
| Jadwal, pengumuman, galeri, FAQ | Tambah, ubah, hapus | Tambah dan ubah |
| Pesan anonim | Baca, tandai, hapus, buka/tutup kotak pesan | Baca dan tandai |

## Teknologi

- Laravel 13 (PHP 8.3+), MySQL/MariaDB di hosting (SQLite boleh untuk lokal)
- Blade + Tailwind CSS 4 via Vite, font Fredoka dan Nunito di-host sendiri (tidak bergantung Google Fonts saat hari H)
- Fotobooth memakai `<canvas>` di browser pengunjung (`resources/js/fotobooth.js` dan `resources/js/fotobooth/`, ±12 KB gzip) yang baru diunduh saat fotobooth dibuka. Foto tidak pernah dikirim ke server.
- Foto dikecilkan dan dikompres ke WebP saat upload memakai ekstensi GD bawaan PHP
- Data halaman publik di-cache dan otomatis segar setiap kali admin mengubah data
- Animasi masuk dan animasi saat scrolling yang ringan, otomatis mati kalau HP pengunjung memakai mode "kurangi gerakan"
- Ringan di HP kelas bawah: geser otomatis memakai satu `requestAnimationFrame` yang berhenti total kalau tidak ada daftar yang terlihat, header tanpa efek blur, dan `public/.htaccess` mengompres HTML/CSS/JS (halaman ±384 KB jadi ±25 KB) serta menyimpan file build di cache browser

## Menjalankan di komputer sendiri

Butuh PHP 8.3+, Composer, dan Node.js 20+.

```bash
composer install
```

```bash
npm install
```

```bash
cp .env.example .env
```

```bash
php artisan key:generate
```

Isi `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env` untuk akun super admin pertama. Kalau `ADMIN_PASSWORD` dikosongkan, seeder membuat password acak dan menampilkannya sekali di terminal.

```bash
touch database/database.sqlite
```

```bash
php artisan migrate --seed
```

```bash
php artisan storage:link
```

```bash
npm run build
```

```bash
php artisan serve
```

Buka `http://localhost:8000` untuk situs dan `http://localhost:8000/admin` untuk panel admin.

### Data awal

`php artisan migrate --seed` mengisi:

- **Badan Pengurus Harian + 6 divisi, 31 kampus, dan 89 anggota** (`database/data/panitia.php`): Project Officer, Vice Project Officer, dua sekretaris, dua bendahara, lalu panitia dari dokumen "Pengumuman Panitia Pelaksana". Jurusan, angkatan, foto, Instagram, dan LinkedIn belum ada, jadi masih kosong dan ditandai di dashboard. Kampus Bendahara 2 belum diketahui, jadi dikosongkan.
- **Rundown kasar dua hari** (`database/data/rundown.php`): 20 acara hari Rabu dan 20 acara hari Kamis.
- Pengaturan acara, pengumuman susunan panitia, FAQ (`database/data/faq.php`), dan 2 album galeri berisi foto dummy.
- Akun super admin dari `.env`.

Jabatan menentukan kartu dan urutan di halaman Panitia: **Project Officer** dan **Vice Project Officer** mendapat kartu pimpinan, **Sekretaris …** dan **Bendahara …** kartu pengurus harian, lalu **Ketua Divisi** dan **Anggota**. Pilihan jabatan ini muncul sebagai saran saat mengetik di form anggota.

### Memperbarui website yang sudah terpasang

Setelah menarik kode terbaru (misalnya **Pull origin** di GitHub Desktop), jalankan:

```bash
npm install
php artisan migrate
npm run build
php artisan optimize:clear
```

Jangan lewatkan `npm run build`: folder `public/build` tidak ikut tersimpan di Git, jadi tanpa langkah ini tampilan baru memakai CSS dan JavaScript lama. Cirinya: warna sebagian kartu hilang, sudut kartu lancip, gambar tampil terlalu besar dan menimpa teks, atau fotobooth tidak jalan. Setelah build, muat ulang halaman dengan Ctrl+F5.

`php artisan migrate` juga membuat tabel `pesan_anonim` untuk fitur pesan anonim. Perintah ini menambahkan BPH, rundown dua hari, tanggal 13–14 Januari 2027, dan FAQ baru ke database yang sudah ada **tanpa menghapus** data yang sudah diisi panitia: anggota yang sudah ada tidak digandakan, rundown hanya diisi kalau jadwal masih kosong, dan jawaban FAQ atau deskripsi yang sudah diubah panitia tidak ditimpa.

### Foto dummy

Semua tempat gambar memakai ilustrasi dummy di `public/images/dummy/` sampai foto asli diunggah lewat panel admin:

| File | Dipakai di | Ukuran |
| --- | --- | --- |
| `foto-anggota.jpg` | Kartu anggota dan pimpinan | 600 × 600 |
| `logo-kampus.png` | Kartu dan detail kampus | 400 × 400 |
| `foto-galeri.jpg` | Galeri | 1200 × 900 |

### Logo dan gambar brand

Logo resmi dan gambar turunannya ada di `public/images/brand/`:

| File | Dipakai di |
| --- | --- |
| `logo-campus-expo.webp` / `.png` | Hero beranda / bingkai fotobooth |
| `logo-mark.webp` | Header dan footer (logo tanpa tulisan) |
| `pratinjau-link.jpg` (1200 × 630) | Pratinjau saat link dibagikan ke WhatsApp |
| `fotobooth-{bingkai}.webp` (9 file, 270 × 480) | Contoh tiap bingkai: kipas di bagian Fotobooth dan pilihan bingkai di jendela fotobooth. Foto di dalamnya ilustrasi, bukan foto orang |

Favicon ada di `public/favicon.ico` dan `public/apple-touch-icon.png`.

### Fotobooth

Tombol **Fotobooth** di header membuka jendela fotobooth (alamatnya `/#fotobooth/mulai`, bisa dibagikan atau dijadikan QR code di booth). Pengunjung memilih tab **Sendiri** atau **Ramean**, memilih bingkai, mengambil foto dengan kamera (hitung mundur 3 detik, dengan aba-aba pose untuk bingkai yang memotret beberapa kali) atau memilih dari galeri, lalu menyimpan hasil JPEG 1080 × 1920 piksel. Di HP yang mendukung, tombol **Bagikan** langsung membuka menu share (Instagram, WhatsApp). Tanggal, lokasi, dan akun Instagram di bingkai diambil dari Pengaturan acara.

| Bingkai | Untuk | Foto | Isian |
|---|---|---|---|
| Secret Garden | Sendiri | 1, dalam gerbang taman | – |
| Cover Majalah | Sendiri | 1, penuh satu layar | Nama, kampus impian |
| Future Pass | Sendiri | 1, tiket | Nama, kampus impian |
| Future Graduate | Sendiri | 1, dalam medali bertoga | Nama, jurusan impian |
| Seeds of Hope | Sendiri | 1, polaroid | Nama, harapan (sampai 90 huruf) |
| Photo Strip | Ramean | 3 berurutan | – |
| Kolase 4 Pose | Ramean | 4, tiap foto ada aba-aba gaya | Nama geng/kelas (boleh kosong) |
| Squad Goals | Ramean | 1 foto grup | Nama geng/kelas |
| Poster Film | Ramean | 1 foto grup, gaya poster bioskop | Nama geng/kelas |

Isian yang dikosongkan diganti tulisan bawaan (mis. "Si Paling Ambis" di Cover Majalah) atau garis titik-titik. Untuk bingkai dengan beberapa foto, pilih beberapa foto sekaligus dari galeri; kalau fotonya kurang, foto dipakai berulang.

**Menambah atau mengubah bingkai**: desainnya ada di `resources/js/fotobooth/bingkai.js` (alat gambarnya di `resources/js/fotobooth/gambar.js`). Bingkai baru juga harus didaftarkan di `$bingkai` pada `resources/views/publik/bagian/fotobooth.blade.php` dan diberi gambar contoh `public/images/brand/fotobooth-{nama}.webp` (270 × 480). Tes `test_fotobooth_punya_bingkai_sendiri_dan_ramean` memastikan ketiganya cocok.

Browser hanya mengizinkan kamera di situs **HTTPS** (atau `localhost`). Saat mencoba di Laragon lewat alamat seperti `http://campus-expo.test`, kamera tidak bisa dibuka, tapi **Pilih dari galeri** tetap jalan. Di hosting, aktifkan SSL supaya kamera berfungsi.

### Pesan anonim

Bagian **Pesan anonim** di halaman utama (alamatnya `/#pesan`, cocok ditaruh di bio Instagram) menerima pertanyaan, saran, atau pesan tanpa nama, mirip NGL. Pesannya masuk ke admin → **Pesan anonim**; jumlah pesan yang belum dibaca muncul di menu dan di dashboard.

- **Benar-benar anonim**: yang disimpan hanya isi pesan dan waktu kirim. Tidak ada nama, akun, alamat IP, atau info perangkat di database, jadi panitia pun tidak bisa tahu pengirimnya.
- **Anti spam**: satu pengunjung maksimal 5 pesan per 10 menit, pesan maksimal 500 huruf, dan ada kolom jebakan untuk bot. Kalau sedang banyak spam, super admin bisa menekan **Tutup kotak pesan**; formulir di website diganti tulisan "sedang istirahat" sampai dibuka lagi.
- **Menjawab di Instagram**: tombol **Gambar Story** membuat gambar 1080 × 1920 berisi pesan itu (gaya NGL, warna Campus Expo). Unggah ke Story, lalu tulis jawaban panitia di ruang kosong di bawah kartunya. Di HP gambarnya langsung bisa dibagikan, di laptop terunduh.
- Semua admin bisa membaca, menandai sudah dibaca, dan menandai penting. Menghapus pesan dan membuka/menutup kotak pesan hanya super admin.

### Batas upload foto 7 MB

Satu foto boleh sampai 7 MB (galeri maksimal 10 foto sekali unggah). Setelah diunggah, foto otomatis dikecilkan dan dikompres ke WebP, jadi yang tersimpan tetap kecil. Batas bawaan PHP biasanya hanya 2 MB, jadi project ini sudah menyertakan:

- `public/.htaccess` untuk Apache dengan modul PHP (misalnya **Laragon**), langsung berlaku tanpa pengaturan tambahan.
- `public/.user.ini` untuk hosting FastCGI/LiteSpeed (kebanyakan shared hosting). Perubahan bisa butuh sampai 5 menit untuk berlaku.

Kalau upload foto besar masih gagal, ubah langsung `php.ini` (di Laragon: menu **PHP → php.ini**; di cPanel: **Select PHP Version → Options** atau **MultiPHP INI Editor**) menjadi `upload_max_filesize = 8M`, `post_max_size = 80M`, `memory_limit = 512M`, lalu restart.

### Lokasi di Google Maps

Peta di beranda memakai isian **Lokasi di Google Maps** pada menu Pengaturan acara. Supaya titiknya tepat, isi dengan koordinat sekolah (di Google Maps, tekan lama titik SMAN 1 Kandanghaur lalu salin angkanya). Peta baru dimuat saat pengunjung mengetuk "Tampilkan peta interaktif", jadi beranda tetap ringan.

### Lupa email atau password admin

```bash
php artisan admin:reset-password
```

Perintah ini menampilkan email akun super admin, lalu membuat password baru (acak, 16 karakter) yang hanya ditampilkan sekali di terminal. Akun yang nonaktif ikut diaktifkan kembali. Untuk akun koordinator, tambahkan emailnya: `php artisan admin:reset-password email@koordinator`. Setelah login, ganti password lewat menu **Akun admin**.

## Pasang di shared hosting

1. Pastikan hosting menyediakan **PHP 8.3**, MySQL/MariaDB, ekstensi GD, dan SSL. Akses SSH/terminal sangat membantu.
2. Di komputer sendiri jalankan `npm run build` (hosting tidak perlu Node.js), lalu unggah seluruh folder project **kecuali** `node_modules` dan `.env`.
3. Arahkan document root domain ke folder `public/`. Kalau hosting tidak mengizinkan, pindahkan isi `public/` ke `public_html/` dan sesuaikan path di `public_html/index.php`.
4. Buat database MySQL, lalu salin `.env.example` menjadi `.env` dan isi:
   - `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain-kamu`
   - `DB_CONNECTION=mysql` dan detail database
   - `ADMIN_EMAIL` dan `ADMIN_PASSWORD`
5. Jalankan lewat SSH:

```bash
composer install --no-dev --optimize-autoloader
```

```bash
php artisan key:generate
```

```bash
php artisan migrate --seed --force
```

```bash
php artisan storage:link
```

```bash
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

6. Hapus `ADMIN_PASSWORD` dari `.env` setelah berhasil login, lalu jalankan ulang `php artisan config:cache`.
7. **Backup database** sebelum hari H dan setelah perubahan data besar (ekspor dari phpMyAdmin atau `mysqldump`).

Setiap kali mengubah file `.env` atau kode di server, jalankan ulang perintah cache pada langkah 5.

## Menjalankan tes

```bash
php artisan test
```

Tes memeriksa semua bagian di halaman one page, kartu Project Officer/Vice Project Officer dan urutan jabatan, rundown dua hari dalam tab, label tanggal, status hitung mundur/sedang berlangsung/dokumentasi, fotobooth (9 bingkai cocok antara halaman, skrip, dan gambar contoh), migration untuk website yang sudah terpasang, anggota tanpa kampus, pengalihan alamat lama, pop-up detail kampus, bagian lokasi, privasi (nomor HP tidak tampil, anggota tersembunyi tidak muncul), escape isi pengumuman, dua role dan batasannya, batas percobaan login, validasi Instagram/LinkedIn/foto (sampai 7 MB), kompres foto ke WebP, dan thumbnail galeri.

## Masih perlu diputuskan panitia

- Tanggal pasti hari H (sementara Rabu–Kamis, 13–14 Januari 2027) dan jam rundown final; keduanya bisa diubah di Pengaturan acara dan menu Jadwal
- Kampus Luna Apriliani (Bendahara 2)
- Nama lengkap "Tri Ayu Ningsih" (di gambar susunan BPH tertulis "Tri ayu Lestari")
- Koordinat SMAN 1 Kandanghaur untuk peta (sementara memakai pencarian nama sekolah)
- Logo kampus dan foto anggota
- Jurusan, angkatan, Instagram, dan LinkedIn tiap anggota (target lengkap H-7, 11 Januari 2027)
- Profil, jurusan, jalur masuk, biaya, dan beasiswa tiap kampus
- Kota dan provinsi "Universitas Muhammadiyah Indonesia" (nama sesuai dokumen panitia)
- Pemegang akun super admin, akun koordinator tiap divisi, serta nama domain dan paket hosting
