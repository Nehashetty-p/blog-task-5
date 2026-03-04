<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit'])) {

$title = $_POST['title'];
$content = $_POST['content'];

$query = "INSERT INTO posts (title, content) VALUES ('$title', '$content')";

if (mysqli_query($conn, $query)) {

header("Location: posts.php");
exit();

} else {

echo "Error: " . mysqli_error($conn);

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Post</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h2>Add New Post</h2>

<form method="POST">

<div class="mb-3">
<label class="form-label">Title</label>
<input type="text" name="title" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Content</label>
<textarea name="content" class="form-control" rows="5" required></textarea>
</div>

<button type="submit" name="submit" class="btn btn-success">Add Post</button>

<a href="posts.php" class="btn btn-secondary">Back</a>

</form>

</div>

</body>
</html>