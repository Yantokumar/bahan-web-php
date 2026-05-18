<form method="post">
    <pre>
        Nim             : <input type="text" name="nim">
        Nama            : <input type="text" name="nama">
        Alamat          : <input type="text" name="alamat">
        Kota            : <input type="text" name="kota">
        Jenis Kelamin   : <input type="text" name="jenkel">

        <input type="submit" name="simpan" value="Simpan">
    </pre>
</form>

<?php
include "koneksi.php";
if (isset($_POST['simpan'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $kota = $_POST['kota'];
    $jenkel = $_POST['jenkel'];

    $sql = "INSERT INTO mahasiswa (nim, nama, alamat, kota, jenkel) VALUES ('$nim', '$nama', '$alamat', '$kota', '$jenkel')";

    $perintah = mysqli_query($conn, $sql);
    if ($perintah) {
        header("Location: tampil.php");
    }
}
?>