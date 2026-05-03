<?php
session_start();

$username = $_COOKIE['remember_username'] ?? "";
$theme = $_COOKIE['user_theme'] ?? "light";
$error = $_SESSION['error'] ?? "";
unset($_SESSION['error']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-<?php echo $theme; ?> text-center p-5">

<h2>Login Page</h2>

<form method="POST" action="auth.php" class="w-25 mx-auto">

<input type="text" name="username" class="form-control mb-2"
       placeholder="Username" value="<?php echo $username; ?>">

<input type="email" name="email" class="form-control mb-2" placeholder="Email">

<input type="password" name="password" class="form-control mb-2" placeholder="Password">

<label>
<input type="checkbox" name="remember"> Remember Me
</label>

<br><br>

<button class="btn btn-primary">Login</button>

<p style="color:red;"><?php echo $error; ?></p>

</form>

</body>
</html>