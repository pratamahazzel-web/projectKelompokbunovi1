<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/layout.php';

$pdo = getDB();
$categories = $pdo->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll();
$levels     = $pdo->query("SELECT * FROM difficulty_levels ORDER BY sort_order ASC")->fetchAll();

$featureMap = [
    'vocabulary' => [
        'title'  => 'Vocabulary',
        'desc'   => 'Pelajari arti kata, pelafalan, dan contoh kalimat sesuai kategori.',
        'target' => 'vocabulary.php',
        'icon'   => 'assets/figma/nav-vocabulary.svg',
        'unit'   => '10 kata',
    ],
    'flashcard' => [
        'title'  => 'Flashcard',
        'desc'   => 'Latih daya ingatmu dengan kartu bolak-balik interaktif.',
        'target' => 'flashcard.php',
        'icon'   => 'assets/figma/nav-flashcard.svg',
        'unit'   => '10 kartu',
    ],
    'quiz' => [
        'title'  => 'Quiz',
        'desc'   => 'Uji pemahaman dengan soal pilihan ganda.',
        'target' => 'quiz.php',
        'icon'   => 'assets/figma/icon-book-open-check.svg',
        'unit'   => '10 soal',
    ],
    'kata-rumpang' => [
        'title'  => 'Kata Rumpang',
        'desc'   => 'Lengkapi kalimat rumpang dengan mengetik kata bahasa Inggris yang tepat.',
        'target' => 'kata-rumpang.php',
        'icon'   => 'assets/figma/nav-rumpang.svg',
        'unit'   => '5 soal',
    ],
];

$featureKey = $_GET['feature'] ?? 'quiz';
if (!isset($featureMap[$featureKey])) {
    $featureKey = 'quiz';
}
$feature = $featureMap[$featureKey];

$selectedCatId   = (int) ($_GET['category_id'] ?? ($categories[0]['id'] ?? 1));
$selectedLevelId = (int) ($_GET['level_id'] ?? ($levels[0]['id'] ?? 1));

renderAppShellStart('Atur Sesi Belajar', $featureKey);
?>

<div class="page-eyebrow">LEARNING SPACE / PENGATURAN SESI</div>
<h1 class="page-title">Siapkan sesi belajarmu</h1>
<p class="page-subtitle">Pilih kategori dan tingkat kesulitan sebelum mulai.</p>

<div class="selected-feature-banner">
    <div class="selected-feature-left">
        <img src="<?= e($feature['icon']) ?>" alt="">
        <div>
            <h3><?= e($feature['title']) ?></h3>
            <p><?= e($feature['desc']) ?></p>
        </div>
    </div>
    <a href="beranda.php" class="btn-change-feature">Ganti fitur</a>
</div>

<form id="setupForm" method="GET" action="<?= e($feature['target']) ?>">
    <input type="hidden" name="category_id" id="inputCategoryId" value="<?= $selectedCatId ?>">
    <input type="hidden" name="level_id" id="inputLevelId" value="<?= $selectedLevelId ?>">

    <h2 class="setup-step-heading">01 &nbsp;Pilih kategori</h2>
    <div class="category-grid">
        <?php foreach ($categories as $cat): ?>
            <?php $isSelected = ((int)$cat['id'] === $selectedCatId); ?>
            <button type="button"
                    class="select-card category-btn <?= $isSelected ? 'selected-pink' : '' ?>"
                    data-id="<?= (int)$cat['id'] ?>"
                    data-name="<?= e($cat['name']) ?>">
                <div class="select-card-title">
                    <?= e($cat['name']) ?><span class="cat-check"><?= $isSelected ? ' &nbsp;✓' : '' ?></span>
                </div>
                <div class="select-card-sub"><?= e($cat['description']) ?></div>
            </button>
        <?php endforeach; ?>
    </div>

    <h2 class="setup-step-heading">02 &nbsp;Tentukan tingkat kesulitan</h2>
    <div class="difficulty-grid">
        <?php foreach ($levels as $lvl): ?>
            <?php $isSelected = ((int)$lvl['id'] === $selectedLevelId); ?>
            <button type="button"
                    class="select-card level-btn <?= $isSelected ? 'selected-green' : '' ?>"
                    data-id="<?= (int)$lvl['id'] ?>"
                    data-name="<?= e($lvl['level_name']) ?>">
                <div class="select-card-title">
                    <?= e($lvl['level_name']) ?><span class="lvl-check"><?= $isSelected ? ' &nbsp;✓' : '' ?></span>
                </div>
                <div class="select-card-sub"><?= e($lvl['description']) ?></div>
            </button>
        <?php endforeach; ?>
    </div>

    <div class="session-summary-bar" id="sessionSummary">
        <?= e($feature['title']) ?> &nbsp;•&nbsp;
        <span id="summaryCatName"><?= e($categories[0]['name'] ?? 'Kehidupan sehari-hari') ?></span> &nbsp;•&nbsp;
        <span id="summaryLvlName"><?= e($levels[0]['level_name'] ?? 'Mudah') ?></span> &nbsp;•&nbsp;
        <?= e($feature['unit']) ?>
    </div>

    <div class="learning-actions">
        <a href="beranda.php" class="btn-neo btn-neo--white">Kembali</a>
        <button type="submit" class="btn-neo btn-neo--green">Mulai belajar</button>
    </div>
</form>

<script>
const catBtns = document.querySelectorAll('.category-btn');
const lvlBtns = document.querySelectorAll('.level-btn');
const catInput = document.getElementById('inputCategoryId');
const lvlInput = document.getElementById('inputLevelId');
const summaryCat = document.getElementById('summaryCatName');
const summaryLvl = document.getElementById('summaryLvlName');

catBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        catBtns.forEach(b => {
            b.classList.remove('selected-pink');
            b.querySelector('.cat-check').textContent = '';
        });
        btn.classList.add('selected-pink');
        btn.querySelector('.cat-check').innerHTML = ' &nbsp;✓';
        catInput.value = btn.dataset.id;
        summaryCat.textContent = btn.dataset.name;
    });
});

lvlBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        lvlBtns.forEach(b => {
            b.classList.remove('selected-green');
            b.querySelector('.lvl-check').textContent = '';
        });
        btn.classList.add('selected-green');
        btn.querySelector('.lvl-check').innerHTML = ' &nbsp;✓';
        lvlInput.value = btn.dataset.id;
        summaryLvl.textContent = btn.dataset.name;
    });
});
</script>

<?php
renderAppShellEnd();
