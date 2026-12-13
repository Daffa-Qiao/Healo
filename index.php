<?php
require_once __DIR__ . '/config/app.php';

$user = currentUser();
if ($user) {
    if ($user['peran'] === 'Admin') {
        header('Location: admin/menu-sehat.php');
    } else {
        header('Location: dashboard.php');
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>HEALO — Ruang Sehat Pribadimu</title>
  <link rel="stylesheet" href="assets/style.css?v=5">
</head>
<body>
  <header class="public-header anim-slide-down">
    <a href="index.php" class="brand-logo">
      <span class="brand-mark">H</span>
      <span class="brand-text">healo</span>
    </a>
    <div class="topbar-actions">
      <span class="badge">PRIVASI SEJAK AWAL</span>
      <a href="auth.php?tab=login" class="btn btn-outline btn-sm">Masuk</a>
      <a href="auth.php?tab=register" class="btn btn-primary btn-sm">Mulai sekarang</a>
    </div>
  </header>

  <section class="hero-wrap">
    <div>
      <div class="eyebrow anim-rise" style="--delay: 0.05s;">PRIVASI UTAMA. SEHAT BERSAMA.</div>
      <h1 class="hero-title anim-rise" style="--delay: 0.14s;">Lebih kenal diri.<br><span>Lebih sehat</span> setiap hari.</h1>
      <p class="muted anim-rise" style="--delay: 0.22s; font-size:16px; max-width:540px;">
        Satu ruang privat untuk profil kesehatan, jurnal harian, dan nutrisi. Mulai dari kebiasaan kecil yang kamu pilih sendiri tanpa tekanan sosial.
      </p>
      <div class="anim-rise" style="--delay: 0.30s; display:flex; gap:12px; flex-wrap:wrap; margin:24px 0;">
        <a href="auth.php?tab=register" class="btn btn-primary">Mulai sekarang &rarr;</a>
        <a href="auth.php?tab=login" class="btn btn-outline">Masuk ke Akun</a>
      </div>
      <div class="muted small anim-rise" style="--delay: 0.36s;">Gratis untuk mulai &middot; Catatan privat terisolasi &middot; Kendali penuh di tanganmu</div>

      <div class="grid-3" style="margin-top:26px;">
        <div class="card reveal-card" style="--delay: 0.06s; margin:0;">
          <div class="eyebrow">01 / PROFIL &amp; BMI</div>
          <strong>Kenali Tubuhmu</strong>
          <p class="muted small" style="margin:6px 0 0;">Pantau profil dan riwayat BMI secara mandiri.</p>
        </div>
        <div class="card reveal-card" style="--delay: 0.14s; margin:0;">
          <div class="eyebrow">02 / JURNAL HARIAN</div>
          <strong>Dengarkan Dirimu</strong>
          <p class="muted small" style="margin:6px 0 0;">Catat mood, tidur, hidrasi, dan cerita harian.</p>
        </div>
        <div class="card reveal-card" style="--delay: 0.22s; margin:0;">
          <div class="eyebrow">03 / NUTRISI &amp; AI</div>
          <strong>Asupan Terukur</strong>
          <p class="muted small" style="margin:6px 0 0;">Pantau kalori dan tinjau hasil foto AI dulu.</p>
        </div>
      </div>
    </div>

    <div class="anim-rise anim-float-gentle" style="--delay: 0.20s;">
      <div class="card" style="margin:0;">
        <div class="card-header">
          <div>
            <div class="eyebrow">SEKILAS RUANG SEHATMU</div>
            <h2 class="card-title">Ringkasan Harian Privat</h2>
          </div>
          <span class="badge">BMI 22,4 Normal</span>
        </div>
        <div class="stat-value">1.420 <span class="muted" style="font-size:16px; font-weight:500;">/ 2.000 kkal</span></div>
        <div class="progress-bar"><div class="progress-fill" data-target-width="71%" style="width:71%;"></div></div>

        <div class="grid-3" style="gap:10px; margin-top:14px;">
          <div class="mini-stat">
            <div class="eyebrow" style="font-size:10px;">PROTEIN</div>
            <strong>86 / 120 g</strong>
          </div>
          <div class="mini-stat">
            <div class="eyebrow" style="font-size:10px;">HIDRASI</div>
            <strong>2,0 L</strong>
          </div>
          <div class="mini-stat">
            <div class="eyebrow" style="font-size:10px;">TIDUR</div>
            <strong>7,5 jam</strong>
          </div>
        </div>

        <p class="muted small" style="margin-top:14px;">Kamu yang memutuskan. Estimasi foto AI selalu ditinjau dan dikoreksi sebelum disimpan.</p>
        <div class="alert alert-info" style="margin:12px 0 0; font-size:12.5px;">
          healo mendukung pemantauan mandiri, bukan alat diagnosis atau pengganti konsultasi dokter.
        </div>
      </div>
    </div>
  </section>

  <script>
    (function () {
      var prog = document.querySelector('.progress-fill');
      if (prog) {
        var target = prog.getAttribute('data-target-width') || '71%';
        prog.style.width = '0%';
        requestAnimationFrame(function () {
          setTimeout(function () { prog.style.width = target; }, 220);
        });
      }
      var items = document.querySelectorAll('.reveal-card');
      if ('IntersectionObserver' in window && items.length) {
        var io = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-visible');
              io.unobserve(entry.target);
            }
          });
        }, { threshold: 0.08 });
        items.forEach(function (el) { io.observe(el); });
      } else {
        items.forEach(function (el) { el.classList.add('is-visible'); });
      }
    })();
  </script>
</body>
</html>
