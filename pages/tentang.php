<?php
$nama = "Moh. Imam Hidayat";
$jurusan = "Teknik Informatika";
$semester = "Semester 3";

// Membuat inisial nama
$inisial = "DT";
?>

<div class="container-fluid px-0 py-3">

    <!-- HEADER HALAMAN -->
    <div class="info-header mb-4">

        <span class="info-label">
            PROFIL MAHASISWA
        </span>

        <h2>Tentang Kami</h2>

        <p>
            Mengenal lebih dekat profil dan informasi mahasiswa.
        </p>

    </div>


    <!-- KARTU PROFIL -->
    <div class="card profil-card mx-auto shadow-sm border-0">

        <div class="card-body p-4 p-md-5">

            <!-- FOTO / INISIAL -->
            <div class="text-center mb-4">

                <div class="profil-avatar avatar-monogram mx-auto mb-3">

                    <span class="fw-bold fs-3">
                        <?= htmlspecialchars($inisial, ENT_QUOTES, 'UTF-8'); ?>
                    </span>

                </div>

                <h3 class="fw-bold profil-nama mb-2">

                    <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); ?>

                </h3>

                <p class="profil-jurusan fw-semibold mb-0">

                    <?= htmlspecialchars($jurusan, ENT_QUOTES, 'UTF-8'); ?>

                </p>

            </div>


            <hr class="my-4">


            <!-- INFORMASI PROFIL -->
            <div class="text-start mb-4">

                <h5 class="fw-bold mb-3">
                    Informasi Pribadi
                </h5>

                <div class="detail-list">

                    <div class="detail-list-item">

                        <span class="detail-key">
                            Nama Lengkap
                        </span>

                        <span class="detail-val">
                            <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); ?>
                        </span>

                    </div>


                    <div class="detail-list-item">

                        <span class="detail-key">
                            Program Studi
                        </span>

                        <span class="detail-val">
                            <?= htmlspecialchars($jurusan, ENT_QUOTES, 'UTF-8'); ?>
                        </span>

                    </div>


                    <div class="detail-list-item">

                        <span class="detail-key">
                            Semester
                        </span>

                        <span class="detail-val">
                            <?= htmlspecialchars($semester, ENT_QUOTES, 'UTF-8'); ?>
                        </span>

                    </div>

                </div>

            </div>


            <!-- DESKRIPSI -->
            <div class="text-start mb-4">

                <h5 class="fw-bold mb-3">
                    Tentang Saya
                </h5>

                <p class="text-secondary mb-2">
                    Perkenalkan, saya seorang pelajar
                    <?= htmlspecialchars($jurusan, ENT_QUOTES, 'UTF-8'); ?>.
                    Saat ini saya sedang menempuh pendidikan di
                    <?= htmlspecialchars($semester, ENT_QUOTES, 'UTF-8'); ?>.
                </p>

                <p class="text-secondary mb-0">
                    disini saya sedang belajar
                </p>

            </div>


            <!-- TOMBOL KEMBALI -->
            <div class="text-center">

                <a href="index.php?page=home"
                    class="btn btn-kembali">

                    ← Kembali ke Dashboard

                </a>

            </div>

        </div>

    </div>

</div>
