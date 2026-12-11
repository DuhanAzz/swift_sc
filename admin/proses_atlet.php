<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "sudah_login" || $_SESSION['role'] != "admin") { 
    exit("Unauthorized access");
}
include '../includes/koneksi.php';

// PROSES TAMBAH
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    // Normalize jenis_kelamin to match enum('L','P')
    if($jenis_kelamin == 'Laki-laki' || strtolower($jenis_kelamin) == 'laki-laki') $jenis_kelamin = 'L';
    if($jenis_kelamin == 'Perempuan' || strtolower($jenis_kelamin) == 'perempuan') $jenis_kelamin = 'P';
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $id_kolam = mysqli_real_escape_string($koneksi, $_POST['id_kolam']);
    $tanggal_lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir'] ?? date('Y-m-d'));
    $tanggal_gabung = date('Y-m-d');
    
    $tingkatan_kelas = isset($_POST['tingkatan_kelas']) ? mysqli_real_escape_string($koneksi, $_POST['tingkatan_kelas']) : 'Pemula';
    $pelatih_id = !empty($_POST['pelatih_id']) ? "'" . mysqli_real_escape_string($koneksi, $_POST['pelatih_id']) . "'" : "NULL";
    $sekolah = isset($_POST['sekolah']) ? mysqli_real_escape_string($koneksi, $_POST['sekolah']) : '';

    // Auto-generate NIA: SWF-YYYY-XXXX
    $tahun = date('Y');
    $q_last = mysqli_query($koneksi, "SELECT id FROM member ORDER BY id DESC LIMIT 1");
    $next_id = 1;
    if($q_last && $row = mysqli_fetch_assoc($q_last)) {
        $next_id = $row['id'] + 1;
    }
    $nia = 'SWF-' . $tahun . '-' . str_pad($next_id, 4, '0', STR_PAD_LEFT);

    $biaya_pendaftaran = isset($_POST['biaya_pendaftaran']) ? (int)$_POST['biaya_pendaftaran'] : 100000;
    $biaya_bulanan = isset($_POST['biaya_bulanan']) ? (int)$_POST['biaya_bulanan'] : 350000;

    $q = mysqli_query($koneksi, "INSERT INTO member (nia, nama, jenis_kelamin, no_hp, tanggal_lahir, cabang_id, tanggal_gabung, tingkatan_kelas, pelatih_id, sekolah, biaya_pendaftaran, biaya_bulanan) VALUES ('$nia', '$nama', '$jenis_kelamin', '$no_hp', '$tanggal_lahir', '$id_kolam', '$tanggal_gabung', '$tingkatan_kelas', $pelatih_id, '$sekolah', $biaya_pendaftaran, $biaya_bulanan)");
    if($q) {
        header("location:atlet.php?pesan=sukses_tambah");
    } else {
        echo "Gagal menambahkan data: " . mysqli_error($koneksi);
    }
}

// PROSES EDIT
if (isset($_POST['edit'])) {
    $id = (int)$_POST['id'];
    $admin_pool_id = (int)($_SESSION['pool_id'] ?? 0);
    $cabang_guard = $admin_pool_id > 0 ? " AND cabang_id='$admin_pool_id'" : "";
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    if($jenis_kelamin == 'Laki-laki' || strtolower($jenis_kelamin) == 'laki-laki') $jenis_kelamin = 'L';
    if($jenis_kelamin == 'Perempuan' || strtolower($jenis_kelamin) == 'perempuan') $jenis_kelamin = 'P';
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $id_kolam = mysqli_real_escape_string($koneksi, $_POST['id_kolam']);
    
    $tingkatan_kelas = isset($_POST['tingkatan_kelas']) ? mysqli_real_escape_string($koneksi, $_POST['tingkatan_kelas']) : 'Pemula';
    $pelatih_id = !empty($_POST['pelatih_id']) ? "'" . mysqli_real_escape_string($koneksi, $_POST['pelatih_id']) . "'" : "NULL";
    $sekolah = isset($_POST['sekolah']) ? mysqli_real_escape_string($koneksi, $_POST['sekolah']) : '';

    $biaya_pendaftaran = isset($_POST['biaya_pendaftaran']) ? (int)$_POST['biaya_pendaftaran'] : 100000;
    $biaya_bulanan = isset($_POST['biaya_bulanan']) ? (int)$_POST['biaya_bulanan'] : 350000;

    $q = mysqli_query($koneksi, "UPDATE member SET nama='$nama', jenis_kelamin='$jenis_kelamin', no_hp='$no_hp', cabang_id='$id_kolam', tingkatan_kelas='$tingkatan_kelas', pelatih_id=$pelatih_id, sekolah='$sekolah', biaya_pendaftaran=$biaya_pendaftaran, biaya_bulanan=$biaya_bulanan WHERE id='$id' $cabang_guard");
    if($q) {
        header("location:atlet.php?pesan=sukses_edit");
    } else {
        echo "Gagal update data: " . mysqli_error($koneksi);
    }
}

// PROSES RE-AKTIVASI
if (isset($_GET['action']) && $_GET['action'] == 'reaktivasi' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $admin_pool_id = (int)($_SESSION['pool_id'] ?? 0);
    $cabang_guard = $admin_pool_id > 0 ? " AND cabang_id='$admin_pool_id'" : "";
    
    // 1. Kembalikan status member menjadi Aktif dan Unpaid agar memicu tagihan pendaftaran baru
    $q1 = mysqli_query($koneksi, "UPDATE member SET status_aktif='Aktif', payment_status='Unpaid' WHERE id='$id' $cabang_guard");
    
    // 2. Kosongkan semua tunggakan sesi (absensi) lama agar tidak menumpuk dengan tagihan baru
    $q2 = mysqli_query($koneksi, "UPDATE absensi SET status_bayar='Paid' WHERE member_id='$id' AND status_bayar='Unpaid'");
    
    if ($q1 && $q2) {
        header("location:atlet.php?pesan=sukses_reaktivasi");
    } else {
        echo "Gagal reaktivasi: " . mysqli_error($koneksi);
    }
}
?>