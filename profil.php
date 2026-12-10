
<?php
// ==========================================
// 1. SESSION DAN KONFIGURASI
// ==========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (file_exists('config/config.php')) {
    require_once 'config/config.php';
}

// Fungsi untuk mengamankan output
if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

// Lokasi file JSON
$historyFile = __DIR__ . '/data/history.json';


// ==========================================
// 2. FUNGSI MEMBACA DAN MENYIMPAN JSON
// ==========================================

function bacaHistoryJSON($file)
{
    if (!file_exists($file)) {
        return [];
    }

    $content = file_get_contents($file);

    if ($content === false || trim($content) === '') {
        return [];
    }

    $data = json_decode($content, true);

    return is_array($data) ? $data : [];
}

function simpanHistoryJSON($file, $data)
{
    $json = json_encode(
        $data,
        JSON_PRETTY_PRINT |
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES
    );

    if ($json === false) {
        return false;
    }

    return file_put_contents($file, $json, LOCK_EX) !== false;
}


// ==========================================
// 3. DAFTAR AKUN PENGGUNA
// ==========================================

$akunTerdaftar = [
    'roffi' => [
        'password' => 'roffi123',
        'nama'     => 'Ahmad Roffi Rizki Affandi',
        'nim'      => '2413030011',
        'role'     => 'Anggota Kelompok',
    ],

    'david' => [
        'password' => 'david123',
        'nama'     => 'David Kurniawan',
        'nim'      => '2413030031',
        'role'     => 'Ketua Kelompok',
    ],

    'fajjar' => [
        'password' => 'fajjar123',
        'nama'     => 'Muhammad Fajjar Fauzani',
        'nim'      => '2413030064',
        'role'     => 'Anggota Kelompok',
    ],

    'aan' => [
        'password' => 'aan123',
        'nama'     => 'Aan Fatkhurrohman',
        'nim'      => '2413030094',
        'role'     => 'Anggota Kelompok',
    ],
];


// ==========================================
// 4. STATUS LOGIN
// ==========================================

$isLoggedIn = isset($_SESSION['user'])
    && is_array($_SESSION['user'])
    && !empty($_SESSION['user']['username']);


// ==========================================
// 5. PROSES LOGOUT
// ==========================================

if (isset($_GET['action']) && $_GET['action'] === 'logout') {

    // Hanya menghapus data login.
    // Histori di JSON tetap tersimpan.
    unset($_SESSION['user']);

    header('Location: profil.php');
    exit;
}


// ==========================================
// 6. PROSES HAPUS SATU HISTORI
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['hapus_histori'])) {

    if ($isLoggedIn) {

        $username = $_SESSION['user']['username'];
        $detailPathHapus = $_POST['detailPath'] ?? '';

        $historyData = bacaHistoryJSON($historyFile);

        if (
            isset($historyData[$username]) &&
            is_array($historyData[$username])
        ) {

            // Menghapus hanya anime yang dipilih
            $historyData[$username] = array_values(
                array_filter(
                    $historyData[$username],
                    function ($item) use ($detailPathHapus) {
                        return ($item['detailPath'] ?? '') !== $detailPathHapus;
                    }
                )
            );

            simpanHistoryJSON($historyFile, $historyData);
        }
    }

    header('Location: profil.php');
    exit;
}


// ==========================================
// 7. PROSES HAPUS SEMUA HISTORI
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['hapus_semua_histori'])) {

    if ($isLoggedIn) {

        $username = $_SESSION['user']['username'];

        $historyData = bacaHistoryJSON($historyFile);

        // Mengosongkan histori akun yang sedang login saja
        $historyData[$username] = [];

        simpanHistoryJSON($historyFile, $historyData);
    }

    header('Location: profil.php');
    exit;
}


// ==========================================
// 8. PROSES LOGIN
// ==========================================

$errorLogin = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && !isset($_POST['hapus_histori'])
    && !isset($_POST['hapus_semua_histori'])) {

    $username = strtolower(trim($_POST['username'] ?? ''));
    $password = trim($_POST['password'] ?? '');

    if (
        isset($akunTerdaftar[$username]) &&
        $akunTerdaftar[$username]['password'] === $password
    ) {

        $_SESSION['user'] = [
            'username' => $username,
            'nama'     => $akunTerdaftar[$username]['nama'],
            'nim'      => $akunTerdaftar[$username]['nim'],
            'role'     => $akunTerdaftar[$username]['role'],
        ];

        // Memastikan file JSON mempunyai tempat untuk akun ini
        $historyData = bacaHistoryJSON($historyFile);

        if (!isset($historyData[$username]) || !is_array($historyData[$username])) {
            $historyData[$username] = [];
        }

        simpanHistoryJSON($historyFile, $historyData);

        header('Location: profil.php');
        exit;

    } else {
        $errorLogin = 'Username atau password salah! Silakan gunakan akun yang terdaftar.';
    }
}


