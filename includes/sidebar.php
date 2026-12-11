<?php
// Pastikan session sudah aktif di file yang memanggil sidebar ini
$role = $_SESSION['role'] ?? '';
$nama = $_SESSION['name'] ?? 'Pengguna';
$current_page = basename($_SERVER['PHP_SELF']);
$sidebarAssetVer = @filemtime(__DIR__ . '/../assets/logo.png') ?: '1';
?>

<!-- Mobile Top Bar -->
<div class="topbar fixed top-0 left-0 right-0 h-14 z-40 flex items-center justify-between px-4 lg:hidden">
    <button id="sidebarToggle" class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 transition-colors" aria-label="Toggle menu">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
    </button>
    <div class="flex items-center gap-2.5">
        <div class="w-10 h-10 flex items-center justify-center">
            <img src="../assets/logo.png?v=<?= $sidebarAssetVer ?>" alt="Swift SC" class="w-full h-full object-contain" onerror="this.onerror=null; this.outerHTML='<div class=\'w-8 h-8 rounded-full bg-algolia-blue flex items-center justify-center\'><svg class=\'w-5 h-5 text-white\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2.5\' d=\'M13 10V3L4 14h7v7l9-11h-7z\'></path></svg></div>';">
        </div>
        <span class="font-black italic tracking-tighter text-lg text-algolia-navy">Swift<span class="text-algolia-blue">SC</span></span>
    </div>
    <div class="w-8 h-8 rounded-full bg-algolia-blue flex items-center justify-center shadow-md">
        <span class="text-white text-xs font-bold"><?= strtoupper(substr($nama, 0, 1)) ?></span>
    </div>
</div>

