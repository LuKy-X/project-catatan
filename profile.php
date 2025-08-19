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

$username = $_SESSION['username'];
$query = "SELECT * FROM users WHERE username = '$username'";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    echo "Pengguna tidak ditemukan.";
    exit;
}

$user = mysqli_fetch_assoc($result);

// Ambil catatan yang dibuat oleh pengguna
$catatanQuery = "SELECT c.*, k.nama AS kategori_nama FROM catatan_pelajaran c 
                 LEFT JOIN kategori k ON c.kategori_id = k.id
                 WHERE c.created_by = '$username'";
$catatanResult = mysqli_query($conn, $catatanQuery);

// Ambil catatan yang di-pin oleh pengguna
$pinCatatanQuery = "SELECT c.*, p.pinned, k.nama AS kategori_nama FROM catatan_pelajaran c 
                    LEFT JOIN kategori k ON c.kategori_id = k.id
                    JOIN pin_catatan p ON c.id = p.catatan_id
                    WHERE p.user_id = {$_SESSION['user_id']}";
$pinCatatanResult = mysqli_query($conn, $pinCatatanQuery);


$adminCatatanQuery = "SELECT c.*, k.nama AS kategori_nama FROM catatan_pelajaran c 
                    LEFT JOIN kategori k ON c.kategori_id = k.id";
$adminCatatanResult = mysqli_query($conn, $adminCatatanQuery);

$adminAkunQuery = "SELECT * FROM users";
$adminAkunResult = $conn->query($adminAkunQuery);

?>

