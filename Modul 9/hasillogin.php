<?php
session_start();
$username = $_SESSION['Username'] ?? '';
$status = $_SESSION['Status'] ?? '';

if (empty($username) || empty($status)) {
    header('Location: login.php');
    exit;
}

$normalizedStatus = strtolower(trim($status));

// Shared header
echo "Anda Berhasil Login Sebagai " . htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
echo "<br>Dan Anda Terdaftar sebagai " . htmlspecialchars($status, ENT_QUOTES, 'UTF-8');
?>
<hr>

<?php if ($normalizedStatus === 'administrator'): ?>
    <h3>Halaman Administrator</h3>
    <ul>
        <li><a href="Counter.php">Halaman Counter (contoh)</a></li>
        <li><a href="destroy.php">(Contoh) Destroy Session</a></li>
    </ul>
<?php elseif ($normalizedStatus === 'member'): ?>
    <h3>Halaman Member</h3>
    <ul>
        <li><a href="Counter.php">Halaman Counter (contoh)</a></li>
    </ul>
<?php else: ?>
    <h3>Status tidak dikenali</h3>
    <p>Status Anda: <b><?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?></b></p>
<?php endif; ?>

<hr>
<p>silahkan logout dengan klik link berikut <a href="logout.php">Logout</a></p>
