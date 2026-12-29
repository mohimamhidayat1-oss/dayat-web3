<?php

/** @var mysqli $koneksi */

$title = "Selamat Datang di Halaman Utama";

// Mengambil seluruh data mahasiswa
$query = mysqli_query($koneksi, "SELECT * FROM mahasiswa");

if (!$query) {
    die("Query database gagal: " . mysqli_error($koneksi));
}

// Menghitung jumlah mahasiswa
$total_mahasiswa = mysqli_num_rows($query);

?>

<!-- DASHBOARD HOME -->
<div class="container-fluid px-0">

    <!-- WELCOME SECTION -->
    <section class="home-hero mb-4">

        <div class="hero-content">

            <div class="hero-label">
                WEBSITE DAFTAR MAHASISWA
            </div>

            <h1>
                <?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>
            </h1>

            <p class="hero-subtitle">
                Selamat datang di sistem informasi data mahasiswa.
                Kelola data mahasiswa dengan mudah melalui satu halaman.
            </p>

            <p class="hero-tambahan">
                Website ini dibuat untuk memenuhi tugas UAS Pemrograman Web
                dan Praktikum yang diampu oleh Bapak Rofiudin, M.Kom.
            </p>

            <a href="index.php?page=tambah" class="btn btn-tambah-mahasiswa">
                <span>＋</span>
                Tambah Data Mahasiswa
            </a>

        </div>

    </section>


    <!-- STATISTIK MAHASISWA -->
    <section class="row g-3 mb-4">

        <div class="col-12 col-md-6 col-xl-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body d-flex align-items-center gap-3">

                    <div class="rounded-3 p-3"
                        style="background-color: #EFF6FF; color: #2563EB;">

                        <span class="fs-3">♙</span>

                    </div>

                    <div>

                        <p class="text-secondary mb-1">
                            Total Mahasiswa
                        </p>

                        <h3 class="fw-bold mb-0">
                            <?= $total_mahasiswa; ?>
                        </h3>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-12 col-md-6 col-xl-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body d-flex align-items-center gap-3">

                    <div class="rounded-3 p-3"
                        style="background-color: #F0FDF4; color: #16A34A;">

                        <span class="fs-3">✓</span>

                    </div>

                    <div>

                        <p class="text-secondary mb-1">
                            Status Sistem
                        </p>

                        <h5 class="fw-bold mb-0">
                            Aktif
                        </h5>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- DAFTAR MAHASISWA -->
    <section class="daftar-mahasiswa">

        <!-- HEADER TABEL -->
        <div class="d-flex flex-column flex-md-row
                    justify-content-between align-items-md-center
                    gap-3 mb-4">

            <div class="judul-daftar mb-0">

                <div class="judul-icon"></div>

                <div>
                    <h2>Daftar Mahasiswa</h2>

                    <small class="text-secondary">
                        Informasi seluruh data mahasiswa
                    </small>
                </div>

            </div>

            <a href="index.php?page=tambah"
                class="btn btn-tambah-mahasiswa">

                <span>＋</span>
                Tambah Mahasiswa

            </a>

        </div>


        <!-- TABEL DATA -->
        <div class="table-responsive">

            <table class="table table-hover align-middle tabel-mahasiswa mb-0">

                <thead>

                    <tr>

                        <th style="width: 70px;">
                            No
                        </th>

                        <th>
                            Nama Depan
                        </th>

                        <th>
                            Nama Belakang
                        </th>

                        <th class="text-center" style="width: 220px;">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>

                    <?php

                    $no = 1;

                    while ($row = mysqli_fetch_assoc($query)) {

                        $id = (int) $row['id'];

                        $nama_lengkap = trim($row['nama_lengkap'] ?? '');

                        $nama = preg_split(
                            '/\s+/',
                            $nama_lengkap,
                            2,
                            PREG_SPLIT_NO_EMPTY
                        );

                        $nama_depan = $nama[0] ?? '-';
                        $nama_belakang = $nama[1] ?? '';

                    ?>

                        <tr>

                            <!-- NOMOR -->
                            <td class="text-secondary">
                                <?= $no++; ?>
                            </td>


                            <!-- NAMA DEPAN -->
                            <td>

                                <div class="fw-semibold text-dark">

                                    <?= htmlspecialchars(
                                        $nama_depan,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>

                                </div>

                            </td>


                            <!-- NAMA BELAKANG -->
                            <td>

                                <?= htmlspecialchars(
                                    $nama_belakang ?: '-',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>

                            </td>


                            <!-- AKSI -->
                            <td>

                                <div class="aksi-tombol justify-content-center">

                                    <a href="index.php?page=show&id=<?= $id; ?>"
                                        class="btn btn-show">

                                        Lihat

                                    </a>

                                    <a href="index.php?page=edit&id=<?= $id; ?>"
                                        class="btn btn-edit">

                                        Edit

                                    </a>

                                    <a href="pages/hapus.php?id=<?= $id; ?>"
                                        class="btn btn-hapus"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')">

                                        Hapus

                                    </a>

                                </div>

                            </td>

                        </tr>

                    <?php

                    }

                    ?>


                    <!-- JIKA DATA KOSONG -->
                    <?php if ($total_mahasiswa === 0): ?>

                        <tr>

                            <td colspan="4" class="text-center py-5">

                                <div class="mb-2 fs-2">
                                    ♙
                                </div>

                                <h6 class="fw-semibold">
                                    Belum Ada Data Mahasiswa
                                </h6>

                                <p class="text-secondary mb-3">
                                    Silakan tambahkan data mahasiswa terlebih dahulu.
                                </p>

                                <a href="index.php?page=tambah"
                                    class="btn btn-tambah-mahasiswa">

                                    ＋ Tambah Mahasiswa

                                </a>

                            </td>

                        </tr>

                    <?php endif; ?>


                </tbody>

            </table>

        </div>


        <!-- FOOTER TABEL -->
        <div class="d-flex justify-content-between align-items-center
                    flex-wrap gap-2 mt-3">

            <small class="text-secondary">

                Menampilkan <?= $total_mahasiswa; ?> data mahasiswa

            </small>

            <small class="text-secondary">

                Sistem Informasi Mahasiswa

            </small>

        </div>

    </section>

</div>
