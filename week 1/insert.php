<?php

include 'db.php';

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$course = $_POST['course'];

$sql = "INSERT INTO students(fullname, email, course)
VALUES('$fullname', '$email', '$course')";

if(mysqli_query($conn, $sql)) {

    header("Location: index.php");

} else {

    echo "Error: " . mysqli_error($conn);

}

?>