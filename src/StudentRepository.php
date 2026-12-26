<?php
// src/StudentRepository.php
// Holds the code that reads and writes students in the database.

/**
 * Tidy the typed details before saving them.
 */
function studentValues(array $data): array
{
    return [
        "admission_number" => trim($data["admission_number"]),
        "first_name"       => trim($data["first_name"]),
        "last_name"        => trim($data["last_name"]),
        "date_of_birth"    => trim($data["date_of_birth"]),
        "gender"           => trim($data["gender"]),
        "class_name"       => trim($data["class_name"]),

        // Optional fields: save NULL (nothing) if left blank.
        "email"            => trim($data["email"] ?? "") ?: null,
        "guardian_phone"   => trim($data["guardian_phone"] ?? "") ?: null,
    ];
}

/**
 * Save one new student.
 */
function saveStudent(PDO $pdo, array $data): void
{
    // Names starting with ":" are slots, filled in safely.
    $sql = "INSERT INTO students
                (admission_number, first_name, last_name, date_of_birth,
                 gender, class_name, email, guardian_phone)
            VALUES
                (:admission_number, :first_name, :last_name, :date_of_birth,
                 :gender, :class_name, :email, :guardian_phone)";

    $pdo->prepare($sql)->execute(studentValues($data));
}

/**
 * Change the details of an existing student.
 */
function updateStudent(PDO $pdo, int $id, array $data): void
{
    // WHERE makes sure only ONE student is changed.
    $sql = "UPDATE students SET
                admission_number = :admission_number,
                first_name = :first_name,
                last_name = :last_name,
                date_of_birth = :date_of_birth,
                gender = :gender,
                class_name = :class_name,
                email = :email,
                guardian_phone = :guardian_phone
            WHERE id = :id";

    $values = studentValues($data);
    $values["id"] = $id;

    $pdo->prepare($sql)->execute($values);
}

/**
 * Check whether an admission number is already in use.
 * When editing, pass the student's id so they are not counted.
 */
function admissionNumberExists(PDO $pdo, string $admissionNumber, ?int $ignoreId = null): bool
{
    $sql = "SELECT COUNT(*) FROM students
            WHERE admission_number = :admission_number";

    $values = ["admission_number" => trim($admissionNumber)];

    // Leave out the student being edited.
    if ($ignoreId !== null) {
        $sql .= " AND id <> :id";   // <> means "not equal to"
        $values["id"] = $ignoreId;
    }

    $statement = $pdo->prepare($sql);
    $statement->execute($values);

    return $statement->fetchColumn() > 0;
}

/**
 * Get all students, sorted by name.
 */
function getAllStudents(PDO $pdo): array
{
    $sql = "SELECT id, admission_number, first_name, last_name, class_name
            FROM students
            ORDER BY last_name, first_name";

    return $pdo->query($sql)->fetchAll();
}

/**
 * Get one student by id, or null if not found.
 */
function findStudentById(PDO $pdo, int $id): ?array
{
    $statement = $pdo->prepare("SELECT * FROM students WHERE id = :id");
    $statement->execute(["id" => $id]);

    return $statement->fetch() ?: null;
}