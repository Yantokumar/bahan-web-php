<?php
include "koneksi.php";

$query = "SELECT * FROM mahasiswa";
$perintah = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
</head>
<body>

<table border="5" cellpadding="10" cellspacing="0">

    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Kota</th>
        <th>Jenis Kelamin</th>
        <th>Aksi</th>
    </tr>

    <?php
    while($baris = mysqli_fetch_array($perintah)){
        echo "<tr>";
        echo "<td>".$baris['nim']."</td>";
        echo "<td>".$baris['nama']."</td>";
        echo "<td>".$baris['alamat']."</td>";
        echo "<td>".$baris['kota']."</td>";
        echo "<td>".$baris['jenkel']."</td>";
        echo "<td>
                <a href='edit.php?rannu=".$baris['nim']."'>Edit</a>
                <a href='hapus.php?rannu=".$baris['nim']."'>Delete</a>
              </td>";
        echo "</tr>";
    }
    ?>

</table>

</body>
</html>