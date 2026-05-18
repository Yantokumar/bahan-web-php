<?php
include "koneksi.php";

$no = $_GET['rannu'];
$sql = "SELECT * FROM mahasiswa WHERE nim='$no'";
$perintah = mysqli_query($conn, $sql);

$baris = mysqli_fetch_array($perintah);
?>
<form method="post">
    <pre>
        Nim             : <input type="text" name="nim" value="<?php echo $baris['nim']; ?>">
        Nama            : <input type="text" name="nama" value="<?php echo $baris['nama']; ?>">
        Alamat          : <input type="text" name="alamat" value="<?php echo $baris['alamat']; ?>">
        Kota            : <input type="text" name="kota" value="<?php echo $baris['kota']; ?>">
        Jenis Kelamin   : <input type="text" name="jenkel" value="<?php echo $baris['jenkel']; ?>">

        <input type="submit" name="simpan" value="Simpan">
    </pre>
</form>

<?php
if (isset($_POST['simpan'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $kota = $_POST['kota']; 
    $jenkel = $_POST['jenkel'];

    $sql = "UPDATE mahasiswa SET nama='$nama', alamat='$alamat', kota='$kota', jenkel='$jenkel' WHERE nim='$nim'";
    $perintah = mysqli_query($conn, $sql);
    if ($perintah) {
        header("Location: tampil.php");
    }  
}
?>