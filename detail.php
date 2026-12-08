<?php
require_once 'config/config.php';

$detailPath = trim($_GET['detailPath'] ?? '');

if ($detailPath === '') {
    exit('Detail anime tidak ditemukan.');
}

$result = getAnimeDetail($detailPath);
$data = $result['data'] ?? [];
$subject = $data['subject'] ?? [];
$seasons = $data['resource']['seasons'] ?? [];

$pageTitle = $subject['title'] ?? 'Detail Anime';
include 'includes/header.php';
?>

<?php if (!$result['success']): ?>
    <div class="error-box"><?= e($result['message']) ?></div>
<?php else: ?>

<div class="row g-4">
    <div class="col-md-4">
        <img class="detail-cover"
             src="<?= e(getCover($subject)) ?>"
             alt="<?= e($subject['title'] ?? '') ?>">
    </div>

    <div class="col-md-8">
        <h2><?= e($subject['title'] ?? '-') ?></h2>

        <p>Genre: <?= e($subject['genre'] ?? '-') ?></p>
        <p>Tanggal rilis: <?= e($subject['releaseDate'] ?? '-') ?></p>
        <p>Negara: <?= e($subject['countryName'] ?? '-') ?></p>
        <p>Rating: ⭐ <?= e($subject['imdbRatingValue'] ?? '-') ?></p>

        <p><?= e($subject['description'] ?? '') ?></p>

        <h5 class="mt-4">Pilih Episode</h5>

        <form action="watch.php" method="GET" class="filter-box">
            <input type="hidden" name="subjectId"
                   value="<?= e($subject['subjectId'] ?? '') ?>">

            <input type="hidden" name="detailPath"
                   value="<?= e($subject['detailPath'] ?? $detailPath) ?>">

            <?php if ((int)($subject['subjectType'] ?? 0) === 1): ?>
                <input type="hidden" name="se" value="0">
                <input type="hidden" name="ep" value="0">
            <?php else: ?>
                <label class="form-label">Season</label>
                <select name="se" class="form-select mb-3">
                    <?php if (!empty($seasons)): ?>
                        <?php foreach ($seasons as $season): ?>
                            <option value="<?= (int)$season['se'] ?>">
                                Season <?= (int)$season['se'] ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="1">Season 1</option>
                    <?php endif; ?>
                </select>

                <label class="form-label">Episode</label>
                <input type="number" name="ep"
                       class="form-control mb-3"
                       min="1" value="1" required>
            <?php endif; ?>

            <button class="btn btn-danger">▶ Watch Anime</button>
        </form>
    </div>
</div>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>