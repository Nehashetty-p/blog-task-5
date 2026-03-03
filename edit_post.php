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

// fetch existing post
$result = mysqli_query($conn, "SELECT * FROM posts WHERE id=$id");
$post = mysqli_fetch_assoc($result);

// update post
if (isset($_POST['update_post'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];

  $stmt = $conn->prepare("UPDATE posts SET title=?, content=? WHERE id=?");
$stmt->bind_param("ssi", $title, $content, $id);
$stmt->execute();

    header("Location: posts.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
</head>
<body>

<h2>Edit Post</h2>

<form method="post">
    <input type="text" name="title" value="<?php echo $post['title']; ?>" required><br><br>
    <textarea name="content" required><?php echo $post['content']; ?></textarea><br><br>
    <button type="submit" name="update_post">Update Post</button>
</form>

<br>
<a href="posts.php">Back to Posts</a>

</body>
</html>
