(function () {
  'use strict';

  // ---------- Partikel bintang halus di hero ----------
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

  // ---------- Muncul saat scroll ----------
  var items = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
      });
    }, { threshold: 0.12 });
    items.forEach(function (el) { io.observe(el); });
  } else {
    items.forEach(function (el) { el.classList.add('in'); });
  }

  // ---------- Form ----------
  var form = document.getElementById('quiz');
  var btn = document.getElementById('submit-btn');
  var msg = document.getElementById('form-msg');
  var modal = document.getElementById('poster-modal');
  var lastFocus = null;

  function clearErrors() {
    form.querySelectorAll('[data-err]').forEach(function (p) { p.textContent = ''; });
    form.querySelectorAll('.invalid-q').forEach(function (n) { n.classList.remove('invalid-q'); });
    document.getElementById('name').classList.remove('invalid-name');
    msg.textContent = '';
    msg.className = 'mt-4 text-sm min-h-[1.25rem]';
  }

  function showError(field, text) {
    var p = form.querySelector('[data-err="' + field + '"]');
    if (p) p.textContent = text;
    if (field === 'name') {
      var n = document.getElementById('name');
      n.classList.add('invalid-name');
      n.focus();
    } else {
      var fs = form.querySelector('[data-q="' + field + '"]');
      if (fs) {
        fs.classList.add('invalid-q');
        fs.classList.add('in');
        fs.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }
    }
  }

  function validate() {
    var name = form.elements['name'].value.trim();
    if (!name) { showError('name', 'Isi nama pelaut dulu ya.'); return false; }
    var qs = form.querySelectorAll('[data-q]');
    for (var i = 0; i < qs.length; i++) {
      var key = qs[i].getAttribute('data-q');
      var no = key.slice(1);
      var radios = qs[i].querySelectorAll('input[type=radio]');
      var ok;
      if (radios.length) {
        ok = Array.prototype.some.call(radios, function (r) { return r.checked; });
      } else {
        ok = form.elements[key].value.trim().length > 0;
      }
      if (!ok) { showError(key, 'Soal ' + no + ' belum dijawab.'); return false; }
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

    fetch('submit.php', { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
      .then(function (res) {
        return res.json().then(function (data) { return { status: res.status, data: data }; });
      })
      .then(function (r) {
        if (r.data && r.data.ok) {
          form.reset();
          openModal();
        } else {
          var d = r.data || {};
          if (d.field) showError(d.field, d.message || 'Jawaban belum lengkap.');
          else { msg.textContent = d.message || 'Gagal mengirim.'; msg.classList.add('text-red-300'); }
        }
      })
      .catch(function () {
        msg.textContent = 'Koneksi bermasalah. Coba kirim lagi.';
        msg.classList.add('text-red-300');
      })
      .finally(function () {
        btn.disabled = false;
        if (labelSpan) labelSpan.textContent = 'KIRIM JAWABAN PELAYARAN';
      });
  });

  // ---------- Popup poster ----------
  function openModal() {
    lastFocus = document.activeElement;
    modal.hidden = false;
    document.body.style.overflow = 'hidden';
    document.getElementById('modal-close').focus();
  }
  function closeModal() {
    modal.hidden = true;
    document.body.style.overflow = '';
    if (lastFocus && lastFocus.focus) lastFocus.focus();
  }
  modal.addEventListener('click', function (e) {
    if (e.target.hasAttribute('data-close')) closeModal();
  });
  document.addEventListener('keydown', function (e) {
    if (modal.hidden) return;
    if (e.key === 'Escape') { closeModal(); return; }
    if (e.key === 'Tab') {
      var f = modal.querySelectorAll('a[href], button');
      if (!f.length) return;
      var first = f[0], last = f[f.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });
})();
