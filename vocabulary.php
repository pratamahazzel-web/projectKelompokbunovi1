<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/layout.php';

$pdo = getDB();
$categoryId = (int) ($_GET['category_id'] ?? 1);
$levelId    = (int) ($_GET['level_id'] ?? 1);

$catStmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$catStmt->execute([$categoryId]);
$category = $catStmt->fetch() ?: ['id' => 1, 'name' => 'Kehidupan sehari-hari'];

$lvlStmt = $pdo->prepare("SELECT * FROM difficulty_levels WHERE id = ?");
$lvlStmt->execute([$levelId]);
$level = $lvlStmt->fetch() ?: ['id' => 1, 'level_name' => 'Mudah'];

$vStmt = $pdo->prepare("SELECT * FROM vocabularies WHERE category_id = ? AND difficulty_level_id = ? ORDER BY id ASC LIMIT 10");
$vStmt->execute([$categoryId, $levelId]);
$words = $vStmt->fetchAll();

if (empty($words)) {
    $vStmt = $pdo->prepare("SELECT * FROM vocabularies WHERE category_id = ? ORDER BY id ASC LIMIT 10");
    $vStmt->execute([$categoryId]);
    $words = $vStmt->fetchAll();
}

renderAppShellStart('Kamus Tematik', 'vocabulary');
?>

<div class="page-eyebrow">LEARNING SPACE / VOCABULARY</div>
<h1 class="page-title">Kamus tematik</h1>
<p class="page-subtitle">Temukan arti kata dan pelajari penggunaannya dalam kalimat.</p>

<div class="session-meta-row">
    <span><?= e($category['name']) ?> &nbsp;/&nbsp; <?= e($level['level_name']) ?></span>
    <span id="wordCounter">Kata 1 dari <?= count($words) ?></span>
</div>
<div class="progress-track">
    <div class="progress-fill" id="progressFill" style="width: <?= count($words) > 0 ? round(100 / count($words), 2) : 0 ?>%;"></div>
</div>

<?php if (empty($words)): ?>
    <div class="alert-box">Belum ada kosakata untuk kategori ini. <a href="setup.php?feature=vocabulary" style="text-decoration:underline;">Pilih kategori lain</a></div>
<?php else: ?>
<div class="vocab-split">
    <div class="vocab-list-card">
        <div class="vocab-list-header">
            <h3>Kosakata hari ini</h3>
            <p><?= count($words) ?> kata • pilih untuk melihat arti</p>
        </div>
        <div class="vocab-items" id="vocabList">
            <?php foreach ($words as $idx => $w): ?>
                <button type="button"
                        class="vocab-item-btn <?= $idx === 0 ? 'active' : '' ?>"
                        data-index="<?= $idx ?>">
                    <span><?= e($w['word']) ?></span>
                    <span class="vocab-arrow"><?= $idx === 0 ? '→' : '' ?></span>
                </button>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="vocab-detail-card">
        <div>
            <div class="vocab-detail-kicker" id="detailPosKicker">VOCABULARY &nbsp;/&nbsp; <?= e(strtoupper($words[0]['part_of_speech'] ?? 'NOUN')) ?></div>
            <div class="vocab-word-row">
                <div class="vocab-word-big" id="detailWord"><?= e($words[0]['word']) ?></div>
                <button type="button" class="btn-speak" id="btnSpeak" title="Dengarkan pelafalan">🔊 Dengarkan</button>
            </div>
            <div class="vocab-phonetic" id="detailPhonetic">
                <?= e($words[0]['phonetic']) ?> &nbsp;•&nbsp; <?= e($words[0]['part_of_speech_id'] ?: $words[0]['part_of_speech']) ?>
            </div>

            <div class="vocab-translation-box">
                <div class="label">ARTI BAHASA INDONESIA</div>
                <div class="meaning" id="detailTranslation"><?= e($words[0]['translation']) ?></div>
            </div>
        </div>

        <div>
            <div class="vocab-example-label">Contoh kalimat</div>
            <div class="vocab-example-en" id="detailExampleEn">“<?= e($words[0]['example_sentence']) ?>”</div>
            <div class="vocab-example-id" id="detailExampleId"><?= e($words[0]['example_translation']) ?></div>
        </div>
    </div>
</div>

<div class="learning-actions">
    <button type="button" class="btn-neo btn-neo--white" id="btnPrev" style="min-width:290px;">Kata sebelumnya</button>
    <button type="button" class="btn-neo btn-neo--green" id="btnNext">Kata berikutnya</button>
</div>

<script>
const vocabData = <?= json_encode($words, JSON_UNESCAPED_UNICODE) ?>;
let currentIdx = 0;

const listBtns = document.querySelectorAll('.vocab-item-btn');
const counterEl = document.getElementById('wordCounter');
const progressEl = document.getElementById('progressFill');
const prevBtn = document.getElementById('btnPrev');
const nextBtn = document.getElementById('btnNext');

function selectWord(index) {
    if (index < 0 || index >= vocabData.length) return;
    currentIdx = index;
    const item = vocabData[index];

    listBtns.forEach((btn, i) => {
        const active = i === index;
        btn.classList.toggle('active', active);
        btn.querySelector('.vocab-arrow').textContent = active ? '→' : '';
    });

    document.getElementById('detailPosKicker').textContent = `VOCABULARY  /  ${(item.part_of_speech || 'NOUN').toUpperCase()}`;
    document.getElementById('detailWord').textContent = item.word;
    document.getElementById('detailPhonetic').textContent = `${item.phonetic || ''}  •  ${item.part_of_speech_id || item.part_of_speech || ''}`;
    document.getElementById('detailTranslation').textContent = item.translation;
    document.getElementById('detailExampleEn').textContent = `“${item.example_sentence || ''}”`;
    document.getElementById('detailExampleId').textContent = item.example_translation || '';

    counterEl.textContent = `Kata ${index + 1} dari ${vocabData.length}`;
    progressEl.style.width = `${Math.round(((index + 1) / vocabData.length) * 100)}%`;

    prevBtn.disabled = index === 0;
    nextBtn.textContent = index === vocabData.length - 1 ? 'Selesai belajar' : 'Kata berikutnya';
}

listBtns.forEach(btn => {
    btn.addEventListener('click', () => selectWord(parseInt(btn.dataset.index, 10)));
});

prevBtn.addEventListener('click', () => selectWord(currentIdx - 1));
nextBtn.addEventListener('click', () => {
    if (currentIdx < vocabData.length - 1) {
        selectWord(currentIdx + 1);
    } else {
        window.location.href = 'beranda.php';
    }
});

document.getElementById('btnSpeak').addEventListener('click', () => {
    if ('speechSynthesis' in window) {
        window.speechSynthesis.cancel();
        const utter = new SpeechSynthesisUtterance(vocabData[currentIdx].word);
        utter.lang = 'en-US';
        window.speechSynthesis.speak(utter);
    }
});

selectWord(0);
</script>
<?php endif; ?>

<?php
renderAppShellEnd();
