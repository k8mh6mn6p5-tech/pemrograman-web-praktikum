<html>
<head>
    <title>Data Buku</title>
</head>

<?php
$conn = mysqli_connect("localhost","root","","perpustakaan");
?>

<body>
<center>

<h2>INPUT DATA BUKU</h2>

<form method="POST" action="buku.php">

<table border="0">

<tr>
    <td>Kode Buku</td>
    <td>:</td>
    <td><input type="text" name="kode_buku"></td>
</tr>

<tr>
    <td>Nama Buku</td>
    <td>:</td>
    <td><input type="text" name="nama_buku"></td>
</tr>

<tr>
    <td>Jenis Buku</td>
    <td>:</td>
    <td>

        <select name="kode_jenis">

        <?php

        $sql = "SELECT * FROM jenis_buku";
        $hasil = mysqli_query($conn,$sql);

        while($data=mysqli_fetch_array($hasil)){

            echo "<option value='$data[kode_jenis]'>
                    $data[nama_jenis]
                  </option>";
        }

        ?>

        </select>

    </td>
</tr>

<tr>
    <td colspan="3">
        <input type="submit" name="submit" value="Simpan">
    </td>
</tr>

</table>

</form>

<?php

$kode_buku = $_POST['kode_buku'];
$nama_buku = $_POST['nama_buku'];
$kode_jenis = $_POST['kode_jenis'];
$submit = $_POST['submit'];

if($submit){

    $input = "INSERT INTO buku
    VALUES('$kode_buku','$nama_buku','$kode_jenis')";

    mysqli_query($conn,$input);

    echo "Data berhasil disimpan";
}

?>

<hr>

<h2>DATA BUKU</h2>

<table border="1" width="70%">

<tr>
    <th>Kode Buku</th>
    <th>Nama Buku</th>
    <th>Jenis Buku</th>
    <th>Aksi</th>
</tr>

<?php

$tampil = "SELECT * FROM buku,jenis_buku
WHERE buku.kode_jenis=jenis_buku.kode_jenis";

$query = mysqli_query($conn,$tampil);

while($row=mysqli_fetch_array($query)){

?>

<tr>

<td><?php echo $row['kode_buku']; ?></td>
<td><?php echo $row['nama_buku']; ?></td>
<td><?php echo $row['nama_jenis']; ?></td>

<td>
    <a href="edit.php?kode=<?php echo $row['kode_buku']; ?>">
        Edit
    </a>

    |

    <a href="hapus.php?kode=<?php echo $row['kode_buku']; ?>">
        Hapus
    </a>
</td>

</tr>

<?php
}
?>

</table>

</center>
</body>
</html>
