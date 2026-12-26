<?php
// index.php is the file Apache opens by default when you visit a folder.

// Store the page title in a variable. PHP variables start with $.
$title = "Student Registration Module";

// Get today's date, for example "26 December 2026".
// Seeing a date on the page proves that PHP is running.
$today = date("j F Y");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?></title>
</head>
<body>
    <!-- "echo" prints a PHP value into the HTML -->
    <h1><?php echo $title; ?></h1>
    <p>Welcome! The project is set up correctly.</p>
    <p>Today is <?php echo $today; ?>.</p>
</body>
</html>