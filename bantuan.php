<?php
require_once __DIR__ . '/includes/layout.php';
renderAppShellStart('Bantuan', 'bantuan');
?>

<div class="page-eyebrow">LEARNING SPACE / BANTUAN</div>
<h1 class="page-title">Panduan Belajar Vocabify</h1>
<p class="page-subtitle">Cara menggunakan seluruh fitur belajar dan menyimpan progres kuismu.</p>

<div class="steps-3-grid" style="margin-bottom:28px;">
    <div class="step-card">
        <div>
            <div class="step-num-box step-num-box--pink" style="margin-bottom:14px;">01</div>
            <h3>Kamus &amp; Flashcard</h3>
            <p>Terbuka bebas kapan saja. Pilih kategori dan level, pelajari arti beserta contoh kalimatnya, atau balik kartu untuk melatih ingatan.</p>
        </div>
    </div>
    <div class="step-card">
        <div>
            <div class="step-num-box step-num-box--yellow" style="margin-bottom:14px;">02</div>
            <h3>Quiz &amp; Kata Rumpang</h3>
            <p>Uji pemahamanmu lewat soal pilihan ganda atau ketik langsung kata bahasa Inggris yang hilang berdasarkan petunjuk kalimat.</p>
        </div>
    </div>
    <div class="step-card">
        <div>
            <div class="step-num-box step-num-box--mint" style="margin-bottom:14px;">03</div>
            <h3>Simpan Progres Kuis</h3>
            <p>Masuk (Login) agar setiap nilai Quiz dan Kata Rumpang yang kamu kerjakan tersimpan otomatis di menu <strong>Hasil belajar</strong>.</p>
        </div>
    </div>
</div>

<div class="review-table-card">
    <h3 style="font-size:20px; font-weight:700; margin-bottom:10px;">Akun Demo untuk Uji Coba</h3>
    <p style="font-size:15px; color:var(--muted);">
        Username: <strong>nabilah</strong> &nbsp;|&nbsp; Password: <strong>password123</strong><br>
        Atau kamu bisa langsung membuat akun baru melalui halaman <a href="register.php" style="text-decoration:underline; font-weight:700;">Daftar Akun</a>.
    </p>
</div>

<div class="learning-actions">
    <a href="beranda.php" class="btn-neo btn-neo--green">Kembali ke Beranda</a>
</div>

<?php
renderAppShellEnd();
