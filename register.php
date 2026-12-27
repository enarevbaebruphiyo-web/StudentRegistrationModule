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

    if (empty($errors)) {
        try {
            saveStudent(getConnection(), $data);
            header("Location: register.php?success=1");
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
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fill in Student Details</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php require __DIR__ . "/src/sidebar.php"; ?>

    <main class="content">
        <h1>Fill in student details</h1>

        <div class="card">
            <?php if (isset($_GET["success"])): ?>
                <p class="success">Student registered successfully.</p>
            <?php endif; ?>

            <?php foreach ($errors as $error): ?>
                <p class="error"><?= e($error) ?></p>
            <?php endforeach; ?>

            <!-- "placeholder" is the example text that leaves when you type -->
            <form method="post" action="register.php" class="form-grid">
                <fieldset class="field full">
                    <legend>Admission number *</legend>
                    <input type="text" name="admission_number" maxlength="20"
                           aria-label="Admission number" placeholder="e.g. ADM001"
                           value="<?= e($data["admission_number"]) ?>">
                </fieldset>

                <fieldset class="field">
                    <legend>First name *</legend>
                    <input type="text" name="first_name" maxlength="50"
                           aria-label="First name" placeholder="e.g. Ada"
                           value="<?= e($data["first_name"]) ?>">
                </fieldset>

                <fieldset class="field">
                    <legend>Last name *</legend>
                    <input type="text" name="last_name" maxlength="50"
                           aria-label="Last name" placeholder="e.g. Obi"
                           value="<?= e($data["last_name"]) ?>">
                </fieldset>

                <fieldset class="field">
                    <legend>Date of birth *</legend>
                    <input type="date" name="date_of_birth" aria-label="Date of birth"
                           value="<?= e($data["date_of_birth"]) ?>">
                </fieldset>

                <fieldset class="field">
                    <legend>Class *</legend>
                    <input type="text" name="class_name" maxlength="30"
                           aria-label="Class" placeholder="e.g. JSS1"
                           value="<?= e($data["class_name"]) ?>">
                </fieldset>

                <fieldset class="field full">
                    <legend>Gender *</legend>
                    <?php foreach (["Female", "Male"] as $gender): ?>
                        <label style="margin-right: 24px">
                            <input type="radio" name="gender" value="<?= $gender ?>"
                                   style="width: auto"
                                   <?= $data["gender"] === $gender ? "checked" : "" ?>>
                            <?= $gender ?>
                        </label>
                    <?php endforeach; ?>
                </fieldset>

                <fieldset class="field">
                    <legend>Email</legend>
                    <input type="email" name="email" maxlength="100"
                           aria-label="Email" placeholder="e.g. parent@example.com"
                           value="<?= e($data["email"]) ?>">
                </fieldset>

                <fieldset class="field">
                    <legend>Guardian phone</legend>
                    <input type="text" name="guardian_phone" maxlength="20"
                           aria-label="Guardian phone" placeholder="e.g. 0801 234 5678"
                           value="<?= e($data["guardian_phone"]) ?>">
                </fieldset>

                <button type="submit" class="btn">Register student</button>
            </form>
        </div>
    </main>
</body>
</html>