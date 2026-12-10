<?php
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}

if (!isset($pageTitle)) {
    $pageTitle = 'AnimeCloud';
}

$isUserLoggedIn = isset($_SESSION['user']) && is_array($_SESSION['user']);
$menuProfilText = $isUserLoggedIn ? 'Profil' : 'Login';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> - AnimeCloud</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            Anime<span>Cloud</span>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="profil.php"><?= $menuProfilText ?></a></li>
                <li class="nav-item"><a class="nav-link" href="section.php?id=anime">Anime</a></li>
                <li class="nav-item"><a class="nav-link" href="browse.php">Jelajahi</a></li>
                <li class="nav-item"><a class="nav-link" href="trending.php">Trending</a></li>
                <li class="nav-item"><a class="nav-link" href="playable.php">Bisa Diputar</a></li>
                <li class="nav-item"><a class="nav-link" href="sample.php">Sample</a></li>
            </ul>

            <form action="search.php" method="GET" class="d-flex ms-lg-3">
                <input type="search" name="keyword"
                       class="form-control form-control-sm"
                       placeholder="Cari anime..." required>
                <button class="btn btn-danger btn-sm ms-2">Cari</button>
            </form>
        </div>
    </div>
</nav>

<main class="container main-content">