// ==========================================
// 9. MENGAMBIL DATA PROFIL DAN HISTORI
// ==========================================

$isLoggedIn = isset($_SESSION['user'])
    && is_array($_SESSION['user'])
    && !empty($_SESSION['user']['username']);

$history = [];

if ($isLoggedIn) {

    $username = $_SESSION['user']['username'];

    $historyData = bacaHistoryJSON($historyFile);

    $history = $historyData[$username] ?? [];

    if (!is_array($history)) {
        $history = [];
    }
}

$pageTitle = $isLoggedIn ? 'Profil Pengguna' : 'Login';

include 'includes/header.php';
?>


<!-- ==========================================
     10. STYLE HALAMAN PROFIL
========================================== -->

<style>
.auth-card {
    background: #1a1a28;
    border: 1px solid #2d2d44;
    border-radius: 14px;
    padding: 28px;
    color: #fff;
}

.auth-card .form-control {
    background: #252535;
    border: 1px solid #383852;
    color: #fff;
}

.auth-card .form-control:focus {
    background: #252535;
    border-color: #dc3545;
    color: #fff;
    box-shadow: none;
}

.user-avatar {
    width: 84px;
    height: 84px;
    border-radius: 50%;
    background: #dc3545;
    color: #fff;
    font-size: 34px;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 14px auto;
}

.role-badge {
    display: inline-block;
    background: rgba(220, 53, 69, 0.15);
    border: 1px solid #dc3545;
    color: #ff6b7a;
    font-size: 12px;
    font-weight: 600;
    padding: 4px 12px;
    border-radius: 20px;
}

.history-empty {
    background: #13131f;
    border: 1px dashed #383852;
    border-radius: 10px;
    padding: 32px 20px;
    text-align: center;
}

.history-item {
    background: #252535;
    border: 1px solid #34344c;
    border-radius: 10px;
    padding: 12px 16px;
}

.history-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

@media (max-width: 576px) {
    .history-item {
        align-items: flex-start !important;
        flex-direction: column;
        gap: 12px;
    }

    .history-actions {
        width: 100%;
    }
}
</style>


<?php if (!$isLoggedIn): ?>

    <!-- ==========================================
         11. TAMPILAN LOGIN
    =========================================== -->

    <div class="row justify-content-center mt-3 mb-5">

        <div class="col-md-6 col-lg-5">

            <div class="auth-card">

                <div class="text-center mb-4">

                    <h3 class="fw-bold mb-1">
                        Login <span class="text-danger">AnimeCloud</span>
                    </h3>

                    <p class="text-secondary small mb-0">
                        Masuk untuk mengakses profil dan riwayat tontonan
                    </p>

                </div>

                <?php if ($errorLogin !== ''): ?>

                    <div class="alert alert-danger py-2 small">
                        <?= e($errorLogin) ?>
                    </div>

                <?php endif; ?>

                <form method="POST" action="profil.php">

                    <div class="mb-3">

                        <label for="username" class="form-label small">
                            Username
                        </label>

                        <input
                            type="text"
                            id="username"
                            name="username"
                            class="form-control"
                            placeholder="Masukkan username..."
                            required
                            autofocus
                        >

                    </div>

                    <div class="mb-4">

                        <label for="password" class="form-label small">
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password..."
                            required
                        >

                    </div>

                    <button type="submit" class="btn btn-danger w-100 fw-semibold">
                        Masuk
                    </button>

                </form>

            </div>

        </div>

    </div>


