<?php
session_start();
include("db.php");

if ($_SESSION['role'] !== "admin") {
    echo "<script>
    alert('Maaf, hanya admin saja yang bisa menggunakan fitur ini');
    window.location.replace('utama.php');
    </script>";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Password dan konfirmasi password tidak cocok!";
    } elseif (strlen($password) < 6) {
        $error = "Password harus minimal 6 karakter!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $insert_query = "INSERT INTO users (username, password, role) VALUES ('$username', '$hashed_password', 'admin')";

        if (mysqli_query($conn, $insert_query)) {
            $succes = "Akun berhasil dibuat. Silakan login!";
        } else {
            $error = "Terjadi kesalahan: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Register</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="style_regis.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <div class="container mt-5">
            <h1 class="title">Register Admin</h1>
            <hr>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php elseif (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            <form action="register.php" method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Konfirmasi Password</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                </div>
                <button type="submit" class="btn btn-primary">Daftar</button>
            </form>
            <p class="mt-3">Sudah punya akun? <a href="login.php">Login di sini</a></p>
        </div>

        <script>
             // mengecek tema yang disimpan di localStorage dan terapkan pada body
             window.addEventListener('load', () => {
                 const savedTheme = localStorage.getItem('theme');
                 if (savedTheme === 'dark') {
                     document.body.classList.add('dark-theme');
                 } else {
                     document.body.classList.remove('dark-theme');
                 }
             });
        </script>
    </body>
</html>