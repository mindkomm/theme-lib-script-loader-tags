<?php

/**
 * Filter script tags for async or defer attributes.
 *
 * Append '|async' or/and '|defer' to your script handle to add the appropriate tags to the script tag.
 * This is inspired by: https://matthewhorne.me/defer-async-wordpress-scripts/.
 *
 * @since 1.0.0
 */
add_filter( 'script_loader_tag', function( $tag, $handle, $src ) {
	$pipes = [
		'|async'    => 'async',
		'|defer'    => 'defer',
		'|module'   => 'module',
		'|nomodule' => 'nomodule',
	];

	$tag   = (string) $tag;
	$types = [];

	foreach ( $pipes as $pipe => $type ) {
		if ( str_contains( $handle, $pipe ) ) {
			$tag     = str_replace( $pipe, '', $tag );
			$types[] = $type;
		}
	}

	return Mind\ScriptLoaderTags\add_script_tag_attributes( $tag, $types );
}, 10, 3 );