<?php else: ?>

    <!-- ==========================================
         12. TAMPILAN PROFIL PENGGUNA
    =========================================== -->

    <?php $user = $_SESSION['user']; ?>

    <div class="row g-4 mt-2 mb-5">


        <!-- KOLOM KIRI: INFORMASI PROFIL -->

        <div class="col-lg-4">

            <div class="auth-card text-center h-100">

                <div class="user-avatar">
                    <?= e(strtoupper(substr($user['nama'], 0, 1))) ?>
                </div>

                <h4 class="fw-bold mb-1">
                    <?= e($user['nama']) ?>
                </h4>

                <div class="text-secondary small mb-2">
                    @<?= e($user['username']) ?>
                </div>

                <div class="mb-3">
                    <span class="role-badge">
                        <?= e($user['role']) ?>
                    </span>
                </div>

                <hr class="border-secondary">

                <div class="text-start small mb-4">

                    <div class="d-flex justify-content-between py-1">

                        <span class="text-secondary">
                            NIM
                        </span>

                        <span class="fw-semibold">
                            <?= e($user['nim']) ?>
                        </span>

                    </div>

                    <div class="d-flex justify-content-between py-1">

                        <span class="text-secondary">
                            Status Sesi
                        </span>

                        <span class="text-success fw-semibold">
                            Aktif
                        </span>

                    </div>

                    <div class="d-flex justify-content-between py-1">

                        <span class="text-secondary">
                            Total History
                        </span>

                        <span class="fw-semibold">
                            <?= count($history) ?> Anime
                        </span>

                    </div>

                </div>

                <a
                    href="profil.php?action=logout"
                    class="btn btn-outline-danger w-100 btn-sm"
                    onclick="return confirm('Yakin ingin logout?');"
                >
                    Logout
                </a>

            </div>

        </div>


        <!-- KOLOM KANAN: RIWAYAT TONTONAN -->

        <div class="col-lg-8">

            <div class="auth-card h-100">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                    <h4 class="fw-bold mb-0">
                        Riwayat Tontonan
                    </h4>

                    <div class="d-flex align-items-center gap-2">

                        <span class="badge bg-secondary">
                            <?= count($history) ?> Item
                        </span>

                        <?php if (!empty($history)): ?>

                            <form
                                method="POST"
                                action="profil.php"
                                onsubmit="return confirm('Yakin ingin menghapus seluruh riwayat tontonan akun ini?');"
                            >

                                <button
                                    type="submit"
                                    name="hapus_semua_histori"
                                    value="1"
                                    class="btn btn-outline-danger btn-sm"
                                >
                                    Hapus Semua
                                </button>

                            </form>

                        <?php endif; ?>

                    </div>

                </div>


                <?php if (empty($history)): ?>

                    <!-- TAMPILAN JIKA HISTORI KOSONG -->

                    <div class="history-empty">

                        <p class="text-light mb-1 fw-semibold">
                            Belum ada riwayat tontonan
                        </p>

                        <p class="text-secondary small mb-3">
                            Riwayat anime yang kamu tonton akan otomatis
                            tersimpan dan tampil di halaman ini.
                        </p>

                        <a href="index.php" class="btn btn-danger btn-sm">
                            Jelajahi Anime
                        </a>

                    </div>


                <?php else: ?>

                    <!-- DAFTAR RIWAYAT TONTONAN -->

                    <div class="d-flex flex-column gap-2">

                        <?php foreach (array_reverse($history) as $item): ?>

                            <div class="history-item d-flex justify-content-between align-items-center">

                                <div>

                                    <div class="fw-semibold">
                                        <?= e($item['title'] ?? 'Judul Anime') ?>
                                    </div>

                                    <div class="small text-secondary">

                                        <?php if (!empty($item['season'])): ?>
                                            Season <?= e($item['season']) ?>
                                        <?php endif; ?>

                                        <?php if (!empty($item['episode'])): ?>
                                            - Episode <?= e($item['episode']) ?>
                                        <?php endif; ?>

                                    </div>

                                    <?php if (!empty($item['watched_at'])): ?>

                                        <div class="small text-secondary">
                                            Ditonton: <?= e($item['watched_at']) ?>
                                        </div>

                                    <?php endif; ?>

                                </div>


                                <!-- TOMBOL AKSI HISTORI -->

                                <div class="history-actions">

                                    <?php if (!empty($item['detailPath'])): ?>

                                        <a
                                            href="detail.php?detailPath=<?= urlencode($item['detailPath']) ?>"
                                            class="btn btn-danger btn-sm"
                                        >
                                            Lihat
                                        </a>

                                    <?php endif; ?>


                                    <!-- HAPUS SATU HISTORI -->

                                    <form
                                        method="POST"
                                        action="profil.php"
                                        onsubmit="return confirm('Yakin ingin menghapus riwayat anime ini?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="detailPath"
                                            value="<?= e($item['detailPath'] ?? '') ?>"
                                        >

                                        <button
                                            type="submit"
                                            name="hapus_histori"
                                            value="1"
                                            class="btn btn-outline-danger btn-sm"
                                        >
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

<?php endif; ?>


<?php include 'includes/footer.php'; ?>
