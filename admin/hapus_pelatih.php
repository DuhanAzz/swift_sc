<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "sudah_login" || $_SESSION['role'] != "admin") { 
    exit("Unauthorized access");
}
include '../includes/koneksi.php';

$id = (int)($_GET['id'] ?? 0);
$admin_pool_id = (int)($_SESSION['pool_id'] ?? 0);

$q_member = mysqli_query($koneksi, "UPDATE member SET pelatih_id = NULL WHERE pelatih_id='$id'");
$sql = "DELETE FROM pelatih WHERE id='$id'";
if ($admin_pool_id > 0) $sql .= " AND id_kolam='$admin_pool_id'";
$q = mysqli_query($koneksi, $sql);

if($q) {
    header("location:pelatih.php?pesan=sukses_hapus");
} else {
    echo "Gagal menghapus: " . mysqli_error($koneksi);
}
?>