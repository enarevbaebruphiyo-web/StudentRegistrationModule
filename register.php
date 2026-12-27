<?php
// register.php: shows the form and saves a new student.

require_once __DIR__ . "/src/errorHandler.php";
require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/src/StudentValidator.php";
require_once __DIR__ . "/src/StudentRepository.php";

$fields = ["admission_number", "first_name", "last_name", "date_of_birth",
           "gender", "class_name", "email", "guardian_phone"];

$errors = [];
$data = [];

// Collect what was typed (empty the first time the page opens).
foreach ($fields as $field) {
    $value = $_POST[$field] ?? "";
    $data[$field] = is_string($value) ? trim($value) : "";
}

// "POST" means the Register button was clicked.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $errors = validateStudent($data);
    $duplicateMessage = "This admission number is already registered.";

    if (!isset($errors["admission_number"])
        && admissionNumberExists(getConnection(), $data["admission_number"])) {
        $errors["admission_number"] = $duplicateMessage;
    }

    // Save only if there are no errors.
    if (empty($errors)) {
        try {
            saveStudent(getConnection(), $data);

            header("Location: register.php?success=1");
            exit;
        } catch (PDOException $e) {
            // 1062 is MySQL's code for "duplicate entry".
            // Any other error goes to the error handler.
            if (($e->errorInfo[1] ?? null) !== 1062) {
                throw $e;
            }
            $errors["admission_number"] = $duplicateMessage;
        }
    }
}

// Makes text safe to show on a web page.
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register a Student</title>
</head>
<body>
    <h1>Register a Student</h1>
    <p><a href="students.php">View all students</a></p>

    <?php if (isset($_GET["success"])): ?>
        <p style="color: green;">Student registered successfully.</p>
    <?php endif; ?>

    <?php foreach ($errors as $error): ?>
        <p style="color: red;"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form method="post" action="register.php">
        <p>Admission number *<br>
            <input type="text" name="admission_number" maxlength="20"
                   value="<?= e($data["admission_number"]) ?>"></p>

        <p>First name *<br>
            <input type="text" name="first_name" maxlength="50"
                   value="<?= e($data["first_name"]) ?>"></p>

        <p>Last name *<br>
            <input type="text" name="last_name" maxlength="50"
                   value="<?= e($data["last_name"]) ?>"></p>

        <p>Date of birth *<br>
            <input type="date" name="date_of_birth"
                   value="<?= e($data["date_of_birth"]) ?>"></p>

        <p>Gender *<br>
            <select name="gender">
                <option value="">-- Choose --</option>
                <option <?= $data["gender"] === "Female" ? "selected" : "" ?>>Female</option>
                <option <?= $data["gender"] === "Male" ? "selected" : "" ?>>Male</option>
            </select></p>

        <p>Class *<br>
            <input type="text" name="class_name" maxlength="30"
                   value="<?= e($data["class_name"]) ?>"></p>

        <p>Email<br>
            <input type="email" name="email" maxlength="100"
                   value="<?= e($data["email"]) ?>"></p>

        <p>Guardian phone<br>
            <input type="text" name="guardian_phone" maxlength="20"
                   value="<?= e($data["guardian_phone"]) ?>"></p>

        <button type="submit">Register</button>
    </form>
</body>
</html>