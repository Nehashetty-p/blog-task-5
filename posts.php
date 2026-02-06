<?php
session_start();
include "db.php";

// protect page
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$query = "SELECT * FROM posts ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Posts</title>
</head>
<body>

<h2>All Blog Posts</h2>

<a href="add_post.php">➕ Add New Post</a> |
<a href="dashboard.php">🏠 Dashboard</a>

<hr>

<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<h3>" . $row['title'] . "</h3>";
        echo "<p>" . $row['content'] . "</p>";
        echo "<small>Posted on: " . $row['created_at'] . "</small><br><br>";

        echo "<a href='edit_post.php?id=" . $row['id'] . "'>✏️ Edit</a> | ";
        echo "<a href='delete_post.php?id=" . $row['id'] . "' onclick='return confirm(\"Are you sure?\")'>🗑 Delete</a>";

        echo "<hr>";
    }
} else {
    echo "No posts found.";
}
?>

</body>
</html>
