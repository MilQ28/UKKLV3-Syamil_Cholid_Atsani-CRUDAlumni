<?php
include 'koneksi.php';
$id = $_GET['id_alumni'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM alumni WHERE id_alumni=$id"));
?>
<!DOCTYPE html>
<html>

<head>
    <title>Edit Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include 'header.php'; ?>
    <h2>Edit Data Alumni</h2>
    <form method="POST">
        <input type="text" name="nama_lengkap" value="<?= $data['nama_lengkap'] ?>" required>
        <input type="date" name="tahun_lulus" value="<?= $data['tahun_lulus'] ?>" required>
        <select name="jurusan" required>
            <option value="">Jurusan</option>
            <option value="RPL">RPL</option>
            <option value="TKJ">TKJ</option>
            <option value="TJAT">TJAT</option>
            <option value="ANIMASI">ANIMASI</option>
        </select>
        <input type="text" name="pekerjaan_saat_ini" value="<?= $data['pekerjaan_saat_ini'] ?>" required>
        <input type="text" name="nomor_telepon" value="<?= $data['nomor_telepon'] ?>" required>
        <input type="text" name="alamat" value="<?= $data['alamat'] ?>" required>
        <button type="submit" name="update">Update Data</button>
        <a href="index.php" class="batal">Batal</a>
    </form>

    <?php
    if (isset($_POST['update'])) {
        $sql = "UPDATE alumni SET
            nama_lengkap='$_POST[nama_lengkap]', tahun_lulus='$_POST[tahun_lulus]', jurusan='$_POST[jurusan]',
            pekerjaan_saat_ini='$_POST[pekerjaan_saat_ini]', nomor_telepon='$_POST[nomor_telepon]', jurusan='$_POST[jurusan]'
            WHERE id_alumni=$id";
        mysqli_query($conn, $sql);
        echo "<p>Data berhasil diupdate! <a href='index.php'>Kembali</a></p>";
    }
    ?>
</body>

</html>