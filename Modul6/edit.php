<?php

$conn = mysqli_connect("localhost","root","","perpustakaan");

$kode = $_GET['kode'];

$data = mysqli_query($conn,
"SELECT * FROM buku WHERE kode_buku='$kode'");

$d = mysqli_fetch_array($data);

?>

<html>
<head>
    <title>Edit Buku</title>
</head>

<body>

<h2>Edit Data Buku</h2>

<form method="POST">

<table>

<tr>
    <td>Kode Buku</td>
    <td>
        <input type="text"
        name="kode_buku"
        value="<?php echo $d['kode_buku']; ?>">
    </td>
</tr>

<tr>
    <td>Nama Buku</td>
    <td>
        <input type="text"
        name="nama_buku"
        value="<?php echo $d['nama_buku']; ?>">
    </td>
</tr>

<tr>
    <td>Kode Jenis</td>
    <td>
        <input type="text"
        name="kode_jenis"
        value="<?php echo $d['kode_jenis']; ?>">
    </td>
</tr>

<tr>
    <td></td>
    <td>
        <input type="submit"
        name="update"
        value="Update">
    </td>
</tr>

</table>

</form>

<?php

if(isset($_POST['update'])){

    mysqli_query($conn,
    "UPDATE buku SET
    nama_buku='$_POST[nama_buku]',
    kode_jenis='$_POST[kode_jenis]'
    WHERE kode_buku='$_POST[kode_buku]'");

    echo "Data berhasil diupdate";

    header("location:buku.php");
}

?>

</body>
</html>