<?php
session_start();
include "koneksi.php";

if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = mysqli_prepare($koneksi, "SELECT * FROM pengguna WHERE username = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user   = mysqli_fetch_assoc($result);

    if (!$user) {
        $error = "Username \"$username\" tidak ditemukan di database.";
    } else {
        $stored = $user['password'];
        $cocok  = ($password === $stored) || (md5($password) === $stored) || password_verify($password, $stored);

        if ($cocok) {
            $_SESSION['user'] = $user;
            $nama_js  = addslashes($user['nama']);
            $peran_js = addslashes($user['peran']);
            echo "<script>alert('Selamat datang, {$nama_js} ({$peran_js})!'); location.href='index.php';</script>";
            exit;
        } else {
            $error = "Password salah untuk akun \"$username\".";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SIM Ekstrakurikuler Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="row g-0">
          
            <div class="col-md-5 auth-left">
                <div>
                    <div class="brand-badge-lg mb-4">SE</div>
                    <h2 class="fw-bold mb-3" style="font-size: 26px; line-height: 1.25;">SIM Ekstrakurikuler Sekolah</h2>
                    <p class="small mb-4" style="color: #DBEAFE;">
                        Platform administrasi digital terpadu untuk pendaftaran anggota, jadwal kegiatan, dan pengelolaan ekstrakurikuler sekolah.
                    </p>
                    <hr style="border-color: rgba(255,255,255,0.28);">
                    <div class="small" style="line-height: 1.8;">
                        <strong>Akses Terpadu 3 Peran:</strong><br>
                        1. Siswa (Daftar, Jadwal, Prestasi)<br>
                        2. Pengurus Ekskul (Kelola Anggota)<br>
                        3. Staf Kesiswaan (Rekap &amp; Pantau)
                    </div>
                </div>
                <div class="small mt-4 pt-3" style="color: #BFDBFE; font-size: 11.5px;">
                    Kelompok 6 | PTI 2025 B | Universitas Lampung
                </div>
            </div>

            
            <div class="col-md-7 auth-right d-flex flex-column justify-content-center">
                <h3 class="fw-bold mb-1">Masuk ke Sistem</h3>
                <p class="text-muted small mb-4">Masukkan username dan password yang terdaftar.</p>

                <?php if (isset($_GET['pesan']) && $_GET['pesan'] === 'daftar_berhasil'): ?>
                    <div class="alert alert-success py-2 small">
                        <i class="bi bi-check-circle me-1"></i>Pendaftaran berhasil! Silakan login dengan akun Anda.
                    </div>
                <?php endif; ?>

                <?php if ($error !== ""): ?>
                    <div class="alert alert-danger py-2 small">
                        <i class="bi bi-exclamation-triangle me-1"></i><?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Username</label>
                        <input type="text" name="username" class="form-control py-2" placeholder="Masukkan username Anda"
                               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control py-2" placeholder="Masukkan password Anda" required>
                    </div>

                    <div class="role-info-box mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Peran akun (Siswa, Pengurus Ekskul, atau Staf Kesiswaan) akan dideteksi otomatis oleh sistem setelah login.
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-semibold py-2" style="border-radius: 10px;">
                        Masuk
                    </button>
                </form>

                <hr class="my-4">
                <p class="text-center text-muted small mb-2">Belum memiliki akun?</p>
                <a href="daftar.php" class="btn btn-outline-primary w-100 fw-semibold py-2" style="border-radius: 10px;">
                    Daftar Akun Baru
                </a>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
