<?php
// src/StudentValidator.php
// Checks student details before they are saved.

/**
 * Check all the student details.
 * Returns a list of error messages. An empty list means all is well.
 */
function validateStudent(array $data): array
{
    // Tidy the values first: remove spaces, ignore anything that is not text.
    $values = [];
    foreach ($data as $field => $value) {
        $values[$field] = is_string($value) ? trim($value) : "";
    }

    // "+" joins the lists. If a field has two errors, the first one is kept.
    return checkRequired($values) + checkLengths($values) + checkFormats($values);
}

/** Mandatory fields must be filled in. */
function checkRequired(array $values): array
{
    $requiredFields = [
        "admission_number" => "Admission number",
        "first_name"       => "First name",
        "last_name"        => "Last name",
        "date_of_birth"    => "Date of birth",
        "gender"           => "Gender",
        "class_name"       => "Class",
    ];

    $errors = [];
    foreach ($requiredFields as $field => $label) {
        if (($values[$field] ?? "") === "") {
            $errors[$field] = "$label is required.";
        }
    }

    return $errors;
}

/** Text must fit in the database columns. */
function checkLengths(array $values): array
{
    // Field => [label, most characters allowed]
    $limits = [
        "admission_number" => ["Admission number", 20],
        "first_name"       => ["First name", 50],
        "last_name"        => ["Last name", 50],
        "class_name"       => ["Class", 30],
        "email"            => ["Email", 100],
        "guardian_phone"   => ["Guardian phone", 20],
    ];

    $errors = [];
    foreach ($limits as $field => [$label, $max]) {
        if (mb_strlen($values[$field] ?? "") > $max) {
            $errors[$field] = "$label must be $max characters or fewer.";
        }
    }

    return $errors;
}

/** Date, gender, email and phone must make sense. */
function checkFormats(array $values): array
{
    $errors = [];

    // Blank values are skipped: checkRequired() deals with those.
    $dob = $values["date_of_birth"] ?? "";
    if ($dob !== "") {
        $date = DateTime::createFromFormat("!Y-m-d", $dob);

        // Comparing the text again rejects dates like 30 February.
        if (!$date || $date->format("Y-m-d") !== $dob) {
            $errors["date_of_birth"] = "Date of birth is not a valid date.";
        } elseif ($date > new DateTime("today")) {
            $errors["date_of_birth"] = "Date of birth cannot be in the future.";
        }
    }

    $gender = $values["gender"] ?? "";
    if ($gender !== "" && !in_array($gender, ["Female", "Male"], true)) {
        $errors["gender"] = "Gender must be Female or Male.";
    }

    $email = $values["email"] ?? "";
    if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Email address is not valid.";
    }

    // Allowed: digits, spaces, hyphens and an optional + at the start.
    $phone = $values["guardian_phone"] ?? "";
    if ($phone !== "" && !preg_match('/^\+?[0-9 \-]{7,20}$/', $phone)) {
        $errors["guardian_phone"] = "Guardian phone is not a valid number.";
    }

    return $errors;
}