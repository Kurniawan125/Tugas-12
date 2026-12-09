<?php
if (file_exists('config/config.php')) {
    require_once 'config/config.php';
}

if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

$pageTitle = 'Profil';

$timPengembang = [
    [
        'nama' => 'Ahmad Roffi Rizki Affandi',
        'nim'  => '2413030011',
    ],
    [
        'nama' => 'David Kurniawan',
        'nim'  => '2413030031',
    ],
    [
        'nama' => 'Muhammad Fajjar Fauzani',
        'nim'  => '2413030064',
    ],
    [
        'nama' => 'Aan Fatkhurrohman',
        'nim'  => '2413030094',
    ],
];

include 'includes/header.php';
?>

<style>
.about-hero {
    background: linear-gradient(135deg, #1a1a28 0%, #252535 100%);
    border: 1px solid #2d2d44;
    border-radius: 14px;
    padding: 32px;
    color: #fff;
}

.year-badge {
    display: inline-block;
    background: rgba(220, 53, 69, 0.15);
    border: 1px solid #dc3545;
    color: #ff6b7a;
    font-weight: 600;
    font-size: 13px;
    padding: 5px 14px;
    border-radius: 20px;
}

.info-card {
    background: #1a1a28;
    border: 1px solid #2d2d44;
    border-radius: 12px;
    padding: 22px;
    color: #fff;
    transition: transform 0.2s ease, border-color 0.2s ease;
}

.info-card:hover {
    transform: translateY(-3px);
    border-color: #dc3545;
}

.member-avatar {
    width: 46px;
    height: 46px;
    border-radius: 50%;
    background: #dc3545;
    color: #fff;
    font-weight: bold;
    font-size: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
</style>

<!-- Bagian Profil Website & Tahun Berdiri -->
<section class="about-hero mt-2 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="year-badge mb-3">Berdiri Sejak Tahun 2026</span>
            <h1 class="fw-bold mb-3">
                Tentang <span class="text-danger">AnimeCloud</span>
            </h1>
            <p class="text-light opacity-75 mb-3">
                <strong>AnimeCloud</strong> adalah platform katalog dan informasi anime berbasis web yang dibangun menggunakan arsitektur <strong>PHP REST Client</strong>. Website ini menyajikan daftar tayangan anime populer, rilisan trending, sinopsis, serta detail episode secara real-time dari sumber Open Public API.
            </p>
            <p class="text-light opacity-75 mb-0">
                Didirikan pada tahun <strong>2026</strong>, AnimeCloud dirancang dengan antarmuka modern yang ringan dan responsif agar penggemar anime dapat menjelajahi maupun mencari judul favorit mereka dengan cepat.
            </p>
        </div>

        <div class="col-lg-4">
            <div class="info-card text-center">
                <div class="text-secondary small mb-1">Tahun Berdiri</div>
                <div class="display-5 fw-bold text-danger mb-2">2026</div>
                <hr class="border-secondary">
                <div class="small text-light opacity-75">
                    Teknologi: PHP, Bootstrap 5, JavaScript &amp; REST API
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bagian Fitur Utama Website -->
<h4 class="section-title mb-3">Layanan Utama Platform</h4>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="info-card h-100">
            <h5 class="fw-bold text-danger mb-2">Katalog &amp; Jelajah Anime</h5>
            <p class="small text-light opacity-75 mb-0">
                Menampilkan beragam kategori anime pilihan lengkap dengan poster, rating, dan informasi ringkas yang mudah ditelusuri.
            </p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-card h-100">
            <h5 class="fw-bold text-danger mb-2">Update Trending</h5>
            <p class="small text-light opacity-75 mb-0">
                Menyajikan daftar anime yang sedang ramai diperbincangkan serta daftar tayangan yang siap diputar kapan saja.
            </p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-card h-100">
            <h5 class="fw-bold text-danger mb-2">Pencarian Cepat</h5>
            <p class="small text-light opacity-75 mb-0">
                Fitur pencarian instan berdasarkan kata kunci judul untuk membantu pengguna menemukan detail anime secara akurat.
            </p>
        </div>
    </div>
</div>

<!-- Bagian Tim Pengembang -->
<h4 class="section-title mb-3">Tim Pengembang</h4>
<div class="row g-3 mb-5">
    <?php foreach ($timPengembang as $anggota): ?>
        <div class="col-md-6">
            <div class="info-card d-flex align-items-center gap-3">
                <div class="member-avatar">
                    <?= e(strtoupper(substr($anggota['nama'], 0, 1))) ?>
                </div>
                <div>
                    <h6 class="fw-bold mb-1"><?= e($anggota['nama']) ?></h6>
                    <div class="small text-secondary">NIM: <?= e($anggota['nim']) ?></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>