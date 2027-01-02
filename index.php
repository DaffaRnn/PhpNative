<?php 
require("data.php");

$mahasiswa = query("SELECT * FROM mahasiswa");
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <style>
            img {
                width: 80px;
                height: 80px;
            }

            table {
                text-align: center;
                width: 60%;
            }
        </style>
        <title>Php Native</title>
    </head>
    <body>
        
        <h1>Daftar Nama Mahasiswa</h1>

        <a href="tambah.php">Tambah Data</a>

        <table border="1" cellpadding="10" cellspacing="0">
            <thead>

                <tr>
                    <td>No</td>
                    <td>Profile</td>
                    <td>Nama</td>
                    <td>NIM</td>
                    <td>Email</td>
                    <td>Jurusan</td>
                    <td>Aksi</td>
                </tr>

            </thead>

            <tbody>
                <?php $i = 1; ?>
                <?php foreach ($mahasiswa as $mhs) : ?>
                <tr>
                    <td><?= $i; ?></td>
                    <td><img src="img/<?= $mhs["gambar"] ?>" alt=""></td>
                    <td><?= $mhs["nama"] ?></td>
                    <td><?= $mhs["nim"] ?></td>
                    <td><?= $mhs["email"] ?></td>
                    <td><?= $mhs["jurusan"] ?></td>
                    <td>
                        <a href="">Edit</a>
                        |
                        <a href="hapus.php?id=<?= $mhs["id"] ?>" onclick="return confirm('yakin?');">Hapus</a>
                    </td>
                </tr>
                <?php $i++; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </body>
</html>