<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
if (!empty($_SESSION['username']) || !empty($_SESSION['guest'])) {
  header('Location: index.php');
  exit;
}

function e(string $s): string
{
  return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

$wrong = $_GET['wrong'] ?? '';
$prefillUser = trim((string)($_GET['username'] ?? ''));

$errorMessage = '';
if ($wrong === '1') {
  $errorMessage = 'Username/NRP atau password salah. Silakan periksa kembali.';
} elseif ($wrong === '2') {
  $errorMessage = 'NRP tidak terdaftar sebagai peserta Life Enrichment Grace.';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="theme-color" content="#061124">
  <title>True East — Login Pelayaran</title>
  <meta name="description" content="Masuk ke pelayaran True East Life Enrichment Grace.">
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
  <main class="relative flex-1 flex items-center justify-center px-4 py-12 sm:py-16 overflow-hidden">
    <img src="assets/bg-hero.jpg" alt="" aria-hidden="true" class="hero-art opacity-75">
    <div class="hero-vignette" aria-hidden="true"></div>

    <!-- Partikel bintang halus -->
    <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 1200 600" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
      <g id="stars"></g>
    </svg>

    <div class="relative z-10 w-full max-w-md mx-auto">
      <div class="text-center mb-6">
        <div class="inline-flex items-center justify-center gap-2.5">
          <span class="hero-sparkle text-goldbright text-base sm:text-xl" aria-hidden="true">✦</span>
          <h1 class="hero-title font-display font-black text-3xl sm:text-5xl tracking-[.1em]">True East</h1>
          <span class="hero-sparkle text-goldbright text-base sm:text-xl" aria-hidden="true">✦</span>
        </div>
        <p class="mt-2 font-title font-semibold tracking-[.22em] text-goldbright/90 text-xs sm:text-sm">
          GERBANG PELAYARAN
        </p>
      </div>

      <div class="card-fantasy-dark result-enter">
        <div class="card-badge" aria-hidden="true">LOGIN PELAUT</div>

        <?php if ($errorMessage !== ''): ?>
          <div role="alert" class="mb-5 rounded-lg border border-red-400/60 bg-red-950/70 px-4 py-3 text-sm text-red-200 text-center">
            <?= e($errorMessage) ?>
          </div>
        <?php endif; ?>

        <form action="check_login.php" method="POST" class="space-y-5" autocomplete="on">
          <div>
            <label for="username" class="block font-title text-xs tracking-[.12em] text-gold mb-2">
              NRP
            </label>
            <input id="username" name="username" type="text" required value="<?= e($prefillUser) ?>"
              placeholder="Masukkan NRP atau email..."
              class="w-full rounded-lg bg-[#071326]/95 border border-gold/45 px-4 py-3 text-parch placeholder-parch/45 focus:outline-none focus:border-goldbright focus:ring-2 focus:ring-gold/40 transition">
          </div>

          <div>
            <label for="password" class="block font-title text-xs tracking-[.12em] text-gold mb-2">
              PASSWORD
            </label>
            <div class="relative">
              <input id="password" name="password" type="password" required
                placeholder="Masukkan password..."
                class="w-full rounded-lg bg-[#071326]/95 border border-gold/45 px-4 py-3 pr-16 text-parch placeholder-parch/45 focus:outline-none focus:border-goldbright focus:ring-2 focus:ring-gold/40 transition">
              <button type="button" id="toggle-pass"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-title tracking-wider text-gold/80 hover:text-goldbright transition">
                LIHAT
              </button>
            </div>
          </div>

          <div class="pt-2 text-center">
            <button type="submit" name="submit" value="1" class="btn-gold">
              <span class="btn-sparkle" aria-hidden="true">✦</span>
              <span>MASUK PELAYARAN</span>
              <span class="btn-sparkle" aria-hidden="true">✦</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </main>

  <footer class="border-t border-gold/25 bg-[#050d1c] py-5 text-center text-xs tracking-widest text-parch/65">
    TRUE EAST © 2026 · Navigasi Jiwa Sejati
  </footer>

  <script src="assets/app.js?v=<?= filemtime(__DIR__ . '/assets/app.js') ?>"></script>
  <script>
    (function () {
      var btn = document.getElementById('toggle-pass');
      var inp = document.getElementById('password');
      if (!btn || !inp) return;
      btn.addEventListener('click', function () {
        var isPass = inp.type === 'password';
        inp.type = isPass ? 'text' : 'password';
        btn.textContent = isPass ? 'SEMBUNYI' : 'LIHAT';
      });
    })();
  </script>
</body>

</html>
