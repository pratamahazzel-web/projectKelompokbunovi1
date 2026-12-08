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

$qStmt = $pdo->prepare("SELECT * FROM quiz_questions WHERE category_id = ? AND difficulty_level_id = ? ORDER BY id ASC LIMIT 10");
$qStmt->execute([$categoryId, $levelId]);
$questions = $qStmt->fetchAll();

if (empty($questions)) {
    $qStmt = $pdo->prepare("SELECT * FROM quiz_questions WHERE category_id = ? ORDER BY id ASC LIMIT 10");
    $qStmt->execute([$categoryId]);
    $questions = $qStmt->fetchAll();
}

$oStmt = $pdo->prepare("SELECT id, option_text, is_correct FROM quiz_options WHERE quiz_question_id = ? ORDER BY id ASC");
foreach ($questions as &$q) {
    $oStmt->execute([$q['id']]);
    $q['options'] = $oStmt->fetchAll();
}
unset($q);

renderAppShellStart('Quiz', 'quiz');
?>

<div class="page-eyebrow">LEARNING SPACE / QUIZ</div>
<h1 class="page-title">Waktunya menguji pemahaman!</h1>
<p class="page-subtitle">Pilih satu jawaban yang paling tepat.</p>

<div class="session-meta-row">
    <span><?= e($category['name']) ?> &nbsp;/&nbsp; <?= e($level['level_name']) ?></span>
    <span id="quizCounter">Soal 1 dari <?= count($questions) ?></span>
</div>
<div class="progress-track">
    <div class="progress-fill" id="quizProgress" style="width: <?= count($questions) > 0 ? round(100 / count($questions), 2) : 0 ?>%;"></div>
</div>

<?php if (empty($questions)): ?>
    <div class="alert-box">Belum ada soal kuis untuk kategori ini.</div>
<?php else: ?>
<div class="question-card">
    <div class="question-card-kicker">QUIZ &nbsp;/&nbsp; PILIHAN GANDA</div>
    <div class="question-card-text" id="quizQuestionText"><?= e($questions[0]['question']) ?></div>
    <div class="question-card-sub" id="quizExampleContext"><?= e($questions[0]['example_context']) ?></div>
</div>

<div class="quiz-options-grid" id="quizOptionsGrid"></div>

<div id="quizStatusText" style="font-size:16px; color:var(--muted); min-height:24px;">
    Pilih salah satu jawaban di atas.
</div>

<div id="quizFeedbackBox" style="display:none;"></div>

<div class="learning-actions">
    <button type="button" class="btn-neo btn-neo--white" id="btnPrevQuiz" style="min-width:290px;">Soal sebelumnya</button>
    <button type="button" class="btn-neo btn-neo--green btn-neo--wide" id="btnCheckOrNext">Periksa jawaban</button>
</div>

<script>
const quizData = <?= json_encode($questions, JSON_UNESCAPED_UNICODE) ?>;
const categoryId = <?= (int)$category['id'] ?>;
const categoryName = <?= json_encode($category['name']) ?>;
const levelId = <?= (int)$level['id'] ?>;
const levelName = <?= json_encode($level['level_name']) ?>;

const letters = ['A', 'B', 'C', 'D'];
let idx = 0;
const startTime = Date.now();

// Track per-question state: { selectedIndex, checked, isCorrect }
const states = quizData.map(() => ({ selectedIndex: null, checked: false, isCorrect: false }));

const grid = document.getElementById('quizOptionsGrid');
const qText = document.getElementById('quizQuestionText');
const qContext = document.getElementById('quizExampleContext');
const counterEl = document.getElementById('quizCounter');
const progressEl = document.getElementById('quizProgress');
const statusEl = document.getElementById('quizStatusText');
const feedbackBox = document.getElementById('quizFeedbackBox');
const btnPrev = document.getElementById('btnPrevQuiz');
const btnAction = document.getElementById('btnCheckOrNext');

