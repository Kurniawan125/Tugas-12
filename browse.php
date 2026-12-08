<?php
require_once 'config/config.php';

$params = [
    'channelId' => $_GET['channelId'] ?? 2,
    'sort' => $_GET['sort'] ?? 'Hottest',
    'page' => max(1, (int)($_GET['page'] ?? 1)),
    'perPage' => min(48, max(1, (int)($_GET['perPage'] ?? 24)))
];

foreach (['genre', 'country'] as $key) {
    if (!empty($_GET[$key])) {
        $params[$key] = $_GET[$key];
    }
}

$result = getAnimeBrowse($params);
$data = $result['data'] ?? [];
$items = getItems($data);

if (!$items && !empty($data['rows'])) {
    foreach ($data['rows'] as $row) {
        $items = array_merge($items, $row['items'] ?? []);
    }
}

$pageTitle = 'Jelajahi';
include 'includes/header.php';
?>

<h2 class="section-title">Jelajahi Anime</h2>

<form method="GET" class="filter-box row g-3">
    <div class="col-md-3">
        <label class="form-label">Kategori</label>
        <select name="channelId" class="form-select">
            <option value="2">Serial</option>
            <option value="1">Film</option>
            <option value="1006">Animasi</option>
        </select>
    </div>

    <div class="col-md-3">
        <label class="form-label">Urutan</label>
        <select name="sort" class="form-select">
            <option value="Hottest">Terpopuler</option>
            <option value="Latest">Terbaru</option>
            <option value="Rating">Peringkat</option>
        </select>
    </div>

    <div class="col-md-3">
        <label class="form-label">Genre</label>
        <input name="genre" class="form-control"
               value="<?= e($_GET['genre'] ?? '') ?>"
               placeholder="Contoh: Anime">
    </div>

    <div class="col-md-3">
        <label class="form-label">Negara</label>
        <input name="country" class="form-control"
               value="<?= e($_GET['country'] ?? '') ?>"
               placeholder="Contoh: Japan">
    </div>

    <div class="col-12">
        <button class="btn btn-danger">Jelajahi</button>
    </div>
</form>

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

<?php if (!$result['success']): ?>
    <div class="error-box mt-3"><?= e($result['message']) ?></div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>