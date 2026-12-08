<?php
require_once 'config/config.php';

$result = getAnimeSample();
$data = $result['data'] ?? [];
$titles = $data['titles'] ?? [];

$pageTitle = 'Sample Anime';
include 'includes/header.php';
?>

<h2 class="section-title">Sample yang Bisa Diputar</h2>
<p>Contoh anime dan film untuk menguji integrasi pemutar video.</p>

<div class="row g-3">
    <?php foreach ($titles as $anime): ?>
        <div class="col-md-4">
            <div class="anime-card p-3">
                <h5><?= e($anime['title'] ?? '-') ?></h5>

                <p>Jenis: <?= e($anime['kind'] ?? '-') ?></p>
                <p>ID: <?= e($anime['subjectId'] ?? '-') ?></p>
                <p>Season: <?= e($anime['se'] ?? 0) ?></p>
                <p>Episode: <?= e($anime['ep'] ?? 0) ?></p>

                <a class="btn-detail"
                   href="watch.php?subjectId=<?= urlencode($anime['subjectId'] ?? '') ?>&detailPath=<?= urlencode($anime['detailPath'] ?? '') ?>&se=<?= (int)($anime['se'] ?? 0) ?>&ep=<?= (int)($anime['ep'] ?? 0) ?>">
                    Coba Putar
                </a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<p class="mt-4 text-secondary">
    Terakhir diverifikasi: <?= e($data['verifiedAt'] ?? '-') ?>
</p>

<?php if (!$result['success']): ?>
    <div class="error-box mt-3"><?= e($result['message']) ?></div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>