function renderQuestion() {
    const q = quizData[idx];
    const st = states[idx];

    counterEl.textContent = `Soal ${idx + 1} dari ${quizData.length}`;
    progressEl.style.width = `${Math.round(((idx + 1) / quizData.length) * 100)}%`;
    qText.textContent = q.question;
    qContext.textContent = q.example_context || '';

    grid.innerHTML = '';
    q.options.forEach((opt, i) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'quiz-option-btn';

        if (!st.checked && st.selectedIndex === i) {
            btn.classList.add('selected');
        } else if (st.checked) {
            btn.disabled = true;
            if (parseInt(opt.is_correct, 10) === 1) {
                btn.classList.add('correct');
            } else if (st.selectedIndex === i) {
                btn.classList.add('wrong');
            }
        }

        const badge = document.createElement('span');
        badge.className = 'quiz-option-letter';
        badge.textContent = letters[i] || (i + 1);

        const label = document.createElement('span');
        label.className = 'quiz-option-text';
        label.textContent = opt.option_text + ((!st.checked && st.selectedIndex === i) ? '   ✓' : '');

        btn.appendChild(badge);
        btn.appendChild(label);

        btn.addEventListener('click', () => {
            if (st.checked) return;
            st.selectedIndex = i;
            renderQuestion();
        });

        grid.appendChild(btn);
    });

    if (!st.checked) {
        feedbackBox.style.display = 'none';
        statusEl.textContent = st.selectedIndex === null
            ? 'Pilih salah satu jawaban di atas.'
            : 'Satu jawaban dipilih. Periksa jawabanmu sebelum melanjutkan.';
        btnAction.textContent = 'Periksa jawaban';
        btnAction.disabled = (st.selectedIndex === null);
    } else {
        statusEl.textContent = '';
        feedbackBox.style.display = 'flex';
        feedbackBox.className = 'feedback-banner ' + (st.isCorrect ? 'feedback-banner--correct' : 'feedback-banner--wrong');
        feedbackBox.innerHTML = `
            <img src="assets/figma/icon-square-check.svg" alt="">
            <div>
                <h4>${st.isCorrect ? 'Benar! Jawabanmu tepat.' : 'Kurang tepat!'}</h4>
                <p>${q.explanation || ''}</p>
            </div>
        `;
        btnAction.disabled = false;
        btnAction.textContent = (idx === quizData.length - 1) ? 'Lihat hasil' : 'Soal berikutnya';
    }

    btnPrev.disabled = (idx === 0);
}

btnPrev.addEventListener('click', () => {
    if (idx > 0) {
        idx--;
        renderQuestion();
    }
});

btnAction.addEventListener('click', async () => {
    const st = states[idx];
    const q = quizData[idx];

    if (!st.checked) {
        if (st.selectedIndex === null) return;
        const chosen = q.options[st.selectedIndex];
        st.checked = true;
        st.isCorrect = parseInt(chosen.is_correct, 10) === 1;
        renderQuestion();
        return;
    }

    if (idx < quizData.length - 1) {
        idx++;
        renderQuestion();
        return;
    }

    // Finish Quiz -> submit to api/save_result.php
    btnAction.disabled = true;
    btnAction.textContent = 'Menyimpan hasil...';

    const correctCount = states.filter(s => s.isCorrect).length;
    const total = quizData.length;
    const score = Math.round((correctCount / total) * 100);
    const durationSec = Math.max(1, Math.round((Date.now() - startTime) / 1000));

    const wrongItems = [];
    quizData.forEach((item, i) => {
        if (!states[i].isCorrect) {
            const chosenOpt = item.options[states[i].selectedIndex];
            const rightOpt = item.options.find(o => parseInt(o.is_correct, 10) === 1);
            wrongItems.push({
                word: item.word_label || item.question,
                user_answer: chosenOpt ? chosenOpt.option_text : '-',
                correct_answer: rightOpt ? rightOpt.option_text : '-'
            });
        }
    });

    try {
        await fetch('api/save_result.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                type: 'quiz',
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

renderQuestion();
</script>
<?php endif; ?>

<?php
renderAppShellEnd();
