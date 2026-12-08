<?php
require_once __DIR__ . '/includes/layout.php';
$user = currentUser();

renderAppShellStart('Beranda', 'beranda');
?>

<div class="page-eyebrow">LEARNING SPACE / BERANDA</div>
<h1 class="page-title">Pilih petualangan katamu :3</h1>
<p class="page-subtitle">Empat cara seru untuk menambah kosakata bahasa Inggrismu.</p>

<div class="neo-banner-pink">
    <h2>Hai<?= $user ? ' ' . e($user['full_name']) : '' ?>, siap belajar lagi?</h2>
    <p>Pilih cara belajarmu. Kata-kata baru sudah menunggu!</p>
</div>

<h3 style="font-size:23px; font-weight:700; color:var(--ink-dark);">Mau belajar dengan cara apa?</h3>

<div class="beranda-grid">
    <a href="setup.php?feature=vocabulary" class="module-card beranda-card module-card--lilac">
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

    <a href="setup.php?feature=flashcard" class="module-card beranda-card module-card--yellow" style="transform:none;">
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

    <a href="setup.php?feature=kata-rumpang" class="module-card beranda-card module-card--mint">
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

    <a href="setup.php?feature=quiz" class="module-card beranda-card module-card--blue">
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
</div>

<div class="guide-bar">
    01 Pilih fitur &nbsp;&nbsp;&nbsp;→&nbsp;&nbsp;&nbsp; 02 Atur kategori &amp; kesulitan &nbsp;&nbsp;&nbsp;→&nbsp;&nbsp;&nbsp; 03 Mulai belajar
</div>

<?php
renderAppShellEnd();
