<?php
session_start();
include "koneksi.php";

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $peran    = trim($_POST['peran'] ?? 'siswa');
    $nisn     = trim($_POST['nisn'] ?? '');
    $kelas    = trim($_POST['kelas'] ?? '');


    $cek = mysqli_prepare($koneksi, "SELECT id_pengguna FROM pengguna WHERE username = ?");
    mysqli_stmt_bind_param($cek, "s", $username);
    mysqli_stmt_execute($cek);
    mysqli_stmt_store_result($cek);

    if (mysqli_stmt_num_rows($cek) > 0) {
        $error = "Username \"$username\" sudah terdaftar, silakan pilih username lain.";
    } else {
    
        $pass_md5 = md5($password);
        $stmt = mysqli_prepare($koneksi, "INSERT INTO pengguna (nama, username, password, peran) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $nama, $username, $pass_md5, $peran);

        if (mysqli_stmt_execute($stmt)) {
            $id_baru = mysqli_insert_id($koneksi);

            if (strtolower($peran) === 'siswa') {
                $nisn_val  = $nisn !== '' ? $nisn : ('008' . str_pad($id_baru, 7, '0', STR_PAD_LEFT));
                $kelas_val = $kelas !== '' ? $kelas : 'XI IPA 1';
                $stmt_s = mysqli_prepare($koneksi, "INSERT INTO siswa (id_pengguna, nisn, kelas) VALUES (?, ?, ?)");
                mysqli_stmt_bind_param($stmt_s, "iss", $id_baru, $nisn_val, $kelas_val);
                mysqli_stmt_execute($stmt_s);
            }

            echo "<script>alert('Selamat, pendaftaran akun berhasil! Silakan login.'); location.href='login.php?pesan=daftar_berhasil';</script>";
            exit;
        } else {
            $error = "Pendaftaran gagal: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - SIM Ekstrakurikuler Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
<div class="auth-wrapper">
    <div class="figma-card" style="width: 100%; max-width: 720px;">
        <div class="figma-card-header">
            <div>
                <h4 class="fw-bold mb-0">Registrasi Akun Baru</h4>
                <small class="text-muted">Lengkapi identitas akun untuk mengakses SIM Ekstrakurikuler Sekolah.</small>
            </div>
        </div>
        <div class="p-4">
            <?php if ($error !== ""): ?>
                <div class="alert alert-danger py-2 small">
                    <i class="bi bi-exclamation-triangle me-1"></i><?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control py-2" placeholder="Contoh: Alya Ramadhani" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Username</label>
                        <input type="text" name="username" class="form-control py-2" placeholder="Contoh: alya" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control py-2" placeholder="Masukkan password" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Peran Pengguna</label>
                        <select name="peran" class="form-select py-2" required>
                            <option value="siswa">Siswa</option>
                            <option value="pengurus">Pengurus Ekskul</option>
                            <option value="kesiswaan">Staf Kesiswaan</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">NISN <span class="text-muted fw-normal">(opsional)</span></label>
                        <input type="text" name="nisn" class="form-control py-2" placeholder="Contoh: 0081234567">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kelas <span class="text-muted fw-normal">(opsional)</span></label>
                        <input type="text" name="kelas" class="form-control py-2" placeholder="Contoh: XI IPA 1">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-semibold py-2 mt-4" style="border-radius: 10px;">
                    Daftar Sekarang
                </button>
                <a href="login.php" class="btn btn-outline-primary w-100 fw-semibold py-2 mt-2" style="border-radius: 10px;">
                    Sudah punya akun? Kembali ke Login
                </a>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
