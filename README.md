# Script Loader Tags

Helper functionality for enqueueing scripts in WordPress themes with the following `<script>` tag attributes:

- `async`
- `defer`
- `nomodule`
- `type="module"`

This package

- Adds a [`script_loader_tag`](https://developer.wordpress.org/reference/hooks/script_loader_tag/) filter to make it possible for you to set async and defer attributes through the name of the script that should be enqueued.
- Adds a `update_script_tag()` function so you can control how scripts are loaded, when you don’t have control over the name of the handle the script is using.

## Do you still need this package?

When this package was created, WordPress didn’t provide a way to enqueue scripts with these attributes. Newer versions do, so we recommend using the functions in WordPress core for new themes:

| This package | WordPress core | Since |
| --- | --- | --- |
| `\|defer`, `\|async` | [`strategy` argument](https://developer.wordpress.org/reference/functions/wp_enqueue_script/) of `wp_enqueue_script()` | 6.3 |
| `\|module` | [`wp_enqueue_script_module()`](https://developer.wordpress.org/reference/functions/wp_enqueue_script_module/) | 6.5 |
| `\|nomodule` | No direct equivalent, but possible with the [`wp_script_attributes`](https://developer.wordpress.org/reference/hooks/wp_script_attributes/) filter | 5.7 |
| `update_script_tag()` with `defer` or `async` | `wp_script_add_data( $handle, 'strategy', 'defer' )` | 6.3 |

```php
wp_enqueue_script( 'js-app', $src, [], null, [ 'strategy' => 'defer' ] );

wp_enqueue_script_module( 'js-app', $src );
```

The functions in WordPress core don’t behave exactly the same:

- The `strategy` is not guaranteed. To keep the execution order, WordPress falls back to a blocking script if the script has an inline script in the `after` position or if an enqueued script that depends on it isn’t delayed as well. This package always adds the attribute.
- Script modules can’t have classic scripts like `jquery` or `wp-i18n` as dependencies and don’t work with `wp_localize_script()` or `wp_add_inline_script()`. This package is still useful if you need these for a script with `type="module"`.

## Installation

This package requires PHP 8.3 and WordPress 6.2 or newer.

You can install the package with Composer:

```bash
composer require mindkomm/theme-lib-script-loader-tags
```

## Usage

### Use name suffixes

Append any of the following suffixes to the name of your script to automatically set the attribute:

- `|async` for an `async` attribute
- `|defer` for a `defer` attribute
- `|nomodule` for a `nomodule` attribute
- `|module` for `type="module"` attribute

```php
add_action( 'wp_enqueue_scripts', function() {
    // Load Picturefill asynchronously.
    wp_enqueue_script(
        'js-picturefill|async',
        get_theme_file_uri( 'build/js/picturefill.js' )
    );
} );
```

This will produce the following output:

```html
<script type="text/javascript" async src="build/js/picturefill.js"></script>
```

It’s also possible to chain more than one suffix.

```php
add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_script(
        'js-app|module|async',
        get_theme_file_uri( 'build/js/app.js' )
    );
} );
```

### Use a function

You can use the `update_script_tag()` function to set a filter that adds the attributes.

```php
add_action( 'wp_enqueue_scripts', function() {
    // Load Picturefill asynchronously.
    wp_enqueue_script(
        'js-picturefill',
        get_theme_file_uri( 'build/js/picturefill.js' )
    );

    update_script_tag( 'js-picturefill', 'async' );
} );
```

It‘s also possible to add more than one handle and/or attribute if you pass an array:

```php
// Multiple attributes.
update_script_tag( 'js-app', [ 'async', 'module' ] );

// Multiple handles.
update_script_tag( [ 'js-frontpage', 'js-app' ], 'async' );
```

This function is useful

- if you want to change the method of an existing script that you didn’t enqueue yourself.
- if you use `wp_register_script()`, where you shouldn’t add suffixes to the script handle.



## Tests

```bash
composer install
composer test
```

The tests run in a separate WordPress installation with an SQLite database in the `tmp` folder. Use the `WP_VERSION` environment variable to test a different version of WordPress. Delete the `tmp` folder before you switch versions.

## Support

This is a library that we use at MIND to develop WordPress themes. You’re free to use it, but currently, we don’t provide any support. 
