<?php
session_start();
include "db.php";

// protect page
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$limit = 3; // posts per page

$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

$search = "";

if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = $_GET['search'];
    $query = "SELECT * FROM posts 
              WHERE title LIKE '%$search%' 
              OR content LIKE '%$search%' 
              ORDER BY id DESC 
              LIMIT $start, $limit";
} else {
    $query = "SELECT * FROM posts 
              ORDER BY id DESC 
              LIMIT $start, $limit";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Posts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
<h2>All Blog Posts</h2>

<a href="add_post.php">➕ Add New Post</a> |
<a href="dashboard.php">🏠 Dashboard</a>
<form method="GET">
    <input type="text" name="search" placeholder="Search posts..." 
           value="<?php echo $search; ?>">
    <button type="submit">Search</button>
</form>
<br>

<hr>

<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='card mb-3'>";
echo "<div class='card-body'>";
echo "<h5 class='card-title'>" . $row['title'] . "</h5>";
echo "<p class='card-text'>" . $row['content'] . "</p>";
echo "<small class='text-muted'>Posted on: " . $row['created_at'] . "</small><br><br>";
echo "<a class='btn btn-warning btn-sm' href='edit_post.php?id=" . $row['id'] . "'>Edit</a> ";
echo "<a class='btn btn-danger btn-sm' href='delete_post.php?id=" . $row['id'] . "' onclick='return confirm(\"Are you sure?\")'>Delete</a>";
echo "</div></div>";

        echo "<a href='edit_post.php?id=" . $row['id'] . "'>✏️ Edit</a> | ";
        echo "<a href='delete_post.php?id=" . $row['id'] . "' onclick='return confirm(\"Are you sure?\")'>🗑 Delete</a>";

        echo "<hr>";
    }
} else {
    echo "No posts found.";
}
?>
<?php
$total_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM posts");
$total_posts = mysqli_fetch_assoc($total_query)['total'];
$total_pages = ceil($total_posts / $limit);

echo "<br><br>";

for ($i = 1; $i <= $total_pages; $i++) {
    echo "<a href='posts.php?page=$i'>$i</a> ";
}
?>
</div>
</body>
</html>
