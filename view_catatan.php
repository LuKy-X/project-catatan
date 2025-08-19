<?php
session_start();
include("db.php");
include("header.php");

$user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = "SELECT catatan_pelajaran.*, kategori.nama AS kategori_nama FROM catatan_pelajaran
          LEFT JOIN kategori ON catatan_pelajaran.kategori_id = kategori.id
          WHERE catatan_pelajaran.id = $id";

$result = mysqli_query($conn, $query);

if ($result->num_rows === 0) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Catatan tidak ditemukan.</div>
        <a href='utama.php' class='btn btn-secondary'>Kembali ke Halaman Utama</a>
    </div>";
    exit;
}

$komenQuery = "SELECT k.comment, k.created_at, u.username
                FROM komentar k
                JOIN users u ON k.user_id = u.id
                WHERE k.catatan_id = $id
                ORDER BY k.created_at DESC";

$komenResult = $conn->query($komenQuery);

$userQuery = "SELECT username FROM users WHERE id = $user_id";
$userResult = $conn->query($userQuery);
$users = $userResult->fetch_assoc();

$catatan = $result->fetch_assoc();
?>

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-body">
            <h5 class="card-title text-center text-uppercase">
                <?php echo htmlspecialchars($catatan['title']); ?>
            </h5>
            <p class="content_isi text-muted text-center">
                <strong>Kategori:</strong> <?php echo htmlspecialchars($catatan['kategori_nama']); ?>
                <br>
                <small>Dibuat oleh: <?php echo htmlspecialchars($catatan['created_by']); ?> | 
                Tanggal: <?php echo htmlspecialchars($catatan['created_at']); ?></small>
            </p>
            <hr>
            <div class="mt-3">
                <div class="content">
                    <p class="content_isi">
                    <?php
                    echo convertOembedToIframe($catatan['content']);
                    ?>
                    </p>
                </div>
            </div>
            <hr>
            
            <div class="bawah-view">
                <div class="tombol-view">
                    <a href="utama.php" class="btn btn-secondary">Kembali ke Halaman Utama</a>
                <?php if (isset($_SESSION['username']) && $_SESSION['username'] == $catatan['created_by']) : ?>
                    <a href="edit_catatan.php?id=<?php echo $catatan['id']; ?>" class="btn btn-warning">Edit</a>
                <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === "admin") : ?>
                    <a href="delete_catatan.php?id=<?php echo $catatan['id']; ?>" class="btn btn-danger" 
                    onclick="return confirm('Apakah Anda yakin ingin menghapus catatan ini?')">Hapus</a>
                <?php endif; ?>
                </div>

            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="kolom-komen">
                    <form action="add_comment.php" method="POST">
                        <textarea name="comment" rows="4" placeholder="Tambahkan komentar..."></textarea>
                        <input type="hidden" name="catatan_id" value="<?php echo $id; ?>">
                        <div class="komen">
                            <button class="btn btn-primary" type="submit" >Kirim Komentar</button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
            </div>

            <?php 
            if ($komenResult->num_rows > 0) {
                while ($comment = mysqli_fetch_assoc($komenResult)) {
                    echo "<div class='card mb-3'>";
                        echo "<div class='card-body'>";
                            echo "<p>". htmlspecialchars($users['username']) ."</p>";
                            echo "<p>". htmlspecialchars($comment['comment']) ."</p>";
                            echo "<p>". $comment['created_at'] ."</p>";
                        echo "</div>";
                    echo "</div>";
                }
            } else {
                echo "<h3>Belum ada komentar</h3>";
            }
            ?>

        </div>
    </div>
</div>

<?php

function convertOembedToIframe($content) {
    $edit_path = '/<oembed url="([^"]+)"><\/oembed>/';
    return preg_replace_callback($edit_path, function($hasil_path) {
        $url = $hasil_path[1];

        // menganti link youtube menjadi format embed
        if (strpos($url, 'youtu') !== false) {
            $embedUrl = str_replace(['youtu.be/', 'wacth?v='], ['www.youtube.com/embed/', ''], $url);
            return '<div class="video"><iframe src="' . htmlspecialchars($embedUrl) . '" frameborder="0" allowfullscreen></iframe></div>';
        }
        return $url;
    }, $content);
}
?>

</body>
</html>