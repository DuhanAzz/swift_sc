<?php
include '../includes/koneksi.php';
require_role(['admin', 'ceo'], true);

$id = (int)($_GET['id'] ?? 0);
$admin_pool_id = (int)($_SESSION['pool_id'] ?? 0);

$sql = "DELETE FROM arus_kas WHERE id='$id'";
if (strtolower($_SESSION['role']) === 'admin' && $admin_pool_id > 0) {
    $sql .= " AND cabang_id='$admin_pool_id'";
}
$q = mysqli_query($koneksi, $sql);

if($q) {
    header("location:arus_kas.php?pesan=sukses_hapus");
} else {
    echo "Gagal menghapus: " . mysqli_error($koneksi);
}
?>