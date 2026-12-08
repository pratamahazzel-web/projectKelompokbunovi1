<?php
require_once __DIR__ . '/includes/layout.php';
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vocabify — Your Words, Your World.</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="landing-body">

<div class="landing-blobs" aria-hidden="true">
    <img src="assets/figma/bg-blobs.svg" alt="" class="blob-layer blob-layer--top">
    <img src="assets/figma/bg-blobs.svg" alt="" class="blob-layer blob-layer--mid">
</div>

<div class="landing-nav-wrap">
    <nav class="landing-nav">
        <?php renderBrandLogo(false, 'index.php'); ?>

        <div class="funky-nav-pills">
            <a href="#top" class="funky-pill active">Beranda ⚡</a>
            <a href="setup.php?feature=vocabulary" class="funky-pill">Belajar Vocab</a>
            <a href="setup.php?feature=flashcard" class="funky-pill">Flashcards</a>
            <a href="setup.php?feature=quiz" class="funky-pill">Quiz</a>
            <a href="setup.php?feature=kata-rumpang" class="funky-pill">Kata Rumpang</a>
        </div>

        <div class="nav-auth-group">
            <?php if ($user): ?>
                <a href="beranda.php" class="btn-pill-auth btn-pill-signin">Dashboard (<?= e($user['username']) ?>)</a>
                <a href="logout.php" class="btn-pill-auth btn-pill-login">Log out</a>
            <?php else: ?>
                <a href="register.php" class="btn-pill-auth btn-pill-signin">Sign in</a>
                <a href="login.php" class="btn-pill-auth btn-pill-login">Log in</a>
            <?php endif; ?>
        </div>
    </nav>
</div>

<section id="top" class="landing-hero">
    <div class="hero-inner">
        <div>
            <div class="hero-brand-display"><span>VOCAB</span>IFY</div>
            <div class="hero-tagline-row">
                <div class="hero-tagline">Your Words, Your World.</div>
                <img src="assets/figma/star-clipart.png" alt="" class="hero-star">
            </div>
        </div>

        <p class="hero-desc">
            Perluas kosakata bahasa Inggrismu dengan cara yang lebih seru dan interaktif. Pelajari kata-kata baru, temukan maknanya, dan asah kemampuanmu melalui flashcard, kuis, serta latihan melengkapi kalimat.
        </p>

        <div class="hero-badges">
            <span class="pastel-badge pastel-badge--pink">🎯 3.000+ Slang &amp; Idiom Kekinian</span>
            <span class="pastel-badge pastel-badge--yellow">⚡ Flashcard Interaktif</span>
            <span class="pastel-badge pastel-badge--blue">🎧 Latihan Kalimat</span>
        </div>

        <a href="beranda.php" class="hero-cta-btn">MULAI BELAJAR!!</a>
    </div>
</section>

<section class="landing-modules-section" id="modul">
    <div class="section-container">
        <div class="modules-header">
            <div>
                <div class="pill-eyebrow pill-eyebrow--pink">📂 MODUL BELAJAR PANTONE PASTEL</div>
                <h2 class="section-heading">4 Cara Seru Taklukkan Kosakata Tiap Hari</h2>
                <p class="section-sub">
                    Pilih ritme belajar yang cocok dengan kepribadianmu. Ganti mode kapan saja biar otak tetap segar dan penasaran!
                </p>
            </div>
            <div class="sticker-pill">✨ Semua Modul Terbuka Bebas</div>
        </div>

        <div class="bento-4-grid">
            <a href="setup.php?feature=vocabulary" class="module-card module-card--lilac">
                <div class="module-card-top">
                    <div class="module-icon-box module-icon-box--lilac">
                        <img src="assets/figma/mod-kamus.svg" alt="">
                    </div>
                    <span class="module-num-badge">MODUL 01</span>
                </div>
                <div class="module-card-mid">
                    <h3>Kamus Tematik</h3>
                    <p>Kumpulan kata praktis untuk ngobrol santai, meeting kantor, traveling, sampai slang medsos dengan audio native.</p>
                </div>
                <div class="module-card-foot">
                    <span>1.200+ Kata Riil</span>
                    <span class="module-arrow-btn"><img src="assets/figma/arrow-btn.svg" alt="Buka"></span>
                </div>
            </a>

            <a href="setup.php?feature=flashcard" class="module-card module-card--yellow">
                <span class="module-ribbon">FAVORIT ⭐</span>
                <div class="module-card-top">
                    <div class="module-icon-box module-icon-box--white">
                        <img src="assets/figma/mod-flashcard.svg" alt="">
                    </div>
                    <span class="module-num-badge">MODUL 02</span>
                </div>
                <div class="module-card-mid">
                    <h3>Flashcard Cerdas</h3>
                    <p>Algoritma otomatis memunculkan kembali kata-kata yang hampir terlupa tepat sebelum hilang dari ingatanmu.</p>
                </div>
                <div class="module-card-foot">
                    <span>Sistem Leitner 3x Cepat</span>
                    <span class="module-arrow-btn"><img src="assets/figma/arrow-btn-pink.svg" alt="Buka"></span>
                </div>
            </a>

            <a href="setup.php?feature=quiz" class="module-card module-card--blue">
                <div class="module-card-top">
                    <div class="module-icon-box module-icon-box--blue">
                        <img src="assets/figma/mod-quiz.svg" alt="">
                    </div>
                    <span class="module-num-badge">MODUL 03</span>
                </div>
                <div class="module-card-mid">
                    <h3>Kuis Kilat 60 Detik</h3>
                    <p>Tantangan micro-quiz pilihan ganda seru untuk menguji ketangkasan ingatan pas nunggu antrean atau istirahat.</p>
                </div>
                <div class="module-card-foot">
                    <span>+50 XP Per Game</span>
                    <span class="module-arrow-btn"><img src="assets/figma/arrow-btn-blue.svg" alt="Buka"></span>
                </div>
            </a>

            <a href="setup.php?feature=kata-rumpang" class="module-card module-card--mint">
                <div class="module-card-top">
                    <div class="module-icon-box module-icon-box--mint">
                        <img src="assets/figma/mod-rumpang.svg" alt="">
                    </div>
                    <span class="module-num-badge">MODUL 04</span>
                </div>
                <div class="module-card-mid">
                    <h3>Tebak Kata Rumpang</h3>
                    <p>Latih ejaan dan pembentukan kata lewat teka-teki kotak huruf interaktif gaya scrabble retro yang asik.</p>
                </div>
                <div class="module-card-foot">
                    <span>Latihan Spelling TOEFL</span>
                    <span class="module-arrow-btn"><img src="assets/figma/arrow-btn-mint.svg" alt="Buka"></span>
                </div>
            </a>
        </div>
    </div>
