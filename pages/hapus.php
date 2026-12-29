<?php

// Memanggil koneksi database
require_once __DIR__ . '/../koneksi.php';

// Mengambil ID dari URL
$id = filter_var(
    $_GET['id'] ?? '',
    FILTER_VALIDATE_INT
);

// Memeriksa ID
if ($id === false || $id === null || $id <= 0) {
    echo "<script>
        alert('ID mahasiswa tidak valid.');
        window.location.href = '../index.php?page=home';
    </script>";
    exit;
}

// Menyiapkan query penghapusan
$query = "DELETE FROM mahasiswa WHERE id = ?";

$stmt = mysqli_prepare($koneksi, $query);

if (!$stmt) {
    echo "<script>
        alert('Gagal menyiapkan proses penghapusan.');
        window.location.href = '../index.php?page=home';
    </script>";
    exit;
}

// Mengikat parameter ID
mysqli_stmt_bind_param($stmt, "i", $id);

// Menjalankan penghapusan
if (mysqli_stmt_execute($stmt)) {

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $pesan = "Data mahasiswa berhasil dihapus.";
    } else {
        $pesan = "Data mahasiswa tidak ditemukan.";
    }

} else {

    $pesan = "Data mahasiswa gagal dihapus.";

}

// Menutup statement
mysqli_stmt_close($stmt);

// Menampilkan pesan dan kembali ke dashboard
echo "<script>
    alert(" . json_encode($pesan) . ");
    window.location.href = '../index.php?page=home';
</script>";

exit;
?>
