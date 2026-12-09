<?php
require 'config/db.php';
cekLogin();

// CREATE pembayaran
if (isset($_POST['simpan'])) {
    $pdo->prepare("INSERT INTO pembayaran (pemesanan_id, jumlah, metode, tanggal) VALUES (?,?,?,?)")
        ->execute([$_POST['pemesanan_id'], $_POST['jumlah'], $_POST['metode'], $_POST['tanggal']]);
    header('Location: pembayaran.php?pesan=sukses');
    exit;
}

// Tagihan: total dan sisa pembayaran tiap pemesanan
$tagihan = $pdo->query("
    SELECT p.id, p.total_harga, t.nama, k.nomor,
        IFNULL((SELECT SUM(jumlah) FROM pembayaran WHERE pemesanan_id = p.id), 0) AS dibayar
    FROM pemesanan p
    JOIN tamu t ON t.id = p.tamu_id
    JOIN kamar k ON k.id = p.kamar_id
    WHERE p.status <> 'batal'
    ORDER BY p.id DESC
")->fetchAll();

// Riwayat pembayaran
$riwayat = $pdo->query("
    SELECT b.*, t.nama
    FROM pembayaran b
    JOIN pemesanan p ON p.id = b.pemesanan_id
    JOIN tamu t ON t.id = p.tamu_id
    ORDER BY b.tanggal DESC, b.id DESC
")->fetchAll();

$judul = 'Pembayaran';
require 'includes/header.php';
?>
<h1>Manajemen Pembayaran</h1>

<div class="card">
    <h3>Catat Pembayaran</h3>
    <form method="post">
        <label>Pemesanan</label>
        <select name="pemesanan_id" required>
            <option value="">-- Pilih Pemesanan --</option>
            <?php foreach ($tagihan as $t):
                $sisa = $t['total_harga'] - $t['dibayar'];
                if ($sisa <= 0) continue; ?>
                <option value="<?= $t['id'] ?>">
                    #<?= $t['id'] ?> - <?= e($t['nama']) ?> (Kamar <?= e($t['nomor']) ?>) - Sisa <?= rupiah($sisa) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Jumlah Bayar (Rp)</label>
        <input type="number" name="jumlah" required min="1">

        <label>Metode</label>
        <select name="metode">
            <option value="tunai">Tunai</option>
            <option value="transfer">Transfer</option>
            <option value="kartu">Kartu</option>
        </select>

        <label>Tanggal</label>
        <input type="date" name="tanggal" required value="<?= date('Y-m-d') ?>">

        <button type="submit" name="simpan">Simpan Pembayaran</button>
    </form>
</div>

<div class="card">
    <h3>Status Tagihan</h3>
    <table>
        <tr><th>ID</th><th>Tamu</th><th>Kamar</th><th>Total</th><th>Dibayar