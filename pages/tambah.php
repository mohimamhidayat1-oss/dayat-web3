<?php

/** @var mysqli $koneksi */

// Memastikan koneksi tersedia jika halaman dibuka langsung
if (!isset($koneksi)) {
    require_once __DIR__ . '/../koneksi.php';
}

// PROSES SIMPAN DATA
if (isset($_POST['simpan'])) {

    $nama_lengkap = $_POST['nama_lengkap'];
    $prodi_id = (int) $_POST['prodi_id'];
    $alamat = $_POST['alamat'];

    $stmt = mysqli_prepare(
        $koneksi,
        "INSERT INTO mahasiswa (nama_lengkap, prodi_id, alamat)
        VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sis",
        $nama_lengkap,
        $prodi_id,
        $alamat
    );

    $query = mysqli_stmt_execute($stmt);

    if ($query) {

        echo "<script>
            alert('Data mahasiswa berhasil ditambahkan.');
            window.location.href='index.php?page=home';
        </script>";

    } else {

        echo "<script>
            alert('Gagal menambahkan data mahasiswa.');
            window.location.href='index.php?page=home';
        </script>";

    }

    mysqli_stmt_close($stmt);
}

// MENGAMBIL DATA PROGRAM STUDI
$prodi = mysqli_query($koneksi, "SELECT * FROM prodi");

if (!$prodi) {
    die("Query program studi gagal: " . mysqli_error($koneksi));
}

?>

<div class="container-fluid px-0 py-2">

    <div class="mhs-form-wrapper">

        <!-- HEADER HALAMAN -->
        <div class="mb-4">

            <span class="mhs-kicker d-block text-uppercase fw-semibold mb-1">
                FORMULIR DATA
            </span>

            <h1 class="mhs-title fw-bold mb-2">
                Tambah Data Mahasiswa
            </h1>

            <p class="mhs-subtitle mb-0">
                Lengkapi informasi mahasiswa baru untuk ditambahkan ke dalam basis data akademik.
            </p>

        </div>

        <!-- FORM TAMBAH MAHASISWA -->
        <div class="card mhs-card border">

            <div class="card-body p-4 p-md-5">

                <form action="" method="POST">

                    <!-- NAMA LENGKAP -->
                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label mhs-label mb-1">
                            Nama Lengkap
                        </label>
                        <input
                            type="text"
                            name="nama_lengkap"
                            id="nama_lengkap"
                            class="form-control mhs-input"
                            placeholder="Masukkan nama lengkap"
                            required>
                    </div>

                    <!-- PROGRAM STUDI -->
                    <div class="mb-3">
                        <label for="prodi_id" class="form-label mhs-label mb-1">
                            Program Studi
                        </label>
                        <select
                            name="prodi_id"
                            id="prodi_id"
                            class="form-select mhs-input"
                            required>
                            <option value="">Pilih Program Studi</option>
                            <?php while ($data = mysqli_fetch_assoc($prodi)): ?>
                                <option value="<?= (int) $data['id']; ?>">
                                    <?= htmlspecialchars(
                                        $data['prodi'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <!-- ALAMAT -->
                    <div class="mb-4">
                        <label for="alamat" class="form-label mhs-label mb-1">
                            Alamat
                        </label>
                        <input
                            type="text"
                            name="alamat"
                            id="alamat"
                            class="form-control mhs-input"
                            placeholder="Masukkan alamat"
                            required>
                    </div>

                    <!-- TOMBOL AKSI -->
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <button
                            type="submit"
                            name="simpan"
                            class="btn btn-primary mhs-btn-simpan">
                            Simpan
                        </button>

                        <a
                            href="index.php?page=home"
                            class="btn btn-light mhs-btn-kembali">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>

        </div>

    </div>

</div>