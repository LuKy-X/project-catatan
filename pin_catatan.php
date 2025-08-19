<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    echo "<script>
        alert('Silahkan Login Terlebih dahulu');
        window.location.replace('login.php');
    </script>";
}

if (!isset($_GET['id']) || !isset($_GET['action']) || !isset($_SESSION['user_id'])) {
    die("Akses tidak valid.");
}

$catatan_id = (int)$_GET['id'];
$action = $_GET['action'];
$user_id = (int)$_SESSION['user_id'];

if ($action === 'pin') {
    $query = "INSERT INTO pin_catatan (user_id, catatan_id, pinned)
              VALUES ($user_id, $catatan_id, 1)
              ON DUPLICATE KEY UPDATE pinned = 1";
} elseif ($action === 'unpin') {
    $query = "DELETE FROM pin_catatan WHERE user_id = $user_id AND catatan_id = $catatan_id";
} else {
    die("Aksi tidak valid.");
}

if (mysqli_query($conn, $query)) {
    header("Location: utama.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
