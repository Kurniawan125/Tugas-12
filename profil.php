<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (file_exists('config/config.php')) {
    require_once 'config/config.php';
}

if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

// Daftar 4 akun bawaan (hardcoded) anggota kelompok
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

// Proses Logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['user']);
    unset($_SESSION['history']);
    header('Location: profil.php');
    exit;
}

$errorLogin = '';

// Proses Login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = strtolower(trim($_POST['username'] ?? ''));
    $password = trim($_POST['password'] ?? '');

    if (isset($akunTerdaftar[$username]) && $akunTerdaftar[$username]['password'] === $password) {
        $_SESSION['user'] = [
            'username' => $username,
            'nama'     => $akunTerdaftar[$username]['nama'],
            'nim'      => $akunTerdaftar[$username]['nim'],
            'role'     => $akunTerdaftar[$username]['role'],
        ];

        // Wadah session history siap pakai untuk disambungkan dengan fitur teman
        if (!isset($_SESSION['history']) || !is_array($_SESSION['history'])) {
            $_SESSION['history'] = [];
        }

        header('Location: profil.php');
        exit;
    } else {
        $errorLogin = 'Username atau password salah! Silakan gunakan akun yang terdaftar.';
    }
}

$isLoggedIn = isset($_SESSION['user']) && is_array($_SESSION['user']);
$pageTitle  = $isLoggedIn ? 'Profil Pengguna' : 'Login';

include 'includes/header.php';
?>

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
</style>

<?php if (!$isLoggedIn): ?>
    <!-- Tampilan Saat Belum Login -->
    <div class="row justify-content-center mt-3 mb-5">
        <div class="col-md-6 col-lg-5">
            <div class="auth-card">
                <div class="text-center mb-4">
                    <h3 class="fw-bold mb-1">Login <span class="text-danger">AnimeCloud</span></h3>
                    <p class="text-secondary small mb-0">Masuk untuk mengakses profil dan riwayat tontonan</p>
                </div>

                <?php if ($errorLogin !== ''): ?>
                    <div class="alert alert-danger py-2 small">
                        <?= e($errorLogin) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="profil.php">
                    <div class="mb-3">
                        <label for="username" class="form-label small">Username</label>
                        <input type="text" id="username" name="username" class="form-control"
                               placeholder="Masukkan username..." required autofocus>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label small">Password</label>
                        <input type="password" id="password" name="password" class="form-control"
                               placeholder="Masukkan password..." required>
                    </div>

                    <button type="submit" class="btn btn-danger w-100 fw-semibold">
                        Masuk
                    </button>
                </form>
            </div>
        </div>
    </div>

<?php else: ?>
    <!-- Tampilan Saat Sudah Login -->
    <?php
    $user    = $_SESSION['user'];
    $history = $_SESSION['history'] ?? [];
    ?>
    <div class="row g-4 mt-2 mb-5">
        <!-- Kolom Kiri: Kartu Profil Pengguna -->
        <div class="col-lg-4">
            <div class="auth-card text-center h-100">
                <div class="user-avatar">
                    <?= e(strtoupper(substr($user['nama'], 0, 1))) ?>
                </div>

                <h4 class="fw-bold mb-1"><?= e($user['nama']) ?></h4>
                <div class="text-secondary small mb-2">@<?= e($user['username']) ?></div>
                <div class="mb-3">
                    <span class="role-badge"><?= e($user['role']) ?></span>
                </div>

                <hr class="border-secondary">

                <div class="text-start small mb-4">
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-secondary">NIM</span>
                        <span class="fw-semibold"><?= e($user['nim']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-secondary">Status Sesi</span>
                        <span class="text-success fw-semibold">Aktif</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-secondary">Total History</span>
                        <span class="fw-semibold"><?= count($history) ?> Anime</span>
                    </div>
                </div>

                <a href="profil.php?action=logout" class="btn btn-outline-danger w-100 btn-sm">
                    Logout
                </a>
            </div>
        </div>

        <!-- Kolom Kanan: Slot Riwayat Tontonan (Siap Disambungkan Fitur History Teman) -->
        <div class="col-lg-8">
            <div class="auth-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-bold mb-0">Riwayat Tontonan</h4>
                    <span class="badge bg-secondary"><?= count($history) ?> Item</span>
                </div>

                <?php if (empty($history)): ?>
                    <div class="history-empty">
                        <p class="text-light mb-1 fw-semibold">Belum ada riwayat tontonan</p>
                        <p class="text-secondary small mb-3">
                            Riwayat anime yang kamu tonton akan otomatis tersimpan dan tampil di halaman ini.
                        </p>
                        <a href="index.php" class="btn btn-danger btn-sm">Jelajahi Anime</a>
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach (array_reverse($history) as $item): ?>
                            <div class="history-item d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold"><?= e($item['title'] ?? 'Judul Anime') ?></div>
                                    <?php if (!empty($item['watched_at'])): ?>
                                        <div class="small text-secondary">Ditonton: <?= e($item['watched_at']) ?></div>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($item['detailPath'])): ?>
                                    <a href="detail.php?detailPath=<?= urlencode($item['detailPath']) ?>"
                                       class="btn btn-danger btn-sm">
                                        Lihat
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>