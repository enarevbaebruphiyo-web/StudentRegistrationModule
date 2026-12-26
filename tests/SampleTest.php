<?php
// tests/SampleTest.php: proves that PHPUnit is working.

// Load PHPUnit's TestCase class, which our tests are built on.
use PHPUnit\Framework\TestCase;

// The class name must match the file name.
class SampleTest extends TestCase
{
    // Each test's name starts with "test".
    public function testAdditionWorks(): void
    {
        // Check that 2 + 3 gives 5.
        $this->assertSame(5, 2 + 3);
    }
}