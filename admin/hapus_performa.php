<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "sudah_login" || $_SESSION['role'] != "admin") { 
    exit("Unauthorized access");
}
include '../includes/koneksi.php';

$id = (int)($_GET['id'] ?? 0);
$admin_pool_id = (int)($_SESSION['pool_id'] ?? 0);

$sql = "DELETE FROM performa WHERE id='$id'";
if ($admin_pool_id > 0) $sql .= " AND cabang_id='$admin_pool_id'";
$q = mysqli_query($koneksi, $sql);

if($q) {
    header("location:performa.php?pesan=sukses_hapus");
} else {
    echo "Gagal menghapus: " . mysqli_error($koneksi);
}
?>