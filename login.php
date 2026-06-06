<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$error = false;

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

    if (mysqli_num_rows($query) == 1) {

        $user = mysqli_fetch_assoc($query);

        if (password_verify($password, $user['password'])) {

            $_SESSION['login'] = true;
            $_SESSION['username'] = $user['username'];

            header("Location: index.php");
            exit;
        }
    }

    $error = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<?php if($error): ?>
<p style="color:red;">Username atau Password salah!</p>
<?php endif; ?>

<form method="post">

    <p>
        Username<br>
        <input type="text" name="username" required>
    </p>

    <p>
        Password<br>
        <input type="password" name="password" required>
    </p>

    <button type="submit" name="login">Login</button>

</form>

</body>
</html>