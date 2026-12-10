<?php
// config/config.php

define('API_BASE', 'https://api.animedoc.cloud/api/v2/anime/');

<<<<<<< HEAD
define('API_KEY', getenv('ANIMEDOC_API_KEY') ?: 'ad_live_iBn8OeSnHDbM-EEBeZiHQ2o9SjfrydNd-QmoO0OasZc');
=======
define('API_KEY', getenv('ANIMEDOC_API_KEY') ?: 'ad_live_1QY-GTSzBukLGmTqYDHBZB0Hqy-i4JHTfS7Ufee0Fc8');
>>>>>>> main

function apiRequest($endpoint, $params = [], $method = 'GET')
{
    $url = API_BASE . $endpoint . '/';

    if ($method === 'GET' && !empty($params)) {
        $url .= '?' . http_build_query($params);
    }

    $ch = curl_init($url);

    $headers = [
        'X-API-Key: ' . API_KEY,
        'Accept: application/json'
    ];

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_TIMEOUT => 40,
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => true
    ]);

    if ($method === 'POST') {
        $headers[] = 'Content-Type: application/json';

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_POSTFIELDS => json_encode($params)
        ]);
    }

    $response = curl_exec($ch);
    $error = curl_error($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    if ($response === false) {
        return [
            'success' => false,
            'message' => 'Koneksi API gagal: ' . $error,
            'data' => []
        ];
    }

    $json = json_decode($response, true);

    if (!is_array($json)) {
        return [
            'success' => false,
            'message' => 'Respons API bukan JSON yang valid.',
            'data' => []
        ];
    }

    if ($status < 200 || $status >= 300 || ($json['code'] ?? 0) != 0) {
    return [
        'success' => false,
        'message' => $json['message'] ?? 'API mengembalikan kesalahan.',
        'data' => $json['data'] ?? []
    ];

    }

    return [
        'success' => true,
        'message' => $json['message'] ?? 'ok',
        'data' => $json['data'] ?? []
    ];
}

// 1. Home
function getAnimeHome()
{
    return apiRequest('home');
}

// 2. Section
function getAnimeSection($params = [])
{
    return apiRequest('section', $params);
}

// 3. Trending
function getAnimeTrending($page = 0, $perPage = 24, $playable = false)
{
    $params = [
        'page' => max(0, (int)$page),
        'perPage' => min(48, max(1, (int)$perPage))
    ];

    if ($playable) {
        $params['playable'] = 1;
    }

    return apiRequest('trending', $params);
}

// 4. Browse
function getAnimeBrowse($params = [])
{
    return apiRequest('browse', $params);
}

// 5. Search Suggestions
function getAnimeSuggest($keyword, $perPage = 5)
{
    return apiRequest('suggest', [
        'keyword' => trim($keyword),
        'perPage' => min(30, max(1, (int)$perPage))
    ], 'POST');
}

// 6. Search
function getAnimeSearch($keyword, $page = 1, $perPage = 15, $subjectType = 0)
{
    return apiRequest('search', [
        'keyword' => trim($keyword),
        'page' => max(1, (int)$page),
        'perPage' => min(48, max(1, (int)$perPage)),
        'subjectType' => (int)$subjectType
    ], 'POST');
}

// 7. Detail
function getAnimeDetail($detailPath)
{
    return apiRequest('detail', [
        'detailPath' => $detailPath
    ]);
}

// 8. Media Sources
function getAnimeMediaSources($subjectId, $detailPath, $se = 1, $ep = 1)
{
    return apiRequest('media-sources', [
        'subjectId' => $subjectId,
        'detailPath' => $detailPath,
        'se' => max(0, (int)$se),
        'ep' => max(0, (int)$ep)
    ]);
}

// 9. Playable Titles
function getAnimePlayable($kind = 'anime', $sort = 'Hottest', $country = '', $page = 1, $perPage = 24)
{
    $params = [
        'kind' => $kind,
        'sort' => $sort,
        'page' => max(1, (int)$page),
        'perPage' => min(48, max(1, (int)$perPage))
    ];

    if ($country !== '') {
        $params['country'] = $country;
    }

    return apiRequest('playable', $params);
}

// 10. Sample
function getAnimeSample()
{
    return apiRequest('sample');
}

// Helper tampilan
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function getCover($item)
{
    return $item['cover']['url']
        ?? $item['cover']
        ?? $item['image']
        ?? $item['poster']
        ?? '';
}

function getItems($data)
{
    foreach (['items', 'results', 'subjects', 'list'] as $key) {
        if (isset($data[$key]) && is_array($data[$key])) {
            return $data[$key];
        }
    }

    return [];
}
