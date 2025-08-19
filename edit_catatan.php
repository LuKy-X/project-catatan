<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>
    alert('Silahkan Login Terlebih dahulu');
    window.location.replace('login.php');
    </script>";
} elseif ($_SESSION['role'] === "admin") {
    echo "<script>
    alert('Maaf, tapi admin tidak bisa mengedit catatan');
    window.location.replace('utama.php');
    </script>";
}

include("db.php");
include("header.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = "SELECT * FROM catatan_pelajaran where id = $id";
$result = mysqli_query($conn, $query);

if ($result->num_rows === 0) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Catatan tidak ditemukan.</div></div>";
    exit;
}

$catatan = $result->fetch_assoc();

if ($catatan['created_by'] != $_SESSION['username']) {
    echo "<script>
    alert('Maaf, tapi anda tidak bisa mengedit catatan yang bukan milik anda');
    window.location.replace('utama.php');
    </script>";
}
?>

<div class="container_add container mt-4">
    <h1 class="title">Edit Catatan</h1>
    <hr>
    <form method="POST" action="" enctype="multipart/form-data">
        <div class="mb-3">
            <div class="masukan_data d-flex">
                <div class="content_add add_judul d-flex-colmen">
                    <label for="title" class="form-label">Judul Catatan</label>
                    <input type="text" class="masukan_judul  form-control" id="title" name="title" value="<?php echo htmlspecialchars($catatan['title']); ?>" required>
                </div>
                <div class="content_add add_kategori d-flex-colmen">
                    <label for="kategori" class="form-label">Kategori Catatan</label>
                    <select name="kategori_id" id="kategori" class="pilih_kategori form-select">
                        <option value="">Pilih Kategori</option>
                        <?php
                        $query = "SELECT * FROM kategori";
                        $result = mysqli_query($conn, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            $selected = $row['id'] == $catatan['kategori_id'] ? "selected" : "";
                            echo "<option value='" . $row['id'] . "' $selected>" . htmlspecialchars($row['nama']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="content_add publik d-flex-colmen">
                    <label class="form-label">Status Publikasi</label>
                    <?php
                    $publish_status = (int)$catatan['publish'];
                    $button_text = $publish_status === 1 ? "Publish" : "Private";
                    $button_class = $publish_status === 1 ? "btn-warning" : "btn-secondary";
                    ?>
                    <button type="button" class="tombol_publish btn <?php echo $button_class; ?>" 
                            id="togglePublish" 
                            data-publish="<?php echo $publish_status; ?>">
                        <?php echo $button_text; ?>
                    </button>
                    <input type="hidden" name="publish" id="publish" value="<?php echo $publish_status; ?>">
                </div>
            </div>
        </div>
        <div class="mb-3">
            <label for="content" class="form-label">Isi Catatan</label>
            <textarea id="content" name="content" class="form-control"><?php echo htmlspecialchars($catatan['content']); ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="utama.php" class="btn btn-secondary">Batal</a>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = $conn->real_escape_string($_POST['title']);
        $content = $conn->real_escape_string($_POST['content']);
        $created_by = $_SESSION['username'];
        $kategori_id = !empty($_POST['kategori_id']) ? $conn->real_escape_string($_POST['kategori_id']) : null;
        $publish = isset($_POST['publish']) ? (int)$_POST['publish'] : 0;

        // Update database
        $update_query = "UPDATE catatan_pelajaran 
            SET kategori_id = '$kategori_id', title = '$title', content = '$content', 
                created_by = '$created_by', publish = '$publish'
            WHERE id = $id";


        if ($conn->query($update_query)) {
            echo "<script>
                    window.onload = function() {
                        document.getElementById('alertMessage').innerHTML = 'Catatan berhasil diperbarui.';
                        document.getElementById('alertModalLabel').innerHTML = 'Berhasil!';
                        $('#alertModal').modal('show');
                    }
                  </script>";
            echo "<meta http-equiv='refresh' content='2;url=utama.php'>";
        } else {
            echo "<script>
                    window.onload = function() {
                        document.getElementById('alertMessage').innerHTML = 'Terjadi kesalahan: " . $conn->error . "';
                        document.getElementById('alertModalLabel').innerHTML = 'Kesalahan!';
                        $('#alertModal').modal('show');
                    }
                  </script>";
        }
    }
    ?>
</div>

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

<script>
    document.getElementById('togglePublish').addEventListener('click', function () {
    const button = this;
    const currentValue = button.getAttribute('data-publish');
    const newValue = currentValue === '0' ? '1' : '0';
    button.setAttribute('data-publish', newValue);
    button.textContent = newValue === '0' ? 'Private' : 'Publish';
    button.classList.toggle('btn-secondary', newValue === '0');
    button.classList.toggle('btn-warning', newValue === '1');
    document.getElementById('publish').value = newValue;
});
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/44.0.0/ckeditor5.umd.js" crossorigin></script>
<script src="https://cdn.ckbox.io/ckbox/2.6.1/ckbox.js" crossorigin></script>
<script src="CKEditor.js"></script>
</body>
</html>
