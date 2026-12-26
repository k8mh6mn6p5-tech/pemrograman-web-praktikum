<?php
// Sesuaikan dengan data yang Anda catat di Langkah 1
$conn = mysqli_connect("sql202.epizy.com", "if0_3654XXXX", "PasswordAnda", "if0_3654XXXX_gudang");if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}

// ============ HAPUS DATA ============
if(isset($_GET['hapus'])){
    $kode = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM gudang WHERE kode_gudang='$kode'");
    header("location: gudang.php");
    exit();
}

// ============ TAMBAH DATA ============
if(isset($_POST['simpan'])){
    mysqli_query($conn, "INSERT INTO gudang VALUES(
        '$_POST[kode]',
        '$_POST[nama]',
        '$_POST[lokasi]'
    )");
    echo "Data berhasil ditambahkan";
}

// ============ UPDATE DATA ============
if(isset($_POST['update'])){
    mysqli_query($conn, "UPDATE gudang SET
        nama_gudang='$_POST[nama]',
        lokasi='$_POST[lokasi]'
        WHERE kode_gudang='$_POST[kode]'
    ");
    echo "Data berhasil diupdate";
}

// Ambil kode yang sedang diedit
$kode_edit = isset($_GET['edit']) ? $_GET['edit'] : "";
?>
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
            $data = mysqli_query($conn, "SELECT * FROM gudang");
            while($d = mysqli_fetch_array($data)){
                if($d['kode_gudang'] == $kode_edit){
                    // ======= BARIS MODE EDIT =======
                    echo "
                    <tr>
                        <form method='POST'>
                        <input type='hidden' name='kode' value='" . $d['kode_gudang'] . "'>
                        <td>" . $d['kode_gudang'] . "</td>
                        <td><input type='text' name='nama' value='" . $d['nama_gudang'] . "'></td>
                        <td><input type='text' name='lokasi' value='" . $d['lokasi'] . "'></td>
                        <td>
                            <input type='submit' name='update' value='Simpan'>
                            <a href='gudang.php'>Batal</a>
                        </td>
                        </form>
                    </tr>";
                } else {
                    // ======= BARIS TAMPIL BIASA =======
                    echo "
                    <tr>
                        <td>" . $d['kode_gudang'] . "</td>
                        <td>" . $d['nama_gudang'] . "</td>
                        <td>" . $d['lokasi'] . "</td>
                        <td>
                            <a href='gudang.php?edit=" . $d['kode_gudang'] . "'>Ubah</a> |
                            <a href='gudang.php?hapus=" . $d['kode_gudang'] . "' onclick='return confirm(\"Yakin hapus data ini?\")'>Hapus</a>
                        </td>
                    </tr>";
                }
            }
        ?>
    </table>

</center>
</body>
</html>