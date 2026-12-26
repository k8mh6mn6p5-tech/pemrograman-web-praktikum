<html>
<head>
    <title>Cek Ganjil Genap</title>
</head>
<body>
    <form method="POST" action="">
        Masukkan Bilangan: <input type="text" name="bilangan">
        <input type="submit" name="proses" value="Cek">
    </form>

    <?php
    if (isset($_POST['proses'])) {
        $bil = $_POST['bilangan'];
        
        if ($bil == "") {
            echo "Silakan masukkan angka terlebih dahulu.";
        } else {
            // Jika sisa bagi dengan 2 adalah 0, maka genap
            if ($bil % 2 == 0) {
                echo "Bilangan $bil adalah <b>Genap</b>";
            } else {
                echo "Bilangan $bil adalah <b>Ganjil</b>";
            }
        }
    }
    ?>
</body>
</html>