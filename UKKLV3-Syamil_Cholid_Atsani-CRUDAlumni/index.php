<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <title>Data Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include 'header.php'; ?>
    <h2>DATA ALUMNI SMK TELKOM LAMPUNG</h2>
    <a href="tambah_alumni.php" id="tambahdata">TAMBAH DATA</a>

    <form method="GET" style="margin-bottom: 20px;">
        <input type="text" name="cari" placeholder="Cari Nama..."
            value="<?= isset($_GET['cari ']) ? $_GET['cari'] : '' ?>">
        <button type="submit">Cari Data</button>
    </form>

    <table>
        <tr>
            <th>NO</th>
            <th>Nama</th>
            <th>Tahun Lulus</th>
            <th>Jurusan</th>
            <th>Pekerjaan Saat Ini</th>
            <th>Nomor Telepon</th>
            <th>Emailk</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>

        <?php
        // PENCARIAN
        if (isset($_GET['cari'])) {
            $cari = $_GET['cari'];
            $result = mysqli_query($conn, "SELECT * FROM alumni 
                WHERE nama_lengkap LIKE '%$cari%'");
        } else {
            $result = mysqli_query($conn, "SELECT * FROM alumni");
        }

        // TAMPILKAN DATA
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                <td>{$row['id_alumni']}</td>
                <td>{$row['nama_lengkap']}</td>
                <td>{$row['tahun_lulus']}</td>
                <td>{$row['jurusan']}</td>
                <td>{$row['pekerjaan_saat_ini']}</td>
                <td>{$row['nomor_telepon']}</td>
                <td>{$row['email']}</td>
                <td>{$row['alamat']}</td>
                <td>
                    <a href='edit.php?id_alumni={$row['id_alumni']}'>Edit</a> |
                    <a href='hapus.php?id_alumni={$row['id_alumni']}' onclick=\"return confirm('Yakin ingin hapus?')\">Hapus</a>
                </td>
            </tr>";
        }
        ?>
    </table>
</body>

</html>