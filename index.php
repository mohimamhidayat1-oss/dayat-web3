<?php
include 'koneksi.php';

// Mengambil halaman yang diminta
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Daftar halaman yang diizinkan
$halaman_allowed = [
    'home',
    'tentang',
    'kontak',
    '404',
    'tambah',
    'edit',
    'show',
    'hapus'
];

// Judul halaman
$titles = [
    'home'    => 'Dashboard',
    'tentang' => 'Tentang',
    'kontak'  => 'Kontak',
    '404'     => '404',
    'tambah'  => 'Tambah Mahasiswa',
    'edit'    => 'Edit Mahasiswa',
    'show'    => 'Detail Mahasiswa',
    'hapus'   => 'Hapus'
];

// Memeriksa halaman
$is_valid_page = in_array($page, $halaman_allowed, true)
    && file_exists("pages/$page.php");

// Menentukan file konten
if (!$is_valid_page) {
    http_response_code(404);
}

$content_file = $is_valid_page
    ? "pages/$page.php"
    : "pages/404.php";

// Menentukan judul halaman
$page_title = $is_valid_page
    ? $titles[$page]
    : 'Halaman Tidak Ditemukan';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?> - Daftar Mahasiswa</title>

    <link rel="stylesheet" href="pages/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="tampilan.css">
</head>

<body>

    <div class="app-shell">

        <!-- SIDEBAR -->
        <aside
            class="app-sidebar offcanvas-lg offcanvas-start"
            tabindex="-1"
            id="sidebarMenu"
            aria-labelledby="sidebarMenuLabel">

            <!-- Logo dan nama website -->
            <a href="index.php?page=home" class="sidebar-brand">

                <span class="brand-mark">SM</span>

                <span class="brand-text">
                    <span class="brand-title" id="sidebarMenuLabel">
                        Daftar Mahasiswa
                    </span>

                    <span class="brand-subtitle">
                        Sistem Akademik
                    </span>
                </span>

            </a>

            <!-- Navigasi -->
            <nav class="sidebar-nav" aria-label="Navigasi Utama">

                <div class="sidebar-section-label">
                    Menu Utama
                </div>

                <a href="index.php?page=home"
                    class="sidebar-link <?= $page === 'home' ? 'active' : ''; ?>">

                    <span class="sidebar-icon">▦</span>
                    <span>Dashboard</span>

                </a>

                <a href="index.php?page=tambah"
                    class="sidebar-link <?= $page === 'tambah' ? 'active' : ''; ?>">

                    <span class="sidebar-icon">＋</span>
                    <span>Tambah Mahasiswa</span>

                </a>

                <div class="sidebar-section-label">
                    Informasi
                </div>

                <a href="index.php?page=tentang"
                    class="sidebar-link <?= $page === 'tentang' ? 'active' : ''; ?>">

                    <span class="sidebar-icon">ⓘ</span>
                    <span>Tentang</span>

                </a>

                <a href="index.php?page=kontak"
                    class="sidebar-link <?= $page === 'kontak' ? 'active' : ''; ?>">

                    <span class="sidebar-icon">✉</span>
                    <span>Kontak</span>

                </a>

            </nav>

            <!-- Bagian bawah sidebar -->
            <div class="sidebar-footer">
                <div class="fw-semibold text-dark">
                    Moh. Imam Hidayat
                </div>

                <div>
                    UAS Pemrograman Web
                </div>
            </div>

        </aside>

        <!-- AREA UTAMA -->
        <div class="app-main">

            <!-- TOPBAR -->
            <header class="app-topbar">

                <div class="topbar-left">

                    <button
                        class="topbar-toggle d-lg-none"
                        type="button"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#sidebarMenu"
                        aria-controls="sidebarMenu"
                        aria-label="Buka menu navigasi">

                        ☰

                    </button>

                    <div class="topbar-breadcrumb">
                        <span>Akademik</span>
                        <span>/</span>
                        <span class="current">
                            <?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                    </div>

                </div>

                <div class="topbar-meta">

                    <span class="topbar-badge d-none d-sm-inline-flex">
                        Semester 3
                    </span>

                    <a href="index.php?page=tambah" class="btn-primary-minimal">
                        <span>＋</span>
                        <span>Tambah Mahasiswa</span>
                    </a>

                </div>

            </header>

            <!-- KONTEN HALAMAN -->
            <main class="app-content">

                <?php include($content_file); ?>

            </main>

            <!-- FOOTER -->
            <footer class="app-footer">

                <span>
                    &copy; <?= date('Y'); ?> Project UAS Moh. Imam Hidayat.
                </span>

                <span>
                    Sistem Manajemen Mahasiswa
                </span>

            </footer>

        </div>

    </div>

    <!-- Bootstrap lokal -->
    <script src="pages/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
sud