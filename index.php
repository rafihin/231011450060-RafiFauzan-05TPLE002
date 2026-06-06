<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h1>Dashboard</h1>

<p>Selamat datang, <?php echo $_SESSION['username']; ?></p>

<p>
    <a href="logout.php">Logout</a>
</p>

</body>
</html>