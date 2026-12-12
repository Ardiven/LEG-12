# True East

Website kuis interaktif **True East** (PHP + Tailwind CDN + JavaScript + MySQL) dengan ilustrasi fantasi laut & bintang utara bergaya lukisan digital (*painterly*).

## Cara menjalankan
1. Import `database.sql` (via phpMyAdmin atau `mysql -u root -p < database.sql`).
2. Sesuaikan `config.php` (host, nama DB, user, password).
3. Jalankan: `php -S localhost:8000` lalu buka `http://localhost:8000`
   (atau taruh folder `true-east` di `htdocs` XAMPP / `www` Laragon).

## Daftar Aset (`assets/`)
- `assets/hero-bg.jpg` — Ilustrasi utama Hero bergaya lukisan fantasi (perahu kertas emas, jalur cahaya ke North Star, kapal layar, pusaran laut, dan tebing jamur bercahaya).
- `assets/kisah-mushrooms.png` — Vinyet dekorasi jamur bercahaya di bagian *Kisah Sang Pengelana*.
- `assets/kisah-whirlpool.png` — Vinyet dekorasi pusaran laut di bagian *Kisah Sang Pengelana*.
- `assets/quiz-mushrooms-left.png` — Vinyet dekorasi tebing jamur bercahaya sisi kiri bagian *Ujian Navigasi*.
- `assets/quiz-boat-star-right.png` — Vinyet dekorasi North Star & perahu kertas emas sisi kanan bagian *Ujian Navigasi*.
- `assets/frame-pilihan.png` — Ornamen kompas/astrolabe & bingkai kartu *Pilihan Ganda*.
- `assets/frame-scroll.png` — Bingkai gulungan perkamen *Isian Singkat*.
- `assets/poster-le12.jpg` — Poster popup setelah jawaban dikirim (ganti dengan poster LE 12 resmi).
