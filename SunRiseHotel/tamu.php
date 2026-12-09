<?php
require 'config/db.php';
cekLogin();

// CREATE & UPDATE
if (isset($_POST['simpan'])) {
    $id   = $_POST['id'];
    $data = [$_POST['nama'], $_POST['telepon'], $_POST['email'],
             $_POST['alamat'], $_POST['no_identitas']];

    if ($id) {
        $pdo->prepare("UPDATE tamu SET nama=?, telepon=?, email=?, alamat=?, no_identitas=? WHERE id=?")
            ->execute([...$data, $id]);
    } else {
        $pdo->prepare("INSERT INTO tamu (nama, telepon, email, alamat, no_identitas) VALUES (?,?,?,?,?)")
            ->execute($data);
    }
    header('Location: tamu.php?pesan=sukses');
    exit;
}

// DELETE
if (isset($_GET['hapus'])) {
    try {
        $pdo->prepare("DELETE FROM tamu WHERE id=?")->execute([$_GET['hapus']]);
        header('Location: tamu.php?pesan=hapus');
    } catch (PDOException $e) {
        header('Location: tamu.php?pesan=gagal');
    }
    exit;
}

// READ data untuk diedit
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM tamu WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch();
}

// READ semua tamu
$daftar = $pdo->query("SELECT * FROM tamu ORDER BY nama")->fetchAll();

$judul = 'Data Tamu';
require 'includes/header.php';
?>
<h1>Data Tamu</h1>

<div class="card">
    <h3><?= $edit ? 'Ubah Tamu' : 'Tambah Tamu Baru' ?></h3>
    <form method="post">
        <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">

        <label>Nama Lengkap</label>
        <input type="text" name="nama" required value="<?= e($edit['nama'] ?? '') ?>">

        <label>Telepon</label>
        <input type="text" name="telepon" value="<?= e($edit['telepon'] ?? '') ?>">

        <label>Email</label>
        <input type="email" name="email" value="<?= e($edit['email'] ?? '') ?>">

        <label>Alamat</label>
        <textarea name="alamat" rows="2"><?= e($edit['alamat'] ?? '') ?></textarea>

        <label>No. KTP / Identitas</label>
        <input type="text" name="no_identitas" value="<?= e($edit['no_identitas'] ?? '') ?>">

        <button type="submit" name="simpan">Simpan</button>
        <?php if ($edit): ?><a class="btn btn-merah" href="tamu.php">Batal</a><?php endif; ?>
    </form>
</div>

<div class="card">
    <h3>Daftar Tamu</h3>
    <table>
        <tr><th>Nama</th><th>Telepon</th><th>Email</th><th>Alamat</th><th>No. Identitas</th><th>Aksi</th></tr>
        <?php foreach ($daftar as $t): ?>
        <tr>
            <td><?= e($t['nama']) ?></td>
            <td><?= e($t['telepon']) ?></td>
            <td><?= e($t['email']) ?></td>
            <td><?= e($t['alamat']) ?></td>
            <td><?= e($t['no_identitas']) ?></td>
            <td>
                <a class="btn btn-biru" href="tamu.php?edit=<?= $t['id'] ?>">Edit</a>
                <a class="btn btn-merah" href="tamu.php?hapus=<?= $t['id'] ?>"
                   onclick="return confirm('Yakin hapus tamu ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php require 'includes/footer.php'; ?>