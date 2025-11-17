<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include 'header.php'; ?>
    <h2>Data Alumni</h2>
    <form method="POST">
        <input type="text" name="nama_lengkap" placeholder="Nama" required>
        <input type="date" name="tahun_lulus" placeholder="Tahun Lulus" required>
        <select name="jurusan" required>
            <option value="">Jurusan</option>
            <option value="RPL">RPL</option>
            <option value="TKJ">TKJ</option>
            <option value="TJAT">TJAT</option>
            <option value="ANIMASI">ANIMASI</option>
        </select>
        <input type="text" name="pekerjaan_saat_ini" placeholder="Pekerjaan Saat Ini" required>
        <input type="text" name="nomor_telepon" placeholder="Nomor Telepon" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="alamat" placeholder="Alamat" required>
        <button type="submit" name="submit">Simpan</button>
        <a href="index.php" class="batal">Batal</a>
    </form>

    <?php

    if (isset($_POST['submit'])) {
        $nama_lengkap = $_POST['nama_lengkap'];
        $tahun_lulus = $_POST['tahun_lulus'];
        $jurusan = $_POST['jurusan'];
        $pekerjaan_saat_ini = $_POST['pekerjaan_saat_ini'];
        $nomor_telepon = $_POST['nomor_telepon'];
        $email = $_POST['email'];
        $alamat = $_POST['alamat'];

        $cek = mysqli_query($conn, "SELECT * from alumni WHERE email='$email'");

        if (mysqli_num_rows($cek) > 0) {
            echo"<p style='color=red;'>Email Telah Digunakan, Coba Email Lain!</p>";
        } else {
            $sql = "INSERT INTO alumni (nama_lengkap, tahun_lulus, jurusan, pekerjaan_saat_ini, nomor_telepon, email, alamat) 
            VALUES ('$nama_lengkap', '$tahun_lulus', '$jurusan', '$pekerjaan_saat_ini', '$nomor_telepon', '$email', '$alamat')";
        if (mysqli_query($conn, $sql)) {
            echo"<p style='color=green;'>Data Berhasil Disimpan! <a href='index.php'>Kembali</a></p>";
        } else {
            echo"<p style='color=red;'>Gagal Menyimpan Data!</p>";
        }
        }
    }

    ?>
</body>

</html>