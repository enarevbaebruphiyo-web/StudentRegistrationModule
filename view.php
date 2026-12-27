<?php
// view.php: shows all the details of one student.

require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/src/errorHandler.php";
require_once __DIR__ . "/src/StudentRepository.php";

// The id comes from the web address, for example view.php?id=1
// filter_input() makes sure it is a whole number.
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

// Only search if we were given a proper number.
$student = $id ? findStudentById(getConnection(), $id) : null;

// Tell the browser if the student does not exist.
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
    <title>Student Details</title>
</head>
<body>
    <h1>Student Details</h1>

    <?php if ($student === null): ?>
        <p>Student not found.</p>
    <?php else: ?>
        <table border="1" cellpadding="8">
            <?php foreach ($labels as $label => $column): ?>
                <tr>
                    <th><?= $label ?></th>
                    <!-- Empty optional fields show as blank -->
                    <td><?= e($student[$column] ?? "") ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <p><a href="students.php">Back to all students</a></p>
</body>
</html>