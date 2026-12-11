<?php
include '../includes/koneksi.php';
require_role(['ceo'], true);

$id = (int)($_GET['id'] ?? 0);

// Cek apakah masih ada member aktif pada cabang ini (cabang_id NOT NULL)
$q_cek = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM member WHERE cabang_id='$id'");
$tot_member = ($q_cek && $r_cek = mysqli_fetch_assoc($q_cek)) ? (int)$r_cek['total'] : 0;
if ($tot_member > 0) {
    exit("Gagal menghapus: Masih terdapat $tot_member atlet terdaftar di cabang ini.");
}
$q = mysqli_query($koneksi, "DELETE FROM cabang WHERE id='$id'");

if($q) {
    header("location:kolam.php?pesan=sukses_hapus");
} else {
    echo "Gagal menghapus data: " . mysqli_error($koneksi);
}
?>