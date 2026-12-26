<?php
include "koneksi_gudang.php";

$kode = $_GET['kode'];

mysqli_query($conn,"DELETE FROM gudang WHERE kode_gudang='$kode'");

header("location:gudang.php");
?>