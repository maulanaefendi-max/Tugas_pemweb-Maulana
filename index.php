<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html>

<head>
    <title>CRUD Data Jastiper</title>
</head>

<body>

    <h2>DATA JASTIPER</h2>

    <a href="tambah.php">Tambah Data</a>

    <br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Nama Jastiper</th>
            <th>Alamat</th>
            <th>Tanggal Lahir</th>
            <th>Aksi</th>
        </tr>

        <?php

        $query = mysqli_query(
            $koneksi,
            "SELECT * FROM tabel_jastiper"
        );

        while ($data = mysqli_fetch_array($query)) {
        ?>

            <tr>
                <td><?php echo $data['id_jastiper']; ?></td>
                <td><?php echo $data['nama_jastiper']; ?></td>
                <td><?php echo $data['alamat_jastiper']; ?></td>
                <td><?php echo $data['tgl_lahir']; ?></td>

                <td>
                    <a href="edit.php?id=<?php echo $data['id_jastiper']; ?>">
                        Edit
                    </a>

                    |

                    <a href="hapus.php?id=<?php echo $data['id_jastiper']; ?>">
                        Hapus
                    </a>
                </td>
            </tr>

        <?php
        }
        ?>

    </table>

</body>

</html>