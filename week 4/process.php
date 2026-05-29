<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = $_POST["fullname"];
    $email = $_POST["email"];
    $course = $_POST["course"];
    $password = $_POST["password"];

    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO students (fullname, email, course, password)
            VALUES ('$fullname', '$email', '$course', '$hashed')";

    if (mysqli_query($conn, $sql)) {

        header("Location: welcome.php?name=" . urlencode($fullname));
        exit();

    } else {
        echo "Error saving data";
    }

} else {
    echo "Invalid request";
}

?>