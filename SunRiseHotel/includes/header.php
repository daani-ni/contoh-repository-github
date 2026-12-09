<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul ?? 'SunriseHotel') ?> | SunriseHotel</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<aside class="sidebar">
    <h2>🌅 SunriseHotel</h2>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="kamar.php">🛏️ Data Kamar &amp; Harga</a>
    <a href="tamu.php">👥 Data Tamu</a>
    <a href="ketersediaan.php">📅 Ketersediaan</a>
    <a href="pemesanan.php">🧾 Pemesanan</a>
    <a href="pembayaran.php">💳 Pembayaran</a>
    <a href="laporan.php">📊 Laporan</a>
    <a href="logout.php" class="logout">🚪 Logout</a>
</aside>

<main class="content">
<?php
$daftarPesan = [
    'sukses' => 'Data berhasil disimpan.',
    'hapus'  => 'Data berhasil dihapus.',
    'gagal'  => 'Data tidak bisa dihapus karena masih terkait dengan data lain.',
];
if (isset($_GET['pesan']) && isset($daftarPesan[$_GET['pesan']])) {
    $kelas = $_GET['pesan'] === 'gagal' ? 'alert alert-error' : 'alert';
    echo '<div class="' . $kelas . '">' . $daftarPesan[$_GET['pesan']] . '</div>';
}
?>