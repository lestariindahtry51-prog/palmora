<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin']) || ($_SESSION['role'] ?? '') != 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . '/../config.php';

$db = new Database();

$id = $_GET['id'] ?? '';

if ($id == '' || !is_numeric($id)) {
    header("Location: laporan_pembelian.php");
    exit;
}

$hasil = $db->del("penjualan", [
    'id_penjualan' => $id
]);

if ($hasil > 0) {
    echo "<script>
        alert('Transaksi berhasil dihapus!');
        window.location.href='laporan_pembelian.php';
    </script>";
} else {
    echo "<script>
        alert('Data gagal dihapus atau tidak ditemukan!');
        window.location.href='laporan_pembelian.php';
    </script>";
}

exit;
?>