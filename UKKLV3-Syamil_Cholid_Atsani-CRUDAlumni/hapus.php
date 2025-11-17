<?php
include 'koneksi.php';

if (isset($_GET['id_alumni'])) {
    $id = intval($_GET['id_alumni']);

    mysqli_query($conn, "DELETE FROM alumni WHERE id_alumni = $id");

    mysqli_query($conn, "SET @num := 0");
    mysqli_query($conn, "UPDATE alumni SET id_alumni = @num := @num + 1 ORDER BY id_alumni");

    mysqli_query($conn, "ALTER TABLE alumni AUTO_INCREMENT = 1");
}

header("Location: index.php");
exit;