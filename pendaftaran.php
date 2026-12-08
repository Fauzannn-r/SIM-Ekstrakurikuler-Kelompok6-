<?php
include "koneksi.php";
$judul_halaman = "Pendaftaran Ekskul";
include "layout_top.php";

$id_user      = (int)($_SESSION['user']['id_pengguna'] ?? 0);
$is_pengelola = (strtolower($peran_user) !== 'siswa');


if (isset($_GET['hapus'])) {
    $id     = (int)$_GET['hapus'];
    $syarat = $is_pengelola ? "" : " AND id_pengguna=$id_user";
    mysqli_query($koneksi, "DELETE FROM pendaftaran WHERE id_pendaftaran=$id $syarat");
    echo "<script>location.href='pendaftaran.php';</script>"; exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id     = (int)$_POST['id_pendaftaran'];
    $nama   = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $nisn   = mysqli_real_escape_string($koneksi, $_POST['nisn']);
    $kelas  = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $hp     = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $ekskul = (int)$_POST['id_ekskul'];
    $tgl    = $_POST['tgl_daftar'];
    $sehat  = mysqli_real_escape_string($koneksi, $_POST['riwayat_kesehatan']);

    $surat = $_POST['surat_izin_lama'] ?? '';
    if (!empty($_FILES['surat_izin']['name'])) {
        if (!is_dir('uploads')) mkdir('uploads', 0777, true);
        $surat = time() . '_' . basename($_FILES['surat_izin']['name']);
        move_uploaded_file($_FILES['surat_izin']['tmp_name'], 'uploads/' . $surat);
    }
    $surat = mysqli_real_escape_string($koneksi, $surat);

    if ($id > 0) {
        if ($is_pengelola) {
            $status = mysqli_real_escape_string($koneksi, $_POST['status'] ?? 'Menunggu');
            mysqli_query($koneksi, "UPDATE pendaftaran SET nama_lengkap='$nama', nisn='$nisn', kelas='$kelas', no_hp='$hp', id_ekskul=$ekskul, tgl_daftar='$tgl', riwayat_kesehatan='$sehat', surat_izin='$surat', status='$status' WHERE id_pendaftaran=$id");
        } else {
            mysqli_query($koneksi, "UPDATE pendaftaran SET nama_lengkap='$nama', nisn='$nisn', kelas='$kelas', no_hp='$hp', id_ekskul=$ekskul, tgl_daftar='$tgl', riwayat_kesehatan='$sehat', surat_izin='$surat' WHERE id_pendaftaran=$id AND id_pengguna=$id_user");
        }
    } else {
        $status = $is_pengelola ? mysqli_real_escape_string($koneksi, $_POST['status'] ?? 'Menunggu') : 'Menunggu';
        mysqli_query($koneksi, "INSERT INTO pendaftaran (id_pengguna, nama_lengkap, nisn, kelas, no_hp, id_ekskul, tgl_daftar, riwayat_kesehatan, surat_izin, status) VALUES ($id_user,'$nama','$nisn','$kelas','$hp',$ekskul,'$tgl','$sehat','$surat','$status')");
    }
    echo "<script>location.href='pendaftaran.php';</script>"; exit;
}

$syarat_edit = $is_pengelola ? "" : " AND id_pengguna=$id_user";
$where_list  = $is_pengelola ? "" : "WHERE p.id_pengguna=$id_user";

$edit   = isset($_GET['edit']) ? mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM pendaftaran WHERE id_pendaftaran=".(int)$_GET['edit'].$syarat_edit)) : null;
$ekskul = mysqli_query($koneksi, "SELECT * FROM ekstrakurikuler");
$daftar = mysqli_query($koneksi, "SELECT p.*, e.nama_ekskul FROM pendaftaran p JOIN ekstrakurikuler e ON p.id_ekskul=e.id_ekskul $where_list ORDER BY p.id_pendaftaran DESC");
?>

