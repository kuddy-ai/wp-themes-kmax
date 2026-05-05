<?php

declare(strict_types=1);

use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

/**
 * Tests for customizer module functions.
 *
 * @covers kmax_sanitize_theme_style
 */
class CustomizerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        \Brain\Monkey\setUp();
    }

    protected function tearDown(): void
    {
        \Brain\Monkey\tearDown();
        parent::tearDown();
    }

    // kmax_sanitize_theme_style

    public function test_sanitize_theme_style_returns_default_for_valid_values(): void
    {
        $this->assertSame('default', kmax_sanitize_theme_style('default'));
        $this->assertSame('style2', kmax_sanitize_theme_style('style2'));
    }

    public function test_sanitize_theme_style_returns_default_for_invalid_values(): void
    {
        $this->assertSame('default', kmax_sanitize_theme_style('invalid'));
        $this->assertSame('default', kmax_sanitize_theme_style(''));
        $this->assertSame('default', kmax_sanitize_theme_style('STYLE2'));
        $this->assertSame('default', kmax_sanitize_theme_style('random'));
    }
}