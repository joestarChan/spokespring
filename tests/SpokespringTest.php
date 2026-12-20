<?php
/**
 * Tests for spokespring
 */

use PHPUnit\Framework\TestCase;
use Spokespring\Spokespring;

class SpokespringTest extends TestCase {
    private Spokespring $instance;

    protected function setUp(): void {
        $this->instance = new Spokespring(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Spokespring::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
