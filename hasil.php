<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/layout.php';

$pdo  = getDB();
$user = currentUser();

$lastResult = $_SESSION['last_result'] ?? null;

// Fetch DB history if user is logged in
$historyRows = [];
if ($user) {
    $qHist = $pdo->prepare("
        SELECT 'Quiz' AS jenis, c.name AS kategori, d.level_name AS level_name,
               qr.total_questions, qr.correct_answers, qr.wrong_answers, qr.score, qr.duration_seconds, qr.completed_at
        FROM quiz_results qr
        JOIN categories c ON qr.category_id = c.id
        JOIN difficulty_levels d ON qr.difficulty_level_id = d.id
        WHERE qr.user_id = ?
        UNION ALL
        SELECT 'Kata rumpang' AS jenis, c.name AS kategori, d.level_name AS level_name,
               cr.total_questions, cr.correct_answers, cr.wrong_answers, cr.score, cr.duration_seconds, cr.completed_at
        FROM cloze_results cr
        JOIN categories c ON cr.category_id = c.id
        JOIN difficulty_levels d ON cr.difficulty_level_id = d.id
        WHERE cr.user_id = ?
        ORDER BY completed_at DESC
        LIMIT 20
    ");
    $qHist->execute([$user['id'], $user['id']]);
    $historyRows = $qHist->fetchAll();
}

// If no session result yet, build a preview from the latest DB record if available
$displayResult = $lastResult;
if (!$displayResult && !empty($historyRows)) {
    $latest = $historyRows[0];
    $displayResult = [
        'type'             => $latest['jenis'] === 'Quiz' ? 'quiz' : 'kata_rumpang',
        'type_label'       => $latest['jenis'],
        'category_id'      => 1,
        'category_name'    => $latest['kategori'],
        'level_id'         => 1,
        'level_name'       => $latest['level_name'],
        'total_questions'  => (int)$latest['total_questions'],
        'correct_answers'  => (int)$latest['correct_answers'],
        'wrong_answers'    => (int)$latest['wrong_answers'],
        'score'            => (int)$latest['score'],
        'duration_seconds' => (int)$latest['duration_seconds'],
        'wrong_items'      => [],
        'saved_to_db'      => true,
    ];
}

function formatDuration(int $sec): string {
    $m = floor($sec / 60);
    $s = $sec % 60;
    return sprintf('%02d:%02d', $m, $s);
}

renderAppShellStart('Hasil Belajar', 'hasil');
?>

<div class="page-eyebrow">LEARNING SPACE / HASIL</div>
<h1 class="page-title">Yeay, sesi belajarmu selesai!</h1>
<p class="page-subtitle">Lihat perkembanganmu dan temukan kata yang perlu diulang.</p>

<?php if (!$user): ?>
    <div class="alert-box" style="background:var(--yellow1); display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
        <span>Kamu sedang berada di Mode Tamu. Login untuk menyimpan progres &amp; riwayat nilai kuismu ke database!</span>
        <a href="login.php?redirect=hasil.php" class="btn-pill-auth btn-pill-login" style="font-size:13px; padding:6px 16px; transform:none;">Login Sekarang</a>
    </div>
<?php endif; ?>

<?php if ($displayResult): ?>
    <div class="result-hero-card">
        <img src="assets/figma/icon-trophy.svg" alt="Trophy">
        <div>
            <h2><?= $displayResult['score'] >= 70 ? 'Kerja bagus, terus bertumbuh! :3' : 'Tetap semangat, ayo latihan lagi! :3' ?></h2>
            <div class="result-hero-meta">
                <?= e($displayResult['type_label']) ?> &nbsp;•&nbsp; <?= e($displayResult['category_name']) ?> &nbsp;•&nbsp; <?= e($displayResult['level_name']) ?>
            </div>
            <div class="result-hero-scoreline">
                Kamu menjawab <?= (int)$displayResult['correct_answers'] ?> dari <?= (int)$displayResult['total_questions'] ?> soal dengan benar.
            </div>
            <div class="result-hero-duration">
                Sesi selesai &nbsp;•&nbsp; Durasi belajar <?= formatDuration((int)$displayResult['duration_seconds']) ?>
                <?= !empty($displayResult['saved_to_db']) ? ' • Tersimpan ke akun' : ' • Mode tamu (belum tersimpan)' ?>
            </div>
        </div>
    </div>

    <div class="stats-3-grid">
        <div class="stat-card stat-card--pink">
            <div class="stat-card-value"><?= (int)$displayResult['score'] ?> / 100</div>
            <div class="stat-card-label">Skor akhir</div>
        </div>
        <div class="stat-card stat-card--green">
            <div class="stat-card-value"><?= (int)$displayResult['correct_answers'] ?> soal</div>
            <div class="stat-card-label">Jawaban benar</div>
        </div>
        <div class="stat-card stat-card--yellow">
            <div class="stat-card-value"><?= (int)$displayResult['wrong_answers'] ?> soal</div>
            <div class="stat-card-label">Jawaban salah</div>
        </div>
    </div>

    <?php if (!empty($displayResult['wrong_items'])): ?>
        <h3 style="font-size:22px; font-weight:700; margin-bottom:14px;">Kata untuk kamu ulang</h3>
        <div class="review-table-card">
            <table class="review-table">
                <thead>
                    <tr>
                        <th>Kata</th>
                        <th>Jawabanmu</th>
                        <th>Arti / Jawaban Benar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($displayResult['wrong_items'] as $wi): ?>
                        <tr>
                            <td><strong><?= e($wi['word']) ?></strong></td>
                            <td><?= e($wi['user_answer']) ?></td>
                            <td><strong><?= e($wi['correct_answer']) ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <p style="font-size:17px; color:var(--muted); margin-top:16px;">Mau belajar lagi? Ulangi sesi ini atau pilih tantangan baru.</p>

    <div class="learning-actions">
        <a href="beranda.php" class="btn-neo btn-neo--white btn-neo--wide">Kembali ke beranda</a>
        <?php
            $retryHref = ($displayResult['type'] === 'kata_rumpang' ? 'kata-rumpang.php' : 'quiz.php')
                . '?category_id=' . (int)$displayResult['category_id']
                . '&level_id=' . (int)$displayResult['level_id'];
        ?>
        <a href="<?= e($retryHref) ?>" class="btn-neo btn-neo--green btn-neo--wide">Belajar lagi</a>
    </div>
<?php else: ?>
    <div class="neo-banner-pink">
        <h2>Belum ada sesi kuis yang selesai</h2>
        <p>Yuk kerjakan Quiz atau Kata Rumpang terlebih dahulu untuk melihat skor dan progres belajarmu!</p>
    </div>
    <a href="beranda.php" class="btn-neo btn-neo--green">Mulai Belajar</a>
<?php endif; ?>

<?php if ($user && !empty($historyRows)): ?>
    <h3 style="font-size:22px; font-weight:700; margin:40px 0 14px;">Riwayat Progres Kuis Tersimpan (<?= e($user['username']) ?>)</h3>
    <div class="review-table-card">
        <table class="review-table">
            <thead>
                <tr>
                    <th>Modul</th>
                    <th>Kategori</th>
                    <th>Level</th>
                    <th>Benar</th>
                    <th>Skor</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($historyRows as $row): ?>
                    <tr>
                        <td><strong><?= e($row['jenis']) ?></strong></td>
                        <td><?= e($row['kategori']) ?></td>
                        <td><?= e($row['level_name']) ?></td>
                        <td><?= (int)$row['correct_answers'] ?> / <?= (int)$row['total_questions'] ?></td>
                        <td><strong><?= (int)$row['score'] ?> / 100</strong></td>
                        <td><?= e(date('d M Y, H:i', strtotime($row['completed_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php
renderAppShellEnd();
