<?php
include "db.php";

$error = "";
$success = "";

if (isset($_POST['register'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Server-side validation
    if (empty($username) || empty($password)) {
        $error = "All fields are required!";
    }

    elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    }

    else {

        // Default role
        $role = "editor";

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Prepared statement
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $hashedPassword, $role);

        if ($stmt->execute()) {
            $success = "Registration successful!";
        } else {
            $error = "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-4">

<div class="card shadow">
<div class="card-body">

<h3 class="text-center mb-4">User Registration</h3>

<?php if($error != "") { ?>
<div class="alert alert-danger">
<?php echo $error; ?>
</div>
<?php } ?>

<?php if($success != "") { ?>
<div class="alert alert-success">
<?php echo $success; ?>
</div>
<?php } ?>

<form method="post">

<div class="mb-3">
<input type="text" name="username" class="form-control"
placeholder="Username" required>
</div>

<div class="mb-3">
<input type="password" name="password" class="form-control"
placeholder="Password" required>
</div>

<button type="submit" name="register"
class="btn btn-success w-100">
Register
</button>

</form>

<div class="text-center mt-3">
<a href="login.php">Already have an account?</a>
</div>

</div>
</div>

</div>
</div>
</div>

</body>
</html>