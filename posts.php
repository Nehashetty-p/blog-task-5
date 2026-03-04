<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$limit = 3;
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
<title>All Blog Posts</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h2>All Blog Posts</h2>

<p>
<a href="add_post.php">➕ Add New Post</a> |
<a href="dashboard.php">🏠 Dashboard</a> |
<a href="logout.php">🚪 Logout</a>
</p>

<form method="GET" class="mb-3">
<input type="text" name="search" placeholder="Search posts..." value="<?php echo $search; ?>">
<button type="submit">Search</button>
</form>

<hr>

<?php
if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){
?>

<div class="card mb-3">

<div class="card-body">

<h5><?php echo $row['title']; ?></h5>

<p><?php echo $row['content']; ?></p>

<small>
Posted on: <?php echo $row['created_at']; ?>
</small>

<br><br>

<a href="edit_post.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>

<a href="delete_post.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>

</div>

</div>

<?php
}
}
?>

<hr>

<?php
$count_query = "SELECT * FROM posts";
$count_result = mysqli_query($conn, $count_query);
$total_rows = mysqli_num_rows($count_result);

$total_pages = ceil($total_rows / $limit);

for ($i = 1; $i <= $total_pages; $i++) {
echo "<a href='posts.php?page=$i'>$i</a> ";
}
?>

</div>

</body>
</html>