<?php
require 'config/db.php';
cekLogin();
$judul = 'Dashboard';

$totalKamar   = $pdo->query("SELECT COUNT(*) FROM kamar")->fetchColumn();
$totalTamu    = $pdo->query("SELECT COUNT(*) FROM tamu")->fetchColumn();
$bookingAktif = $pdo->query("SELECT COUNT(*) FROM pemesanan WHERE status IN ('booked','checkin')")->fetchColumn();
$kamarTerisi  = $pdo->query("
    SELECT COUNT(DISTINCT kamar_id) FROM pemesanan
    WHERE status IN ('booked','checkin')
    AND CURDATE() >= check_in AND CURDATE() < check_out
")->fetchColumn();
$pendapatan   = $pdo->query("
    SELECT IFNULL(SUM(jumlah), 0) FROM pembayaran
    WHERE MONTH(tanggal) = MONTH(CURDATE()) AND YEAR(tanggal) = YEAR(CURDATE())
")->fetchColumn();

require 'includes/header.php';
?>
<h1>Selamat datang, <?= e($_SESSION['admin_nama']) ?>!</h1>

<div class="kartu-wrap">
    <div class="kartu">Total Kamar<h2><?= $totalKamar ?></h2></div>
    <div class="kartu">Kamar Terisi Hari Ini<h2><?= $kamarTerisi ?></h2></div>
    <div class="kartu">Pemesanan Aktif<h2><?= $bookingAktif ?></h2></div>
    <div class="kartu">Total Tamu<h2><?= $totalTamu ?></h2></div>
    <div class="kartu">Pendapatan Bulan Ini<h2><?= rupiah($pendapatan) ?></h2></div>
</div>

<?php require 'includes/footer.php'; ?>