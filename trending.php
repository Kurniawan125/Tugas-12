<?php
require_once 'config/config.php';

$page = max(0, (int)($_GET['page'] ?? 0));
$result = getAnimeTrending($page, 24);
$data = $result['data'] ?? [];
$items = $data['items'] ?? [];
$pager = $data['pager'] ?? [];

$pageTitle = 'Trending';
include 'includes/header.php';
?>

<h2 class="section-title">Anime Sedang Trending</h2>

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
    <?php if ($page > 0): ?>
        <a class="btn btn-secondary"
           href="?page=<?= $page - 1 ?>">Sebelumnya</a>
    <?php else: ?>
        <span></span>
    <?php endif; ?>

    <?php if (!empty($pager['hasMore'])): ?>
        <a class="btn btn-danger"
           href="?page=<?= $page + 1 ?>">Berikutnya</a>
    <?php endif; ?>
</div>

<?php if (!$result['success']): ?>
    <div class="error-box mt-3"><?= e($result['message']) ?></div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>