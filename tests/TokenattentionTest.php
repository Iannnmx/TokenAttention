<?php
/**
 * Tests for TokenAttention
 */

use PHPUnit\Framework\TestCase;
use Tokenattention\Tokenattention;

class TokenattentionTest extends TestCase {
    private Tokenattention $instance;

    protected function setUp(): void {
        $this->instance = new Tokenattention(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Tokenattention::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
