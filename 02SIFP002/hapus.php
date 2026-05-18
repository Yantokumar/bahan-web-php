<?php
include "koneksi.php";

$no = $_GET['rannu'];
$sql = "DELETE FROM mahasiswa WHERE nim='$no'";
$perintah = mysqli_query($conn, $sql);

if ($perintah) {
    header("Location: tampil.php");
}
?>