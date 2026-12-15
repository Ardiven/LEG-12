<?php
session_start();
if (empty($_SESSION['username']) && empty($_SESSION['guest'])) {
  header('Location: login.php');
  exit;
}

function e(string $s): string
{
  return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="theme-color" content="#061124">
  <title>True East — Arah Pelayaranmu</title>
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
  <link rel="stylesheet" href="assets/style.css?v=<?= filemtime(__DIR__ . '/assets/style.css') ?>">
</head>

<body class="bg-night text-parch font-body antialiased selection:bg-gold/30 selection:text-goldbright min-h-screen flex flex-col">
  <main class="result-section relative flex-1 flex items-center justify-center px-4 py-12 sm:py-16 overflow-hidden">
    <!-- Partikel bintang halus -->
    <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 1200 600" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
      <g id="stars"></g>
    </svg>

    <div class="relative z-10 max-w-2xl w-full mx-auto text-center result-enter">
      <div class="orn mb-6" aria-hidden="true"><span>✦</span></div>

      <p class="font-title font-semibold text-lg sm:text-2xl text-goldbright leading-relaxed drop-shadow-[0_2px_14px_rgba(255,204,88,0.35)] px-2">
        Let’s see whether we can sail safely through the waves and find the true direction together.
      </p>

      <div class="mt-8 inline-block rounded-2xl p-2 sm:p-3 bg-[#0b1c38]/90 border border-gold/50 shadow-[0_0_50px_rgba(232,195,106,0.22)]">
        <img src="assets/poster-le12.jpg" alt="Poster LE 12" class="mx-auto rounded-xl max-h-[68svh] w-auto object-contain shadow-2xl">
      </div>

      <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
        <a href="assets/poster-le12.jpg" download="Poster-LE-12.jpg" class="btn-ghost">Unduh Poster LE 12</a>
        <a href="index.php" class="btn-ghost">Kembali ke Beranda</a>
      </div>

      <div class="orn mt-8 mb-0" aria-hidden="true"><span>✦</span></div>
    </div>
  </main>

  <footer class="border-t border-gold/25 bg-[#050d1c] py-6 text-center text-xs tracking-widest text-parch/65">
    TRUE EAST © 2026 · Navigasi Jiwa Sejati
  </footer>

  <script src="assets/app.js?v=<?= filemtime(__DIR__ . '/assets/app.js') ?>"></script>
</body>

</html>
