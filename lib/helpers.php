<?php

namespace Mind\ScriptLoaderTags;

/**
 * Adds attributes to the script tag that loads a file.
 *
 * Attributes that already exist are replaced instead of added a second time. Inline scripts that
 * WordPress prints together with the script tag are left untouched.
 *
 * @internal
 * @since 2.0.0
 *
 * @param string $tag   The HTML passed to the `script_loader_tag` filter.
 * @param array  $types What to add. Possible values: 'async', 'defer', 'module', 'nomodule'.
 *
 * @return string The updated HTML.
 */
function add_script_tag_attributes( string $tag, array $types ): string {
	$attributes = array_intersect_key( [
		'async'    => [ 'async', true ],
		'defer'    => [ 'defer', true ],
		'module'   => [ 'type', 'module' ],
		'nomodule' => [ 'nomodule', true ],
	], array_flip( $types ) );

	if ( empty( $attributes ) ) {
		return $tag;
	}

	$processor = new \WP_HTML_Tag_Processor( $tag );

	while ( $processor->next_tag( 'script' ) ) {
		// Skip inline scripts.
		if ( null === $processor->get_attribute( 'src' ) ) {
			continue;
		}

		foreach ( $attributes as [ $name, $value ] ) {
			$processor->set_attribute( $name, $value );
		}
	}

	return $processor->get_updated_html();
}
