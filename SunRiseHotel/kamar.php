<?php
require 'config/db.php';
cekLogin();

// CREATE & UPDATE
if (isset($_POST['simpan'])) {
    $id   = $_POST['id'];
    $data = [$_POST['nomor'], $_POST['tipe'], $_POST['harga'],
             $_POST['kapasitas'], $_POST['status'], $_POST['fasilitas']];

    if ($id) {
        $pdo->prepare("UPDATE kamar SET nomor=?, tipe=?, harga=?, kapasitas=?, status=?, fasilitas=? WHERE id=?")
            ->execute([...$data, $id]);
    } else {
        $pdo->prepare("INSERT INTO kamar (nomor, tipe, harga, kapasitas, status, fasilitas) VALUES (?,?,?,?,?,?)")
            ->execute($data);
    }
    header('Location: kamar.php?pesan=sukses');
    exit;
}

// DELETE
if (isset($_GET['hapus'])) {
    try {
        $pdo->prepare("DELETE FROM kamar WHERE id=?")->execute([$_GET['hapus']]);
        header('Location: kamar.php?pesan=hapus');
    } catch (PDOException $e) {
        header('Location: kamar.php?pesan=gagal');
    }
    exit;
}

// READ data untuk diedit
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM kamar WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch();
}

// READ semua kamar
$daftar = $pdo->query("SELECT * FROM kamar ORDER BY nomor")->fetchAll();

$judul = 'Data Kamar';
require 'includes/header.php';
?>
<h1>Data Kamar & Harga</h1>

<div class="card">
    <h3><?= $edit ? 'Ubah Kamar' : 'Tambah Kamar Baru' ?></h3>
    <form method="post">
        <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">

        <label>Nomor Kamar</label>
        <input type="text" name="nomor" required value="<?= e($edit['nomor'] ?? '') ?>">

        <label>Tipe Kamar</label>
        <input type="text" name="tipe" required value="<?= e($edit['tipe'] ?? '') ?>">

        <label>Harga per Malam (Rp)</label>
        <input type="number" name="harga" required min="0" value="<?= e($edit['harga'] ?? '') ?>">

        <label>Kapasitas (orang)</label>
        <input type="number" name="kapasitas" min="1" value="<?= e($edit['kapasitas'] ?? 2) ?>">

        <label>Status</label>
        <select name="status">
            <option value="tersedia" <?= ($edit['status'] ?? '') === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
            <option value="perbaikan" <?= ($edit['status'] ?? '') === 'perbaikan' ? 'selected' : '' ?>>Perbaikan</option>
        </select>

        <label>Fasilitas</label>
        <textarea name="fasilitas" rows="2"><?= e($edit['fasilitas'] ?? '') ?></textarea>

        <button type="submit" name="simpan">Simpan</button>
        <?php if ($edit): ?><a class="btn btn-merah" href="kamar.php">Batal</a><?php endif; ?>
    </form>
</div>

<div class="card">
    <h3>Daftar Kamar</h3>
    <table>
        <tr><th>No</th><th>Tipe</th><th>Harga/Malam</th><th>Kapasitas</th><th>Status</th><th>Fasilitas</th><th>Aksi</th></tr>
        <?php foreach ($daftar as $k): ?>
        <tr>
            <td><?= e($k['nomor']) ?></td>
            <td><?= e($k['tipe']) ?></td>
            <td><?= rupiah($k['harga']) ?></td>
            <td><?= e($k['kapasitas']) ?> orang</td>
            <td><?= e($k['status']) ?></td>
            <td><?= e($k['fasilitas']) ?></td>
            <td>
                <a class="btn btn-biru" href="kamar.php?edit=<?= $k['id'] ?>">Edit</a>
                <a class="btn btn-merah" href="kamar.php?hapus=<?= $k['id'] ?>"
                   onclick="return confirm('Yakin hapus kamar ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php require 'includes/footer.php'; ?>