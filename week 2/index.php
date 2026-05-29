<?php
include 'db.php';

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = $_POST["fullname"];
    $email = $_POST["email"];
    $course = $_POST["course"];
    $password = $_POST["password"];

    if (empty($fullname) || empty($email) || empty($course) || empty($password)) {
        $error = "All fields are required";
    } else {

        if (strlen($password) < 8 ||
            !preg_match("/[A-Z]/", $password) ||
            !preg_match("/[\W]/", $password)) {

            $error = "Password does not meet requirements";

        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO students (fullname, email, course, password)
                    VALUES ('$fullname', '$email', '$course', '$hashedPassword')";

            if (mysqli_query($conn, $sql)) {

                header("Location: welcome.php?name=" . urlencode($fullname));
                exit();

            } else {
                $error = "Database error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Management System</title>

<style>
body{
    font-family: Arial, sans-serif;
    background-color: #f2f2f2;
    margin: 0;
    padding: 0;
}

.container{
    width: 70%;
    margin: 40px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px gray;
}

h1, h2{
    text-align: center;
    color: #333;
}

form{ margin-bottom: 30px; }

input{
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
}

button{
    width: 100%;
    padding: 12px;
    margin-top: 15px;
    background-color: blue;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
}

button:hover{ background-color: darkblue; cursor: pointer; }

table{
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table, th, td{ border: 1px solid #ccc; }

th{
    background-color: blue;
    color: white;
    padding: 10px;
}

td{ padding: 10px; text-align: center; }

#error{ color: red; font-weight: bold; }

#success{ color: green; font-weight: bold; }

#requirements p{ margin: 5px 0; font-size: 14px; }

@media screen and (max-width:768px){
.container{ width:95%; }
table{ font-size:12px; }
}
</style>

<script>

function validateForm(){

    let fullname = document.forms["studentForm"]["fullname"].value;
    let email = document.forms["studentForm"]["email"].value;
    let course = document.forms["studentForm"]["course"].value;
    let password = document.getElementById("password").value;

    let error = document.getElementById("error");

    if(fullname == "" || email == "" || course == "" || password == ""){
        error.innerHTML = "Please fill in all fields";
        return false;
    }

    return true;
}

function checkPassword(){

    let password = document.getElementById("password").value;

    let capital = /[A-Z]/;
    let symbol = /[\W]/;

    // LENGTH
    if(password.length >= 8){
        document.getElementById("length").style.color = "green";
        document.getElementById("length").innerHTML = "✔ At least 8 characters";
    } else {
        document.getElementById("length").style.color = "red";
        document.getElementById("length").innerHTML = "❌ At least 8 characters";
    }

    // CAPITAL
    if(capital.test(password)){
        document.getElementById("capital").style.color = "green";
        document.getElementById("capital").innerHTML = "✔ At least one capital letter";
    } else {
        document.getElementById("capital").style.color = "red";
        document.getElementById("capital").innerHTML = "❌ At least one capital letter";
    }

    // SYMBOL
    if(symbol.test(password)){
        document.getElementById("symbol").style.color = "green";
        document.getElementById("symbol").innerHTML = "✔ At least one special character";
    } else {
        document.getElementById("symbol").style.color = "red";
        document.getElementById("symbol").innerHTML = "❌ At least one special character";
    }
}

</script>

</head>

<body>

<div class="container">

<h1>Student Management System</h1>

<?php if ($message) echo "<p id='success'>$message</p>"; ?>
<?php if ($error) echo "<p id='error'>$error</p>"; ?>

<form name="studentForm"
action=""
method="POST"
onsubmit="return validateForm()">

<input type="text" name="fullname" placeholder="Enter Full Name">

<input type="email" name="email" placeholder="Enter Email">

<input type="text" name="course" placeholder="Enter Course">

<input type="password"
id="password"
name="password"
placeholder="Enter Admin Password"
onkeyup="checkPassword()">

<div id="requirements">

<p id="length" style="color:red;">❌ At least 8 characters</p>
<p id="capital" style="color:red;">❌ At least one capital letter</p>
<p id="symbol" style="color:red;">❌ At least one special character</p>

</div>

<button type="submit">Save Student</button>

</form>

<h2>Students List</h2>

<table>

<tr>
<th>ID</th>
<th>Full Name</th>
<th>Email</th>
<th>Course</th>
</tr>

<?php
$sql = "SELECT * FROM students";
$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['fullname']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['course']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>