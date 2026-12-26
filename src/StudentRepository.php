<?php
// src/StudentRepository.php
// Holds the code that reads and writes students in the database.

/**
 * Save one new student.
 */
function saveStudent(PDO $pdo, array $data): void
{
    // The names starting with ":" are empty slots (placeholders).
    // The values are sent separately, so typed text
    // cannot be run as SQL. This is called a prepared statement.
    $sql = "INSERT INTO students
                (admission_number, first_name, last_name, date_of_birth,
                 gender, class_name, email, guardian_phone)
            VALUES
                (:admission_number, :first_name, :last_name, :date_of_birth,
                 :gender, :class_name, :email, :guardian_phone)";

    $statement = $pdo->prepare($sql);

    // Fill the slots. trim() removes extra spaces.
    $statement->execute([
        "admission_number" => trim($data["admission_number"]),
        "first_name"       => trim($data["first_name"]),
        "last_name"        => trim($data["last_name"]),
        "date_of_birth"    => trim($data["date_of_birth"]),
        "gender"           => trim($data["gender"]),
        "class_name"       => trim($data["class_name"]),

        // Optional fields: save NULL (nothing) if left blank.
        "email"            => trim($data["email"] ?? "") ?: null,
        "guardian_phone"   => trim($data["guardian_phone"] ?? "") ?: null,
    ]);
}

/**
 * Check whether an admission number is already in use.
 * Returns true if it is, and false if it is free.
 */
function admissionNumberExists(PDO $pdo, string $admissionNumber): bool
{
    // Count the students who have this admission number.
    $statement = $pdo->prepare(
        "SELECT COUNT(*) FROM students
         WHERE admission_number = :admission_number"
    );

    $statement->execute(["admission_number" => trim($admissionNumber)]);

    // More than 0 means somebody already has it.
    return $statement->fetchColumn() > 0;
}

/**
 * Get all students, sorted by last name and then first name.
 * Returns a list, which is empty if there are no students.
 */
function getAllStudents(PDO $pdo): array
{
    // SELECT reads data. ORDER BY sorts it.
    $sql = "SELECT id, admission_number, first_name, last_name, class_name
            FROM students
            ORDER BY last_name, first_name";

    // query() is fine here, because no typed text goes into the SQL.
    // fetchAll() collects every row.
    return $pdo->query($sql)->fetchAll();
}

/**
 * Get one student using their id.
 * Returns the student's details, or null if there is no such student.
 */
function findStudentById(PDO $pdo, int $id): ?array
{
    // ":id" is an empty slot, filled in safely below.
    $statement = $pdo->prepare("SELECT * FROM students WHERE id = :id");

    $statement->execute(["id" => $id]);

    // fetch() gets one row. It gives false if nothing was found.
    $student = $statement->fetch();

    // "?:" means: if it is false, return null instead.
    return $student ?: null;
}