<div class="row g-4">
   
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">
                <?= $edit ? 'Edit Pendaftaran' : 'Formulir Pendaftaran Baru' ?>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id_pendaftaran" value="<?= $edit['id_pendaftaran'] ?? 0 ?>">
                    <input type="hidden" name="surat_izin_lama" value="<?= htmlspecialchars($edit['surat_izin'] ?? '') ?>">

                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($edit['nama_lengkap'] ?? $nama_user) ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">NISN</label>
                            <input type="text" name="nisn" class="form-control" placeholder="0081234567" value="<?= htmlspecialchars($edit['nisn'] ?? '') ?>" required>
                        </div>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Kelas</label>
                            <input type="text" name="kelas" class="form-control" placeholder="XI IPA 1" value="<?= htmlspecialchars($edit['kelas'] ?? '') ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">No. HP</label>
                            <input type="text" name="no_hp" class="form-control" placeholder="0812xxxx" value="<?= htmlspecialchars($edit['no_hp'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Ekstrakurikuler</label>
                        <select name="id_ekskul" class="form-select" required>
                            <?php while ($e = mysqli_fetch_assoc($ekskul)): ?>
                                <option value="<?= $e['id_ekskul'] ?>" <?= (($edit['id_ekskul'] ?? '') == $e['id_ekskul']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($e['nama_ekskul']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Riwayat Kesehatan</label>
                        <input type="text" name="riwayat_kesehatan" class="form-control" placeholder="Sehat / tidak ada cedera" value="<?= htmlspecialchars($edit['riwayat_kesehatan'] ?? '') ?>">
                    </div>

                    <?php if ($is_pengelola): ?>
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Tanggal Daftar</label>
                                <input type="date" name="tgl_daftar" class="form-control" value="<?= $edit['tgl_daftar'] ?? date('Y-m-d') ?>" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Status</label>
                                <select name="status" class="form-select">
                                    <?php foreach (['Menunggu', 'Diterima', 'Ditolak'] as $st): ?>
                                        <option value="<?= $st ?>" <?= (($edit['status'] ?? 'Menunggu') == $st) ? 'selected' : '' ?>><?= $st ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Tanggal Daftar</label>
                            <input type="date" name="tgl_daftar" class="form-control" value="<?= $edit['tgl_daftar'] ?? date('Y-m-d') ?>" required>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Surat Izin Orang Tua (PDF / JPG)</label>
                        <input type="file" name="surat_izin" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        <?php if (!empty($edit['surat_izin'])): ?>
                            <small class="text-muted">File saat ini: <?= htmlspecialchars($edit['surat_izin']) ?></small>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-<?= $edit ? 'warning' : 'primary' ?> w-100 fw-semibold">
                        <?= $edit ? 'Simpan Perubahan' : 'Kirim Pendaftaran' ?>
                    </button>
                    <?php if ($edit): ?>
                        <a href="pendaftaran.php" class="btn btn-outline-secondary btn-sm w-100 mt-2">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Daftar Pendaftaran</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Siswa</th>
                            <th>Ekskul</th>
                            <th>Surat Izin</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($r = mysqli_fetch_assoc($daftar)): ?>
                            <?php $bg = $r['status']=='Diterima' ? 'success' : ($r['status']=='Ditolak' ? 'danger' : 'warning'); ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($r['nama_lengkap'] ?? '-') ?></strong><br>
                                    <small class="text-muted"><?= htmlspecialchars(($r['kelas'] ?? '-') . ' | ' . ($r['nisn'] ?? '-')) ?></small>
                                </td>
                                <td>
                                    <?= htmlspecialchars($r['nama_ekskul']) ?><br>
                                    <small class="text-muted"><?= htmlspecialchars($r['riwayat_kesehatan'] ?: '-') ?></small>
                                </td>
                                <td>
                                    <?php if (!empty($r['surat_izin'])): ?>
                                        <a href="uploads/<?= rawurlencode($r['surat_izin']) ?>" target="_blank" class="btn btn-outline-primary btn-sm">Lihat</a>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge text-bg-<?= $bg ?>"><?= htmlspecialchars($r['status']) ?></span></td>
                                <td class="text-end text-nowrap">
                                    <a href="?edit=<?= $r['id_pendaftaran'] ?>" class="btn btn-outline-warning btn-sm">Edit</a>
                                    <a href="?hapus=<?= $r['id_pendaftaran'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include "layout_bottom.php"; ?>