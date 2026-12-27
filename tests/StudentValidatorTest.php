<?php
// tests/StudentValidatorTest.php
// Tests the validation rules.

use PHPUnit\Framework\TestCase;

require_once __DIR__ . "/../src/StudentValidator.php";

class StudentValidatorTest extends TestCase
{
    // Turns words like "-10 years" into a date.
    private function dateFromToday(string $change): string
    {
        return date("Y-m-d", strtotime($change));
    }

    // A made-up student with every mandatory field filled in.
    private function validStudent(): array
    {
        return [
            "admission_number" => "ADM001",
            "first_name"       => "Ada",
            "last_name"        => "Obi",
            "date_of_birth"    => $this->dateFromToday("-14 years"),
            "gender"           => "Female",
            "class_name"       => "JSS1",
        ];
    }

    // Helper: change one field, then expect an error for that field.
    private function assertRejected(string $field, string $badValue): void
    {
        $student = $this->validStudent();
        $student[$field] = $badValue;

        $this->assertArrayHasKey($field, validateStudent($student));
    }

    // Helper: a student born on this date should have no errors.
    private function assertAgeAccepted(string $dateOfBirth): void
    {
        $student = $this->validStudent();
        $student["date_of_birth"] = $dateOfBirth;

        $this->assertSame([], validateStudent($student));
    }

    public function testCompleteStudentHasNoErrors(): void
    {
        $this->assertSame([], validateStudent($this->validStudent()));
    }

    public function testEmptyFormHasSixErrors(): void
    {
        $this->assertCount(6, validateStudent([]));
    }

    public function testSpacesOnlyIsRejected(): void
    {
        $this->assertRejected("first_name", "   ");
    }

    public function testFutureDateOfBirthIsRejected(): void
    {
        $this->assertRejected("date_of_birth", "2999-01-01");
    }

    public function testImpossibleDateIsRejected(): void
    {
        $this->assertRejected("date_of_birth", "2012-02-30");
    }

    public function testYoungerThanTenIsRejected(): void
    {
        $this->assertRejected("date_of_birth", $this->dateFromToday("-10 years +1 day"));
    }

    public function testExactlyTenIsAccepted(): void
    {
        $this->assertAgeAccepted($this->dateFromToday("-10 years"));
    }

    public function testTwentyIsAccepted(): void
    {
        $this->assertAgeAccepted($this->dateFromToday("-21 years +1 day"));
    }

    public function testOlderThanTwentyIsRejected(): void
    {
        $this->assertRejected("date_of_birth", $this->dateFromToday("-21 years"));
    }

    public function testWrongAgeShowsInvalidAgeMessage(): void
    {
        $student = $this->validStudent();
        $student["date_of_birth"] = $this->dateFromToday("-5 years");

        $errors = validateStudent($student);

        $this->assertSame("Invalid age.", $errors["date_of_birth"]);
    }

    public function testUnknownGenderIsRejected(): void
    {
        $this->assertRejected("gender", "Robot");
    }

    public function testBadEmailIsRejected(): void
    {
        $this->assertRejected("email", "not-an-email");
    }

    public function testBadPhoneIsRejected(): void
    {
        $this->assertRejected("guardian_phone", "abc");
    }

    public function testTooLongNameIsRejected(): void
    {
        $this->assertRejected("first_name", str_repeat("a", 51));
    }
}