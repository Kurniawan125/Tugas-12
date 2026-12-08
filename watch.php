<?php
require_once 'config/config.php';

$subjectId = trim($_GET['subjectId'] ?? '');
$detailPath = trim($_GET['detailPath'] ?? '');
$se = max(0, (int)($_GET['se'] ?? 1));
$ep = max(0, (int)($_GET['ep'] ?? 1));

if ($subjectId === '' || $detailPath === '') {
    exit('ID anime atau detailPath tidak ditemukan.');
}

$result = getAnimeMediaSources($subjectId, $detailPath, $se, $ep);
$data = $result['data'] ?? [];
$downloads = $data['downloads'] ?? [];

$available = array_values(array_filter($downloads, function ($item) {
    return !empty($item['url']) && empty($item['vipLocked']);
}));

$detailResult = getAnimeDetail($detailPath);
$subject = $detailResult['data']['subject'] ?? [];

$pageTitle = 'Watch ' . ($subject['title'] ?? 'Anime');
include 'includes/header.php';
?>

<h2 class="section-title"><?= e($subject['title'] ?? 'Pemutar Anime') ?></h2>

<p>
    Season <?= $se ?> — Episode <?= $ep ?>
</p>

<?php if (!$result['success']): ?>

    <div class="error-box"><?= e($result['message']) ?></div>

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

    <video id="animePlayer" class="video-player"
           controls playsinline preload="metadata">
        <source
            src="stream.php?subjectId=<?= urlencode($subjectId) ?>&detailPath=<?= urlencode($detailPath) ?>&se=<?= $se ?>&ep=<?= $ep ?>&resolution=<?= (int)$available[0]['resolution'] ?>"
            type="video/mp4">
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
            url.searchParams.set('subjectId', <?= json_encode($subjectId) ?>);
            url.searchParams.set('detailPath', <?= json_encode($detailPath) ?>);
            url.searchParams.set('se', <?= $se ?>);
            url.searchParams.set('ep', <?= $ep ?>);
            url.searchParams.set('resolution', this.value);

            player.src = url.toString();
            player.load();

            player.addEventListener('loadedmetadata', function restore() {
                player.currentTime = time;
                if (wasPlaying) player.play();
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
            <a href="<?= e($caption['url'] ?? '') ?>"
               target="_blank" rel="noopener">Buka subtitle</a>
        </p>
    <?php endforeach; ?>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>