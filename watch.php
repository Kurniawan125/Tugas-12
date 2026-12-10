
<?php
// Memulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config/config.php';

// Mengambil parameter dari URL
$subjectId = trim($_GET['subjectId'] ?? '');
$detailPath = trim($_GET['detailPath'] ?? '');
$se = max(0, (int)($_GET['se'] ?? 1));
$ep = max(0, (int)($_GET['ep'] ?? 1));

// Memastikan ID anime tersedia
if ($subjectId === '' || $detailPath === '') {
    exit('ID anime atau detailPath tidak ditemukan.');
}

// Mengambil sumber video anime
$result = getAnimeMediaSources($subjectId, $detailPath, $se, $ep);
$data = $result['data'] ?? [];
$downloads = $data['downloads'] ?? [];

// Memfilter video yang tersedia dan tidak terkunci VIP
$available = array_values(array_filter($downloads, function ($item) {
    return !empty($item['url']) && empty($item['vipLocked']);
}));

// Mengambil informasi detail anime
$detailResult = getAnimeDetail($detailPath);
$subject = $detailResult['data']['subject'] ?? [];

// Mengambil judul anime
$judulAnime = $subject['title'] ?? 'Anime';


// ==========================================
// FITUR HISTORI TONTONAN ANIMECLOUD
// PENYIMPANAN MENGGUNAKAN FILE JSON
// ==========================================

if (
    isset($_SESSION['user']['username']) &&
    !empty($result['success']) &&
    !empty($data['playable']) &&
    !empty($available)
) {

    // Mengambil username pengguna yang sedang login
    $username = $_SESSION['user']['username'];

    // Menentukan lokasi file JSON
    $historyFile = __DIR__ . '/data/history.json';

    // Memastikan file JSON tersedia
    if (file_exists($historyFile) && is_writable($historyFile)) {

        // Membaca isi file JSON
        $jsonContent = file_get_contents($historyFile);

        // Mengubah JSON menjadi array PHP
        $historyData = json_decode($jsonContent, true);

        // Jika JSON kosong atau tidak valid, gunakan array kosong
        if (!is_array($historyData)) {
            $historyData = [];
        }

        // Memastikan akun memiliki tempat penyimpanan histori
        if (!isset($historyData[$username]) || !is_array($historyData[$username])) {
            $historyData[$username] = [];
        }

        $historyDitemukan = false;

        // Memeriksa apakah anime sudah ada di histori akun
        foreach ($historyData[$username] as &$item) {

            if (($item['detailPath'] ?? '') === $detailPath) {

                // Memperbarui histori anime yang sudah ada
                $item['title'] = $judulAnime;
                $item['watched_at'] = date('d M Y, H:i');
                $item['detailPath'] = $detailPath;
                $item['season'] = $se;
                $item['episode'] = $ep;

                $historyDitemukan = true;
                break;
            }
        }

        unset($item);

        // Jika anime belum ada, tambahkan histori baru
        if (!$historyDitemukan) {

            $historyData[$username][] = [
                'title'      => $judulAnime,
                'watched_at' => date('d M Y, H:i'),
                'detailPath' => $detailPath,
                'season'     => $se,
                'episode'    => $ep
            ];
        }

        // Menyimpan kembali data ke file JSON
        $jsonUpdated = json_encode(
            $historyData,
            JSON_PRETTY_PRINT |
            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES
        );

        if ($jsonUpdated !== false) {
            file_put_contents($historyFile, $jsonUpdated, LOCK_EX);
        }
    }
}


// Mengatur judul halaman
$pageTitle = 'Watch ' . $judulAnime;

// Memanggil header
include 'includes/header.php';
?>

<h2 class="section-title">
    <?= e($judulAnime) ?>
</h2>

<p>
    Season <?= $se ?> — Episode <?= $ep ?>
</p>

<?php if (empty($result['success'])): ?>

    <div class="error-box">
        <?= e($result['message'] ?? 'Gagal mengambil sumber video.') ?>
    </div>

<?php elseif (empty($data['playable']) || empty($available)): ?>

    <div class="error-box">
        Video belum tersedia untuk episode ini.
        <?= e($data['hint'] ?? '') ?>
    </div>

<?php else: ?>

    <div class="mb-3">
        <label class="form-label">Pilih Resolusi</label>

        <select id="quality" class="form-select">
            <?php foreach ($available as $index => $video): ?>
                <option value="<?= (int)$video['resolution'] ?>">
                    <?= (int)$video['resolution'] ?>p

                    <?php if (!empty($video['size'])): ?>
                        - <?= round($video['size'] / 1048576, 1) ?> MB
                    <?php endif; ?>

                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <video
        id="animePlayer"
        class="video-player"
        controls
        playsinline
        preload="metadata"
    >
        <source
            src="stream.php?subjectId=<?= urlencode($subjectId) ?>&detailPath=<?= urlencode($detailPath) ?>&se=<?= $se ?>&ep=<?= $ep ?>&resolution=<?= (int)$available[0]['resolution'] ?>"
            type="video/mp4"
        >

        Browser kamu tidak mendukung video.
    </video>

    <p class="mt-3 text-secondary">
        Sumber video disediakan oleh AnimeDoc API.
    </p>

    <script>
    document.addEventListener('DOMContentLoaded', function () {

        const quality = document.getElementById('quality');
        const player = document.getElementById('animePlayer');

        quality.addEventListener('change', function () {

            const time = player.currentTime;
            const wasPlaying = !player.paused;

            const url = new URL('stream.php', window.location.href);

            url.searchParams.set(
                'subjectId',
                <?= json_encode($subjectId) ?>
            );

            url.searchParams.set(
                'detailPath',
                <?= json_encode($detailPath) ?>
            );

            url.searchParams.set('se', <?= $se ?>);
            url.searchParams.set('ep', <?= $ep ?>);
            url.searchParams.set('resolution', this.value);

            player.src = url.toString();
            player.load();

            player.addEventListener('loadedmetadata', function restore() {

                player.currentTime = time;

                if (wasPlaying) {
                    player.play();
                }

                player.removeEventListener('loadedmetadata', restore);

            });

        });

    });
    </script>

<?php endif; ?>


<?php if (!empty($data['captions'])): ?>

    <h5 class="mt-4">Subtitle tersedia</h5>

    <?php foreach ($data['captions'] as $caption): ?>

        <p>
            <?= e($caption['lanName'] ?? $caption['lan'] ?? 'Subtitle') ?>:

            <a
                href="<?= e($caption['url'] ?? '') ?>"
                target="_blank"
                rel="noopener"
            >
                Buka subtitle
            </a>
        </p>

    <?php endforeach; ?>

<?php endif; ?>


<?php include 'includes/footer.php'; ?>
