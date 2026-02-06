<?php
session_start();
include "db.php";

// protect page
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add_post'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $query = "INSERT INTO posts (title, content) 
              VALUES ('$title', '$content')";

    if (mysqli_query($conn, $query)) {
        echo "Post added successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Post</title>
</head>
<body>

<h2>Add New Post</h2>

<form method="post">
    <input type="text" name="title" placeholder="Post Title" required><br><br>
    <textarea name="content" placeholder="Post Content" required></textarea><br><br>
    <button type="submit" name="add_post">Add Post</button>
</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
