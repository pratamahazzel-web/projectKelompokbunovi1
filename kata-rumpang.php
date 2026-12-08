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

$cStmt = $pdo->prepare("SELECT * FROM cloze_questions WHERE category_id = ? AND difficulty_level_id = ? ORDER BY id ASC LIMIT 5");
$cStmt->execute([$categoryId, $levelId]);
$questions = $cStmt->fetchAll();

if (empty($questions)) {
    $cStmt = $pdo->prepare("SELECT * FROM cloze_questions WHERE category_id = ? ORDER BY id ASC LIMIT 5");
    $cStmt->execute([$categoryId]);
    $questions = $cStmt->fetchAll();
}

renderAppShellStart('Kata Rumpang', 'kata-rumpang');
?>

<div class="page-eyebrow">LEARNING SPACE / KATA RUMPANG</div>
<h1 class="page-title">Lengkapi kata yang hilang</h1>
<p class="page-subtitle">Baca petunjuk kalimat, lalu ketik kata bahasa Inggris yang tepat.</p>

<div class="session-meta-row">
    <span><?= e($category['name']) ?> &nbsp;/&nbsp; <?= e($level['level_name']) ?></span>
    <span id="clozeCounter">Soal 1 dari <?= count($questions) ?></span>
</div>
<div class="progress-track">
    <div class="progress-fill" id="clozeProgress" style="width: <?= count($questions) > 0 ? round(100 / count($questions), 2) : 0 ?>%;"></div>
</div>

<?php if (empty($questions)): ?>
    <div class="alert-box">Belum ada soal kata rumpang untuk kategori ini.</div>
<?php else: ?>
<div class="question-card">
    <div class="question-card-kicker" id="clozeKicker">KATA RUMPANG &nbsp;/&nbsp; <?= e(strtoupper($category['name'])) ?></div>
    <div class="question-card-text" id="clozeSentence"><?= e($questions[0]['sentence_with_blank']) ?></div>
    <div class="question-card-sub" id="clozeClue">Petunjuk: <?= e($questions[0]['clue']) ?></div>
</div>

<div class="form-group" style="margin-top:26px;">
    <label for="clozeInput" class="form-label">Jawabanmu</label>
    <div class="input-box">
        <img src="assets/figma/nav-rumpang.svg" alt="">
        <input type="text" id="clozeInput" placeholder="Ketik kata bahasa Inggris yang tepat..." autocomplete="off">
    </div>
</div>

<div id="clozeFeedbackBox" style="display:none;"></div>

<div class="learning-actions">
    <button type="button" class="btn-neo btn-neo--white" id="btnPrevCloze" style="min-width:290px;">Soal sebelumnya</button>
    <button type="button" class="btn-neo btn-neo--green btn-neo--wide" id="btnClozeAction">Periksa jawaban</button>
</div>

<script>
const clozeData = <?= json_encode($questions, JSON_UNESCAPED_UNICODE) ?>;
const categoryId = <?= (int)$category['id'] ?>;
const categoryName = <?= json_encode($category['name']) ?>;
const levelId = <?= (int)$level['id'] ?>;
const levelName = <?= json_encode($level['level_name']) ?>;

let cIdx = 0;
const startTime = Date.now();
const cStates = clozeData.map(() => ({ userAnswer: '', checked: false, isCorrect: false }));

const sentenceEl = document.getElementById('clozeSentence');
const clueEl = document.getElementById('clozeClue');
const counterEl = document.getElementById('clozeCounter');
const progressEl = document.getElementById('clozeProgress');
const inputEl = document.getElementById('clozeInput');
const feedbackBox = document.getElementById('clozeFeedbackBox');
const btnPrev = document.getElementById('btnPrevCloze');
const btnAction = document.getElementById('btnClozeAction');

function renderCloze() {
    const q = clozeData[cIdx];
    const st = cStates[cIdx];

    counterEl.textContent = `Soal ${cIdx + 1} dari ${clozeData.length}`;
    progressEl.style.width = `${Math.round(((cIdx + 1) / clozeData.length) * 100)}%`;
    sentenceEl.textContent = q.sentence_with_blank;
    clueEl.textContent = `Petunjuk: ${q.clue || ''}`;

    inputEl.value = st.userAnswer;
    inputEl.disabled = st.checked;

    if (!st.checked) {
        feedbackBox.style.display = 'none';
        btnAction.textContent = 'Periksa jawaban';
        inputEl.focus();
    } else {
        feedbackBox.style.display = 'flex';
        feedbackBox.className = 'feedback-banner ' + (st.isCorrect ? 'feedback-banner--correct' : 'feedback-banner--wrong');
        feedbackBox.innerHTML = `
            <img src="assets/figma/icon-square-check.svg" alt="">
            <div>
                <h4>${st.isCorrect ? `Benar! ${q.correct_answer}` : `Kurang tepat! Jawaban yang benar: "${q.correct_answer}"`}</h4>
                <p>${q.explanation || ''}</p>
            </div>
        `;
        btnAction.textContent = (cIdx === clozeData.length - 1) ? 'Lihat hasil' : 'Soal berikutnya';
    }

    btnPrev.disabled = (cIdx === 0);
}

inputEl.addEventListener('input', () => {
    cStates[cIdx].userAnswer = inputEl.value;
});

inputEl.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') {
        e.preventDefault();
        btnAction.click();
    }
});

btnPrev.addEventListener('click', () => {
    if (cIdx > 0) {
        cIdx--;
        renderCloze();
    }
});

btnAction.addEventListener('click', async () => {
    const st = cStates[cIdx];
    const q = clozeData[cIdx];

    if (!st.checked) {
        const cleaned = inputEl.value.trim().toLowerCase();
        if (!cleaned) {
            inputEl.focus();
            return;
        }
        st.userAnswer = inputEl.value.trim();
        st.checked = true;
        st.isCorrect = (cleaned === q.correct_answer.trim().toLowerCase());
        renderCloze();
        return;
    }

    if (cIdx < clozeData.length - 1) {
        cIdx++;
        renderCloze();
        return;
    }

    // Finish -> save to api/save_result.php
    btnAction.disabled = true;
    btnAction.textContent = 'Menyimpan hasil...';

    const correctCount = cStates.filter(s => s.isCorrect).length;
    const total = clozeData.length;
    const score = Math.round((correctCount / total) * 100);
    const durationSec = Math.max(1, Math.round((Date.now() - startTime) / 1000));

    const wrongItems = [];
    clozeData.forEach((item, i) => {
        if (!cStates[i].isCorrect) {
            wrongItems.push({
                word: item.correct_answer,
                user_answer: cStates[i].userAnswer || '-',
                correct_answer: item.correct_answer
            });
        }
    });

    try {
        await fetch('api/save_result.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                type: 'kata_rumpang',
                category_id: categoryId,
                category_name: categoryName,
                level_id: levelId,
                level_name: levelName,
                total_questions: total,
                correct_answers: correctCount,
                score: score,
                duration_seconds: durationSec,
                wrong_items: wrongItems
            })
        });
    } catch (e) {
        console.error(e);
    }

    window.location.href = 'hasil.php';
});

renderCloze();
</script>
<?php endif; ?>

<?php
renderAppShellEnd();