</section>

<section class="landing-steps-section">
    <div class="section-container">
        <div class="steps-header">
            <div class="pill-eyebrow pill-eyebrow--yellow">✨ SIMPLE WORKFLOW</div>
            <h2 class="section-heading">Hanya Butuh 3 Langkah Cepat</h2>
            <p class="section-sub">Gak perlu formulir berbelit-belit. Buka browser dan langsung serap kosakata baru hari ini.</p>
        </div>

        <div class="steps-3-grid">
            <div class="step-card">
                <div>
                    <div class="step-num-box step-num-box--pink" style="margin-bottom:18px;">01</div>
                    <h3>Pilih Mode Belajarmu</h3>
                    <p>Tentukan metode favorit hari ini: Flashcard visual santai, Kamus tematik, atau Tebak kata rumpang.</p>
                </div>
                <div><span class="step-chip step-chip--cream">Langkah Awal</span></div>
            </div>

            <div class="step-card step-card--center">
                <div>
                    <div class="step-num-box step-num-box--yellow" style="margin-bottom:18px;">02</div>
                    <h3>Tentukan Tingkat Level</h3>
                    <p>Sesuaikan dengan targetmu: <strong>Mudah (A1-A2)</strong>, <strong>Sedang (B1-B2)</strong>, atau <strong>Sulit (C1)</strong> biar latihan terasa adil.</p>
                </div>
                <div><span class="step-chip step-chip--lilac">Personalisasi Mandiri</span></div>
            </div>

            <div class="step-card">
                <div>
                    <div class="step-num-box step-num-box--mint" style="margin-bottom:18px;">03</div>
                    <h3>Kumpulkan Skor &amp; Streak</h3>
                    <p>Cukup selesaikan 5-10 kata per hari. Kumpulkan XP, panen badge stiker, dan jadilah yang teratas di leaderboard!</p>
                </div>
                <div><span class="step-chip step-chip--mint">Reward &amp; Progress 🏆</span></div>
            </div>
        </div>
    </div>
</section>