<div class="container mt-5">
    <ul class=" d-flex nav nav-tabs" id="profileTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link active" id="akun-tab" data-bs-toggle="tab" href="#akun" role="tab" aria-controls="akun" aria-selected="true">Akun</a>
        </li>
        <?php if ($_SESSION['role'] !== "admin"): ?>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="catatan-tab" data-bs-toggle="tab" href="#catatan" role="tab" aria-controls="catatan" aria-selected="false">Catatan Saya</a>
        </li>
        <?php endif ?>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="pin-catatan-tab" data-bs-toggle="tab" href="#pin-catatan" role="tab" aria-controls="pin-catatan" aria-selected="false">Catatan yang Di-pin</a>
        </li>
        <?php if ($_SESSION['role'] == "admin"): ?>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="dashboard-catatan-tab" data-bs-toggle="tab" href="#dashboard-catatan" role="tab" aria-controls="dashboard-catatan" aria-selected="false">Dashboard Catatan</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="dashboard-akun-tab" data-bs-toggle="tab" href="#dashboard-akun" role="tab" aria-controls="dashboard-akun" aria-selected="false">Dashboard Akun</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="register-admin-tab" href="register_admin.php">Register-Admin</a>
        </li>
        <?php endif ?>
    </ul>

    <div class="tab-content mt-3" id="profileTabsContent">
        <!-- Tab Akun -->
        <div class="tab-pane fade show active" id="akun" role="tabpanel" aria-labelledby="akun-tab">
            <div class="card">
                <div class="card-body text-center">
                <?php if (!empty($user['foto_profile']) && $user['foto_profile'] !== 'default_profile.jpg'): ?>
                    <img src="uploads/foto_profile/<?php echo htmlspecialchars($user['foto_profile']); ?>" alt="Profile Picture" class="rounded-circle" width="150">
                <?php else: ?>
                    <img src="uploads/foto_profile/default_profile.jpg" alt="Default Profile" class="rounded-circle" width="150">
                <?php endif; ?>
                    <h3 class="mt-3"><?php echo htmlspecialchars($user['username']); ?></h3>
                    <div class="bio card card-body">
                        <?php if (isset($user['bio'])): ?>
                            <p><?php echo htmlspecialchars($user['bio']); ?></p>
                        <?php else:
                            echo "Kamu belum mengisi Bio mu";
                        endif ?>
                    </div>
                    <a href="edit_profile.php" class="btn btn-primary">Edit Profil</a>
                    <a href="logout.php" class="btn btn-danger"><i class='bx bx-log-out'></i> Logout</a>
                </div>
            </div>
        </div>

        <!-- Tab Catatan Saya -->
        <div class="tab-pane fade" id="catatan" role="tabpanel" aria-labelledby="catatan-tab">
            <div class="mb-3">
                <?php
                if ($catatanResult->num_rows > 0) {
                    while ($row = $catatanResult->fetch_assoc()) {
                        // Periksa apakah kategori_nama ada
                        $kategori_nama = isset($row['kategori_nama']) ? htmlspecialchars($row['kategori_nama']) : 'Tidak Diketahui';

                        echo "<div class='card mb-3'>";
                            echo "<div class='card-body'>";
                                echo "<div class='d-flex justify-content-between'>";
                                    echo "<h5 class='card-title'>" . htmlspecialchars($row['title']) . "</h5>";
                                    echo "<div class='dpin d-flex text-end'>";
                                    echo "<p><strong>Kategori:</strong> $kategori_nama</p>";
                                    echo "</div>";
                                echo "</div>";
        
                                echo "<p>" . htmlspecialchars(substr(strip_tags($row['content']), 0, 300)) . "...</p>";
                                echo "<p><small>Dibuat oleh:<b> " . htmlspecialchars($row['created_by']) . "</b> | Tanggal: " . htmlspecialchars($row['created_at']) . "</small></p>";
                    
                                echo "<div class='d-flex justify-content-between align-items-center'>";
                                    echo "<div>";
                                        echo "<a href='edit_catatan.php?id={$row['id']}' class='tombol_edit btn btn-warning btn-sm'>Edit</a> ";
                                        echo "<a href='delete_catatan.php?id={$row['id']}' class='btn btn-danger btn-sm'>Hapus</a> ";
                                        echo "<a href='view_catatan.php?id={$row['id']}' class='btn btn-primary btn-sm'>Baca Selengkapnya</a>";
                                    echo "</div>";
                                echo "</div>";
                    
                            echo "</div>";
                        echo "</div>";
                    }
                } else {
                    echo "<p class='text-center'>Tidak ada catatan ditemukan.</p>";
                }
                ?>
            </div>
        </div>

        <!-- Tab Catatan yang Di-pin -->
        <div class="tab-pane fade" id="pin-catatan" role="tabpanel" aria-labelledby="pin-catatan-tab">
            <div class="mb-3">
                <?php
                if ($pinCatatanResult->num_rows > 0) {
                    while ($row = $pinCatatanResult->fetch_assoc()) {
                        $kategori_nama = isset($row['kategori_nama']) ? htmlspecialchars($row['kategori_nama']) : 'Tidak Diketahui';
                        $is_pinned = isset($row['pinned']) ? (int)$row['pinned'] : 0;

                        echo "<div class='card mb-3'>";
                            echo "<div class='card-body'>";
                                echo "<div class='d-flex justify-content-between'>";
                                    echo "<h5 class='card-title'>" . htmlspecialchars($row['title']) . "</h5>";
                                    echo "<div class='dpin d-flex text-end'>";
                                    echo "<p><strong>Kategori:</strong> $kategori_nama</p>";
                                    if ($is_pinned) {
                                        echo "<a href='pin_catatan.php?id={$row['id']}&action=unpin' class='text-success' title='Pinned'><i class='pin fas fa-thumbtack'></i></a>";
                                    } else {
                                        echo "<a href='pin_catatan.php?id={$row['id']}&action=pin' class='text-secondary' title='Unpinned'><i class='pin fas fa-thumbtack'></i></a>";
                                    }
                                    echo "</div>";
                                echo "</div>";
        
                                echo "<p>" . htmlspecialchars(substr(strip_tags($row['content']), 0, 300)) . "...</p>";
                                echo "<p><small>Dibuat oleh:<b> " . htmlspecialchars($row['created_by']) . "</b> | Tanggal: " . htmlspecialchars($row['created_at']) . "</small></p>";
                    
                                echo "<div class='d-flex justify-content-between align-items-center'>";
                                    echo "<div>";
                                        echo "<a href='edit_catatan.php?id={$row['id']}' class='tombol_edit btn btn-warning btn-sm'>Edit</a> ";
                                        echo "<a href='delete_catatan.php?id={$row['id']}' class='btn btn-danger btn-sm'>Hapus</a> ";
                                        echo "<a href='view_catatan.php?id={$row['id']}' class='btn btn-primary btn-sm'>Baca Selengkapnya</a>";
                                    echo "</div>";
                                echo "</div>";
                    
                            echo "</div>";
                        echo "</div>";
                    }
                } else {
                    echo "<p class='text-center'>Tidak ada catatan yang di-pin.</p>";
                }
                ?>
            </div>
        </div>

        <div class="tab-pane fade" id="dashboard-catatan" role="tabpanel" aria-labelledby="dashboard-catatan">
            <div class="mb-3 tabel">
                <table>
                    <tr>
                        <th>ID</th>
                        <th>TITLE</th>
                        <th>CREATED AT</th>
                        <th>CREATED BY</th>
                        <th>KATEGORI</th>
                        <th>PUBLISH</th>
                        <th>AKSI</th>
                    </tr>
                    <?php 
                    if ($adminCatatanResult->num_rows > 0) {
                        while ($row = $adminCatatanResult->fetch_assoc()) {
                            $kategori_nama = isset($row['kategori_nama']) ? htmlspecialchars($row['kategori_nama']) : 'Tidak Diketahui';
                            $publish_status = (int)$row['publish'];
                            $button_text = $publish_status === 1 ? "Publish" : "Private";
                            $button_class = $publish_status === 1 ? "btn-warning" : "btn-secondary";

                            echo "<tr>";
                                echo "<td>". htmlspecialchars($row['id']) ."</td>";
                                echo "<td>". htmlspecialchars($row['title']) ."</td>";
                                echo "<td>". htmlspecialchars($row['created_at']) ."</td>";
                                echo "<td>". htmlspecialchars($row['created_by']) ."</td>";
                                echo "<td>$kategori_nama</td>";
                                echo "<td><button type='button' class='tombol_publish btn $button_class' id='togglePublish' data-publish='$publish_status'>$button_text</button></td>";
                                echo "<td><a href='view_catatan.php?id={$row['id']}' class='btn btn-primary btn-sm btn-admin'>Baca Selengkapnya</a>
                                    <a href='delete_catatan.php?id={$row['id']}' class='btn btn-danger btn-sm btn-admin'>Hapus</a>
                                    </td>";
                            echo "</tr>";
                        }
                    }
                     ?>
                    
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="dashboard-akun" role="tabpanel" aria-labelledby="dashboard-akun">
            <div class="mb-3 tabel">
                <table>
                    <tr>
                        <th>ID</th>
                        <th>USERNAME</th>
                        <th>CERATED_AT</th>
                        <th>ROLE</th>
                    </tr>
                    <?php
                    if ($adminAkunResult->num_rows > 0) {
                        while ($row = $adminAkunResult->fetch_assoc()) {
                            echo "<tr>";
                                echo "<td>". htmlspecialchars($row['id']) ."</td>";
                                echo "<td>". htmlspecialchars($row['username']) ."</td>";
                                echo "<td>". htmlspecialchars($row['created_at']) ."</td>";
                                echo "<td>". htmlspecialchars($row['role']) ."</td>";
                            echo "</tr>";
                        }
                    }
                    ?>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>