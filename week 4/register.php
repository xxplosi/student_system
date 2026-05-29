<?php
include 'db.php';

$msg = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    if (empty($username) || empty($email) || empty($password)) {
        $error = "All fields are required";
    } else {

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (username, email, password)
                VALUES ('$username', '$email', '$hashed')";

        if (mysqli_query($conn, $sql)) {
            $msg = "Registration successful";
        } else {
            $error = "Database error";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<style>
body{
    font-family: Arial;
    background:#f2f2f2;
}

.container{
    width:70%;
    margin:40px auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0px 0px 10px gray;
}

input{
    width:100%;
    padding:12px;
    margin-top:10px;
}

button{
    width:100%;
    padding:12px;
    margin-top:15px;
    background:blue;
    color:white;
    border:none;
}

button:hover{
    background:darkblue;
}

#error{ color:red; }
#success{ color:green; }
</style>

</head>

<body>

<div class="container">

<h2>Registration Form</h2>

<?php if($msg) echo "<p id='success'>$msg</p>"; ?>
<?php if($error) echo "<p id='error'>$error</p>"; ?>

<form method="POST">

<input type="text" name="username" placeholder="Username">

<input type="email" name="email" placeholder="Email">

<input type="password" name="password" placeholder="Password">

<button type="submit">Register</button>

</form>

</div>

</body>
</html>