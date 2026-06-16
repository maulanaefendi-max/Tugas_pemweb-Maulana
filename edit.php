<?php

include "koneksi.php";

$id = $_GET['id'];

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM tabel_jastiper
WHERE id_jastiper='$id'"
);

$data = mysqli_fetch_array($query);

?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Data</title>
</head>

<body>

    <h2>Edit Data Jastiper</h2>

    <form action="update.php" method="POST">

        <input type="hidden"
            name="id_jastiper"
            value="<?php echo $data['id_jastiper']; ?>">

        Nama :
        <input type="text"
            name="nama_jastiper"
            value="<?php echo $data['nama_jastiper']; ?>">
        <br><br>

        Alamat :
        <input type="text"
            name="alamat_jastiper"
            value="<?php echo $data['alamat_jastiper']; ?>">
        <br><br>

        Tanggal Lahir :
        <input type="date"
            name="tgl_lahir"
            value="<?php echo $data['tgl_lahir']; ?>">
        <br><br>

        <input type="submit"
            value="Update">

    </form>

</body>

</html>