<?php
include 'koneksi.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit();
}

$id     = mysqli_real_escape_string($koneksi, $id);
$result = mysqli_query($koneksi, "SELECT * FROM dosen WHERE id = '$id'");
$data   = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Data tidak ditemukan!";
    exit();
}

$daftar_jabatan = ['Asisten Ahli', 'Lektor', 'Lektor Kepala', 'Guru Besar'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Dosen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Edit Data Dosen</h2>

    <form action="proses-edit.php" method="POST">
        <input type="hidden" name="id" value="<?= $data['id']; ?>">

        <input type="text" name="nidn" value="<?= htmlspecialchars($data['nidn']); ?>" maxlength="13" pattern="[0-9]{13}" title="NIDN harus 13 digit angka" required>
        <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" required>
        <select name="jabatan" required>
            <?php foreach ($daftar_jabatan as $j) { ?>
                <option value="<?= $j; ?>" <?= ($data['jabatan'] == $j) ? 'selected' : ''; ?>><?= $j; ?></option>
            <?php } ?>
        </select>
        <input type="text" name="kepakaran" value="<?= htmlspecialchars($data['kepakaran']); ?>" required>
        <button type="submit">Simpan Perubahan</button>
        <a href="index.php"><button type="button">Batal</button></a>
    </form>

</body>
</html>
