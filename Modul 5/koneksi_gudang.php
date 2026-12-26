<?php include "koneksi_gudang.php"; ?>

<html>
<head><title>Data Gudang</title></head>
<body>
<center>

<h3>Masukkan Data Gudang</h3>

<form method="POST">
<table>
<tr>
<td>Kode Gudang</td><td>:</td>
<td><input type="text" name="kode"></td>
</tr>

<tr>
<td>Nama Gudang</td><td>:</td>
<td><input type="text" name="nama"></td>
</tr>

<tr>
<td>Lokasi</td><td>:</td>
<td><input type="text" name="lokasi"></td>
</tr>

<tr>
<td colspan="3">
<input type="submit" name="simpan" value="Simpan">
</td>
</tr>
</table>
</form>

<?php
if(isset($_POST['simpan'])){
    mysqli_query($conn,"INSERT INTO gudang VALUES(
        '$_POST[kode]',
        '$_POST[nama]',
        '$_POST[lokasi]'
    )");
    echo "Data berhasil ditambahkan";
}
?>

<hr>

<h3>Data Gudang</h3>
<table border="1">
<tr>
<th>Kode</th>
<th>Nama</th>
<th>Lokasi</th>
<th>Aksi</th>
</tr>

<?php
$data = mysqli_query($conn,"SELECT * FROM gudang");

while($d = mysqli_fetch_array($data)){
?>
<tr>
<td><?php echo $d['kode_gudang']; ?></td>
<td><?php echo $d['nama_gudang']; ?></td>
<td><?php echo $d['lokasi']; ?></td>
<td>
<a href="edit_gudang.php?kode=<?php echo $d['kode_gudang']; ?>">Ubah</a> |
<a href="hapus_gudang.php?kode=<?php echo $d['kode_gudang']; ?>">Hapus</a>
</td>
</tr>
<?php } ?>

</table>

</center>
</body>
</html>