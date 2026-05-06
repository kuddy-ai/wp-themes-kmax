<?php

declare(strict_types=1);

use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

/**
 * Tests for block-patterns module functions.
 *
 * @covers kmax_register_block_patterns
 * @covers kmax_register_block_pattern_categories
 */
class BlockPatternsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        \Brain\Monkey\setUp();

        Functions\when('__')->alias(function ($text, $domain = 'default') {
            return $text;
        });
        Functions\when('esc_html__')->alias(function ($text, $domain = 'default') {
            return $text;
        });
    }

    protected function tearDown(): void
    {
        \Brain\Monkey\tearDown();
        parent::tearDown();
    }

    // kmax_register_block_patterns

    public function test_register_block_patterns_registers_article_card_pattern(): void
    {
        $patterns_registered = [];
        Functions\when('register_block_pattern')->alias(function ($name, $args) use (&$patterns_registered) {
            $patterns_registered[$name] = $args;
        });

        kmax_register_block_patterns();

        $this->assertArrayHasKey('kmax/article-card', $patterns_registered);
        $this->assertSame('KMAX 文章卡片', $patterns_registered['kmax/article-card']['title']);
        $this->assertContains('posts', $patterns_registered['kmax/article-card']['categories']);
    }

    public function test_register_block_patterns_registers_sidebar_info_card_pattern(): void
    {
        $patterns_registered = [];
        Functions\when('register_block_pattern')->alias(function ($name, $args) use (&$patterns_registered) {
            $patterns_registered[$name] = $args;
        });

        kmax_register_block_patterns();

        $this->assertArrayHasKey('kmax/sidebar-info-card', $patterns_registered);
        $this->assertSame('KMAX 侧边栏信息卡片', $patterns_registered['kmax/sidebar-info-card']['title']);
        $this->assertContains('sidebar', $patterns_registered['kmax/sidebar-info-card']['categories']);
    }

    public function test_register_block_patterns_registers_stats_card_pattern(): void
    {
        $patterns_registered = [];
        Functions\when('register_block_pattern')->alias(function ($name, $args) use (&$patterns_registered) {
            $patterns_registered[$name] = $args;
        });

        kmax_register_block_patterns();

        $this->assertArrayHasKey('kmax/stats-card', $patterns_registered);
        $this->assertSame('KMAX 统计卡片', $patterns_registered['kmax/stats-card']['title']);
        $this->assertContains('sidebar', $patterns_registered['kmax/stats-card']['categories']);
    }

    public function test_register_block_patterns_includes_block_content(): void
    {
        $patterns_registered = [];
        Functions\when('register_block_pattern')->alias(function ($name, $args) use (&$patterns_registered) {
            $patterns_registered[$name] = $args;
        });

        kmax_register_block_patterns();

        $this->assertStringContainsString('wp:post-title', $patterns_registered['kmax/article-card']['content']);
        $this->assertStringContainsString('wp:post-excerpt', $patterns_registered['kmax/article-card']['content']);
    }

    // kmax_register_block_pattern_categories

    public function test_register_block_pattern_categories_registers_kmax_category(): void
    {
        $categories_registered = [];
        Functions\when('register_block_pattern_category')->alias(function ($name, $args) use (&$categories_registered) {
            $categories_registered[$name] = $args;
        });

        kmax_register_block_pattern_categories();

        $this->assertArrayHasKey('kmax', $categories_registered);
        $this->assertSame('KMAX 主题', $categories_registered['kmax']['label']);
    }

    public function test_register_block_pattern_categories_registers_sidebar_category(): void
    {
        $categories_registered = [];
        Functions\when('register_block_pattern_category')->alias(function ($name, $args) use (&$categories_registered) {
            $categories_registered[$name] = $args;
        });

        kmax_register_block_pattern_categories();

        $this->assertArrayHasKey('sidebar', $categories_registered);
        $this->assertSame('侧边栏', $categories_registered['sidebar']['label']);
    }

    public function test_register_block_pattern_categories_registers_two_categories(): void
    {
        $categories_registered = [];
        Functions\when('register_block_pattern_category')->alias(function ($name, $args) use (&$categories_registered) {
            $categories_registered[$name] = $args;
        });

        kmax_register_block_pattern_categories();

        $this->assertCount(2, $categories_registered);
    }
}