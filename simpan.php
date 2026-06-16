<?php

include "koneksi.php";

$nama = $_POST['nama_jastiper'];
$alamat = $_POST['alamat_jastiper'];
$tgl = $_POST['tgl_lahir'];

mysqli_query(
    $koneksi,
    "INSERT INTO tabel_jastiper
VALUES(
'',
'$nama',
'$alamat',
'$tgl'
)"
);

header("Location:index.php");
