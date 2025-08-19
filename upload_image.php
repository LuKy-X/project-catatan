<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Cek apakah file gambar diupload
if (isset($_FILES['foto_profile']) && $_FILES['foto_profile']['error'] == 0) {
    $file = $_FILES['foto_profile'];
    
    // Validasi ekstensi file gambar
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
    $file_ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    
    if (!in_array(strtolower($file_ext), $allowed_extensions)) {
        echo "<script>alert('Format file tidak valid! Harap unggah file gambar (JPG, JPEG, PNG, GIF).');</script>";
        exit;
    }

    // Tentukan nama file dan lokasi penyimpanan
    $upload_dir = 'uploads/foto_profile/';
    $new_file_name = uniqid('profile_', true) . '.' . $file_ext;
    $upload_file = $upload_dir . $new_file_name;

    // Periksa apakah ada file foto profil lama dan hapus
    $query = "SELECT foto_profile FROM users WHERE id = '$user_id'";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);
    
    // Hapus file profil lama jika bukan foto default
    if ($user['foto_profile'] && $user['foto_profile'] !== 'default_profile.jpg') {
        $old_file_path = $upload_dir . $user['foto_profile'];
        if (file_exists($old_file_path)) {
            unlink($old_file_path);  // Hapus file foto lama
        }
    }

    // Pindahkan file foto baru ke folder upload
    if (move_uploaded_file($file['tmp_name'], $upload_file)) {
        // Update database dengan nama file foto baru
        $update_query = "UPDATE users SET foto_profile = '$new_file_name' WHERE id = '$user_id'";
        if (mysqli_query($conn, $update_query)) {
            echo "<script>alert('Foto profil berhasil diubah.'); window.location.href = 'profile.php';</script>";
        } else {
            echo "<script>alert('Gagal memperbarui foto profil.');</script>";
        }
    } else {
        echo "<script>alert('Gagal mengunggah foto profil.');</script>";
    }
} else {
    echo "<script>alert('Tidak ada file yang diunggah.');</script>";
}
?>
