<?php

namespace Mind\ScriptLoaderTags\Tests;

use Mantle\Testkit\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

use function Mind\ScriptLoaderTags\add_script_tag_attributes;

/**
 * Tests for the internal helper that updates the HTML of a script tag.
 */
class Add_Script_Tag_Attributes_Test extends TestCase {
	#[DataProvider( 'types' )]
	public function test_adds_attribute( string $type, string $expected ): void {
		$this->assertSame(
			"<script {$expected} src=\"/app.js\"></script>",
			add_script_tag_attributes( '<script src="/app.js"></script>', [ $type ] )
		);
	}

	public static function types(): array {
		return [
			'async'    => [ 'async', 'async' ],
			'defer'    => [ 'defer', 'defer' ],
			'module'   => [ 'module', 'type="module"' ],
			'nomodule' => [ 'nomodule', 'nomodule' ],
		];
	}

	/**
	 * @link https://github.com/mindkomm/theme-lib-script-loader-tags/issues/2
	 */
	public function test_replaces_existing_type_attribute(): void {
		$this->assertSame(
			'<script type="module" src="/app.js"></script>',
			add_script_tag_attributes( '<script type="text/javascript" src="/app.js"></script>', [ 'module' ] )
		);
	}

	public function test_does_not_add_attributes_twice(): void {
		$tag = add_script_tag_attributes( '<script src="/app.js"></script>', [ 'module', 'async' ] );

		$this->assertSame( $tag, add_script_tag_attributes( $tag, [ 'module', 'async' ] ) );
	}

	public function test_ignores_inline_scripts(): void {
		$before = '<script type="text/javascript">window.image = "<img src=x>";</script>';
		$after  = '<script>window.loaded = true;</script>';

		$this->assertSame(
			$before . '<script type="module" src="/app.js"></script>' . $after,
			add_script_tag_attributes( $before . '<script src="/app.js"></script>' . $after, [ 'module' ] )
		);
	}

	public function test_ignores_unknown_types(): void {
		$tag = '<script src="/app.js"></script>';

		$this->assertSame( $tag, add_script_tag_attributes( $tag, [] ) );
		$this->assertSame( $tag, add_script_tag_attributes( $tag, [ 'unknown' ] ) );
	}
}
