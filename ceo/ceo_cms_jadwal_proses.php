<?php
include '../includes/koneksi.php';
require_role(['ceo'], true);

if(isset($_POST['tambah'])){
    $cabang_id   = !empty($_POST['cabang_id']) ? (int)$_POST['cabang_id'] : null;
    $lokasi      = mysqli_real_escape_string($koneksi, $_POST['lokasi'] ?? '');
    if ($cabang_id) {
        $qc = mysqli_query($koneksi, "SELECT nama_cabang FROM cabang WHERE id='$cabang_id' LIMIT 1");
        if ($qc && $rc = mysqli_fetch_assoc($qc)) {
            $lokasi = mysqli_real_escape_string($koneksi, $rc['nama_cabang']);
        }
    }
    $hari        = mysqli_real_escape_string($koneksi, $_POST['hari']);
    $jam_mulai   = mysqli_real_escape_string($koneksi, $_POST['jam_mulai']);
    $jam_selesai = mysqli_real_escape_string($koneksi, $_POST['jam_selesai']);
    $program     = mysqli_real_escape_string($koneksi, $_POST['program'] ?? '');
    $cabang_sql  = $cabang_id ? "'$cabang_id'" : "NULL";

    $q = mysqli_query($koneksi, "INSERT INTO jadwal (cabang_id, lokasi, hari, jam_mulai, jam_selesai, program) VALUES ($cabang_sql, '$lokasi', '$hari', '$jam_mulai', '$jam_selesai', '$program')");
    if($q) { header("location:ceo_cms_jadwal.php?pesan=sukses_tambah"); }
    else { header("location:ceo_cms_jadwal.php?pesan=gagal"); }
}

if(isset($_POST['edit'])){
    $id          = (int)$_POST['id'];
    $cabang_id   = !empty($_POST['cabang_id']) ? (int)$_POST['cabang_id'] : null;
    $lokasi      = mysqli_real_escape_string($koneksi, $_POST['lokasi'] ?? '');
    if ($cabang_id) {
        $qc = mysqli_query($koneksi, "SELECT nama_cabang FROM cabang WHERE id='$cabang_id' LIMIT 1");
        if ($qc && $rc = mysqli_fetch_assoc($qc)) {
            $lokasi = mysqli_real_escape_string($koneksi, $rc['nama_cabang']);
        }
    }
    $hari        = mysqli_real_escape_string($koneksi, $_POST['hari']);
    $jam_mulai   = mysqli_real_escape_string($koneksi, $_POST['jam_mulai']);
    $jam_selesai = mysqli_real_escape_string($koneksi, $_POST['jam_selesai']);
    $program     = mysqli_real_escape_string($koneksi, $_POST['program'] ?? '');
    $cabang_sql  = $cabang_id ? "'$cabang_id'" : "NULL";

    $q = mysqli_query($koneksi, "UPDATE jadwal SET cabang_id=$cabang_sql, lokasi='$lokasi', hari='$hari', jam_mulai='$jam_mulai', jam_selesai='$jam_selesai', program='$program' WHERE id='$id'");
    if($q) { header("location:ceo_cms_jadwal.php?pesan=sukses_edit"); }
    else { header("location:ceo_cms_jadwal.php?pesan=gagal"); }
}

if(isset($_GET['hapus'])){
    $id = (int)$_GET['hapus'];
    $q = mysqli_query($koneksi, "DELETE FROM jadwal WHERE id='$id'");
    if($q) { header("location:ceo_cms_jadwal.php?pesan=sukses_hapus"); }
    else { header("location:ceo_cms_jadwal.php?pesan=gagal"); }
}
?>
