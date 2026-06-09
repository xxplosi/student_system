<?php
include 'db.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $message = $_POST["message"];

    $sql = "INSERT INTO contacts (name, email, message)
            VALUES ('$name', '$email', '$message')";

    if (mysqli_query($conn, $sql)) {
        $msg = "Message sent successfully";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Contact</title>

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
input,textarea{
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
#success{color:green;}
</style>

</head>

<body>

<div class="container">

<h2>Contact Form</h2>

<form method="POST">

<input type="text" name="name" placeholder="Name">
<input type="email" name="email" placeholder="Email">
<textarea name="message" placeholder="Message"></textarea>

<button type="submit">Send</button>

</form>

<p id="success"><?php echo $msg; ?></p>

</div>

</body>
</html>