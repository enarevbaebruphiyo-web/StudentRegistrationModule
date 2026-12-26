<?php
// tests/UpdateStudentTest.php
// Tests the rules for updating a student.

use PHPUnit\Framework\TestCase;

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../src/StudentRepository.php";

class UpdateStudentTest extends TestCase
{
    private PDO $pdo;

    // Runs before each test.
    protected function setUp(): void
    {
        $this->pdo = getConnection();
        $this->pdo->beginTransaction();   // changes can be undone
    }

    // Runs after each test.
    protected function tearDown(): void
    {
        $this->pdo->rollBack();           // undo the test's changes
    }

    // A pretend student with the given admission number.
    private function testStudent(string $number): array
    {
        return [
            "admission_number" => $number,
            "first_name"       => "Test",
            "last_name"        => "Student",
            "date_of_birth"    => "2012-05-10",
            "gender"           => "Female",
            "class_name"       => "JSS1",
        ];
    }

    // Save a pretend student and return the new id.
    private function createStudent(string $number): int
    {
        saveStudent($this->pdo, $this->testStudent($number));

        return (int) $this->pdo->lastInsertId();
    }

    // Changes should be stored in the database.
    public function testChangesAreSaved(): void
    {
        $id = $this->createStudent("TEST-UPD-001");

        $changed = $this->testStudent("TEST-UPD-001");
        $changed["class_name"] = "JSS2";

        updateStudent($this->pdo, $id, $changed);

        $student = findStudentById($this->pdo, $id);
        $this->assertSame("JSS2", $student["class_name"]);
    }

    // A student may keep their own admission number.
    public function testOwnNumberIsNotADuplicate(): void
    {
        $id = $this->createStudent("TEST-UPD-001");

        $this->assertFalse(
            admissionNumberExists($this->pdo, "TEST-UPD-001", $id)
        );
    }

    // A student may not take someone else's number.
    public function testAnotherStudentsNumberIsADuplicate(): void
    {
        $this->createStudent("TEST-UPD-001");
        $secondId = $this->createStudent("TEST-UPD-002");

        $this->assertTrue(
            admissionNumberExists($this->pdo, "TEST-UPD-001", $secondId)
        );
    }
}