<!-- Sidebar Overlay (Mobile) -->
<div id="sidebarOverlay" class="sidebar-overlay fixed inset-0 z-40 lg:hidden" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<aside id="sidebar" class="sidebar-nav fixed left-0 top-0 h-full w-[220px] z-50 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out overflow-hidden">
    
    <!-- Logo -->
    <div class="px-5 pt-6 pb-4 flex items-center gap-3 border-b border-slate-800 mb-2">
        <div class="w-16 h-16 flex items-center justify-center flex-shrink-0">
            <img src="../assets/logo.png?v=<?= $sidebarAssetVer ?>" alt="Swift SC" class="w-full h-full object-contain" onerror="this.onerror=null; this.outerHTML='<div class=\'w-10 h-10 rounded-full bg-algolia-blue flex items-center justify-center flex-shrink-0\'><svg class=\'w-6 h-6 text-white\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2.5\' d=\'M13 10V3L4 14h7v7l9-11h-7z\'></path></svg></div>';">
        </div>
        <div>
            <span class="font-black italic tracking-tighter text-xl text-white">Swift<span class="text-algolia-blue">SC</span></span>
        </div>
    </div>
    
    <!-- Navigation -->
    <nav class="flex-1 px-3 overflow-y-auto pb-4">
        
        <?php if ($role == 'ceo'): ?>
            <a href="../ceo/ceo_dashboard.php" class="sidebar-link <?= ($current_page == 'ceo_dashboard.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Overview
            </a>
            
            <div class="sidebar-section-title">Manajemen</div>
            <a href="../ceo/ceo_cms_web.php" class="sidebar-link <?= ($current_page == 'ceo_cms_web.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                CMS Website
            </a>
            <a href="../ceo/ceo_manage_akun.php" class="sidebar-link <?= ($current_page == 'ceo_manage_akun.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Akun & User
            </a>
            <a href="../ceo/ceo_manage_kolam.php" class="sidebar-link <?= ($current_page == 'ceo_manage_kolam.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                Kelola Cabang
            </a>
            <a href="../ceo/ceo_laporan_global.php" class="sidebar-link <?= ($current_page == 'ceo_laporan_global.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                Laporan
            </a>
            <a href="../ceo/ceo_panduan_event.php" class="sidebar-link <?= ($current_page == 'ceo_panduan_event.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                Manajemen Panduan & Event
            </a>

        <?php elseif ($role == 'admin'): ?>
            <a href="../admin/admin_dashboard.php" class="sidebar-link <?= ($current_page == 'admin_dashboard.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Overview
            </a>
            
            <div class="sidebar-section-title">Data</div>
            <a href="../admin/admin_member.php" class="sidebar-link <?= ($current_page == 'admin_member.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Verifikasi Pendaftar
            </a>
            <a href="../admin/atlet.php" class="sidebar-link <?= ($current_page == 'atlet.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Data Atlet
            </a>
            <a href="../admin/pelatih.php" class="sidebar-link <?= ($current_page == 'pelatih.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                Data Pelatih
            </a>
            <a href="../admin/jadwal.php" class="sidebar-link <?= ($current_page == 'jadwal.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                Jadwal
            </a>
            <a href="../admin/profil_cabang.php" class="sidebar-link <?= ($current_page == 'profil_cabang.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                Profil Cabang
            </a>
            <a href="../admin/manage_berita.php" class="sidebar-link <?= ($current_page == 'manage_berita.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                Manajemen Berita
            </a>
            
            <div class="sidebar-section-title">Aktivitas</div>
            <a href="../admin/performa.php" class="sidebar-link <?= ($current_page == 'performa.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                Performa
            </a>
            <a href="../admin/admin_analisis_atlet.php" class="sidebar-link <?= ($current_page == 'admin_analisis_atlet.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                Pantau Analisis Atlet
            </a>
            <a href="../admin/admin_rapor_atlet.php" class="sidebar-link <?= ($current_page == 'admin_rapor_atlet.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Rapor Atlet
            </a>
            <a href="../admin/presensi.php" class="sidebar-link <?= ($current_page == 'presensi.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                Presensi
            </a>
            <a href="../admin/pembayaran.php" class="sidebar-link <?= ($current_page == 'pembayaran.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Pembayaran
            </a>
            <a href="../admin/arus_kas.php" class="sidebar-link <?= ($current_page == 'arus_kas.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Arus Kas
            </a>

        <?php elseif ($role == 'pelatih' || $role == 'coach'): ?>
            <a href="../pelatih/pelatih_dashboard.php" class="sidebar-link <?= ($current_page == 'pelatih_dashboard.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Overview
            </a>
            
            <div class="sidebar-section-title">Aktivitas</div>
            <a href="../pelatih/pelatih_absensi.php" class="sidebar-link <?= ($current_page == 'pelatih_absensi.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                Input Presensi
            </a>
            <a href="../pelatih/pelatih_performa.php" class="sidebar-link <?= ($current_page == 'pelatih_performa.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                Catat Performa
            </a>
            <a href="../pelatih/pelatih_program.php" class="sidebar-link <?= ($current_page == 'pelatih_program.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Jurnal Latihan
            </a>
            <a href="../pelatih/pelatih_pusat_panduan.php" class="sidebar-link <?= ($current_page == 'pelatih_pusat_panduan.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                Pusat Panduan
            </a>
            <a href="../pelatih/pelatih_input_lomba.php" class="sidebar-link <?= ($current_page == 'pelatih_input_lomba.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Input Waktu & Split
            </a>
            <a href="../pelatih/pelatih_analisis_atlet.php" class="sidebar-link <?= ($current_page == 'pelatih_analisis_atlet.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                Analisis Race Pace
            </a>
            <a href="../pelatih/pelatih_input_evaluasi.php" class="sidebar-link <?= ($current_page == 'pelatih_input_evaluasi.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                Evaluasi & Rapor
            </a>
            
            <div class="sidebar-section-title mt-4">Tools Lapangan</div>
            <a href="../pelatih/stopwatch.php" class="sidebar-link <?= ($current_page == 'stopwatch.php') ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Digital Stopwatch
            </a>
        <?php endif; ?>
    </nav>
    
    <!-- Bottom section -->
    <div class="px-3 pb-4 border-t border-white/[0.06] pt-3">
        <!-- User info -->
        <div class="flex items-center gap-2.5 px-3 py-2 mb-2">
            <div class="w-7 h-7 rounded-full bg-algolia-blue flex items-center justify-center flex-shrink-0">
                <span class="text-white text-[10px] font-bold"><?= strtoupper(substr($nama, 0, 1)) ?></span>
            </div>
            <div class="min-w-0">
                <p class="text-[12px] font-medium text-white/80 truncate"><?= htmlspecialchars($nama) ?></p>
                <p class="text-[10px] text-white/40 uppercase tracking-wider"><?= htmlspecialchars($role) ?></p>
            </div>
        </div>
        <a href="../logout.php" class="sidebar-link text-red-400/70 hover:text-red-300 hover:bg-red-500/10">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
            Logout
        </a>
    </div>
</aside>