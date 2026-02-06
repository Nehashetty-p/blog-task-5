<?php
session_start();
include "db.php";

// protect page
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// get post id
$id = $_GET['id'];

// delete post
$query = "DELETE FROM posts WHERE id=$id";
mysqli_query($conn, $query);

// redirect back to posts page
header("Location: posts.php");
exit();
?>
