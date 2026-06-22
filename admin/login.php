<?php
session_start(); // Nyalakan mesin gelang!

// Kalau sudah login, langsung ke dashboard
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

require_once '../config/database.php';

$error = '';

// Proses saat form login dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cari di database: ada user ini?
    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";

    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) == 1) {
        // BERHASIL! Pasang gelang VIP!
        $user = mysqli_fetch_assoc($result);

        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_nama'] = $user['nama'];

        header("Location: dashboard.php");
        exit;
    } else {
        $error = " Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="../css/login.css">
</head>
<body>

<main>
    <div class="login-admin">

        <h1>Login Admin</h1>

        <?php if ($error): ?>
            <div style="background:#ef4444; color:white; padding:10px; border-radius:8px; margin-bottom:15px; font-size:0.85rem;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <label> Username:</label><br>
            <input type="text" name="username" placeholder="admin" required><br>

            <label> Password:</label><br>
            <input type="password" name="password" placeholder="******" required><br>
            <button type="submit"> Masuk</button>
        </form><br>
        

        <a href="../index.php">
            ← Kembali ke Website
        </a>

    </div>
</main>

</body>
</html>