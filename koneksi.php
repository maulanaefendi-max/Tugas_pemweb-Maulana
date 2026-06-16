<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_jastiper"
);

if (!$koneksi) {
    die("Koneksi Gagal");
}
