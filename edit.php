<?php
// edit.php: changes the details of one student.

require_once __DIR__ . "/src/errorHandler.php";
require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/src/StudentValidator.php";
require_once __DIR__ . "/src/StudentRepository.php";

// The id comes from the web address, for example edit.php?id=1
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$student = $id ? findStudentById(getConnection(), $id) : null;

// Stop here if the student does not exist.
if ($student === null) {
    http_response_code(404);
    exit('Student not found. <a href="students.php">Back to all students</a>');
}

$fields = ["admission_number", "first_name", "last_name", "date_of_birth",
           "gender", "class_name", "email", "guardian_phone"];

$errors = [];
$data = [];

// Start with the details already saved in the database.
foreach ($fields as $field) {
    $data[$field] = $student[$field] ?? "";
}

// "POST" means the Save button was clicked.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($fields as $field) {
        $value = $_POST[$field] ?? "";
        $data[$field] = is_string($value) ? trim($value) : "";
    }

    $errors = validateStudent($data);
    $duplicateMessage = "This admission number is already registered.";

    // The number must not belong to ANOTHER student.
    if (!isset($errors["admission_number"])
        && admissionNumberExists(getConnection(), $data["admission_number"], $id)) {
        $errors["admission_number"] = $duplicateMessage;
    }

    // Save only if there are no errors.
    if (empty($errors)) {
        try {
            updateStudent(getConnection(), $id, $data);

            header("Location: edit.php?id=$id&success=1");
            exit;
        } catch (PDOException $e) {
            // 1062 is MySQL's code for "duplicate entry".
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
    <title>Edit Student</title>
</head>
<body>
    <h1>Edit Student</h1>

    <?php if (isset($_GET["success"]) && empty($errors)): ?>
        <p style="color: green;">Changes saved successfully.</p>
    <?php endif; ?>

    <?php foreach ($errors as $error): ?>
        <p style="color: red;"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form method="post" action="edit.php?id=<?= $id ?>">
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

        <button type="submit">Save changes</button>
    </form>

    <p><a href="students.php">Back to all students</a></p>
</body>
</html>