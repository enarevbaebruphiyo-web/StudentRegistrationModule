<?php
// register.php: shows the form and saves a new student.

require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/src/StudentValidator.php";
require_once __DIR__ . "/src/StudentRepository.php";

// The names of all the boxes on the form.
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

      // If a number was typed, make sure nobody else has it.
    if (!isset($errors["admission_number"])
        && admissionNumberExists(getConnection(), $data["admission_number"])) {
        $errors["admission_number"] = "This admission number is already registered.";
    }

    // Save only if there are no errors.
    if (empty($errors)) {
        saveStudent(getConnection(), $data);

        // Reload the page, so refreshing does not save twice.
        header("Location: register.php?success=1");
        exit;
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

    <?php if (isset($_GET["success"])): ?>
        <p style="color: green;">Student registered successfully.</p>
    <?php endif; ?>

    <!-- Show any error messages in red -->
    <?php foreach ($errors as $error): ?>
        <p style="color: red;"><?= e($error) ?></p>
    <?php endforeach; ?>

    <!-- "value" keeps what was typed if there is an error -->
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