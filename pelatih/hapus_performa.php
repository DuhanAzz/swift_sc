<?php
include '../includes/koneksi.php';
require_role(['pelatih', 'coach'], true);

$id = (int)($_GET['id'] ?? 0);
$cabang_id = (int)($_SESSION['cabang'] ?? 0);

$sql = "DELETE FROM performa WHERE id='$id'";
if ($cabang_id > 0) {
    $sql .= " AND cabang_id='$cabang_id'";
}
$q = mysqli_query($koneksi, $sql);
if($q) {
    header("location:performa.php?pesan=sukses_hapus");
} else {
    echo "Gagal menghapus: " . mysqli_error($koneksi);
}
?>