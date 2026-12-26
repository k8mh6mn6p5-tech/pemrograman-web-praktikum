<?php
include "koneksi_gudang.php";

$kode = $_GET['kode'];
$data = mysqli_query($conn,"SELECT * FROM gudang WHERE kode_gudang='$kode'");
$d = mysqli_fetch_array($data);
?>

<html>
<head><title>Edit Gudang</title></head>
<body>

<h3>Edit Data Gudang</h3>

<form method="POST">
<input type="hidden" name="kode" value="<?php echo $d['kode_gudang']; ?>">

Nama : <input type="text" name="nama" value="<?php echo $d['nama_gudang']; ?>"><br>
Lokasi : <input type="text" name="lokasi" value="<?php echo $d['lokasi']; ?>"><br>

<input type="submit" name="update" value="Update">
</form>

<?php
if(isset($_POST['update'])){
    mysqli_query($conn,"UPDATE gudang SET
        nama_gudang='$_POST[nama]',
        lokasi='$_POST[lokasi]'
        WHERE kode_gudang='$_POST[kode]'
    ");

    echo "Data berhasil diupdate";
    echo "<br><a href='gudang.php'>Kembali</a>";
}
?>

</body>
</html>