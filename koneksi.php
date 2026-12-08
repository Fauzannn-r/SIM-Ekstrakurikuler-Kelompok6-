<?php
$koneksi = mysqli_connect(
    "127.0.0.1",
    "root",
    "",
    "sistem_manajemen_ekstrakurikuler",
    3307
);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");

$cek_ekskul = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM ekstrakurikuler");
if ($cek_ekskul) {
    $row_ekskul = mysqli_fetch_assoc($cek_ekskul);
    if ((int)$row_ekskul['total'] === 0) {
        mysqli_query($koneksi, "INSERT INTO ekstrakurikuler (nama_ekskul, pembina) VALUES
            ('Renang', 'Budi Santoso, S.Pd.'),
            ('IPSI (Pencak Silat)', 'Ahmad Fauzi, S.Pd.'),
            ('Paskibra', 'Rina Marlina, S.Pd.')");
    }
}
?>