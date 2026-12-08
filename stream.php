<?php
require_once 'config/config.php';

$subjectId = trim($_GET['subjectId'] ?? '');
$detailPath = trim($_GET['detailPath'] ?? '');
$se = max(0, (int)($_GET['se'] ?? 1));
$ep = max(0, (int)($_GET['ep'] ?? 1));
$resolution = (int)($_GET['resolution'] ?? 720);

if ($subjectId === '' || $detailPath === '') {
    http_response_code(400);
    exit('Parameter tidak lengkap.');
}

// Ambil URL video terbaru dari API.
// URL video bertanda tangan dapat kedaluwarsa, jadi jangan disimpan lama.
$result = getAnimeMediaSources($subjectId, $detailPath, $se, $ep);

if (!$result['success']) {
    http_response_code(502);
    exit('Gagal mengambil sumber video.');
}

$downloads = $result['data']['downloads'] ?? [];
$videoUrl = '';

foreach ($downloads as $item) {
    if (
        (int)($item['resolution'] ?? 0) === $resolution &&
        !empty($item['url']) &&
        empty($item['vipLocked'])
    ) {
        $videoUrl = $item['url'];
        break;
    }
}

if ($videoUrl === '') {
    http_response_code(404);
    exit('Resolusi video tidak tersedia.');
}

$parsed = parse_url($videoUrl);

if (
    !$parsed ||
    ($parsed['scheme'] ?? '') !== 'https' ||
    empty($parsed['host'])
) {
    http_response_code(400);
    exit('URL video tidak valid.');
}

$ch = curl_init($videoUrl);

$headers = [
    'X-API-Key: ' . API_KEY
];

$range = $_SERVER['HTTP_RANGE'] ?? '';

if ($range !== '') {
    $headers[] = 'Range: ' . $range;
}

curl_setopt_array($ch, [
    CURLOPT_HTTPHEADER => $headers,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_CONNECTTIMEOUT => 20,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_RETURNTRANSFER => false,

    CURLOPT_HEADERFUNCTION => function ($curl, $header) {
        $length = strlen($header);
        $trimmed = trim($header);

        if (
            stripos($trimmed, 'HTTP/') === 0 ||
            stripos($trimmed, 'Content-Type:') === 0 ||
            stripos($trimmed, 'Content-Length:') === 0 ||
            stripos($trimmed, 'Content-Range:') === 0 ||
            stripos($trimmed, 'Accept-Ranges:') === 0
        ) {
            header($trimmed, true);
        }

        return $length;
    },

    CURLOPT_WRITEFUNCTION => function ($curl, $chunk) {
        echo $chunk;
        flush();
        return strlen($chunk);
    }
]);

curl_exec($ch);

$error = curl_error($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

if ($error && !headers_sent()) {
    http_response_code(502);
}