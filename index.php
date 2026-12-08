<?php
include "koneksi.php";
$judul_halaman    = "Dashboard";
$subjudul_halaman = "Ringkasan kegiatan dan pendaftaran ekstrakurikuler sekolah";
include "layout_top.php";


$id_user  = (int)($_SESSION['user']['id_pengguna'] ?? 0);
$is_siswa = (strtolower($peran_user) === 'siswa');
$where    = $is_siswa ? "WHERE id_pengguna=$id_user" : "";
$and      = $is_siswa ? "AND id_pengguna=$id_user" : "";
$where_p  = $is_siswa ? "WHERE p.id_pengguna=$id_user" : "";

$total_daftar   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS c FROM pendaftaran $where"))['c'] ?? 0;
$total_diterima = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS c FROM pendaftaran WHERE status='Diterima' $and"))['c'] ?? 0;
$total_menunggu = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS c FROM pendaftaran WHERE status='Menunggu' $and"))['c'] ?? 0;

$q_terbaru = mysqli_query($koneksi, "
    SELECT p.*, COALESCE(p.nama_lengkap, '-') AS nama_siswa, e.nama_ekskul
    FROM pendaftaran p
    JOIN ekstrakurikuler e ON p.id_ekskul = e.id_ekskul
    $where_p
    ORDER BY p.id_pendaftaran DESC
    LIMIT 5
");
?>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="kpi-card">
            <div class="kpi-label">Total Pendaftaran</div>
            <div class="kpi-value text-primary"><?= $total_daftar ?> Data</div>
            <div class="kpi-sub">Seluruh pengajuan anggota ekskul</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kpi-card kpi-green">
            <div class="kpi-label">Anggota Diterima</div>
            <div class="kpi-value text-success"><?= $total_diterima ?> Siswa</div>
            <div class="kpi-sub">Status keanggotaan aktif</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kpi-card kpi-amber">
            <div class="kpi-label">Menunggu Persetujuan</div>
            <div class="kpi-value text-warning"><?= $total_menunggu ?> Pengajuan</div>
            <div class="kpi-sub">Perlu ditinjau pengurus ekskul</div>
        </div>
    </div>
</div>


<div class="row g-4">
    <div class="col-lg-8">
        <div class="figma-card h-100">
            <div class="figma-card-header">
                <h2 class="fw-bold mb-0" style="font-size: 16px;">Pendaftaran Ekskul Terbaru</h2>
                <a href="pendaftaran.php" class="btn btn-primary btn-sm px-3" style="border-radius: 8px;">
                    Kelola Pendaftaran &rarr;
                </a>
            </div>
            <div class="p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-muted">
                            <tr>
                                <th>Nama Siswa</th>
                                <th>Ekskul</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            <?php if ($q_terbaru && mysqli_num_rows($q_terbaru) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($q_terbaru)): ?>
                                    <?php
                                        $cls = 'badge-soft-amber';
                                        if ($row['status'] === 'Diterima') $cls = 'badge-soft-green';
                                        elseif ($row['status'] === 'Ditolak') $cls = 'badge-soft-red';
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><?= htmlspecialchars($row['nama_siswa']) ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($row['kelas']) ?></small>
                                        </td>
                                        <td><?= htmlspecialchars($row['nama_ekskul']) ?></td>
                                        <td><?= htmlspecialchars($row['tgl_daftar']) ?></td>
                                        <td><span class="badge rounded-pill px-3 py-2 <?= $cls ?>"><?= htmlspecialchars($row['status']) ?></span></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        Belum ada data pendaftaran. Klik <strong>Kelola Pendaftaran</strong> untuk menambahkan data.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="figma-card h-100">
            <div class="figma-card-header">
                <h2 class="fw-bold mb-0" style="font-size: 16px;">Informasi Akun</h2>
            </div>
            <div class="p-4">
                <div class="p-3 rounded-3 mb-3" style="background: #F8FAFC; border: 1px solid #E2E8F0;">
                    <div class="small text-muted">Selamat datang,</div>
                    <div class="fw-bold fs-6"><?= htmlspecialchars($nama_user) ?></div>
                    <span class="badge rounded-pill badge-soft-blue mt-1 text-capitalize">Peran: <?= htmlspecialchars($peran_user) ?></span>
                </div>
                <p class="small text-muted mb-3">
                    Gunakan menu <strong>Pendaftaran Ekskul</strong> di sidebar kiri untuk mencoba fitur <strong>Tambah (Insert)</strong>, <strong>Edit (Update)</strong>, dan <strong>Hapus (Delete)</strong> data anggota.
                </p>
                <a href="pendaftaran.php" class="btn btn-outline-primary w-100 fw-semibold" style="border-radius: 10px;">
                    Buka Halaman Pendaftaran
                </a>
            </div>
        </div>
    </div>
</div>

<?php include "layout_bottom.php"; ?>
