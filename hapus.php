<?php

include "koneksi.php";

$id = $_GET['id'];

mysqli_query(
    $koneksi,
    "DELETE FROM tabel_jastiper
WHERE id_jastiper='$id'"
);

header("Location:index.php");