<section class="playground-section">
    <div class="playground-card">
        <div class="pill-eyebrow pill-eyebrow--pink">
            <img src="assets/figma/playground-heart.svg" alt="" style="width:15px; height:9px;">
            <span>INTERACTIVE GUEST PLAYGROUND • COBA 1 SOAL SEKARANG</span>
        </div>

        <div class="playground-grid">
            <div>
                <div class="playground-kicker">TEKA-TEKI SINGKAT:</div>
                <h3 class="playground-question">
                    Apa arti dari kata <span class="playground-highlight">“Resilient”</span> ?
                </h3>
                <p style="font-size:15.5px; color:var(--muted-2);">
                    Pilih salah satu kartu jawaban di bawah untuk melihat respons instan dan reward XP:
                </p>

                <div class="playground-options" id="pgOptions">
                    <button type="button" class="pg-option-btn" data-correct="0">
                        <span>A. Cepat putus asa saat menghadapi kendala</span>
                        <img src="assets/figma/option-circle.svg" alt="">
                    </button>
                    <button type="button" class="pg-option-btn" data-correct="1">
                        <span>B. Tangguh &amp; mampu bangkit kembali setelah situasi sulit</span>
                        <img src="assets/figma/option-circle-b.svg" alt="">
                    </button>
                    <button type="button" class="pg-option-btn" data-correct="0">
                        <span>C. Sangat tertutup dan enggan berkomunikasi</span>
                        <img src="assets/figma/option-circle.svg" alt="">
                    </button>
                </div>
                <p id="pgFeedback" style="margin-top:12px; font-size:14px; font-weight:700; min-height:20px;"></p>
            </div>

            <div class="playground-meter">
                <div class="meter-top">
                    <span>HASIL DEMO LANGSUNG</span>
                    <img src="assets/figma/xp-sparkle.svg" alt="" style="width:22px; height:22px;">
                </div>
                <div>
                    <div style="font-size:13.5px; font-weight:700; color:var(--muted-2); margin-bottom:4px;">XP Diperoleh Pengunjung:</div>
                    <div style="display:flex; align-items:baseline; gap:10px;">
                        <span class="meter-xp" id="pgXpValue">+0 XP</span>
                        <span class="meter-rank" id="pgRankLabel">Level 1 Rookie</span>
                    </div>
                </div>
                <p class="meter-copy">
                    Setelah mendaftar, semua hasil kuis dan nilai yang kamu kerjakan akan disimpan otomatis ke profilmu!
                </p>
                <a href="register.php" class="meter-cta">Simpan XP &amp; Daftar Akun 🚀</a>
            </div>
        </div>
    </div>
</section>

<section class="cta-banner-section">
    <div class="cta-banner">
        <div class="cta-decor-1"></div>
        <div class="cta-decor-2"></div>
        <div class="cta-banner-left">
            <div class="pill-eyebrow" style="background:#fff; box-shadow:2.7px 2.7px 0 #1e1b18;">🍋 100% GRATIS UNTUK MEMULAI</div>
            <h2>Siap Naik Level Bahasa<br>Inggrismu Hari Ini?</h2>
            <p>Gabung bersama ribuan pembelajar aktif lainnya. Kuasai kosakata baru tanpa pusing, simpan progres kuismu setiap hari!</p>
        </div>
        <div class="cta-banner-actions">
            <a href="register.php" class="cta-btn-primary">
                <span>Buat Akun Siswa Gratis ✨</span>
                <img src="assets/figma/cta-arrow.svg" alt="" style="width:14px; height:14px;">
            </a>
            <a href="login.php" class="cta-btn-secondary">
                <img src="assets/figma/cta-login-icon.svg" alt="" style="width:16px; height:16px;">
                <span>Masuk dengan Akun</span>
            </a>
        </div>
    </div>
</section>

<footer class="landing-footer">
    <div class="footer-inner">
        <div>
            <div class="footer-brand">
                <span>Vocab<span class="pop">ify</span>!</span>
                <span class="footer-tag">Pantone Pastel Edition 🎨</span>
            </div>
            <p style="font-size:13.5px; color:var(--muted-2); max-width:430px;">
                Platform belajar kosakata Bahasa Inggris bergaya buku catatan interaktif, bernuansa warna pastel Pantone yang manis dan seru setiap hari!
            </p>
        </div>

        <div class="footer-links">
            <a href="setup.php?feature=vocabulary">Kamus Tematik</a>
            <span>•</span>
            <a href="setup.php?feature=flashcard">Flashcard Harian</a>
            <span>•</span>
            <a href="setup.php?feature=quiz">Kuis Kilat</a>
            <span>•</span>
            <a href="setup.php?feature=kata-rumpang">Kata Rumpang</a>
        </div>

        <div style="text-align:right;">
            <div style="font-size:13.5px; font-weight:700;">© <?= date('Y') ?> Vocabify Studio.</div>
            <div style="font-size:12.5px; color:var(--muted-2);">Pantone Pastel Neo-Learning 🌸</div>
        </div>
    </div>
</footer>

<script>
document.querySelectorAll('#pgOptions .pg-option-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const all = document.querySelectorAll('#pgOptions .pg-option-btn');
        all.forEach(b => b.classList.remove('is-correct', 'is-wrong'));

        const fb = document.getElementById('pgFeedback');
        const xp = document.getElementById('pgXpValue');
        const rank = document.getElementById('pgRankLabel');

        if (btn.dataset.correct === '1') {
            btn.classList.add('is-correct');
            fb.style.color = '#2f6b18';
            fb.textContent = '✨ Tepat sekali! Resilient berarti tangguh & mampu bangkit kembali.';
            xp.textContent = '+50 XP';
            rank.textContent = 'Siap Mulai Kuis!';
        } else {
            btn.classList.add('is-wrong');
            fb.style.color = '#b5233e';
            fb.textContent = 'Ups, kurang tepat! Coba pilih jawaban lainnya ya.';
            xp.textContent = '+10 XP';
            rank.textContent = 'Semangat Mencoba!';
        }
    });
});
</script>
</body>
</html>
