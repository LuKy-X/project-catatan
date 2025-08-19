<?php
session_start();
include("db.php");
include("header.php");

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$query = "SELECT * FROM users WHERE username = '$username'";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    echo "Pengguna tidak ditemukan.";
    exit;
}

$user = mysqli_fetch_assoc($result);
?>

<div class="container mt-5">
    <div class="card">
        <div class="card-body">
            <h3 class="title">Edit Profil</h3>
            <hr>
            <form action="upload_image.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="bio" class="form-label">Bio</label>
                    <textarea name="bio" id="bio" class="form-control"><?php echo htmlspecialchars($user['bio']); ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="foto_profile" class="form-label">Gambar Profil</label>
                    <input type="file" name="foto_profile" id="foto_profile" class="form-control" accept="image/*">
                </div>
                <button type="submit" class="btn btn-success">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
