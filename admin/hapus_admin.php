<?php
include '../includes/koneksi.php';
require_role(['ceo'], true);

$id = (int)($_GET['id'] ?? 0);
if ($id === (int)($_SESSION['user_id'] ?? 0)) {
    exit("Tidak dapat menghapus akun sendiri.");
}

$q = mysqli_query($koneksi, "DELETE FROM users WHERE id='$id'");
if($q) {
    header("location:admin.php?pesan=sukses_hapus");
} else {
    echo "Gagal menghapus pengguna: " . mysqli_error($koneksi);
}
?>