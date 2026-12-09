
<?php
require_once 'config/config.php';

$pageTitle = 'Beranda';
$result = getAnimeHome();

$data = $result['data'] ?? [];
$banners = $data['banners'] ?? [];
$rows = $data['rows'] ?? [];

// Fungsi untuk mengambil URL gambar secara aman
function getSafeCover($anime)
{
    $cover = getCover($anime);

    if (is_array($cover)) {
        $cover = '';
    }

    $cover = trim((string) $cover);

    // Pastikan URL gambar menggunakan HTTP atau HTTPS
    if (!filter_var($cover, FILTER_VALIDATE_URL)) {
        return '';
    }

    $scheme = parse_url($cover, PHP_URL_SCHEME);

    if (!in_array(strtolower((string) $scheme), ['http', 'https'])) {
        return '';
    }

    return $cover;
}

include 'includes/header.php';
?>

<style>
/* Poster anime */
.anime-card img {
    width: 100%;
    height: 230px;
    object-fit: cover;
    display: block;
    background: #252535;
}

/* Tampilan ketika poster gagal dimuat */
.poster-placeholder {
    width: 100%;
    height: 230px;
    background: #252535;
    color: #aaa;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 12px;
    font-size: 14px;
}

/* Banner */
.hero {
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

/* Kartu */
.anime-card {
    overflow: hidden;
}
</style>

<?php if (empty($result['success'])): ?>
    <div class="error-box">
        <?= e($result['message'] ?? 'Gagal mengambil data dari API.') ?>
    </div>
<?php endif; ?>

<?php if (!empty($banners)): ?>
    <?php $banner = $banners[0]; ?>

    <?php
    $bannerImage = $banner['backdrop']
        ?? $banner['cover']
        ?? '';

    $bannerImage = trim((string) $bannerImage);

    if (
        !filter_var($bannerImage, FILTER_VALIDATE_URL) ||
        !in_array(
            strtolower((string) parse_url($bannerImage, PHP_URL_SCHEME)),
            ['http', 'https']
        )
    ) {
        $bannerImage = '';
    }
    ?>

    <section class="hero"
        <?php if ($bannerImage): ?>
            style="background-image:
            linear-gradient(90deg,#101018,transparent),
            url('<?= e($bannerImage) ?>')"
        <?php endif; ?>>

        <div>
            <h1>
                <?= e($banner['title'] ?? 'Selamat Datang di AnimeCloud') ?>
            </h1>

            <p>
                <?= e($banner['description'] ?? '') ?>
            </p>

            <?php if (!empty($banner['detailPath'])): ?>
                <a href="detail.php?detailPath=<?= urlencode($banner['detailPath']) ?>"
                   class="btn btn-danger">
                    Lihat Detail
                </a>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>


<?php if (!empty($rows)): ?>

    <?php foreach ($rows as $row): ?>

        <h3 class="section-title">
            <?= e($row['title'] ?? 'Katalog Anime') ?>
        </h3>

        <div class="row g-3">

            <?php foreach (($row['items'] ?? []) as $anime): ?>

                <?php
                $title = $anime['title'] ?? 'Tanpa Judul';
                $cover = getSafeCover($anime);
                $rating = $anime['rating'] ?? '-';
                $detailPath = $anime['detailPath'] ?? '';
                ?>

                <div class="col-6 col-md-3 col-lg-2">

                    <div class="anime-card">

                        <?php if (!empty($cover)): ?>

                            <img
                                src="<?= e($cover) ?>"
                                alt="<?= e($title) ?>"
                                loading="lazy"
                                referrerpolicy="no-referrer"
                                onerror="this.style.display='none';
                                this.nextElementSibling.style.display='flex';"
                            >

                            <div class="poster-placeholder"
                                 style="display:none;">
                                Poster tidak tersedia
                            </div>

                        <?php else: ?>

                            <div class="poster-placeholder">
                                Poster tidak tersedia
                            </div>

                        <?php endif; ?>

                        <div class="anime-info">

                            <h6>
                                <?= e($title) ?>
                            </h6>

                            <p>
                                ⭐ <?= e($rating) ?>
                            </p>

                            <?php if (!empty($detailPath)): ?>

                                <a class="btn-detail"
                                   href="detail.php?detailPath=<?= urlencode($detailPath) ?>">
                                    Detail
                                </a>

                            <?php else: ?>

                                <button class="btn-detail" disabled>
                                    Detail Tidak Tersedia
                                </button>

                            <?php endif; ?>

                        </div>
                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endforeach; ?>

<?php else: ?>

    <div class="error-box">
        Belum ada katalog anime yang dapat ditampilkan.
    </div>

<?php endif; ?>


<?php include 'includes/footer.php'; ?>
