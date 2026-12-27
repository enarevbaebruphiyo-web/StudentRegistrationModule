<?php
// students.php: shows a list of all registered students.

require_once __DIR__ . "/src/errorHandler.php";
require_once __DIR__ . "/config/database.php";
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
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registered Students</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php require __DIR__ . "/src/sidebar.php"; ?>

    <main class="content">
        <h1>Registered students</h1>
        <p><a href="register.php" class="btn">Fill in student details</a></p>

        <?php if (empty($students)): ?>
            <p>No students registered yet.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>S/N</th>
                        <th>Admission number</th>
                        <th>First name</th>
                        <th>Last name</th>
                        <th>Class</th>
                        <th>Action</th>
                    </tr>

                    <!-- $index starts at 0, so add 1 for the S/N -->
                    <?php foreach ($students as $index => $student): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= e($student["admission_number"]) ?></td>
                            <td><?= e($student["first_name"]) ?></td>
                            <td><?= e($student["last_name"]) ?></td>
                            <td><?= e($student["class_name"]) ?></td>
                            <td>
                                <a href="view.php?id=<?= (int) $student["id"] ?>">View</a>
                                <a href="edit.php?id=<?= (int) $student["id"] ?>">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>