<?php
session_start();
include("db.php");
include("header.php");

if (!isset($_SESSION['user_id'])) {
    echo "<script>
        alert('Silahkan Login Terlebih dahulu');
        window.location.replace('login.php');
    </script>";
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "ID catatan tidak ditemukan.";
    header("Location: utama.php");
    exit;
}

$id = intval($_GET['id']);

// Cek apakah catatan yang akan dihapus milik pengguna yang sedang login
$user_id = $_SESSION['user_id'];
$query = "SELECT created_by FROM catatan_pelajaran WHERE id = $id";
$result = mysqli_query($conn, $query);

if ($result->num_rows === 0) {
    $_SESSION['error'] = "Catatan tidak ditemukan.";
    header("Location: utama.php");
    exit;
}

$catatan = $result->fetch_assoc();

// Periksa apakah pembuat catatan adalah pengguna yang sedang login
if (isset($_SESSION['role']) && $_SESSION['role'] !== "admin") {
    echo "<script>
        alert('maaf tapi kamu tidak dapat menghapus  catatan yang bukan milik mu');
        window.location.replace('utama.php');
    </script>";
    exit;
}

// Hapus data yang terkait di tabel pin_catatan
$deletePinQuery = "DELETE FROM pin_catatan WHERE catatan_id = $id";
mysqli_query($conn, $deletePinQuery);

// Menghapus catatan dari database jika pengguna yang login adalah pembuatnya
$deleteQuery = "DELETE FROM catatan_pelajaran WHERE id = $id";
if ($conn->query($deleteQuery)) {
    // Menampilkan pesan berhasil
    echo "<script>
            $(document).ready(function() {
                $('#alertMessage').text('Catatan berhasil dihapus.');
                $('#alertModalLabel').text('Berhasil!');
                $('#alertModal').modal('show');
            });
          </script>";
    // Redirect setelah menampilkan modal
    echo "<meta http-equiv='refresh' content='2;url=utama.php'>";
} else {
    // Menampilkan pesan kesalahan
    echo "<script>
            $(document).ready(function() {
                $('#alertMessage').text('Terjadi kesalahan: " . $conn->error . "');
                $('#alertModalLabel').text('Kesalahan!');
                $('#alertModal').modal('show');
            });
          </script>";
    // Redirect setelah menampilkan modal
    echo "<meta http-equiv='refresh' content='2;url=utama.php'>";
}
?>

<!-- Modal Peringatan -->
<div class="modal fade" id="alertModal" tabindex="-1" aria-labelledby="alertModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="alertModalLabel">Peringatan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="alertMessage">
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
