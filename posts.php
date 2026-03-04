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

<nav class="navbar navbar-dark bg-dark">
<div class="container">

<a class="navbar-brand" href="#">My Blog</a>

<div>
<a href="posts.php" class="btn btn-light btn-sm">Posts</a>
<a href="add_post.php" class="btn btn-success btn-sm">Add Post</a>
<a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
</div>

</div>
</nav>

<div class="container mt-4">

<h2>All Blog Posts</h2>

<form method="GET" class="d-flex mb-3">

<input type="text" name="search"
class="form-control me-2"
placeholder="Search posts..."
value="<?php echo $search; ?>">

<button class="btn btn-primary">Search</button>

</form>

<hr>

<?php
if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){
?>

<div class="card mb-3 shadow">

<div class="card-body">

<h4 class="card-title"><?php echo $row['title']; ?></h4>

<p class="card-text"><?php echo $row['content']; ?></p>

<p class="text-muted">
Posted on <?php echo $row['created_at']; ?>
</p>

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
echo "<a class='btn btn-outline-primary btn-sm me-1' href='posts.php?page=$i'>$i</a>";
}
?>

</div>

</body>
</html>