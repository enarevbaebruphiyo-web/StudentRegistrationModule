<?php
// students.php: shows a list of all registered students.

require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/src/errorHandler.php";
require_once __DIR__ . "/src/StudentRepository.php";

// Get every student from the database.
$students = getAllStudents(getConnection());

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
    <title>All Students</title>
</head>
<body>
    <h1>All Students</h1>

    <p><a href="register.php">Register a new student</a></p>

    <?php if (empty($students)): ?>
        <p>No students registered yet.</p>
    <?php else: ?>
        <table border="1" cellpadding="8">
            <tr>
                <th>Admission number</th>
                <th>First name</th>
                <th>Last name</th>
                <th>Class</th>
                <th>Action</th>
            </tr>

            <!-- Make one table row for each student -->
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><?= e($student["admission_number"]) ?></td>
                    <td><?= e($student["first_name"]) ?></td>
                    <td><?= e($student["last_name"]) ?></td>
                    <td><?= e($student["class_name"]) ?></td>
                    <td>
                        <!-- Each link carries the student's id -->
                        <a href="view.php?id=<?= (int) $student["id"] ?>">View</a> |
                        <a href="edit.php?id=<?= (int) $student["id"] ?>">Edit</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>