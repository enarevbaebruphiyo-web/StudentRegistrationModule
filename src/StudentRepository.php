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