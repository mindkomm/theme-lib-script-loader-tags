<?php

namespace Mind\ScriptLoaderTags\Tests;

use Mantle\Testkit\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use WP_HTML_Tag_Processor;

/**
 * Tests for the handle suffixes and public functions with scripts printed by WordPress.
 */
class Script_Loader_Tag_Test extends TestCase {
	protected function setUp(): void {
		parent::setUp();

		// Start with a fresh WP_Scripts instance for each test.
		unset( $GLOBALS['wp_scripts'] );
	}

	#[DataProvider( 'suffixes' )]
	public function test_suffixes( string $suffix, array $expected ): void {
		$html = $this->print_script( 'app' . $suffix );

		$this->assertAttributes( $expected, $html );
		$this->assertSame( 'app-js', $this->get_attribute( $html, 'id' ) );
	}

	public static function suffixes(): array {
		return [
			'async'            => [ '|async', [ 'async' => true ] ],
			'defer'            => [ '|defer', [ 'defer' => true ] ],
			'module'           => [ '|module', [ 'type' => 'module' ] ],
			'nomodule'         => [ '|nomodule', [ 'nomodule' => true ] ],
			'module and async' => [ '|module|async', [ 'type' => 'module', 'async' => true ] ],
		];
	}

	#[DataProvider( 'removed_suffixes' )]
	public function test_removed_suffixes_have_no_effect( string $suffix ): void {
		$html = $this->print_script( 'app' . $suffix );

		$this->assertAttributes( [], $html );
		$this->assertSame( "app{$suffix}-js", $this->get_attribute( $html, 'id' ) );
	}

	public static function removed_suffixes(): array {
		return [
			[ '--async' ],
			[ '--defer' ],
		];
	}

	/**
	 * Older WordPress versions add type="text/javascript" if a theme doesn't support html5 scripts.
	 *
	 * @link https://github.com/mindkomm/theme-lib-script-loader-tags/issues/2
	 */
	#[DataProvider( 'module_handles' )]
	public function test_module_replaces_type_added_by_wordpress( string $handle ): void {
		add_filter( 'script_loader_tag', function( $tag ) {
			return str_contains( $tag, 'type=' )
				? $tag
				: str_replace( '<script ', '<script type="text/javascript" ', $tag );
		}, 1 );

		update_script_tag( 'function', 'module' );

		$html = $this->print_script( $handle );

		$this->assertSame( 'module', $this->get_attribute( $html, 'type' ) );
		$this->assertSame( 1, substr_count( $html, ' type=' ) );
	}

	public static function module_handles(): array {
		return [
			'suffix'   => [ 'suffix|module' ],
			'function' => [ 'function' ],
		];
	}

	public function test_inline_scripts_stay_untouched(): void {
		$inline = 'window.image = "<img src=x>";';

		wp_register_script( 'app|module', '/app.js' );
		wp_add_inline_script( 'app|module', $inline, 'before' );

		$html = $this->print_script( 'app|module' );

		$this->assertStringContainsString( $inline, $html );
		$this->assertAttributes( [ 'type' => 'module' ], $html );
	}

	public function test_update_script_tag_with_multiple_handles_and_attributes(): void {
		update_script_tag( [ 'app', 'frontpage' ], [ 'module', 'async' ] );

		$expected = [
			'type'  => 'module',
			'async' => true,
		];

		$this->assertAttributes( $expected, $this->print_script( 'app' ) );
		$this->assertAttributes( $expected, $this->print_script( 'frontpage' ) );
		$this->assertAttributes( [], $this->print_script( 'other' ) );
	}

	public function test_update_script_tag_can_be_called_multiple_times(): void {
		update_script_tag( 'app', 'module' );
		update_script_tag( 'app', [ 'module', 'defer' ] );

		$html = $this->print_script( 'app' );

		$this->assertAttributes( [
			'type'  => 'module',
			'defer' => true,
		], $html );
		$this->assertSame( 1, substr_count( $html, ' type=' ) );
	}

	public function test_script_loader_tag_method(): void {
		script_loader_tag_method( 'default' );
		script_loader_tag_method( 'async', 'async' );

		$this->assertAttributes( [ 'defer' => true ], $this->print_script( 'default' ) );
		$this->assertAttributes( [ 'async' => true ], $this->print_script( 'async' ) );
	}

	public function test_handles_null_from_other_filters(): void {
		add_filter( 'script_loader_tag', '__return_null', 1 );
		update_script_tag( 'function', 'defer' );

		$this->assertSame( '', $this->print_script( 'suffix|defer' ) );
		$this->assertSame( '', $this->print_script( 'function' ) );
	}

	/**
	 * Lets WordPress print a script and returns the HTML.
	 */
	private function print_script( string $handle ): string {
		wp_register_script( $handle, '/app.js' );

		ob_start();
		wp_scripts()->do_items( [ $handle ] );

		return ob_get_clean();
	}

	/**
	 * Gets an attribute of the script tag that loads a file.
	 */
	private function get_attribute( string $html, string $name ): string|bool|null {
		$processor = new WP_HTML_Tag_Processor( $html );

		while ( $processor->next_tag( 'script' ) ) {
			if ( null !== $processor->get_attribute( 'src' ) ) {
				return $processor->get_attribute( $name );
			}
		}

		$this->fail( 'No script tag with a src attribute found.' );
	}

	/**
	 * Asserts that a script tag has the expected attributes, and none of the others.
	 */
	private function assertAttributes( array $expected, string $html ): void {
		foreach ( [ 'async', 'defer', 'nomodule' ] as $name ) {
			$this->assertSame( $expected[ $name ] ?? null, $this->get_attribute( $html, $name ), $name );
		}

		// Older WordPress versions may print type="text/javascript".
		$is_module = 'module' === $this->get_attribute( $html, 'type' );

		$this->assertSame( 'module' === ( $expected['type'] ?? null ), $is_module, 'type' );
	}
}
