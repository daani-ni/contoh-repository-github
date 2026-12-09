<?php
require 'config/db.php';
cekLogin();

$masuk  = $_GET['masuk']  ?? '';
$keluar = $_GET['keluar'] ?? '';
$hasil  = null;
$error  = '';

if ($masuk && $keluar) {
    if ($keluar <= $masuk) {
        $error = 'Tanggal check-out harus setelah tanggal check-in.';
    } else {
        $hasil = kamarTersedia($pdo, $masuk, $keluar);
    }
}

$judul = 'Ketersediaan Kamar';
require 'includes/header.php';
?>
<h1>Pengecekan Ketersediaan Kamar</h1>

<div class="card">
    <form method="get">
        <label>Tanggal Check-in</label>
        <input type="date" name="masuk" required value="<?= e($masuk) ?>">
        <label>Tanggal Check-out</label>
        <input type="date" name="keluar" required value="<?= e($keluar) ?>">
        <button type="submit">Cek Ketersediaan</button>
    </form>
</div>

<?php if ($error): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<?php if ($hasil !== null): ?>
<div class="card">
    <h3>Kamar kosong dari <?= e($masuk) ?> sampai <?= e($keluar) ?>: <?= count($hasil) ?> kamar</h3>
    <table>
        <tr><th>No</th><th>Tipe</th><th>Harga/Malam</th><th>Kapasitas</th><th>Fasilitas</th></tr>
        <?php foreach ($hasil as $k): ?>
        <tr>
            <td><?= e($k['nomor']) ?></td>
            <td><?= e($k['tipe']) ?></td>
            <td><?= rupiah($k['harga']) ?></td>
            <td><?= e($k['kapasitas']) ?> orang</td>
            <td><?= e($k['fasilitas']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>