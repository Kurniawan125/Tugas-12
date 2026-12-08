
<?php
require_once 'config/config.php';


/* =========================================
   MENGAMBIL PARAMETER FILTER
========================================= */

$kind = $_GET['kind'] ?? 'anime';
$sort = $_GET['sort'] ?? 'Hottest';
$country = trim($_GET['country'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));


/* =========================================
   VALIDASI JENIS ANIME
========================================= */

$allowedKinds = ['anime', 'film', 'serial'];

if (!in_array($kind, $allowedKinds, true)) {
    $kind = 'anime';
}


/* =========================================
   VALIDASI URUTAN
========================================= */

$allowedSorts = ['Hottest', 'Latest', 'Rating'];

if (!in_array($sort, $allowedSorts, true)) {
    $sort = 'Hottest';
}


/* =========================================
   MEMANGGIL API PLAYABLE
========================================= */

$result = getAnimePlayable(
    $kind,
    $sort,
    $country,
    $page,
    24
);

$data = $result['data'] ?? [];

$items = $data['items'] ?? [];
$pager = $data['pager'] ?? [];


/* =========================================
   JUDUL HALAMAN
========================================= */

$pageTitle = 'Judul yang Bisa Diputar';

include 'includes/header.php';
?>


<h2 class="section-title">
    Judul yang Bisa Diputar
</h2>


<!-- =====================================
     FORM FILTER
===================================== -->

<form method="GET" class="filter-box row g-3">

    <div class="col-md-4">
        <label class="form-label">Jenis</label>

        <select name="kind" class="form-select">

            <option value="anime"
                <?= $kind === 'anime' ? 'selected' : '' ?>>
                Anime
            </option>

            <option value="film"
                <?= $kind === 'film' ? 'selected' : '' ?>>
                Film
            </option>

            <option value="serial"
                <?= $kind === 'serial' ? 'selected' : '' ?>>
                Serial
            </option>

        </select>
    </div>


    <div class="col-md-4">
        <label class="form-label">Urutkan</label>

        <select name="sort" class="form-select">

            <option value="Hottest"
                <?= $sort === 'Hottest' ? 'selected' : '' ?>>
                Terpopuler
            </option>

            <option value="Latest"
                <?= $sort === 'Latest' ? 'selected' : '' ?>>
                Terbaru
            </option>

            <option value="Rating"
                <?= $sort === 'Rating' ? 'selected' : '' ?>>
                Peringkat
            </option>

        </select>
    </div>


    <div class="col-md-4">
        <label class="form-label">Negara</label>

        <input
            type="text"
            name="country"
            class="form-control"
            value="<?= e($country) ?>"
            placeholder="Contoh: Japan"
        >
    </div>


    <div class="col-12">
        <button type="submit" class="btn btn-danger">
            Tampilkan
        </button>
    </div>

</form>


<!-- =====================================
     DAFTAR ANIME
===================================== -->

<div class="row g-3">

    <?php if ($result['success'] && !empty($items)): ?>

        <?php foreach ($items as $anime): ?>

            <?php
            $subjectId = $anime['subjectId'] ?? '';
            $detailPath = $anime['detailPath'] ?? '';

            $season = $anime['playable']['se'] ?? 1;
            $episode = $anime['playable']['ep'] ?? 1;

            $cover = getCover($anime);
            ?>

            <div class="col-6 col-md-3 col-lg-2">

                <div class="anime-card">

                    <?php if (!empty($cover)): ?>

                        <img
                            src="<?= e($cover) ?>"
                            alt="<?= e($anime['title'] ?? 'Anime') ?>"
                            loading="lazy"
                        >

                    <?php else: ?>

                        <div class="no-cover">
                            Gambar tidak tersedia
                        </div>

                    <?php endif; ?>


                    <div class="anime-info">

                        <h6>
                            <?= e($anime['title'] ?? '-') ?>
                        </h6>


                        <p>
                            Season <?= e($season) ?>,
                            Episode <?= e($episode) ?>
                        </p>


                        <?php if ($subjectId !== '' && $detailPath !== ''): ?>

                            <a
                                class="btn-detail"
                                href="watch.php?subjectId=<?= urlencode($subjectId) ?>&detailPath=<?= urlencode($detailPath) ?>&se=<?= (int)$season ?>&ep=<?= (int)$episode ?>"
                            >
                                Watch Now
                            </a>

                        <?php else: ?>

                            <span class="text-muted">
                                Data pemutaran tidak tersedia
                            </span>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>


    <?php elseif ($result['success']): ?>

        <div class="col-12">
            <div class="alert alert-warning">
                Belum ada judul yang bisa ditampilkan.
            </div>
        </div>

    <?php endif; ?>

</div>


<!-- =====================================
     PESAN ERROR API
===================================== -->

<?php if (!$result['success']): ?>

    <div class="alert alert-danger mt-3">

        <h5>Gagal Mengambil Data Anime</h5>

        <p>
            <?= e($result['message']) ?>
        </p>

        <?php if (!empty($result['debug'])): ?>

            <hr>

            <strong>Respons asli dari API:</strong>

            <pre style="
                white-space: pre-wrap;
                overflow-wrap: anywhere;
                font-size: 13px;
            "><?= e($result['debug']) ?></pre>

        <?php endif; ?>

    </div>

<?php endif; ?>


<!-- =====================================
     PAGINATION
===================================== -->

<div class="d-flex justify-content-between mt-4">

    <?php if ($page > 1): ?>

        <a
            class="btn btn-secondary"
            href="?kind=<?= urlencode($kind) ?>&sort=<?= urlencode($sort) ?>&country=<?= urlencode($country) ?>&page=<?= $page - 1 ?>"
        >
            Sebelumnya
        </a>

    <?php else: ?>

        <span></span>

    <?php endif; ?>


    <?php if (!empty($pager['hasMore'])): ?>

        <a
            class="btn btn-danger"
            href="?kind=<?= urlencode($kind) ?>&sort=<?= urlencode($sort) ?>&country=<?= urlencode($country) ?>&page=<?= $page + 1 ?>"
        >
            Berikutnya
        </a>

    <?php endif; ?>

</div>


<?php include 'includes/footer.php'; ?>
