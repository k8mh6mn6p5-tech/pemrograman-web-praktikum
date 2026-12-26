<?php

$conn = mysqli_connect("localhost","root","","perpustakaan");

$kode = $_GET['kode'];

mysqli_query($conn,
"DELETE FROM buku WHERE kode_buku='$kode'");

header("location:buku.php");

?>