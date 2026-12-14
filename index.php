<?php
session_start();
if (empty($_SESSION['csrf'])) {
  $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
$questions = require __DIR__ . '/questions.php';

function e(string $s): string
{
  return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="theme-color" content="#061124">
  <title>True East — Di mana arah sejatimu?</title>
  <meta name="description" content="Pelayaran True East: temukan arah sejatimu dan jawab 5 soal navigasi.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700;900&family=Cinzel:wght@500;600;700&family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            night: '#061124',
            abyss: '#081528',
            navy: '#0c203c',
            gold: '#e8c36a',
            goldbright: '#ffe082',
            parch: '#f3ead2'
          },
          fontFamily: {
            display: ['"Cinzel Decorative"', 'serif'],
            title: ['Cinzel', 'serif'],
            body: ['Lora', 'serif']
          }
        }
      }
    };
  </script>
  <link rel="stylesheet" href="assets/style.css">
</head>

<body class="bg-night text-parch font-body antialiased selection:bg-gold/30 selection:text-goldbright">

  <!-- NAVBAR -->
  <!-- <header class="fixed top-0 inset-x-0 z-40 bg-[#061124]/85 backdrop-blur-md border-b border-gold/25">
    <nav class="max-w-6xl mx-auto flex items-center justify-between px-4 sm:px-6 h-14" aria-label="Navigasi utama">
      <a href="#beranda" class="font-title font-bold tracking-[.18em] text-gold text-sm sm:text-base hover:text-goldbright transition">TRUE EAST</a>
      <div class="hidden md:flex items-center gap-7 text-sm text-parch/85">
        <a class="hover:text-gold transition" href="#beranda">Beranda</a>
        <a class="hover:text-gold transition" href="#kisah">Kisah</a>
        <a class="hover:text-gold transition" href="#soal">Misi &amp; Soal</a>
        <a class="hover:text-gold transition" href="#name">Daftar</a>
      </div>
      <a href="#soal" class="text-[11px] sm:text-xs font-title font-semibold tracking-[.14em] px-3.5 py-1.5 rounded border border-gold/60 bg-navy/70 text-gold hover:bg-gold hover:text-night transition">IKUTI PELAYARAN</a>
    </nav>
  </header> -->

  <main>
    <!-- HERO -->
    <section id="beranda" class="hero-section relative overflow-hidden bg-[#061124] md:h-[92svh] min-h-[35vh] sm:max-h-[840px]">
      <img src="assets/hero-bg.jpeg" alt="Perahu kertas kuning berlayar mengikuti jalur cahaya menuju North Star di tengah pusaran laut dan jamur bercahaya" class="hero-art">
      <div class="hero-vignette" aria-hidden="true"></div>

      <!-- Partikel bintang halus -->
      <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 1200 600" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
        <g id="stars"></g>
      </svg>

      <!-- Teks Hero (tanpa banner tanggal/tempat) -->
      <!-- <div class="relative z-10 text-center pt-24 sm:pt-28 px-4 max-w-4xl mx-auto">
        <div class="inline-flex items-center justify-center gap-2 sm:gap-4">
          <span class="hero-sparkle text-goldbright text-lg sm:text-2xl" aria-hidden="true">✦</span>
          <h1 class="font-display font-black text-[2.45rem] leading-none min-[380px]:text-5xl sm:text-7xl md:text-[5.25rem] tracking-wide sm:tracking-wider gold-text">TRUE EAST</h1>
          <span class="hero-sparkle text-goldbright text-lg sm:text-2xl" aria-hidden="true">✦</span>
        </div>
        <p class="mt-3 font-title font-bold tracking-[.22em] sm:tracking-[.32em] text-goldbright/95 text-xs min-[380px]:text-sm sm:text-base md:text-lg drop-shadow-[0_2px_10px_rgba(4,10,24,0.9)]">
          DI MANA ARAH SEJATIMU?
        </p>
      </div> -->

      <div class="absolute bottom-0 inset-x-0 h-28 bg-gradient-to-t from-[#081528] via-[#081528]/70 to-transparent pointer-events-none"></div>
    </section>

    <!-- BAGIAN 1: KISAH -->
    <section id="kisah" class="kisah-band relative px-4 py-16 sm:py-20 scroll-mt-14 overflow-hidden">
      <!-- Ornamen garis emas atas -->
      <div class="orn mb-10 sm:mb-12" aria-hidden="true"><span>✦</span></div>

      <!-- Ilustrasi samping kiri & kanan -->
      <img src="assets/kisah-mushrooms.png" alt="" aria-hidden="true" class="kisah-deco-left hidden md:block pointer-events-none select-none">
      <img src="assets/kisah-whirlpool.png" alt="" aria-hidden="true" class="kisah-deco-right hidden md:block pointer-events-none select-none">

      <div class="max-w-2xl mx-auto relative z-10">
        <!-- Ilustrasi jamur versi mobile -->
        <img src="assets/kisah-mushrooms.png" alt="" aria-hidden="true" class="md:hidden mx-auto mb-3 w-36 h-36 object-contain opacity-95">

        <h2 class="font-title font-bold text-2xl sm:text-[2rem] text-gold text-center leading-snug drop-shadow-[0_2px_12px_rgba(0,0,0,0.65)]">
          Kisah Sang Pengelana:<br>Jebakan di Lautan Luas
        </h2>

        <div class="mt-8 space-y-5 text-[16.5px] sm:text-[17.5px] leading-8 text-parch/95 story">
          <p>Di tengah samudera tak berujung, ribuan kapal berlayar mengikuti arus yang tampak menjanjikan. Godaan kenyamanan, kilau harta instan, dan gemerlap cahaya palsu menarik armada lain ke dalam pusaran air raksasa—sebuah jebakan mematikan yang tak mereka sadari hingga terlambat.</p>
          <p>Hanya mereka yang teguh menatap North Star, mengemudikan kapal kuningnya menembus badai tanpa goyah oleh jamur-jamur beracun yang memesona di tebing karang, yang akan menemukan True East. Bersiaplah, karena pelayaran sejatimu baru saja dimulai.</p>
        </div>
      </div>

      <!-- Ornamen garis emas bawah -->
      <div class="orn mt-12 sm:mt-14 mb-0" aria-hidden="true"><span>✦</span></div>
    </section>

    <!-- BAGIAN 2: SOAL -->
    <section id="soal" class="soal-section relative px-4 pb-24 pt-10 sm:pt-12 scroll-mt-14 overflow-hidden">
      <!-- Dekorasi samping kiri (jamur bercahaya saja, tanpa kapal/pusaran di kiri bawah) & kanan (bintang + jalur emas + perahu kertas) -->
      <img src="assets/quiz-mushrooms-left.jpeg" alt="" aria-hidden="true" class="soal-deco-left hidden lg:block pointer-events-none select-none">
      <img src="assets/quiz-boat-star-right.jpeg" alt="" aria-hidden="true" class="soal-deco-right gambar-fade hidden lg:block pointer-events-none select-none">

      <div class="max-w-2xl mx-auto relative z-10">
        <h2 class="font-title font-bold text-xl min-[380px]:text-2xl sm:text-[1.9rem] text-gold text-center tracking-wide drop-shadow-[0_2px_12px_rgba(0,0,0,0.65)]">
          UJIAN NAVIGASI: 5 SOAL PELAYARAN
        </h2>
        <p class="mt-2 text-center text-sm sm:text-base text-parch/80">Selesaikan misi untuk membuktikan arah sejatimu</p>

        <form id="quiz" class="mt-10 space-y-9" novalidate autocomplete="off">
          <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
          <!-- honeypot -->
          <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

          <!-- Identitas Pelaut -->
          <!-- <div class="reveal card-fantasy-dark">
            <div class="card-badge" aria-hidden="true">Identitas Pelaut</div>
            <label for="name" class="block font-semibold text-base sm:text-[17px] text-parch mb-3">Siapa namamu?</label>
            <input id="name" name="name" type="text" maxlength="80" required placeholder="Tulis namamu di sini..."
              class="w-full rounded-lg bg-[#071326]/90 border border-gold/45 px-4 py-3 text-parch placeholder-parch/45 focus:outline-none focus:border-goldbright focus:ring-2 focus:ring-gold/40 transition">
            <p class="err" data-err="name"></p>
          </div> -->

          <?php foreach ($questions as $no => $q): ?>
            <fieldset class="reveal" data-q="q<?= $no ?>">
              <?php if ($q['type'] === 'mc'): ?>
                <div class="card-pilihan-frame">
                  <img src="assets/frame-pilihan.png" alt="" aria-hidden="true" class="pilihan-bg-art hidden sm:block">
                  <div class="pilihan-mobile-banner sm:hidden" aria-hidden="true">PILIHAN GANDA</div>
                  <div class="pilihan-content">
                    <legend class="pilihan-q-title"><?= $no ?>. <?= e($q['text']) ?></legend>
                    <div class="pilihan-options" role="radiogroup" aria-label="Pilihan jawaban soal <?= $no ?>">
                      <?php foreach ($q['options'] as $key => $label): ?>
                        <label class="pilihan-row">
                          <input type="radio" name="q<?= $no ?>" value="<?= e($key) ?>" class="sr-only" required>
                          <span class="pilihan-key" aria-hidden="true"><?= strtoupper(e($key)) ?>.</span>
                          <span class="pilihan-text"><?= e($label) ?></span>
                        </label>
                      <?php endforeach; ?>
                    </div>
                  </div>
                </div>
              <?php else: ?>
                <div class="card-scroll-frame">
                  <img src="assets/frame-scroll.png" alt="" aria-hidden="true" class="scroll-bg-art">
                  <div class="scroll-content">
                    <legend class="scroll-q-title"><?= $no ?>. <?= e($q['text']) ?></legend>
                    <div class="scroll-input-wrap">
                      <textarea name="q<?= $no ?>" rows="2" maxlength="300" required aria-label="Jawaban soal <?= $no ?>"
                        placeholder="<?= e($q['placeholder']) ?>"></textarea>
                    </div>
                  </div>
                </div>
              <?php endif; ?>
              <p class="err" data-err="q<?= $no ?>"></p>
            </fieldset>
          <?php endforeach; ?>

          <div class="text-center pt-3">
            <button id="submit-btn" type="submit" class="btn-gold">
              <span class="btn-sparkle" aria-hidden="true">✦</span>
              <span>KIRIM JAWABAN PELAYARAN</span>
              <span class="btn-sparkle" aria-hidden="true">✦</span>
            </button>
            <p id="form-msg" class="mt-4 text-sm min-h-[1.25rem]" role="status" aria-live="polite"></p>
          </div>
        </form>
      </div>
    </section>
  </main>

  <footer class="border-t border-gold/25 bg-[#050d1c] py-6 text-center text-xs tracking-widest text-parch/65">
    TRUE EAST © 2026 · Navigasi Jiwa Sejati
  </footer>

  <!-- POPUP POSTER -->
  <div id="poster-modal" class="modal" hidden>
    <div class="modal-backdrop" data-close></div>
    <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="poster-title">
      <h2 id="poster-title" class="font-title font-bold text-gold text-lg sm:text-xl text-center">Pelayaranmu sudah terkirim ✦</h2>
      <img src="assets/poster-le12.jpg" alt="Poster LE 12" class="mt-3 mx-auto rounded-lg border border-gold/40 shadow-2xl">
      <div class="mt-4 flex flex-wrap gap-3 justify-center">
        <a href="assets/poster-le12.jpg" download="Poster-LE-12.jpg" class="btn-ghost">Unduh poster</a>
        <button type="button" class="btn-ghost" data-close id="modal-close">Tutup</button>
      </div>
    </div>
  </div>

  <script src="assets/app.js"></script>
</body>

</html>