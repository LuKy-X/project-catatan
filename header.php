<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan Pelajaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style_p3.css">
    <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/44.0.0/ckeditor5.css" crossorigin>
    <link href="https://unpkg.com/boxicons@latest/css/boxicons.min.css" rel="stylesheet">
</head>
<body>
<nav class="kontainer_kepala navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="produk navbar-brand" href="utama.php"><h1 class="nama_produk">EduNotes</h1></a>
    </div>
    <?php
    // Menambahkan kode untuk mengambil data pengguna (biasanya dari sesi atau database)
    include("db.php");
    if (isset($_SESSION['username'])) {
        $username = $_SESSION['username'];
        $query = "SELECT foto_profile FROM users WHERE username = '$username'";
        $result = mysqli_query($conn, $query);
        $user = mysqli_fetch_assoc($result);
    }
    ?>


    <?php if (isset($_SESSION['username'])): ?>
    <div class="kepala justify-content-end">
        <div class="sub_kepala d-flex">
            <a href="profile.php">
                <?php if (!empty($user['foto_profile']) && $user['foto_profile'] !== 'default_profile.jpg'): ?>
                    <img src="uploads/foto_profile/<?php echo htmlspecialchars($user['foto_profile']); ?>" alt="Profile Picture" class="rounded-circle" width="40" height="40">
                <?php else: ?>
                    <img src="uploads/foto_profile/default_profile.jpg" alt="Default Profile" class="rounded-circle" width="40" height="40">
                <?php endif; ?>
            </a>
            <button id="theme-toggle" class="btn_tema btn btn-secondary"><i id="theme-icon" class="bx bx-sun"></i></button>
            <a href="utama.php" class="kepala_tombol btn btn-info"><i class='bx bxs-home'></i></a>
        </div>
    </div>
    <?php else: ?>
        <button id="theme-toggle" class="btn_tema btn btn-secondary"><i id="theme-icon" class="bx bx-sun"></i></button>
        <a href="login.php" class="kepala_tombol btn btn-primary">Login</a>
        <a href="utama.php" class="kepala_tombol btn btn-info"><i class='bx bxs-home'></i></a>
    <?php endif; ?>

</nav>

<script>
// Cek apakah tema gelap sudah diterapkan
const themeToggleButton = document.getElementById('theme-toggle');
const themeIcon = document.getElementById('theme-icon');

// Fungsi untuk mengubah tema
function toggleTheme() {
    document.body.classList.toggle('dark-theme');
    
    // Ganti ikon sesuai tema yang dipilih
    if (document.body.classList.contains('dark-theme')) {
        themeIcon.classList.remove('bx-sun'); 
        themeIcon.classList.add('bx-moon');  
        themeToggleButton.classList.remove('btn-light-theme');
        themeToggleButton.classList.add('btn-dark-theme');
        localStorage.setItem('theme', 'dark');
    } else {
        themeIcon.classList.remove('bx-moon'); 
        themeIcon.classList.add('bx-sun');    
        themeToggleButton.classList.remove('btn-dark-theme');
        themeToggleButton.classList.add('btn-light-theme');
        localStorage.setItem('theme', 'light');
    }
}

// mengecek tema yang disimpan di localStorage
window.addEventListener('load', () => {
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark') {
        document.body.classList.add('dark-theme');
        themeIcon.classList.remove('bx-sun');
        themeIcon.classList.add('bx-moon');
        themeToggleButton.classList.remove('btn-light-theme');
        themeToggleButton.classList.add('btn-dark-theme');
    } else {
        themeIcon.classList.remove('bx-moon');
        themeIcon.classList.add('bx-sun');
        themeToggleButton.classList.remove('btn-dark-theme');
        themeToggleButton.classList.add('btn-light-theme');
    }
});

// Event listener untuk tombol ganti tema
themeToggleButton.addEventListener('click', toggleTheme);

</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
