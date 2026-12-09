<?php
session_start();

$host   = 'localhost';
$dbname = 'sunrisehotel';
$user   = 'root';
$pass   = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// Cek apakah admin sudah login
function cekLogin() {
    if (!isset($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

// Mencegah kode HTML berbahaya dari input pengguna
function e($teks) {
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

// Format angka menjadi Rupiah
function rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Mengambil kamar yang kosong pada rentang tanggal tertentu
function kamarTersedia($pdo, $masuk, $keluar) {
    $stmt = $pdo->prepare("
        SELECT * FROM kamar
        WHERE status = 'tersedia'
        AND id NOT IN (
            SELECT kamar_id FROM pemesanan
            WHERE status IN ('booked','checkin')
            AND check_in < ? AND check_out > ?
        )
        ORDER BY nomor
    ");
    $stmt->execute([$keluar, $masuk]);
    return $stmt->fetchAll();
}