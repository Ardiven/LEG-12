(function () {
  'use strict';

  // ---------- Partikel bintang halus di hero & result ----------
  var g = document.getElementById('stars');
  if (g) {
    var ns = 'http://www.w3.org/2000/svg', seed = 7;
    var rnd = function () { seed = (seed * 16807) % 2147483647; return seed / 2147483647; };
    for (var i = 0; i < 65; i++) {
      var c = document.createElementNS(ns, 'circle');
      c.setAttribute('cx', (rnd() * 1200).toFixed(1));
      c.setAttribute('cy', (rnd() * 310).toFixed(1));
      c.setAttribute('r', (0.7 + rnd() * 1.4).toFixed(2));
      c.setAttribute('fill', '#fff8e0');
      c.setAttribute('opacity', (0.35 + rnd() * 0.6).toFixed(2));
      if (i % 3 === 0) {
        c.setAttribute('class', 'star-dot');
        c.style.animationDelay = (rnd() * 3).toFixed(2) + 's';
      }
      g.appendChild(c);
    }
  }

  // ---------- Intro Popup (Hopes) + Auto-scroll ke Gear Check ----------
  var introModal = document.getElementById('intro-modal');
  var introBtn = document.getElementById('intro-next-btn');
  var gearsSection = document.getElementById('gears');
  var answersSection = document.getElementById('soal');
  var alreadySubmitted = document.body.dataset.alreadySubmitted === '1';

  function scrollToGears() {
    var target = alreadySubmitted ? answersSection : gearsSection;
    if (!target) return;
    requestAnimationFrame(function () {
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  }

  if (introModal && introBtn) {
    var introClosed = false;
    document.body.style.overflow = 'hidden';

    var closeIntroModal = function () {
      if (introClosed) return;
      introClosed = true;
      clearTimeout(autoCloseTimer);
      introModal.classList.add('is-closing');
      setTimeout(function () {
        introModal.hidden = true;
        document.body.style.overflow = '';
        scrollToGears();
      }, 450);
    };

    var autoCloseTimer = setTimeout(closeIntroModal, 3000);

    introBtn.addEventListener('click', closeIntroModal);

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !introModal.hidden) closeIntroModal();
    });
  }

  // ---------- Animasi berurutan Gear Check ----------
  var gearsGrid = document.getElementById('gears-grid');
  var gearTransition = document.getElementById('gear-transition');
  if (gearsGrid) {
    var gearsStarted = false;
    var runGearSequence = function () {
      if (gearsStarted) return;
      gearsStarted = true;
      var g1 = gearsGrid.querySelector('[data-gear="1"]');
      var g2 = gearsGrid.querySelector('[data-gear="2"]');
      var g3 = gearsGrid.querySelector('[data-gear="3"]');

      setTimeout(function () { if (g1) g1.classList.add('is-visible'); }, 150);
      setTimeout(function () { if (g1) g1.classList.add('is-checked'); }, 650);

      setTimeout(function () { if (g2) g2.classList.add('is-visible'); }, 1200);
      setTimeout(function () { if (g2) g2.classList.add('is-checked'); }, 1700);

      setTimeout(function () { if (g3) g3.classList.add('is-visible'); }, 2250);
      setTimeout(function () { if (g3) g3.classList.add('is-checked', 'is-broken'); }, 2800);

      setTimeout(function () {
        if (gearTransition) gearTransition.classList.add('is-visible');
      }, 3400);
    };

    if ('IntersectionObserver' in window) {
      var gearObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (en.isIntersecting) {
            runGearSequence();
            gearObserver.unobserve(en.target);
          }
        });
      }, { threshold: 0.25 });
      gearObserver.observe(gearsGrid);
    } else {
      runGearSequence();
    }
  }

  // ---------- Muncul saat scroll (soal) ----------
  var items = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
      });
    }, { threshold: 0.05 });
    items.forEach(function (el) { io.observe(el); });
  } else {
    items.forEach(function (el) { el.classList.add('in'); });
  }

  // ---------- Form 3 Pertanyaan ----------
  var form = document.getElementById('quiz');
  if (!form) return;

  var btn = document.getElementById('submit-btn');
  var msg = document.getElementById('form-msg');
  var posterModal = document.getElementById('poster-modal');
  var posterPanel = posterModal ? posterModal.querySelector('.modal-panel') : null;
  var lastFocus = null;
  var requiredFields = ['q1', 'q2a', 'q2b', 'q3'];

  function openPosterModal() {
    if (!posterModal) {
      window.location.href = 'result.php';
      return;
    }
    lastFocus = document.activeElement;
    posterModal.hidden = false;
    document.body.style.overflow = 'hidden';
    if (posterPanel) posterPanel.focus();
  }

  function closePosterModal() {
    if (!posterModal) return;
    posterModal.hidden = true;
    document.body.style.overflow = '';
    if (lastFocus && lastFocus.focus) lastFocus.focus();
  }

  if (posterModal) {
    posterModal.addEventListener('click', function (e) {
      if (e.target.hasAttribute('data-close')) closePosterModal();
    });
    document.addEventListener('keydown', function (e) {
      if (posterModal.hidden) return;
      if (e.key === 'Escape') { closePosterModal(); return; }
      if (e.key === 'Tab') {
        var f = posterModal.querySelectorAll('a[href], button');
        if (!f.length) return;
        var first = f[0], last = f[f.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
      }
    });
  }

  function clearErrors() {
    form.querySelectorAll('[data-err]').forEach(function (p) { p.textContent = ''; });
    form.querySelectorAll('.invalid-q').forEach(function (n) { n.classList.remove('invalid-q'); });
    msg.textContent = '';
    msg.className = 'mt-4 text-sm min-h-[1.25rem]';
  }

  function showError(field, text) {
    var p = form.querySelector('[data-err="' + field + '"]');
    if (p) p.textContent = text;
    var el = form.elements[field];
    if (el) {
      var fs = el.closest('fieldset');
      if (fs) {
        fs.classList.add('invalid-q', 'in');
      }
      el.scrollIntoView({ behavior: 'smooth', block: 'center' });
      el.focus({ preventScroll: true });
    }
  }

  // Halaman read-only hanya menampilkan jawaban tersimpan; tidak memasang handler submit.
  if (form.dataset.readonly === '1') return;

  function validate() {
    for (var i = 0; i < requiredFields.length; i++) {
      var key = requiredFields[i];
      var el = form.elements[key];
      if (!el || el.value.trim().length === 0) {
        var label = key.replace('q', 'Pertanyaan ');
        showError(key, label + ' wajib diisi.');
        return false;
      }
    }
    return true;
  }

  form.addEventListener('submit', function (ev) {
    ev.preventDefault();
    clearErrors();
    if (!validate()) return;

    btn.disabled = true;
    var labelSpan = btn.querySelector('span:nth-child(2)');
    if (labelSpan) labelSpan.textContent = 'MENGIRIM...';

    fetch('submit.php', { method: 'POST', body: new URLSearchParams(new FormData(form)), credentials: 'same-origin' })
      .then(function (res) {
        return res.json().then(function (data) { return { status: res.status, data: data }; });
      })
      .then(function (r) {
        if (r.data && r.data.ok) {
          form.reset();
          openPosterModal();
        } else {
          var d = r.data || {};
          if (d.field) showError(d.field, d.message || 'Jawaban belum lengkap.');
          else { msg.textContent = d.message || 'Gagal mengirim.'; msg.classList.add('text-red-300'); }
        }
      })
      .catch(function (e) {
        msg.textContent = 'Koneksi bermasalah. Coba kirim lagi.';
        msg.classList.add('text-red-300');
        console.log(e);
      })
      .finally(function () {
        btn.disabled = false;
        if (labelSpan) labelSpan.textContent = 'SUBMIT JAWABAN';
      });
  });
})();
