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
$cards = $vStmt->fetchAll();

if (empty($cards)) {
    $vStmt = $pdo->prepare("SELECT * FROM vocabularies WHERE category_id = ? ORDER BY id ASC LIMIT 10");
    $vStmt->execute([$categoryId]);
    $cards = $vStmt->fetchAll();
}

renderAppShellStart('Flashcard', 'flashcard');
?>

<div class="page-eyebrow">LEARNING SPACE / FLASHCARD</div>
<h1 class="page-title" id="fcPageTitle">Sedikit demi sedikit, jadi ingat!</h1>
<p class="page-subtitle" id="fcPageSub">Baca katanya, tebak artinya, lalu balik kartunya.</p>

<div class="session-meta-row">
    <span><?= e($category['name']) ?> &nbsp;/&nbsp; <?= e($level['level_name']) ?></span>
    <span id="fcCounter">Kartu 1 dari <?= count($cards) ?></span>
</div>
<div class="progress-track">
    <div class="progress-fill" id="fcProgress" style="width: <?= count($cards) > 0 ? round(100 / count($cards), 2) : 0 ?>%;"></div>
</div>

<?php if (empty($cards)): ?>
    <div class="alert-box">Belum ada flashcard untuk kategori ini.</div>
<?php else: ?>
<div class="flashcard-stage">
    <div class="flashcard-card flashcard-card--front" id="flashcardBox">
        <div class="flashcard-kicker" id="fcKicker">TEBAK ARTINYA</div>
        <img src="assets/figma/icon-book-open.svg" alt="" class="flashcard-icon" id="fcIcon">
        <div class="flashcard-word" id="fcMainWord"><?= e($cards[0]['word']) ?></div>
        <div class="flashcard-sub" id="fcSub"><?= e($cards[0]['phonetic']) ?> &nbsp;•&nbsp; <?= e($cards[0]['part_of_speech']) ?></div>
        <div class="flashcard-prompt" id="fcPrompt">Apa arti kata ini dalam bahasa Indonesia?</div>
        <div class="flashcard-note" id="fcNote">Pikirkan jawabanmu sebelum membalik kartu.</div>
    </div>

    <div class="flashcard-hint-below" id="fcHintBelow">
        Latih ingatanmu, tidak perlu terburu-buru.
    </div>
</div>

<div class="learning-actions" style="margin-top:34px;">
    <button type="button" class="btn-neo btn-neo--white" id="btnPrevCard" style="min-width:260px;">Sebelumnya</button>
    <button type="button" class="btn-neo btn-neo--green" id="btnFlipCard" style="min-width:368px;">Balik kartu</button>
    <button type="button" class="btn-neo btn-neo--white" id="btnNextCard" style="min-width:260px;">Berikutnya</button>
</div>

<script>
const cards = <?= json_encode($cards, JSON_UNESCAPED_UNICODE) ?>;
let cardIdx = 0;
let isFlipped = false;

const box = document.getElementById('flashcardBox');
const pageTitle = document.getElementById('fcPageTitle');
const pageSub = document.getElementById('fcPageSub');
const counterEl = document.getElementById('fcCounter');
const progressEl = document.getElementById('fcProgress');
const kickerEl = document.getElementById('fcKicker');
const iconEl = document.getElementById('fcIcon');
const wordEl = document.getElementById('fcMainWord');
const subEl = document.getElementById('fcSub');
const promptEl = document.getElementById('fcPrompt');
const noteEl = document.getElementById('fcNote');
const hintBelow = document.getElementById('fcHintBelow');
const btnPrev = document.getElementById('btnPrevCard');
const btnFlip = document.getElementById('btnFlipCard');
const btnNext = document.getElementById('btnNextCard');

function renderCard() {
    const c = cards[cardIdx];
    counterEl.textContent = `Kartu ${cardIdx + 1} dari ${cards.length}`;
    progressEl.style.width = `${Math.round(((cardIdx + 1) / cards.length) * 100)}%`;

    if (!isFlipped) {
        box.classList.remove('flashcard-card--back');
        box.classList.add('flashcard-card--front');
        pageTitle.textContent = 'Sedikit demi sedikit, jadi ingat!';
        pageSub.textContent = 'Baca katanya, tebak artinya, lalu balik kartunya.';
        kickerEl.textContent = 'TEBAK ARTINYA';
        iconEl.src = 'assets/figma/icon-book-open.svg';
        wordEl.textContent = c.word;
        subEl.textContent = `${c.phonetic || ''}  •  ${c.part_of_speech || 'noun'}`;
        promptEl.textContent = 'Apa arti kata ini dalam bahasa Indonesia?';
        noteEl.textContent = 'Pikirkan jawabanmu sebelum membalik kartu.';
        hintBelow.textContent = 'Latih ingatanmu, tidak perlu terburu-buru.';
        btnFlip.textContent = 'Balik kartu';
    } else {
        box.classList.remove('flashcard-card--front');
        box.classList.add('flashcard-card--back');
        pageTitle.textContent = 'Sudah ingat artinya?';
        pageSub.textContent = 'Cocokkan jawabanmu dengan arti di balik kartu.';
        kickerEl.textContent = 'INI ARTINYA!';
        iconEl.src = 'assets/figma/icon-book-open-check.svg';
        wordEl.textContent = c.translation;
        subEl.textContent = `${c.word}  •  ${c.part_of_speech_id || c.part_of_speech || ''}`;
        promptEl.textContent = `“${c.example_sentence || ''}”`;
        noteEl.textContent = c.example_translation || '';
        hintBelow.textContent = 'Sudah cocok dengan jawabanmu? Lanjut ke kartu berikutnya.';
        btnFlip.textContent = 'Lihat kata';
    }

    btnPrev.disabled = cardIdx === 0;
    btnNext.textContent = cardIdx === cards.length - 1 ? 'Selesai' : 'Berikutnya';
}

function toggleFlip() {
    isFlipped = !isFlipped;
    renderCard();
}

box.addEventListener('click', toggleFlip);
btnFlip.addEventListener('click', toggleFlip);
btnPrev.addEventListener('click', () => {
    if (cardIdx > 0) {
        cardIdx--;
        isFlipped = false;
        renderCard();
    }
});
btnNext.addEventListener('click', () => {
    if (cardIdx < cards.length - 1) {
        cardIdx++;
        isFlipped = false;
        renderCard();
    } else {
        window.location.href = 'beranda.php';
    }
});

renderCard();
</script>
<?php endif; ?>

<?php
renderAppShellEnd();
