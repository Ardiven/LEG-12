<?php
session_start();
if (empty($_SESSION['username']) && empty($_SESSION['guest'])) {
  header('Location: login.php');
  exit;
}
if (empty($_SESSION['csrf'])) {
  $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
$questions = require __DIR__ . '/questions.php';

// Identitas mahasiswa selalu diambil dari sesi login, bukan dari input browser.
$nrp = trim((string)($_SESSION['username'] ?? $_SESSION['guest'] ?? ''));
$existingAnswers = [];
$alreadySubmitted = false;

require_once __DIR__ . '/db.php';
$pdo = db();

// Ambil submission terbaru milik NRP yang sedang login.
$stmt = $pdo->prepare(
  'SELECT id FROM submissions WHERE name = ? ORDER BY id DESC LIMIT 1'
);
$stmt->execute([$nrp]);
$submissionId = $stmt->fetchColumn();

if ($submissionId !== false) {
  $alreadySubmitted = true;
  $stmt = $pdo->prepare(
    'SELECT question_no, answer_text FROM answers WHERE submission_id = ?'
  );
  $stmt->execute([(int)$submissionId]);

  foreach ($stmt->fetchAll() as $answer) {
    $existingAnswers[(int)$answer['question_no']] = (string)$answer['answer_text'];
  }
}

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
  <meta name="description" content="Pelayaran True East: periksa perlengkapanmu dan perbaiki kompas dengan menjawab 3 pertanyaan refleksi.">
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

<body class="bg-night text-parch font-body antialiased selection:bg-gold/30 selection:text-goldbright" data-already-submitted="<?= $alreadySubmitted ? '1' : '0' ?>">

  <!-- POPUP INTRO HOPES -->
  <div id="intro-modal" class="modal intro-modal" role="dialog" aria-modal="true" aria-labelledby="intro-text">
    <div class="modal-backdrop"></div>
    <div class="modal-panel intro-panel">
      <div class="flex flex-col sm:flex-row items-center gap-5 sm:gap-6">
        <div class="intro-character-wrap shrink-0">
          <img src="assets/hopes-character.png" alt="Karakter Hopes" class="intro-character">
        </div>
        <div class="text-center sm:text-left">
          <p id="intro-text" class="intro-caption text-base sm:text-lg leading-relaxed text-parch font-medium">
            <?= $alreadySubmitted ? 'Kamu sudah menyelesaikan refleksi. Mari lihat kembali jawabanmu.' : 'Congratulations, Sailors! Kalian akan menuju dermaga terakhir Life Enrichment Grace.' ?>
          </p>
          <div class="mt-4 flex justify-center sm:justify-start">
            <button type="button" id="intro-next-btn" class="btn-ghost">
              <?= $alreadySubmitted ? 'Lihat Jawabanku ✦' : 'Mulai Pelayaran ✦' ?>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <main>
    <!-- HERO -->
    <section id="beranda" class="hero-section relative overflow-hidden bg-[#061124] md:h-[92svh] min-h-[60vh] sm:max-h-[840px] justify-center pt-20 sm:pt-28 md:pt-32">
      <img src="assets/bg-hero.jpg" alt="Langit malam berbintang dengan North Star bersinar di atas awan" class="hero-art">
      <div class="hero-vignette" aria-hidden="true"></div>

      <!-- Partikel bintang halus -->
      <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 1200 600" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
        <g id="stars"></g>
      </svg>

      <!-- Judul Hero TRUE EAST -->
      <div class="relative z-10 text-center px-4 max-w-4xl mx-auto">
        <div class="inline-flex items-center justify-center gap-3 sm:gap-5">
          <span class="hero-sparkle text-goldbright text-lg sm:text-2xl" aria-hidden="true">✦</span>
          <h1 class="hero-title font-display font-black text-[2.6rem] leading-none min-[380px]:text-5xl sm:text-7xl md:text-[5.5rem] tracking-[.08em] sm:tracking-[.12em]">
            True East
          </h1>
          <span class="hero-sparkle text-goldbright text-lg sm:text-2xl" aria-hidden="true">✦</span>
        </div>
        <p class="mt-3 font-title font-semibold tracking-[.26em] sm:tracking-[.36em] text-goldbright/95 text-xs min-[380px]:text-sm sm:text-base drop-shadow-[0_2px_12px_rgba(4,10,24,0.95)]">
          DI MANA ARAH SEJATIMU?
        </p>
      </div>

      <div class="absolute bottom-0 inset-x-0 h-28 bg-gradient-to-t from-[#081528] via-[#081528]/70 to-transparent pointer-events-none"></div>
    </section>

    <!-- BAGIAN 1: GEAR CHECK -->
    <section id="gears" class="kisah-band relative px-4 py-16 sm:py-20 scroll-mt-6 overflow-hidden">
      <div class="orn mb-10 sm:mb-12" aria-hidden="true"><span>✦</span></div>

      <div class="max-w-4xl mx-auto relative z-10 text-center">
        <h2 class="font-title font-bold text-xl sm:text-3xl gold-text tracking-wide leading-snug">
          But, before we continue to our next journey,
          <span class="block mt-1.5 text-base sm:text-xl text-goldbright/95 tracking-[.14em]">
            let's check our gears!
          </span>
        </h2>

        <div id="gears-grid" class="mt-8 sm:mt-10 grid grid-cols-3 gap-2 sm:gap-8 items-start">
          <!-- Barang 1: Teropong -->
          <div class="gear-card" data-gear="1">
            <div class="gear-icon-wrap">
              <img src="assets/gear-teropong.png" alt="Teropong" class="gear-img">
            </div>
            <h3 class="mt-2.5 sm:mt-4 font-title font-bold text-xs sm:text-lg text-parch tracking-wider">Teropong</h3>
            <div class="gear-status gear-status-ok" aria-label="Status teropong: checked">
              <svg class="w-4 h-4 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.42l-7.25 7.25a1 1 0 01-1.414 0l-3.5-3.5a1 1 0 111.414-1.42L8.75 11.836l6.54-6.546a1 1 0 011.414 0z" clip-rule="evenodd" />
              </svg>
              <span>CHECKED</span>
            </div>
          </div>

          <!-- Barang 2: Peta -->
          <div class="gear-card" data-gear="2">
            <div class="gear-icon-wrap">
              <img src="assets/gear-peta.png" alt="Peta" class="gear-img">
            </div>
            <h3 class="mt-2.5 sm:mt-4 font-title font-bold text-xs sm:text-lg text-parch tracking-wider">Peta</h3>
            <div class="gear-status gear-status-ok" aria-label="Status peta: checked">
              <svg class="w-4 h-4 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.42l-7.25 7.25a1 1 0 01-1.414 0l-3.5-3.5a1 1 0 111.414-1.42L8.75 11.836l6.54-6.546a1 1 0 011.414 0z" clip-rule="evenodd" />
              </svg>
              <span>CHECKED</span>
            </div>
          </div>

          <!-- Barang 3: Kompas -->
          <div class="gear-card" data-gear="3">
            <div class="gear-icon-wrap gear-icon-broken">
              <img src="assets/gear-kompas.png" alt="Kompas" class="gear-img">
            </div>
            <h3 class="mt-2.5 sm:mt-4 font-title font-bold text-xs sm:text-lg text-parch tracking-wider">Kompas</h3>
            <div class="gear-status gear-status-err" aria-label="Status kompas: error atau rusak">
              <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                <line x1="12" y1="9" x2="12" y2="13" />
                <line x1="12" y1="17" x2="12.01" y2="17" />
              </svg>
              <span>ERROR / BROKEN</span>
            </div>
          </div>
        </div>

        <!-- Teks transisi -->
        <div id="gear-transition" class="gear-transition mt-10 max-w-2xl mx-auto">
          <p class="text-base sm:text-xl text-goldbright font-medium leading-relaxed drop-shadow-[0_2px_10px_rgba(0,0,0,0.7)]">
            Ternyata, kompasmu rusak! Untuk memperbaikinya, jawablah 3 pertanyaan di bawah ini
          </p>
          <div class="mt-4 text-gold/80 animate-bounce" aria-hidden="true">↓</div>
        </div>
      </div>

      <div class="orn mt-12 sm:mt-14 mb-0" aria-hidden="true"><span>✦</span></div>
    </section>

    <!-- BAGIAN 2: SOAL -->
    <section id="soal" class="soal-section relative px-4 pb-24 pt-10 sm:pt-12 scroll-mt-6 overflow-hidden">
      <div class="max-w-2xl mx-auto relative z-10">
        <h2 class="font-title font-bold text-xl min-[380px]:text-2xl sm:text-[1.9rem] text-gold text-center tracking-wide drop-shadow-[0_2px_12px_rgba(0,0,0,0.65)]">
          PERBAIKI KOMPASMU
        </h2>
        <p class="mt-2 text-center text-sm sm:text-base text-parch/80">
          <?= $alreadySubmitted ? 'Berikut jawaban refleksi yang pernah kamu kirim.' : 'Jawab seluruh 3 pertanyaan di bawah ini (semua wajib diisi)' ?>
        </p>

        <form id="quiz" class="mt-10 space-y-9" novalidate autocomplete="off" data-readonly="<?= $alreadySubmitted ? '1' : '0' ?>">
          <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
          <!-- honeypot -->
          <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

          <?php foreach ($questions as $q): ?>
            <fieldset class="reveal" data-q="<?= e($q['field']) ?>">
              <div class="scroll-q-plaque">
                <img src="assets/scroll-plaque.png" alt="" aria-hidden="true" class="scroll-plaque-art">
                <legend class="scroll-q-plaque-text"><?= e($q['no_label']) ?>. <?= e($q['text']) ?></legend>
              </div>
              <div class="card-scroll-frame">
                <img src="assets/scroll-paper.png" alt="" aria-hidden="true" class="scroll-bg-art">
                <div class="scroll-content">
                  <div class="scroll-input-wrap">
                    <textarea id="<?= e($q['field']) ?>" name="<?= e($q['field']) ?>" rows="3" maxlength="300"
                      <?= $alreadySubmitted ? 'readonly aria-readonly="true"' : 'required' ?>
                      aria-label="Jawaban soal <?= e($q['no_label']) ?>"
                      placeholder="<?= e($q['placeholder']) ?>"><?= e($existingAnswers[(int)$q['db_no']] ?? '') ?></textarea>
                  </div>
                  <p class="err err-dark" data-err="<?= e($q['field']) ?>"></p>
                </div>
              </div>
            </fieldset>
          <?php endforeach; ?>

          <div class="text-center pt-3">
            <?php if (!$alreadySubmitted): ?>
              <button id="submit-btn" type="submit" class="btn-gold">
                <span class="btn-sparkle" aria-hidden="true">✦</span>
                <span>SUBMIT JAWABAN</span>
                <span class="btn-sparkle" aria-hidden="true">✦</span>
              </button>
              <p id="form-msg" class="mt-4 text-sm min-h-[1.25rem]" role="status" aria-live="polite"></p>
            <?php else: ?>
              <p class="font-title font-bold text-goldbright text-sm sm:text-base">✦ YOUR JOURNEY HAS BEEN RECORDED ✦</p>
              <p class="mt-3 text-sm text-parch/80">Jawaban ini hanya bisa dilihat dan tidak dapat diubah.</p>
            <?php endif; ?>
          </div>
        </form>
      </div>
    </section>
  </main>

  <footer class="border-t border-gold/25 bg-[#050d1c] py-6 text-center text-xs tracking-widest text-parch/65">
    TRUE EAST © 2026 · Navigasi Jiwa Sejati
  </footer>

  <!-- POPUP POSTER LE 12 -->
  <div id="poster-modal" class="modal" hidden>
    <div class="modal-backdrop" data-close></div>
    <div class="modal-panel poster-only-panel" role="dialog" aria-modal="true" aria-labelledby="poster-title" tabindex="-1">
      <p id="poster-title" class="font-title font-bold text-goldbright text-sm sm:text-lg text-center leading-relaxed drop-shadow-[0_2px_12px_rgba(0,0,0,0.9)] px-2">
        Let’s see whether we can sail safely through the waves and find the true direction together.
      </p>
      <img src="assets/poster-le12.jpg" alt="Poster LE 12" class="mt-4 block mx-auto rounded-lg shadow-2xl">
    </div>
  </div>

  <script src="assets/app.js?v=<?= filemtime(__DIR__ . '/assets/app.js') ?>"></script>
</body>

</html>
