<?php

/**
 * Updates a script tag.
 *
 * @since 1.2.0
 *
 * @param array|string $handle
 * @param array|string $add What to add. Can be a single string or an array of strings. Possible
 *                          values: 'async', 'defer', 'module', 'nomodule'.
 */
function update_script_tag( string|array $handle = [], string|array $add = [] ): void {
	// Make sure we have arrays.
	$handle = (array) $handle;
	$add    = (array) $add;

	$filter = function( $tag, $current_handle ) use ( $handle, $add ) {
		// Bailout if the handle does not apply.
		if ( ! in_array( $current_handle, $handle, true ) ) {
			return $tag;
		}

		return Mind\ScriptLoaderTags\add_script_tag_attributes( (string) $tag, $add );
	};

	add_filter( 'script_loader_tag', $filter, 10, 2 );
}

/**
 * Loads a script tag with the defer or async attribute.
 *
 * You don’t have to use this if your script is added in the footer.
 *
 * @param string|array $handle The handle or array of handles to apply the changes for.
 * @param string       $method The method to use. Should be `defer` or `async`. Default `defer`.
 */
function script_loader_tag_method( string|array $handle = [], string $method = 'defer' ): void {
	update_script_tag( $handle, $method );
}
