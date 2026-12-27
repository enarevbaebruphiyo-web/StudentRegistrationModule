<?php
// view.php: shows all the details of one student.

require_once __DIR__ . "/src/errorHandler.php";
require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/src/StudentRepository.php";

// The id comes from the web address, for example view.php?id=1
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$student = $id ? findStudentById(getConnection(), $id) : null;

if ($student === null) {
    http_response_code(404);
}

// Makes text safe to show on a web page.
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

// Label on the left, database column on the right.
$labels = [
    "Admission number" => "admission_number",
    "First name"       => "first_name",
    "Last name"        => "last_name",
    "Date of birth"    => "date_of_birth",
    "Gender"           => "gender",
    "Class"            => "class_name",
    "Email"            => "email",
    "Guardian phone"   => "guardian_phone",
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Details</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php require __DIR__ . "/src/sidebar.php"; ?>

    <main class="content">
        <h1>Student details</h1>

        <div class="card">
            <?php if ($student === null): ?>
                <p class="error">Student not found.</p>
                <a href="students.php" class="btn">Back to registered students</a>
            <?php else: ?>
                <div class="form-grid">
                    <!-- One rounded box for each detail -->
                    <?php foreach ($labels as $label => $column): ?>
                        <fieldset class="field">
                            <legend><?= $label ?></legend>
                            <p><?= e($student[$column] ?? "Not provided") ?></p>
                        </fieldset>
                    <?php endforeach; ?>

                    <a href="edit.php?id=<?= (int) $student["id"] ?>" class="btn">Edit student</a>
                    <a href="students.php" class="btn">Back to registered students</a>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>