<?php
require_once 'config/config.php';

$id = $_GET['id'] ?? 'anime';

$allowed = ['anime', 'film', 'serial', 'asia', 'bollywood', 'nollywood'];

if (!in_array($id, $allowed, true)) {
    $id = 'anime';
}

$params = ['id' => $id];

foreach (['sort', 'kind', 'genre', 'year', 'page'] as $key) {
    if (isset($_GET[$key]) && $_GET[$key] !== '') {
        $params[$key] = $_GET[$key];
    }
}

$result = getAnimeSection($params);
$data = $result['data'] ?? [];

$items = $data['items'] ?? [];
if (empty($items)) {
    foreach (($data['rows'] ?? []) as $row) {
        $items = array_merge($items, $row['items'] ?? []);
    }
}

$pageTitle = ucfirst($id);
include 'includes/header.php';
?>

<h2 class="section-title"><?= e($data['title'] ?? ucfirst($id)) ?></h2>
<p><?= e($data['tagline'] ?? '') ?></p>

<form class="filter-box row g-3" method="GET">
    <input type="hidden" name="id" value="<?= e($id) ?>">

    <div class="col-md-4">
        <label class="form-label">Urutkan</label>
        <select name="sort" class="form-select">
            <option value="">Default</option>
            <option value="Latest">Terbaru</option>
            <option value="Hottest">Terpopuler</option>
            <option value="Rating">Peringkat</option>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Genre</label>
        <input type="text" name="genre" class="form-control"
               value="<?= e($_GET['genre'] ?? '') ?>" placeholder="Contoh: Action">
    </div>

    <div class="col-md-4">
        <label class="form-label">Tahun</label>
        <input type="number" name="year" class="form-control"
               value="<?= e($_GET['year'] ?? '') ?>" placeholder="2026">
    </div>

    <div class="col-12">
        <button class="btn btn-danger">Terapkan Filter</button>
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