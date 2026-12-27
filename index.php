<?php
// index.php: the welcome page, the first page visitors see.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome | Student Registration</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        /* Put the welcome box in the middle of the screen */
        body { align-items: center; justify-content: center; padding: 20px; }
        .welcome { width: 100%; max-width: 520px; text-align: center; }
        .welcome h1 { color: var(--purple-dark); }
        .welcome p { margin-bottom: 28px; }
    </style>
</head>
<body>
    <main class="card welcome">
        <h1>Welcome to Student Registration</h1>
        <p>Register students and keep their details in one place.</p>
        <a href="register.php" class="btn">Register a student</a>
    </main>
</body>
</html>