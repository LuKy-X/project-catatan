<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>
    alert('Silahkan Login Terlebih dahulu');
    window.location.replace('login.php');
    </script>";
} elseif ($_SESSION['role'] === "admin") {
    echo "<script>
    alert('Maaf, tapi admin tidak bisa menambahkan catatan');
    window.location.replace('utama.php');
    </script>";
}

include("db.php");
include("header.php");
?>

<div class="container_add container mt-4">
    <h1 class="title">Tambah Catatan</h1>
    <hr>
    <form action="add_catatan.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <div class="masukan_data d-flex">
                <div class="content_add add_judul d-flex-colmen">
                    <label for="title" class="malam form-label">Judul Catatan</label>
                    <input type="text" class="masukan_judul form-control" id="title" name="title" required>
                </div>
                <div class="content_add add_kategori d-flex-colmen">
                    <label for="kategori" class="malam form-label">Kategori Catatan</label>
                    <select name="kategori_id" id="kategori" class="pilih_kategori form-select">
                        <option value="">Pilih Kategori</option>
                        <?php
                        $query = "SELECT * FROM kategori";
                        $result = mysqli_query($conn, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<option value='" . $row['id'] . "'>" . htmlspecialchars($row['nama']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="content_add publik d-flex-colmen">
                    <label class="malam form-label">Status Publikasi</label>
                    <button type="button" class="tombol_publish btn btn-secondary" id="togglePublish" data-publish="0">Private</button>
                    <input type="hidden" name="publish" id="publish" value="0">
                </div>
            </div>
        </div>
        <div class="mb-3">
            <label for="content" class="malam form-label">Isi Catatan</label>
            <textarea name="content" id="content" class="form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Tambahkan</button>
        <a href="utama.php" class="btn btn-secondary">Batal</a>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $title = $conn->real_escape_string($_POST['title']);
        $content = $conn->real_escape_string($_POST['content']);
        $created_by = $_SESSION['username'];
        $kategori_id = !empty($_POST['kategori_id']) ? $conn->real_escape_string($_POST['kategori_id']) : null;
        $publish = isset($_POST['publish']) ? (int)$_POST['publish'] : 0;

        // Simpan data ke database
        $query = "INSERT INTO catatan_pelajaran (kategori_id, title, content, created_by, created_at, publish) 
                  VALUES ('$kategori_id', '$title', '$content', '$created_by', NOW(), '$publish')";

    if ($conn->query($query)) {
        echo "<script>
                window.onload = function() {
                    document.getElementById('alertMessage').innerHTML = 'Catatan berhasil ditambahkan.';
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
