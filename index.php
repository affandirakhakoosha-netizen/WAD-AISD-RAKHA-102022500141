<?php
include 'koneksi.php';

$result = mysqli_query($koneksi, "SELECT * FROM dosen ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Modul Dosen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Data Dosen Pembimbing</h2>

    <form action="proses-tambah.php" method="POST">
        <input type="text" name="nidn" placeholder="NIDN (13 Digit)" maxlength="13" pattern="[0-9]{13}" title="NIDN harus 13 digit angka" required>
        <input type="text" name="nama" placeholder="Nama Dosen" required>
        <select name="jabatan" required>
            <option value="">-- Pilih Jabatan --</option>
            <option value="Asisten Ahli">Asisten Ahli</option>
            <option value="Lektor">Lektor</option>
            <option value="Lektor Kepala">Lektor Kepala</option>
            <option value="Guru Besar">Guru Besar</option>
        </select>
        <input type="text" name="kepakaran" placeholder="Kepakaran Riset" required>
        <button type="submit">Simpan</button>
    </form>

    <table>
        <tr>
            <th>No</th>
            <th>NIDN</th>
            <th>Nama Dosen</th>
            <th>Jabatan Fungsional</th>
            <th>Kepakaran Riset</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['nidn']); ?></td>
            <td><?= htmlspecialchars($row['nama']); ?></td>
            <td><?= htmlspecialchars($row['jabatan']); ?></td>
            <td><?= htmlspecialchars($row['kepakaran']); ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id']; ?>"><button>Edit</button></a>
                <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin mau hapus data ini?')"><button>Hapus</button></a>
            </td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
            <td colspan="6">Belum ada data dosen.</td>
        </tr>
        <?php } ?>
    </table>

</body>
</html>
