# Web Login PHP MySQL (Administrator & Member)

## 1. Struktur Database

Buat database terlebih dahulu, misalnya dengan nama:

```sql
```

Gunakan database:

```sql
USE login_app;
```

Buat tabel `user`:

```sql
CREATE TABLE user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(100) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    status ENUM('Administrator','Member') NOT NULL
);
```

Tambahkan data user:

```sql
INSERT INTO user (username, password, nama, status) VALUES
('admin', 'admin123', 'Admin Website', 'Administrator'),
('member', 'member123', 'Member Website', 'Member');
```

---

# 2. Struktur Folder

Buat folder project seperti berikut:

```text
login-app/
│
├── koneksi.php
├── login.php
├── proses_login.php
├── dashboard_admin.php
├── dashboard_member.php
├── logout.php
└── style.css
```

---

# 3. File koneksi.php

```php
<?php
$conn = mysqli_connect("localhost", "root", "", "login_app");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
```

---

# 4. File login.php

```php
<!DOCTYPE html>
<html>
<head>
    <title>Login Website</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-box">
    <h2>LOGIN</h2>

    <form action="proses_login.php" method="POST">
        <input type="text" name="username" placeholder="Username" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
```

---

# 5. File proses_login.php

```php
<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' AND password='$password'");

$data = mysqli_fetch_assoc($query);

if ($data) {

    $_SESSION['username'] = $data['username'];
    $_SESSION['nama'] = $data['nama'];
    $_SESSION['status'] = $data['status'];

    if ($data['status'] == 'Administrator') {
        header("Location: dashboard_admin.php");
    } else {
        header("Location: dashboard_member.php");
    }

} else {
    echo "
    <script>
        alert('Username atau Password salah!');
        window.location='login.php';
    </script>
    ";
}
?>
```

---

# 6. File dashboard_admin.php

```php
<?php
session_start();

if ($_SESSION['status'] != 'Administrator') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Administrator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard admin">
    <h1>Dashboard Administrator</h1>

    <p>Selamat datang,
        <b><?php echo $_SESSION['nama']; ?></b>
    </p>

    <div class="menu">
        <h3>Menu Administrator</h3>
        <ul>
            <li>Kelola User</li>
            <li>Kelola Data Website</li>
            <li>Laporan Sistem</li>
        </ul>
    </div>

    <a href="logout.php" class="logout">Logout</a>
</div>

</body>
</html>
```

---

# 7. File dashboard_member.php

```php
<?php
session_start();

if ($_SESSION['status'] != 'Member') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Member</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard member">
    <h1>Dashboard Member</h1>

    <p>Selamat datang,
        <b><?php echo $_SESSION['nama']; ?></b>
    </p>

    <div class="menu">
        <h3>Menu Member</h3>
        <ul>
            <li>Lihat Profil</li>
            <li>Edit Data Diri</li>
            <li>Informasi Member</li>
        </ul>
    </div>

    <a href="logout.php" class="logout">Logout</a>
</div>

</body>
</html>
```

---

# 8. File logout.php

```php
<?php
session_start();
session_destroy();
header("Location: login.php");
?>
```

---

# 9. File style.css

```css
body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
}

.login-box {
    width: 300px;
    background: white;
    padding: 30px;
    margin: 100px auto;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.2);
    text-align: center;
}

.login-box input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
}

.login-box button {
    width: 100%;
    padding: 10px;
    background: blue;
    color: white;
    border: none;
}

.dashboard {
    width: 600px;
    margin: 50px auto;
    padding: 30px;
    border-radius: 10px;
    color: white;
}

.admin {
    background: darkred;
}

.member {
    background: darkgreen;
}

.menu {
    background: rgba(255,255,255,0.2);
    padding: 20px;
    border-radius: 10px;
}

.logout {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 20px;
    background: white;
    color: black;
    text-decoration: none;
    border-radius: 5px;
}
```

---

# 10. Cara Menjalankan

1. Simpan folder project di dalam folder `htdocs` jika menggunakan XAMPP.
2. Jalankan Apache dan MySQL.
3. Import database ke phpMyAdmin.
4. Buka browser.
5. Akses:

```text
http://localhost/login-app/login.php
```

---

# Perbedaan Tampilan

## Administrator

* Background merah
* Menu khusus administrator
* Bisa mengelola sistem

## Member

* Background hijau
* Menu khusus member
* Hanya dapat mengakses fitur member
