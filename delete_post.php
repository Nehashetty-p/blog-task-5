<?php
session_start();
include "db.php";

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Allow only admin to delete
if ($_SESSION['role'] != "admin") {
    die("Access Denied! Admins only.");
}

// Check if ID is provided
if (isset($_GET['id'])) {

    $id = $_GET['id'];

    // Prepared statement for delete
    $stmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: posts.php");
        exit();
    } else {
        echo "Error deleting post.";
    }

    $stmt->close();
}
?>