<?php

include "koneksi.php";

$id = $_POST['id_jastiper'];
$nama = $_POST['nama_jastiper'];
$alamat = $_POST['alamat_jastiper'];
$tgl = $_POST['tgl_lahir'];

mysqli_query(
    $koneksi,
    "UPDATE tabel_jastiper SET
nama_jastiper='$nama',
alamat_jastiper='$alamat',
tgl_lahir='$tgl'
WHERE id_jastiper='$id'"
);

header("Location:index.php");
