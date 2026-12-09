<?php
require 'config/db.php';
cekLogin();

$dari   = $_GET['dari']   ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');

// Laporan pemesanan pada rentang tanggal
$stmt = $pdo->prepare("
    SELECT p.*, t.nama AS tamu, k.nomor AS kamar
    FROM pemesanan p
    JOIN tamu t ON t.id = p.tamu_id
    JOIN kamar k ON k.id = p.kamar_id
    WHERE p.check_in BETWEEN ? AND ?
    ORDER BY p.check_in
");
$stmt->execute([$dari, $sampai]);
$laporan = $stmt->fetchAll();

// Total pendapatan pada rentang tanggal
$stmt = $pdo->prepare("SELECT IFNULL(SUM(jumlah), 0) FROM pembayaran WHERE tanggal BETWEEN ? AND ?");
$stmt->execute([$dari, $sampai]);
$pendapatan = $stmt->fetchColumn();

$judul = 'Laporan';
require 'includes/header.php';
?>
<h1>Laporan Pemesanan & Pendapatan</h1>

<div class="card">
    <form method="get">
        <label>Dari Tanggal</label>
        <input type="date" name="dari" value="<?= e($dari) ?>">
        <label>Sampai Tanggal</label>
        <input type="date" name="sampai" value="<?= e($sampai) ?>">
        <button type="submit">Tampilkan Laporan</button>
    </form>
</div>

<div class="kartu-wrap">
    <div class="kartu">Jumlah Pemesanan<h2><?= count($laporan) ?></h2></div>
    <div class="kartu">Total Pendapatan<h2><?= rupiah($pendapatan) ?></h2></div>
</div>

<div class="card" style="margin-top:25px">
    <h3>Detail Pemesanan</h3>
    <table>
        <tr><th>ID</th><th>Tamu</th><th>Kamar</th><th>Check-in</th><th>Check-out</th><th>Total</th><th>Status</th></tr>
        <?php foreach ($laporan as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= e($p['tamu']) ?></td>
            <td><?= e($p['kamar']) ?></td>
            <td><?= e($p['check_in']) ?></td>
            <td><?= e($p['check_out']) ?></td>
            <td><?= rupiah($p['total_harga']) ?></td>
            <td><?= e($p['status']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php require 'includes/footer.php'; ?>