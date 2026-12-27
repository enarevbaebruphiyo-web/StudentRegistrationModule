<?php
// edit.php: changes the details of one student.

require_once __DIR__ . "/src/errorHandler.php";
require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/src/StudentValidator.php";
require_once __DIR__ . "/src/StudentRepository.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$student = $id ? findStudentById(getConnection(), $id) : null;

if ($student === null) {
    http_response_code(404);
    exit('Student not found. <a href="students.php">Back to registered students</a>');
}

$fields = ["admission_number", "first_name", "last_name", "date_of_birth",
           "gender", "class_name", "email", "guardian_phone"];

$errors = [];
$data = [];

// Start with the details already saved.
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

    if (!isset($errors["admission_number"])
        && admissionNumberExists(getConnection(), $data["admission_number"], $id)) {
        $errors["admission_number"] = $duplicateMessage;
    }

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

// Name => [label, box type, most characters, example text]
$boxes = [
    "admission_number" => ["Admission number *", "text", 20, "e.g. ADM001"],
    "first_name"       => ["First name *", "text", 50, "e.g. Ada"],
    "last_name"        => ["Last name *", "text", 50, "e.g. Obi"],
    "date_of_birth"    => ["Date of birth *", "date", 10, ""],
    "class_name"       => ["Class *", "text", 30, "e.g. JSS1"],
    "email"            => ["Email", "email", 100, "e.g. parent@example.com"],
    "guardian_phone"   => ["Guardian phone", "text", 20, "e.g. 0801 234 5678"],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Student</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php require __DIR__ . "/src/sidebar.php"; ?>

    <main class="content">
        <h1>Edit student</h1>

        <div class="card">
            <?php if (isset($_GET["success"]) && empty($errors)): ?>
                <p class="success">Changes saved successfully.</p>
            <?php endif; ?>

            <?php foreach ($errors as $error): ?>
                <p class="error"><?= e($error) ?></p>
            <?php endforeach; ?>

            <form method="post" action="edit.php?id=<?= $id ?>" class="form-grid">
                <!-- One rounded box for each item in the list above -->
                <?php foreach ($boxes as $name => [$label, $type, $max, $example]): ?>
                    <fieldset class="field">
                        <legend><?= $label ?></legend>
                        <input type="<?= $type ?>" name="<?= $name ?>" maxlength="<?= $max ?>"
                               aria-label="<?= $label ?>" placeholder="<?= $example ?>"
                               value="<?= e($data[$name]) ?>">
                    </fieldset>
                <?php endforeach; ?>

                <fieldset class="field">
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

                <button type="submit" class="btn">Save changes</button>
            </form>
        </div>
    </main>
</body>
</html>