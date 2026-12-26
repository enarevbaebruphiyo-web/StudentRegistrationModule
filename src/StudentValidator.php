<?php
// src/StudentValidator.php
// Checks student details before they are saved.

/**
 * Check that all mandatory fields are filled in.
 * Returns a list of error messages. An empty list means all is well.
 */
function validateStudent(array $data): array
{
    // Field name on the left, the name people read on the right.
    $requiredFields = [
        "admission_number" => "Admission number",
        "first_name"       => "First name",
        "last_name"        => "Last name",
        "date_of_birth"    => "Date of birth",
        "gender"           => "Gender",
        "class_name"       => "Class",
    ];

    // Start with no errors.
    $errors = [];

    // Check the fields one by one.
    foreach ($requiredFields as $field => $label) {
        // If the field was not sent at all, treat it as empty.
        $value = $data[$field] ?? "";

        // trim() removes spaces, so "   " also counts as empty.
        if (!is_string($value) || trim($value) === "") {
            $errors[$field] = "$label is required.";
        }
    }

    return $errors;
}