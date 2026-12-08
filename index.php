<?php
require_once 'config/config.php';

$pageTitle = 'Beranda';
$result = getAnimeHome();
$data = $result['data'] ?? [];

$banners = $data['banners'] ?? [];
$rows = $data['rows'] ?? [];

include 'includes/header.php';
?>

<?php if (!$result['success']): ?>
    <div class="error-box"><?= e($result['message']) ?></div>
<?php endif; ?>

<?php if (!empty($banners)): ?>
    <?php $banner = $banners[0]; ?>
    <section class="hero"
        style="background-image:linear-gradient(90deg,#101018,transparent),url('<?= e($banner['backdrop'] ?? $banner['cover'] ?? '') ?>')">
        <div>
            <h1><?= e($banner['title'] ?? 'Selamat Datang di AnimeCloud') ?></h1>
            <p><?= e($banner['description'] ?? '') ?></p>

            <?php if (!empty($banner['detailPath'])): ?>
                <a href="detail.php?detailPath=<?= urlencode($banner['detailPath']) ?>"
                   class="btn btn-danger">Lihat Detail</a>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>

<?php foreach ($rows as $row): ?>
    <h3 class="section-title"><?= e($row['title'] ?? 'Katalog Anime') ?></h3>

    <div class="row g-3">
        <?php foreach (($row['items'] ?? []) as $anime): ?>
            <div class="col-6 col-md-3 col-lg-2">
                <div class="anime-card">
                    <img src="<?= e(getCover($anime)) ?>"
                         alt="<?= e($anime['title'] ?? 'Anime') ?>">

                    <div class="anime-info">
                        <h6><?= e($anime['title'] ?? 'Tanpa Judul') ?></h6>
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
<?php endforeach; ?>

<?php include 'includes/footer.php'; ?>