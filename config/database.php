<?php
// config/database.php
$http_host = $_SERVER['HTTP_HOST'] ?? 'localhost';
if (in_array($http_host, ['localhost', '127.0.0.1'], true) || strpos($http_host, 'localhost:') === 0) {
    // Konfigurasi XAMPP Lokal (Mac)
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "Swift_SC";
} else {
    // Konfigurasi Hostinger (Live)
    $host = "localhost";
    $user = "u715209937_Swift_SC";
    $pass = 'nQ!jNgy3P7rvD$X';
    $db   = "u715209937_Swift_SC";
}

try {
    // Mematikan warning bawaan agar kita bisa menangkapnya sebagai exception
    mysqli_report(MYSQLI_REPORT_STRICT | MYSQLI_REPORT_ERROR);
    
    $koneksi = mysqli_connect($host, $user, $pass, $db);
} catch (mysqli_sql_exception $e) {
    die("<div style='font-family: sans-serif; background: #fee2e2; color: #991b1b; padding: 20px; border-radius: 8px; max-width: 600px; margin: 40px auto; text-align: center; border: 1px solid #f87171;'>
            <h2 style='margin-top:0;'>⚠️ Gagal Terhubung ke Database</h2>
            <p>Pastikan layanan <b>MySQL di XAMPP</b> Anda sudah di-start dan nama database (<b>Swift_SC</b>) sudah sesuai di phpMyAdmin.</p>
            <p style='font-size: 14px; color: #7f1d1d;'><b>Detail Error:</b> " . htmlspecialchars($e->getMessage()) . "</p>
         </div>");
}

// Set zona waktu agar data absensi/pendaftaran akurat
date_default_timezone_set('Asia/Jakarta');

// Fungsi untuk mengamankan inputan dari SQL Injection (Bonus Keamanan)
function bersihkan_input($data) {
    global $koneksi;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return mysqli_real_escape_string($koneksi, $data);
}

// Fungsi untuk mengamankan upload file (Mencegah Eksekusi Kode Jarak Jauh / RCE)
function validasi_gambar($file_arr, $max_size = 5000000) {
    if (!isset($file_arr['tmp_name']) || empty($file_arr['tmp_name']) || $file_arr['error'] != 0) return false;
    if ($file_arr['size'] > $max_size) return false;
    
    // Cek Ekstensi File
    $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($file_arr['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_exts, true)) return false;
    
    // Cek MIME Type Sebenarnya & Dimensi Gambar (Mencegah file PHP yang di-rename menjadi .jpg)
    if (file_exists($file_arr['tmp_name'])) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file_arr['tmp_name']);
        finfo_close($finfo);
        
        $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($mime, $allowed_mimes, true)) return false;
        if (@getimagesize($file_arr['tmp_name']) === false) return false;
    }
    
    return true;
}

// Helper otorisasi terpusat
function require_role(array $allowed_roles, bool $is_proc = false): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $role = strtolower($_SESSION['role'] ?? '');
    $logged_in = isset($_SESSION['status']) && $_SESSION['status'] === 'sudah_login';
    if (!$logged_in || !in_array($role, $allowed_roles, true)) {
        if ($is_proc) {
            http_response_code(403);
            exit("Unauthorized access");
        }
        header("Location: ../login.php?pesan=belum_login");
        exit;
    }
}

// Helper resolusi path gambar agar konsisten meskipun format DB lama/baru berbeda
function resolve_upload_file(?string $raw_val, string $base_dir_rel = 'admin/uploads/'): ?string {
    if (empty($raw_val)) return null;
    $clean = basename(str_replace('\\', '/', trim($raw_val)));
    if ($clean === '' || $clean === '.' || $clean === '..') return null;
    $disk_root = realpath(__DIR__ . '/..');
    $rel_path = rtrim($base_dir_rel, '/') . '/' . $clean;
    if ($disk_root && file_exists($disk_root . '/' . $rel_path)) {
        return $clean;
    }
    return null;
}

// Normalisasi nama gaya renang agar seragam di semua modul
function normalize_swim_style(string $style): string {
    $s = strtolower(trim($style));
    if (strpos($s, 'bebas') !== false || strpos($s, 'free') !== false) return 'Bebas';
    if (strpos($s, 'dada') !== false || strpos($s, 'breast') !== false) return 'Dada';
    if (strpos($s, 'punggung') !== false || strpos($s, 'back') !== false) return 'Punggung';
    if (strpos($s, 'kupu') !== false || strpos($s, 'butter') !== false) return 'Kupu-kupu';
    if (strpos($s, 'ganti') !== false || strpos($s, 'im') !== false) return 'Ganti';
    return trim($style);
}
?>