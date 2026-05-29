<?php
include 'db.php';
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $sql);

    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user["password"])) {

        $_SESSION["user"] = $username;
        header("Location: dashboard.php");
        exit();

    } else {
        $error = "Invalid login details";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>
body{font-family:Arial;background:#f2f2f2;}
.container{
    width:70%;
    margin:40px auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0px 0px 10px gray;
}
input{width:100%;padding:12px;margin-top:10px;}
button{width:100%;padding:12px;margin-top:15px;background:blue;color:white;border:none;}
#error{color:red;}
</style>

</head>

<body>

<div class="container">

<h2>Login Form</h2>

<form method="POST">

<input type="text" name="username" placeholder="Username">
<input type="password" name="password" placeholder="Password">

<button type="submit">Login</button>

</form>

<p id="error"><?php echo $error; ?></p>

</div>

</body>
</html>