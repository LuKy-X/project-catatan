<?php
session_start();
include("db.php");
include("header.php");

$user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
$kategori_id = isset($_GET['kategori_id']) ? (int)$_GET['kategori_id'] : 0;

?>

<div class="container mt-4">
    <?php if (isset($_SESSION['username'])): ?>
        <div class="header">
            <h1 class="header-title">Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
        </div>
    <?php else: ?>
        <div class="header">
            <h1 class="header-title">Selamt Datang di EduNotes</h1>
        </div>
    <?php endif; ?>
</div>

<div class="container mt-4">
        <h1 class="daftar mb-3"> 📚 Daftar Catatan</h1>

        <form method="GET" class="mb-3">
            <div class="form-floating">
                <div class="d-flex" style="gap: 2rem;">
                    <input type="text" name="search" class="form-control" placeholder="Cari catatan..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <select name="kategori_id" class="form-select" id="floatingSelect" aria-label="Floating label select example" style="width: 13rem">
                        <option value="0" <?php echo ($kategori_id === 0) ? 'selected' : ''; ?>>-- Kategori Catatan --</option>
                        <?php
                        $categories = $conn->query("SELECT * FROM kategori");
                        while ($category = $categories->fetch_assoc()) {
                            $selected = ($kategori_id === (int)$category['id']) ? 'selected' : '';
                            echo "<option value='" . $category['id'] . "' $selected>" . htmlspecialchars($category['nama']) . "</option>";
                        }
                        ?>
                    </select>
                    <button type="submit" class="btn btn-success">Cari</button>
                </div>
            </div>
        </form>


    <?php if (isset($_SESSION['username']) && $_SESSION['role'] !== "admin"): ?>
        <a href="add_catatan.php" class="btn btn-primary mb-3">Tambah Catatan</a>
    <?php endif ?>

    <div class="row">
        <?php
        $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

        $catatan_per_page = 5;

        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $offset = ($page - 1) * $catatan_per_page;

        $query = "
        SELECT cp.*, k.nama AS kategori_nama,
               COALESCE(MAX(pc.pinned), 0) AS is_pinned
        FROM catatan_pelajaran cp
        LEFT JOIN kategori k ON cp.kategori_id = k.id
        ";

        // Jika pengguna login, tambahkan join untuk `pin_catatan` dengan filter user_id
        if ($user_id !== null) {
            $query .= " LEFT JOIN pin_catatan pc ON cp.id = pc.catatan_id AND pc.user_id = $user_id ";
        } else {
            // Jika pengguna tidak login, tetap lakukan join tetapi tanpa memfilter user_id
            $query .= " LEFT JOIN pin_catatan pc ON cp.id = pc.catatan_id ";
        }

        // Kondisi WHERE
        $query .= " WHERE 1=1 ";

        // Filter pencarian
        if (!empty($search)) {
            $query .= " AND cp.title LIKE '%$search%'";
        }

        // Filter kategori
        if ($kategori_id > 0) {
            $query .= " AND cp.kategori_id = $kategori_id";
        }

        // Tambahkan kondisi untuk catatan private
        if ($user_id !== null) {
            // Jika pengguna login, periksa apakah mereka pembuat atau status publish = 1
            $query .= " AND (cp.publish = 1 OR cp.created_by = (SELECT username FROM users WHERE id = $user_id))";
        } else {
            // Jika pengguna tidak login,maka hanya menampilkan catatan yang publish = 1
            $query .= " AND cp.publish = 1";
        }

        // Tambahkan GROUP BY untuk menghindari error SQL
        $query .= " GROUP BY cp.id, cp.title, cp.content, cp.created_at, cp.created_by, cp.kategori_id, k.nama ";

        // mengurutkan berdasarkan is_pinned dan waktu pembuatan
        if ($user_id !== null) {
            // Urutkan dengan is_pinned untuk pengguna yang login
            $query .= " ORDER BY is_pinned DESC, cp.created_at DESC";
        } else {
            // Urutkan hanya berdasarkan waktu pembuatan untuk pengguna yang tidak login
            $query .= " ORDER BY cp.created_at DESC";
        }

        $query .= " LIMIT $catatan_per_page OFFSET $offset";


        $result = mysqli_query($conn, $query);

        // menghitung jumlah total catatan untuk mengetahui berapa banyak halaman yang dibutuhkan
        $total_query = "
        SELECT COUNT(*) AS total_catatan
        FROM catatan_pelajaran cp
        LEFT JOIN kategori k ON cp.kategori_id = k.id
        LEFT JOIN pin_catatan pc ON cp.id = pc.catatan_id
        WHERE 1=1 ";

        if (!empty($search)) {
        $total_query .= " AND cp.title LIKE '%$search%'";
        }

        if ($kategori_id > 0) {
        $total_query .= " AND cp.kategori_id = $kategori_id";
        }

        if ($user_id !== null) {
        $total_query .= " AND (cp.publish = 1 OR cp.created_by = (SELECT username FROM users WHERE id = $user_id))";
        } else {
        $total_query .= " AND cp.publish = 1";
        }

        $total_result = mysqli_query($conn, $total_query);
        $total_row = mysqli_fetch_assoc($total_result);
        $total_catatan = $total_row['total_catatan'];
        $total_page = ceil($total_catatan / $catatan_per_page);


        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='card mb-3'>";
                    echo "<div class='card-body'>";
                        echo "<div class='klpk1 justify-content-between'>";
                            echo "<h5 class='title_catatan card-title'><b>" . htmlspecialchars($row['title']) . "</b></h5>";
                            echo "<div class='dpin d-flex text-end'>";
                            echo "<p><strong>Kategori:</strong> " . safe_htmlspecialchars($row['kategori_nama']) . "</p>";
                            if ($row['is_pinned']) {
                                echo "<a href='pin_catatan.php?id={$row['id']}&action=unpin' class='text-success' title='Pined'><i class='pin fas fa-thumbtack'></i></a>";
                            } else {
                                echo "<a href='pin_catatan.php?id={$row['id']}&action=pin' class='text-secondary' title='Unpined'><i class='pin fas fa-thumbtack'></i></a>";
                            }
                            echo "</div>";
                        echo "</div>";

                        echo "<p>" . htmlspecialchars(substr(strip_tags($row['content']), 0, 300)) . "...</p>";
                        echo "<p><small>Dibuat oleh:<b> " . htmlspecialchars($row['created_by']) . "</b> | Tanggal: " . htmlspecialchars($row['created_at']) . "</small></p>";
            
                        echo "<div class='d-flex justify-content-between align-items-center'>";

                        echo "<div>";
                        if (isset($_SESSION['username']) && $_SESSION['username'] == $row['created_by']) {
                            echo "<a href='edit_catatan.php?id={$row['id']}' class='tombol_edit btn btn-warning btn-sm'>Edit</a> ";
                        } elseif (isset($_SESSION['role']) && $_SESSION['role'] === "admin") {
                            echo "<a href='delete_catatan.php?id={$row['id']}' class='btn btn-danger btn-sm onclick='return confirm('Apakah Anda yakin ingin menghapus catatan ini?')'>Hapus</a> ";
                        }
                        echo "<a href='view_catatan.php?id={$row['id']}' class='btn btn-primary btn-sm'>Baca Selengkapnya</a>";
                        echo "</div>"; 

                        echo "</div>";
            
                    echo "</div>";
                echo "</div>";
            }
            
            } else {
                echo "<p class='text-center'>Tidak ada catatan ditemukan.</p>";
        }

        function safe_htmlspecialchars($string) {
            return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
        }        
        ?>
        <div class="pagination justify-content-center">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $total_page; $i++): ?>
                    <li class="page-item <?php echo ($i === $page) ? 'active' : ''; ?>">
                        <a class="page_catatan page-link" href="?page=<?php echo $i; ?>&search=<?php echo htmlspecialchars($search); ?>&kategori_id=<?php echo $kategori_id; ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </div>
    </div>
</div>
</body>
</html>

