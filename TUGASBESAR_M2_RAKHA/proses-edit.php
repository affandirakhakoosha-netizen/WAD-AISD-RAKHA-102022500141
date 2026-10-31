<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id        = mysqli_real_escape_string($koneksi, $_POST['id']);
    $nidn      = mysqli_real_escape_string($koneksi, $_POST['nidn']);
    $nama      = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jabatan   = mysqli_real_escape_string($koneksi, $_POST['jabatan']);
    $kepakaran = mysqli_real_escape_string($koneksi, $_POST['kepakaran']);

    if (!preg_match('/^[0-9]{13}$/', $nidn)) {
        echo "NIDN harus 13 digit angka! <a href='edit.php?id=$id'>Kembali</a>";
        exit();
    }

    $cek = mysqli_query($koneksi, "SELECT id FROM dosen WHERE nidn = '$nidn' AND id != '$id'");
    if (mysqli_num_rows($cek) > 0) {
        echo "NIDN sudah dipakai dosen lain! <a href='edit.php?id=$id'>Kembali</a>";
        exit();
    }

    $query = "UPDATE dosen SET
                nidn = '$nidn',
                nama = '$nama',
                jabatan = '$jabatan',
                kepakaran = '$kepakaran'
              WHERE id = '$id'";

    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($koneksi);
    }
} else {
    header("Location: index.php");
    exit();
}
?>
