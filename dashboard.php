<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$theme = $_SESSION['theme'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-<?php echo $theme; ?> text-center p-5">

<h2>Welcome, <?php echo $_SESSION['username']; ?></h2>

<p>Email: <?php echo $_SESSION['email']; ?></p>
<p>Theme: <?php echo $_SESSION['theme']; ?></p>

<a href="logout.php" class="btn btn-danger">Logout</a>

</body>
</html>