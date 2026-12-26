<?php
// tests/DuplicateAdmissionTest.php
// Tests the rule: two students cannot share an admission number.

use PHPUnit\Framework\TestCase;

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../src/StudentRepository.php";

class DuplicateAdmissionTest extends TestCase
{
    private PDO $pdo;

    // Runs before each test.
    protected function setUp(): void
    {
        $this->pdo = getConnection();

        // Start a "transaction": changes can be undone.
        $this->pdo->beginTransaction();
    }

    // Runs after each test.
    protected function tearDown(): void
    {
        // Undo everything the test saved.
        $this->pdo->rollBack();
    }

    // A pretend student used only for testing.
    private function testStudent(): array
    {
        return [
            "admission_number" => "TEST-DUP-001",
            "first_name"       => "Test",
            "last_name"        => "Student",
            "date_of_birth"    => "2012-05-10",
            "gender"           => "Female",
            "class_name"       => "JSS1",
        ];
    }

    // A number is free before saving, and taken after.
    public function testSavedAdmissionNumberIsDetected(): void
    {
        $this->assertFalse(admissionNumberExists($this->pdo, "TEST-DUP-001"));

        saveStudent($this->pdo, $this->testStudent());

        $this->assertTrue(admissionNumberExists($this->pdo, "TEST-DUP-001"));
    }

    // The database itself must refuse a second copy.
    public function testSameNumberCannotBeSavedTwice(): void
    {
        saveStudent($this->pdo, $this->testStudent());

        // We expect an error on the next line that saves.
        $this->expectException(PDOException::class);

        saveStudent($this->pdo, $this->testStudent());
    }
}