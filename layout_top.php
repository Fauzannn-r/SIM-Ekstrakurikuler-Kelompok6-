<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$halaman_aktif = basename($_SERVER['PHP_SELF']);
$nama_user     = $_SESSION['user']['nama'] ?? 'Pengguna';
$peran_user    = $_SESSION['user']['peran'] ?? 'siswa';


$kata    = explode(' ', trim($nama_user));
$inisial = strtoupper(substr($kata[0] ?? 'U', 0, 1) . substr($kata[1] ?? '', 0, 1));
if (strlen($inisial) < 2) {
    $inisial = strtoupper(substr($nama_user, 0, 2));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judul_halaman ?? 'Dashboard') ?> - SIM Ekstrakurikuler</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
<div class="app-shell">
   
    <aside class="app-sidebar">
        <div class="sidebar-brand">
            <span class="brand-badge">SE</span>
            <div class="lh-sm">
                <div class="fw-bold" style="font-size: 16px;">SIM Ekskul</div>
                <small class="text-muted text-capitalize" style="font-size: 11px;"><?= htmlspecialchars($peran_user) ?></small>
            </div>
        </div>

        <nav class="sidebar-menu">
            <a href="index.php" class="sidebar-link <?= $halaman_aktif === 'index.php' ? 'active' : '' ?>">
                <i class="bi bi-grid-1x2"></i>
                <span>Dashboard</span>
            </a>
            <a href="pendaftaran.php" class="sidebar-link <?= $halaman_aktif === 'pendaftaran.php' ? 'active' : '' ?>">
                <i class="bi bi-person-plus"></i>
                <span>Pendaftaran Ekskul</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="logout.php" class="btn btn-logout-soft w-100" onclick="return confirm('Yakin ingin keluar?')">
                <i class="bi bi-box-arrow-right me-1"></i>Keluar
            </a>
        </div>
    </aside>

    <div class="app-main">
       
        <header class="app-topbar">
            <div>
                <h1 class="fw-bold mb-0" style="font-size: 18px;"><?= htmlspecialchars($judul_halaman ?? 'Dashboard') ?></h1>
                <small class="text-muted" style="font-size: 12px;"><?= htmlspecialchars($subjudul_halaman ?? 'Sistem Informasi Manajemen Ekstrakurikuler Sekolah') ?></small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="user-avatar"><?= htmlspecialchars($inisial) ?></span>
                <div class="lh-sm d-none d-sm-block">
                    <div class="fw-semibold" style="font-size: 13px;"><?= htmlspecialchars($nama_user) ?></div>
                    <small class="text-muted text-capitalize" style="font-size: 11px;"><?= htmlspecialchars($peran_user) ?></small>
                </div>
            </div>
        </header>

        <main class="app-content">
