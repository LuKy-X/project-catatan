<?php
session_start();
include ("db.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment = $conn->real_escape_string($_POST['comment']);
    $catatan_id = (int)$_POST['catatan_id'];
    $user_id = (int)$_SESSION['user_id'];

    if (!empty($comment) && $catatan_id > 0 && $user_id > 0) {
        $query = "INSERT INTO komentar (catatan_id, user_id, comment) VALUES('$catatan_id', '$user_id', '$comment')";
        if (mysqli_query($conn, $query)) {
            header("Location: view_catatan.php?id=$catatan_id");
            exit;
        }
    } 
}
?>