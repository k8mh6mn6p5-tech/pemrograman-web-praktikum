<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
</head>
<?php
    $conn = mysqli_connect("localhost","root","","informatika");
?>
<body>
    <center>
        <h3>Masukkan Data Mahasiswa :</h3>
        <form action="form.php" method="post">
            <table border="0" width="30%">
                <tr>
                    <td width="25%">NIM</td>
                    <td width="5%">:</td>
                    <td width="65%">
                        <input type="text" name="nim" size="10">
                    </td>
                </tr>
                <tr>
                    <td width="25%">Nama</td>
                    <td width="5%">:</td>
                    <td width="65%">
                        <input type="text" name="nama" size="10">
                    </td>
                </tr>
                <tr>
                    <td width="25%">Kelas</td>
                    <td width="5%">:</td>
                    <td width="65%">
                        <input type="radio" value="A" name="kelas" checked>A
                        <input type="radio" value="B" name="kelas">B
                        <input type="radio" value="C" name="kelas">C
                    </td>
                </tr>
                <tr>
                    <td width="25%">Alamat</td>
                    <td width="5%">:</td>
                    <td width="65%">
                        <input type="text" name="alamat" size="10">
                    </td>
                </tr>
            </table>
            <input type="submit" value="Masukkan" name="submit">
        </form>

        <?php
            // ============ TAMBAH DATA ============
            if(isset($_POST["submit"])){
                $nim    = $_POST["nim"];
                $nama   = $_POST["nama"];
                $kelas  = $_POST["kelas"];
                $alamat = $_POST["alamat"];

                if($nim == ""){
                    echo "<br> NIM tidak boleh kosong, diisi dulu";
                } elseif($nama == ""){
                    echo "<br> Nama tidak boleh kosong, diisi dulu";
                } elseif($alamat == ""){
                    echo "<br> Alamat tidak boleh kosong, diisi dulu";
                } else{
                    $input = "INSERT INTO mahasiswa (nim, nama, kelas, alamat) VALUES ('$nim', '$nama', '$kelas', '$alamat')";
                    mysqli_query($conn, $input);
                    echo "<br> Data berhasil dimasukkan";
                }
            }

            // ============ UPDATE DATA ============
            if(isset($_POST["submit_update"])){
                $nim_lama = $_POST["nim_lama"];
                $nim      = $_POST["nim_edit"];
                $nama     = $_POST["nama_edit"];
                $kelas    = $_POST["kelas_edit"];
                $alamat   = $_POST["alamat_edit"];

                if($nim == "" || $nama == "" || $alamat == ""){
                    echo "<br> Semua field harus diisi!";
                } else {
                    $update = "UPDATE mahasiswa SET nim='$nim', nama='$nama', kelas='$kelas', alamat='$alamat' WHERE nim='$nim_lama'";
                    mysqli_query($conn, $update);
                    echo "<br> Data berhasil diperbarui";
                }
            }
        ?>

        <hr>
        <h3>Data Mahasiswa</h3>

        <?php
            // Ambil NIM yang sedang diedit (dari klik tombol Edit)
            $nim_edit_aktif = "";
            if(isset($_GET["edit"])){
                $nim_edit_aktif = $_GET["edit"];
            }
        ?>

        <table border="1" width="60%">
            <tr>
                <td align="center" width="15%"><b>NIM</b></td>
                <td align="center" width="25%"><b>Nama</b></td>
                <td align="center" width="10%"><b>Kelas</b></td>
                <td align="center" width="25%"><b>Alamat</b></td>
                <td align="center" width="15%"><b>Aksi</b></td>
            </tr>

            <?php
                $cari = "SELECT * FROM mahasiswa ORDER BY nim";
                $hasil_cari = mysqli_query($conn, $cari);

                while($data = mysqli_fetch_row($hasil_cari)){
                    $nim_baris = $data[0];

                    if($nim_baris == $nim_edit_aktif){
                        // ======= BARIS MODE EDIT =======
                        echo "
                        <tr>
                            <form action='form.php' method='post'>
                            <input type='hidden' name='nim_lama' value='" . $data[0] . "'>
                            <td><input type='text' name='nim_edit' value='" . $data[0] . "' size='10'></td>
                            <td><input type='text' name='nama_edit' value='" . $data[1] . "' size='15'></td>
                            <td>
                                <input type='radio' name='kelas_edit' value='A' " . ($data[2]=='A' ? 'checked' : '') . ">A
                                <input type='radio' name='kelas_edit' value='B' " . ($data[2]=='B' ? 'checked' : '') . ">B
                                <input type='radio' name='kelas_edit' value='C' " . ($data[2]=='C' ? 'checked' : '') . ">C
                            </td>
                            <td><input type='text' name='alamat_edit' value='" . $data[3] . "' size='15'></td>
                            <td>
                                <input type='submit' name='submit_update' value='Simpan'>
                                <a href='form.php'><input type='button' value='Batal'></a>
                            </td>
                            </form>
                        </tr>";
                    } else {
                        // ======= BARIS MODE TAMPIL BIASA =======
                        echo "
                        <tr>
                            <td width='15%'>" . $data[0] . "</td>
                            <td width='25%'>" . $data[1] . "</td>
                            <td width='10%'>" . $data[2] . "</td>
                            <td width='25%'>" . $data[3] . "</td>
                            <td width='15%'>
                                <a href='form.php?edit=" . urlencode($data[0]) . "'>
                                    <input type='button' value='Edit'>
                                </a>
                            </td>
                        </tr>";
                    }
                }
            ?>
        </table>
    </center>
</body>
</html>