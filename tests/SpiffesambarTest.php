<?php
/**
 * Tests for SpiffeSambar
 */

use PHPUnit\Framework\TestCase;
use Spiffesambar\Spiffesambar;

class SpiffesambarTest extends TestCase {
    private Spiffesambar $instance;

    protected function setUp(): void {
        $this->instance = new Spiffesambar(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Spiffesambar::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
