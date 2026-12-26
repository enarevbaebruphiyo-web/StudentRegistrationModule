<?php
// tests/StudentValidatorTest.php
// Tests the rule: mandatory fields must be filled in.

use PHPUnit\Framework\TestCase;

// Load the code we want to test.
require_once __DIR__ . "/../src/StudentValidator.php";

class StudentValidatorTest extends TestCase
{
    // A made-up student with every mandatory field filled in.
    private function validStudent(): array
    {
        return [
            "admission_number" => "ADM001",
            "first_name"       => "Ada",
            "last_name"        => "Obi",
            "date_of_birth"    => "2012-05-10",
            "gender"           => "Female",
            "class_name"       => "JSS1",
        ];
    }

    // Test 1: complete details give no errors.
    public function testCompleteStudentHasNoErrors(): void
    {
        $this->assertSame([], validateStudent($this->validStudent()));
    }

    // Test 2: sending nothing gives an error for all 6 fields.
    public function testEmptyFormHasSixErrors(): void
    {
        $this->assertCount(6, validateStudent([]));
    }

    // Test 3: typing only spaces does not count.
    public function testSpacesOnlyIsRejected(): void
    {
        $student = $this->validStudent();
        $student["first_name"] = "   ";

        $errors = validateStudent($student);

        $this->assertArrayHasKey("first_name", $errors);
    }
}