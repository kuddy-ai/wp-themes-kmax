<?php

declare(strict_types=1);

use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

/**
 * @covers kmax_register_query_vars
 * @covers kmax_is_prompt_accessible
 * @covers kmax_html_to_markdown
 * @covers kmax_build_ai_prompt_markdown
 * @covers kmax_clear_ai_prompt_cache
 */
class AIFriendlyTest extends TestCase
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

    // kmax_register_query_vars

    public function test_register_query_vars_adds_llms_txt_and_prompt(): void
    {
        $vars = kmax_register_query_vars( array( 'existing_var' ) );
        $this->assertContains( 'kmax_llms_txt', $vars );
        $this->assertContains( 'prompt', $vars );
        $this->assertContains( 'existing_var', $vars );
        $this->assertCount( 3, $vars );
    }

    public function test_register_query_vars_preserves_existing_vars(): void
    {
        $existing = array( 'p', 'page_id', 's' );
        $vars    = kmax_register_query_vars( $existing );
        $this->assertSame( array_merge( $existing, array( 'kmax_llms_txt', 'prompt' ) ), $vars );
    }

    // kmax_is_prompt_accessible

    public function test_is_prompt_accessible_returns_true_for_published_post(): void
    {
        $post                = new WP_Post();
        $post->post_status   = 'publish';
        $post->post_password = '';

        $this->assertTrue( kmax_is_prompt_accessible( $post ) );
    }

    public function test_is_prompt_accessible_returns_false_for_draft(): void
    {
        $post              = new WP_Post();
        $post->post_status = 'draft';

        $this->assertFalse( kmax_is_prompt_accessible( $post ) );
    }

    public function test_is_prompt_accessible_returns_false_for_password_protected(): void
    {
        $post                = new WP_Post();
        $post->post_status   = 'publish';
        $post->post_password = 'secret';

        $this->assertFalse( kmax_is_prompt_accessible( $post ) );
    }

    // kmax_html_to_markdown

    private function mockHtmlToMarkdownDeps(): void
    {
        Functions\when( 'wp_kses_post' )->alias( function ( $html ) { return $html; } );
        Functions\when( 'wp_strip_all_tags' )->alias( function ( $string, $remove_breaks = false ) {
            $string = preg_replace( '@<script[^>]*?>.*?</script>@si', '', $string );
            $string = preg_replace( '@<style[^>]*?>.*?</style>@si', '', $string );
            $string = strip_tags( $string );
            return trim( $string );
        } );
    }

    public function test_html_to_markdown_converts_headings(): void
    {
        $this->mockHtmlToMarkdownDeps();
        $html     = '<h1>Title</h1><h2>Subtitle</h2><h3>Section</h3>';
        $markdown = kmax_html_to_markdown( $html );
        $this->assertStringContainsString( '# Title', $markdown );
        $this->assertStringContainsString( '## Subtitle', $markdown );
        $this->assertStringContainsString( '### Section', $markdown );
    }

    public function test_html_to_markdown_converts_bold_and_italic(): void
    {
        $this->mockHtmlToMarkdownDeps();
        $html     = '<p><strong>bold</strong> and <em>italic</em></p>';
        $markdown = kmax_html_to_markdown( $html );
        $this->assertStringContainsString( '**bold**', $markdown );
        $this->assertStringContainsString( '*italic*', $markdown );
    }

    public function test_html_to_markdown_converts_links(): void
    {
        $this->mockHtmlToMarkdownDeps();
        $html     = '<a href="https://example.com">click here</a>';
        $markdown = kmax_html_to_markdown( $html );
        $this->assertStringContainsString( '[click here](https://example.com)', $markdown );
    }

    public function test_html_to_markdown_converts_code_block(): void
    {
        $this->mockHtmlToMarkdownDeps();
        $html     = '<pre><code class="language-php">echo "hello";</code></pre>';
        $markdown = kmax_html_to_markdown( $html );
        $this->assertStringContainsString( '```', $markdown );
        $this->assertStringContainsString( 'echo "hello";', $markdown );
    }

    public function test_html_to_markdown_converts_unordered_list(): void
    {
        $this->mockHtmlToMarkdownDeps();
        $html     = '<ul><li>Item 1</li><li>Item 2</li></ul>';
        $markdown = kmax_html_to_markdown( $html );
        $this->assertStringContainsString( 'Item 1', $markdown );
        $this->assertStringContainsString( 'Item 2', $markdown );
    }

    public function test_html_to_markdown_converts_paragraphs(): void
    {
        $this->mockHtmlToMarkdownDeps();
        $html     = '<p>First paragraph.</p><p>Second paragraph.</p>';
        $markdown = kmax_html_to_markdown( $html );
        $this->assertStringContainsString( 'First paragraph.', $markdown );
        $this->assertStringContainsString( 'Second paragraph.', $markdown );
    }

    public function test_html_to_markdown_strips_script_tags(): void
    {
        $this->mockHtmlToMarkdownDeps();
        $html     = '<p>Content</p><script>alert("xss")</script>';
        $markdown = kmax_html_to_markdown( $html );
        $this->assertStringNotContainsString( 'alert', $markdown );
        $this->assertStringContainsString( 'Content', $markdown );
    }

    public function test_html_to_markdown_strips_style_tags(): void
    {
        $this->mockHtmlToMarkdownDeps();
        $html     = '<p>Text</p><style>body{color:red}</style>';
        $markdown = kmax_html_to_markdown( $html );
        $this->assertStringNotContainsString( 'color:red', $markdown );
        $this->assertStringContainsString( 'Text', $markdown );
    }

    // kmax_build_ai_prompt_markdown

    public function test_build_ai_prompt_markdown_contains_metadata(): void
    {
        $post                = new WP_Post();
        $post->ID            = 42;
        $post->post_title    = 'Test Article';
        $post->post_content  = '<p>Hello world</p>';
        $post->post_modified = '2026-05-17 10:00:00';

        Functions\when( 'get_permalink' )->justReturn( 'https://example.com/test-article/' );
        Functions\when( 'get_the_date' )->justReturn( '2026-05-17 09:00:00' );
        Functions\when( 'get_the_modified_date' )->justReturn( '2026-05-17 10:00:00' );
        Functions\when( 'get_the_category' )->justReturn( array() );
        Functions\when( 'get_the_tags' )->justReturn( false );
        Functions\when( 'has_excerpt' )->justReturn( false );
        Functions\when( 'wp_trim_words' )->justReturn( 'Hello world...' );
        Functions\when( 'wp_strip_all_tags' )->alias( 'strip_tags' );
        Functions\when( 'wp_kses_post' )->alias( function ( $html ) { return $html; } );

        $markdown = kmax_build_ai_prompt_markdown( $post );

        $this->assertStringContainsString( '# Test Article', $markdown );
        $this->assertStringContainsString( 'https://example.com/test-article/', $markdown );
        $this->assertStringContainsString( '2026-05-17 09:00:00', $markdown );
        $this->assertStringContainsString( 'Hello world', $markdown );
    }

    public function test_build_ai_prompt_markdown_includes_categories_and_tags(): void
    {
        $post                = new WP_Post();
        $post->ID            = 1;
        $post->post_title    = 'Post';
        $post->post_content  = '<p>Content</p>';
        $post->post_modified = '2026-01-01 00:00:00';

        $cat           = new stdClass();
        $cat->name     = 'Backend';
        $tag           = new stdClass();
        $tag->name     = 'PHP';

        Functions\when( 'get_permalink' )->justReturn( 'https://example.com/post/' );
        Functions\when( 'get_the_date' )->justReturn( '2026-01-01 00:00:00' );
        Functions\when( 'get_the_modified_date' )->justReturn( '2026-01-01 00:00:00' );
        Functions\when( 'get_the_category' )->justReturn( array( $cat ) );
        Functions\when( 'get_the_tags' )->justReturn( array( $tag ) );
        Functions\when( 'has_excerpt' )->justReturn( false );
        Functions\when( 'wp_trim_words' )->justReturn( 'Content...' );
        Functions\when( 'wp_strip_all_tags' )->alias( 'strip_tags' );
        Functions\when( 'wp_kses_post' )->alias( function ( $html ) { return $html; } );

        $markdown = kmax_build_ai_prompt_markdown( $post );

        $this->assertStringContainsString( 'Backend', $markdown );
        $this->assertStringContainsString( 'PHP', $markdown );
    }

    // kmax_clear_ai_prompt_cache

    public function test_clear_ai_prompt_cache_skips_revisions(): void
    {
        $this->expectNotToPerformAssertions();
        Functions\when( 'wp_is_post_revision' )->justReturn( true );

        kmax_clear_ai_prompt_cache( 42 );
    }

    public function test_clear_ai_prompt_cache_skips_non_post_types(): void
    {
        $this->expectNotToPerformAssertions();
        Functions\when( 'wp_is_post_revision' )->justReturn( false );
        Functions\when( 'get_post_type' )->justReturn( 'page' );

        kmax_clear_ai_prompt_cache( 42 );
    }

    public function test_clear_ai_prompt_cache_clears_meta_and_transient(): void
    {
        $deleted_meta = array();
        $deleted_transients = array();

        Functions\when( 'wp_is_post_revision' )->justReturn( false );
        Functions\when( 'get_post_type' )->justReturn( 'post' );
        Functions\when( 'delete_post_meta' )->alias( function ( $post_id, $key ) use ( &$deleted_meta ) {
            $deleted_meta[] = array( $post_id, $key );
            return true;
        } );
        Functions\when( 'delete_transient' )->alias( function ( $key ) use ( &$deleted_transients ) {
            $deleted_transients[] = $key;
            return true;
        } );

        kmax_clear_ai_prompt_cache( 42 );

        $this->assertCount( 3, $deleted_meta );
        $this->assertContains( array( 42, '_kmax_ai_prompt_markdown' ), $deleted_meta );
        $this->assertContains( array( 42, '_kmax_ai_prompt_version' ), $deleted_meta );
        $this->assertContains( array( 42, '_kmax_ai_prompt_updated_at' ), $deleted_meta );
        $this->assertSame( array( 'kmax_llms_txt' ), $deleted_transients );
    }
}
