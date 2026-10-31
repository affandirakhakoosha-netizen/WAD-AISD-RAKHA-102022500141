<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nidn      = mysqli_real_escape_string($koneksi, $_POST['nidn']);
    $nama      = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jabatan   = mysqli_real_escape_string($koneksi, $_POST['jabatan']);
    $kepakaran = mysqli_real_escape_string($koneksi, $_POST['kepakaran']);

    if (!preg_match('/^[0-9]{13}$/', $nidn)) {
        echo "NIDN harus 13 digit angka! <a href='index.php'>Kembali</a>";
        exit();
    }

    $cek = mysqli_query($koneksi, "SELECT id FROM dosen WHERE nidn = '$nidn'");
    if (mysqli_num_rows($cek) > 0) {
        echo "NIDN sudah terdaftar! <a href='index.php'>Kembali</a>";
        exit();
    }

    $query = "INSERT INTO dosen (nidn, nama, jabatan, kepakaran)
              VALUES ('$nidn', '$nama', '$jabatan', '$kepakaran')";

    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
} else {
    header("Location: index.php");
    exit();
}
?>
