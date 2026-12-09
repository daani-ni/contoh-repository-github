<?php
require 'config/db.php';
cekLogin();

$error = '';

// CREATE pemesanan baru
if (isset($_POST['simpan'])) {
    $tamu_id  = $_POST['tamu_id'];
    $kamar_id = $_POST['kamar_id'];
    $masuk    = $_POST['check_in'];
    $keluar   = $_POST['check_out'];

    if ($keluar <= $masuk) {
        $error = 'Tanggal check-out harus setelah check-in.';
    } else {
        $idTersedia = array_column(kamarTersedia($pdo, $masuk, $keluar), 'id');

        if (!in_array($kamar_id, $idTersedia)) {
            $error = 'Kamar tersebut tidak tersedia pada tanggal yang dipilih!';
        } else {
            $stmt = $pdo->prepare("SELECT harga FROM kamar WHERE id=?");
            $stmt->execute([$kamar_id]);
            $harga = $stmt->fetchColumn();

            $malam = (new DateTime($masuk))->diff(new DateTime($keluar))->days;
            $total = $harga * $malam;

            $pdo->prepare("
                INSERT INTO pemesanan
                (tamu_id, kamar_id, check_in, check_out, jumlah_malam, harga_per_malam, total_harga)
                VALUES (?,?,?,?,?,?,?)
            ")->execute([$tamu_id, $kamar_id, $masuk, $keluar, $malam, $harga, $total]);

            header('Location: pemesanan.php?pesan=sukses');
            exit;
        }
    }
}

// UPDATE status (check-in, check-out, batal)
if (isset($_GET['status'], $_GET['id'])) {
    $izin = ['checkin', 'checkout', 'batal'];
    if (in_array($_GET['status'], $izin)) {
        $pdo->prepare("UPDATE pemesanan SET status=? WHERE id=?")
            ->execute([$_GET['status'], $_GET['id']]);
    }
    header('Location: pemesanan.php');
    exit;
}

// READ data untuk form dan tabel
$tamuList  = $pdo->query("SELECT id, nama FROM tamu ORDER BY nama")->fetchAll();
$kamarList = $pdo->query("SELECT id, nomor, tipe FROM kamar WHERE status='tersedia' ORDER BY nomor")->fetchAll();
$daftar    = $pdo->query("
    SELECT p.*, t.nama AS tamu, k.nomor AS kamar
    FROM pemesanan p
    JOIN tamu t ON t.id = p.tamu_id
    JOIN kamar k ON k.id = p.kamar_id
    ORDER BY p.id DESC
")->fetchAll();

$judul = 'Pemesanan';
require 'includes/header.php';
?>
<h1>Pemesanan Kamar</h1>

<?php if ($error): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<div class="card">
    <h3>Buat Pemesanan Baru</h3>
    <form method="post">
        <label>Tamu</label>
        <select name="tamu_id" required>
            <option value="">-- Pilih Tamu --</option>
            <?php foreach ($tamuList as $t): ?>
                <option value="<?= $t['id'] ?>"><?= e($t['nama']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Kamar</label>
        <select name="kamar_id" required>
            <option value="">-- Pilih Kamar --</option>
            <?php foreach ($kamarList as $k): ?>
                <option value="<?= $k['id'] ?>"><?= e($k['nomor']) ?> - <?= e($k['tipe']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Check-in</label>
        <input type="date" name="check_in" required>

        <label>Check-out</label>
        <input type="date" name="check_out" required>

        <button type="submit" name="simpan">Pesan Kamar</button>
    </form>
</div>

<div class="card">
    <h3>Daftar Pemesanan</h3>
    <table>
        <tr><th>ID</th><th>Tamu</th><th>Kamar</th><th>Check-in</th><th>Check-out</th>
            <th>Malam</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
        <?php foreach ($daftar as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= e($p['tamu']) ?></td>
            <td><?= e($p['kamar']) ?></td>
            <td><?= e($p['check_in']) ?></td>
            <td><?= e($p['check_out']) ?></td>
            <td><?= $p['jumlah_malam'] ?></td>
            <td><?= rupiah($p['total_harga']) ?></td>
            <td><?= e($p['status']) ?></td>
            <td>
                <?php if ($p['status'] === 'booked'): ?>
                    <a class="btn btn-hijau" href="pemesanan.php?status=checkin&id=<?= $p['id'] ?>">Check-in</a>
                    <a class="btn btn-merah" href="pemesanan.php?status=batal&id=<?= $p['id'] ?>"
                       onclick="return confirm('Batalkan pemesanan ini?')">Batal</a>
                <?php elseif ($p['status'] === 'checkin'): ?>
                    <a class="btn btn-biru" href="pemesanan.php?status=checkout&id=<?= $p['id'] ?>">Check-out</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php require 'includes/footer.php'; ?>