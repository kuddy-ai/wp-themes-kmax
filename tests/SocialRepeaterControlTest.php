<?php

declare(strict_types=1);

use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

/**
 * Tests for KMAX_Social_Repeater_Control class.
 *
 * @covers KMAX_Social_Repeater_Control
 */
class SocialRepeaterControlTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        \Brain\Monkey\setUp();

        // Stub WP_Customize_Control before loading the source file.
        if ( ! class_exists( 'WP_Customize_Control' ) ) {
            eval('class WP_Customize_Control {
                public $type = "";
                public $label = "";
                public $description = "";
                public function value() { return ""; }
                public function link() { echo "data-customize-setting-link=\"test\""; }
            }');
        }

        // Load the source file after stubbing WP_Customize_Control.
        require_once __DIR__ . '/../src/inc/class-kmax-social-repeater-control.php';
    }

    protected function tearDown(): void
    {
        \Brain\Monkey\tearDown();
        parent::tearDown();
    }

    // Helper to create a mock WP_Theme object.
    private function createMockTheme(string $version): object
    {
        return new class($version) {
            private string $v;
            public function __construct(string $version) {
                $this->v = $version;
            }
            public function get(string $prop): string {
                return 'Version' === $prop ? $this->v : '';
            }
        };
    }

    // KMAX_Social_Repeater_Control::enqueue

    public function test_enqueue_calls_wp_enqueue_script_with_correct_handle(): void
    {
        $handle_captured = null;
        Functions\when('wp_enqueue_script')->alias(function ($handle, $src, $deps, $version, $footer) use (&$handle_captured) {
            $handle_captured = $handle;
        });
        Functions\when('get_template_directory_uri')->justReturn('https://example.com/wp-content/themes/kmax');
        Functions\when('wp_get_theme')->justReturn($this->createMockTheme('1.0.0'));

        $control = new KMAX_Social_Repeater_Control();
        $control->enqueue();

        $this->assertSame('kmax-social-repeater', $handle_captured);
    }

    public function test_enqueue_includes_jquery_dependency(): void
    {
        $deps_captured = null;
        Functions\when('wp_enqueue_script')->alias(function ($handle, $src, $deps, $version, $footer) use (&$deps_captured) {
            if ('kmax-social-repeater' === $handle) {
                $deps_captured = $deps;
            }
        });
        Functions\when('get_template_directory_uri')->justReturn('https://example.com/wp-content/themes/kmax');
        Functions\when('wp_get_theme')->justReturn($this->createMockTheme('1.0.0'));

        $control = new KMAX_Social_Repeater_Control();
        $control->enqueue();

        $this->assertContains('jquery', $deps_captured);
    }

    public function test_enqueue_loads_script_in_footer(): void
    {
        $footer_captured = null;
        Functions\when('wp_enqueue_script')->alias(function ($handle, $src, $deps, $version, $footer) use (&$footer_captured) {
            if ('kmax-social-repeater' === $handle) {
                $footer_captured = $footer;
            }
        });
        Functions\when('get_template_directory_uri')->justReturn('https://example.com/wp-content/themes/kmax');
        Functions\when('wp_get_theme')->justReturn($this->createMockTheme('1.0.0'));

        $control = new KMAX_Social_Repeater_Control();
        $control->enqueue();

        $this->assertTrue($footer_captured);
    }

    // KMAX_Social_Repeater_Control::render_content

    private function setupEscapeMocks(): void
    {
        Functions\when('esc_html')->alias(function ($text) {
            return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
        });
        Functions\when('esc_attr')->alias(function ($text) {
            return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
        });
        Functions\when('esc_url')->alias(function ($url) {
            return $url;
        });
        Functions\when('wp_json_encode')->alias(function ($data) {
            return json_encode($data);
        });
    }

    public function test_render_content_outputs_repeater_container(): void
    {
        $this->setupEscapeMocks();

        $control = new KMAX_Social_Repeater_Control();
        $control->label = 'Social Links';

        ob_start();
        $control->render_content();
        $output = ob_get_clean();

        $this->assertStringContainsString('kmax-social-repeater', $output);
    }

    public function test_render_content_outputs_icon_picker(): void
    {
        $this->setupEscapeMocks();

        $control = new KMAX_Social_Repeater_Control();
        $control->label = 'Social Links';

        ob_start();
        $control->render_content();
        $output = ob_get_clean();

        $this->assertStringContainsString('kmax-icon-picker', $output);
        $this->assertStringContainsString('kmax-picker-dropdown', $output);
    }

    public function test_render_content_outputs_icon_options(): void
    {
        $this->setupEscapeMocks();

        $control = new KMAX_Social_Repeater_Control();
        $control->label = 'Social Links';

        ob_start();
        $control->render_content();
        $output = ob_get_clean();

        $this->assertStringContainsString('GitHub', $output);
        $this->assertStringContainsString('微信', $output);
        $this->assertStringContainsString('哔哩哔哩', $output);
    }

    public function test_render_content_outputs_add_button(): void
    {
        $this->setupEscapeMocks();

        $control = new KMAX_Social_Repeater_Control();
        $control->label = 'Social Links';

        ob_start();
        $control->render_content();
        $output = ob_get_clean();

        $this->assertStringContainsString('kmax-social-add', $output);
    }
}