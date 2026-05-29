<?php
$name = isset($_GET["name"]) ? $_GET["name"] : "Guest";
?>

<h1>Welcome, <?php echo $name; ?> 👋</h1>

<p>Student successfully registered.</p>

<a href="index.php">Back</a>