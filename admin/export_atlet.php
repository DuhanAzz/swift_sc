<?php
include '../includes/koneksi.php';
require_role(['admin', 'ceo'], true);

$admin_pool_id = (int)($_SESSION['pool_id'] ?? 0);

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Data_Atlet_SwiftSC.xls");
?>
<center>
    <h2>DATA ATLET SWIFT SWIMMING CLUB</h2>
</center>
<table border="1">
    <tr>
        <th>No</th>
        <th>NIA</th>
        <th>Nama Lengkap</th>
        <th>Tanggal Lahir</th>
        <th>Jenis Kelamin</th>
        <th>Sekolah</th>
        <th>No. HP</th>
        <th>Kelas</th>
        <th>Cabang</th>
    </tr>
    <?php
    $no = 1;
    $sql = "SELECT m.*, c.nama_cabang FROM member m LEFT JOIN cabang c ON m.cabang_id = c.id";
    if (strtolower($_SESSION['role']) === 'admin' && $admin_pool_id > 0) {
        $sql .= " WHERE m.cabang_id = '$admin_pool_id'";
    }
    $sql .= " ORDER BY m.nama ASC";
    $data = mysqli_query($koneksi, $sql);
    while($d = mysqli_fetch_assoc($data)){
    ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($d['nia'] ?? '-'); ?></td>
        <td><?= htmlspecialchars($d['nama']); ?></td>
        <td><?= htmlspecialchars($d['tanggal_lahir']); ?></td>
        <td><?= htmlspecialchars($d['jenis_kelamin']); ?></td>
        <td><?= htmlspecialchars($d['sekolah'] ?? '-'); ?></td>
        <td><?= htmlspecialchars($d['no_hp']); ?></td>
        <td><?= htmlspecialchars($d['tingkatan_kelas'] ?? '-'); ?></td>
        <td><?= htmlspecialchars($d['nama_cabang'] ?? '-'); ?></td>
    </tr>
    <?php } ?>
</table>