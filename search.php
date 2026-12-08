<?php
require_once 'config/config.php';

$keyword = trim($_GET['keyword'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$type = (int)($_GET['subjectType'] ?? 0);

$result = [
    'success' => true,
    'data' => ['items' => []]
];

if ($keyword !== '') {
    $result = getAnimeSearch($keyword, $page, 15, $type);
}

$items = getItems($result['data'] ?? []);
$pager = $result['data']['pager'] ?? [];

$pageTitle = 'Pencarian';
include 'includes/header.php';
?>

<h2 class="section-title">Pencarian Anime</h2>

<form method="GET" class="filter-box row g-3">
    <div class="col-md-8">
        <input type="search" name="keyword" class="form-control"
               placeholder="Masukkan judul anime..."
               value="<?= e($keyword) ?>" required>
    </div>

    <div class="col-md-2">
        <select name="subjectType" class="form-select">
            <option value="0">Semua</option>
            <option value="1">Film</option>
            <option value="2">Serial</option>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-danger w-100">Cari</button>
    </div>
</form>

<?php if ($keyword !== ''): ?>
    <h5 class="mb-3">Hasil pencarian: <?= e($keyword) ?></h5>

    <div class="row g-3">
        <?php foreach ($items as $anime): ?>
            <div class="col-6 col-md-3 col-lg-2">
                <div class="anime-card">
                    <img src="<?= e(getCover($anime)) ?>">
                    <div class="anime-info">
                        <h6><?= e($anime['title'] ?? '-') ?></h6>
                        <p>⭐ <?= e($anime['rating'] ?? '-') ?></p>
                        <a class="btn-detail"
                           href="detail.php?detailPath=<?= urlencode($anime['detailPath'] ?? '') ?>">
                            Detail
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <?php if ($page > 1): ?>
            <a class="btn btn-secondary"
               href="?keyword=<?= urlencode($keyword) ?>&subjectType=<?= $type ?>&page=<?= $page - 1 ?>">
                Sebelumnya
            </a>
        <?php else: ?>
            <span></span>
        <?php endif; ?>

        <?php if (!empty($pager['hasMore'])): ?>
            <a class="btn btn-danger"
               href="?keyword=<?= urlencode($keyword) ?>&subjectType=<?= $type ?>&page=<?= $page + 1 ?>">
                Berikutnya
            </a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php if (!$result['success']): ?>
    <div class="error-box mt-3"><?= e($result['message']) ?></div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>