<?php
session_start();
error_reporting(E_ALL ^ E_NOTICE ^ E_DEPRECATED);

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'informatika';

function h(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// Handle login POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // connect
    $conn = mysqli_connect($host, $user, $pass, $db);
    if (!$conn) {
        die('Koneksi database gagal: ' . mysqli_connect_error());
    }

    // Use prepared statement to prevent SQL injection
    $stmt = mysqli_prepare($conn, 'SELECT username, status FROM user WHERE username = ? AND password = ? LIMIT 1');
    if (!$stmt) {
        die('Query prepare gagal: ' . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, 'ss', $username, $password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = $result ? mysqli_fetch_assoc($result) : null;

    if ($row && !empty($row['username'])) {
        $_SESSION['Username'] = $row['username'];
        $_SESSION['Status'] = $row['status'] ?? '';
        mysqli_close($conn);
        header('Location: hasillogin.php');
        exit;
    }

    mysqli_close($conn);
    $error = 'Gagal Login';
}
?>

<form method="post" action="login.php">
    <p align="center">
        Username : <input type="text" name="username" required><br>
        password : <input type="password" name="password" required><br>
        <input type="submit" value="Login">
    </p>

    <?php if (!empty($error)): ?>
        <script>
            alert(<?php echo json_encode($error); ?>);
        </script>
    <?php endif; ?>
</form>
