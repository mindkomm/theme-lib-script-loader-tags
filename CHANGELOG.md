# Script Loader Tags

## [2.0.0](https://github.com/mindkomm/theme-lib-script-loader-tags/compare/1.2.1...2.0.0) (2026-12-16)


### ⚠ BREAKING CHANGES

* The `--async` and `--defer` handle suffixes, deprecated since 1.2.0, are removed. Use `|async` and `|defer` instead.

### Bug Fixes

* Fix duplicate `type` attribute, require PHP 8.3 and remove deprecated suffixes ([#4](https://github.com/mindkomm/theme-lib-script-loader-tags/issues/4)) ([8c1b925](https://github.com/mindkomm/theme-lib-script-loader-tags/commit/8c1b9253e2a78cb56bbd90570775984cf19c3d4d))

## 1.2.1 - 2023-02-09

- Fixed a bug when multiple calls to `update_script_tag()` could cause attributes to be added multiple times.

## 1.2.0 - 2020-01-15

- Added possibility for `nomodule` and `type="module"` attributes.
- Updated usage to use pipes instead of `--suffix`. Use `|async` instead of `--async` and `|defer` instead of `--defer`. The old suffixes are still supported.
- Added new function `update_script_tag()` that can be used for all cases. The `script_loader_tag_method()` can still be used, but `update_script_tag()` is recommended.
- Updated README.

## 1.1.0 - 2018-05-24

- Added function `script_loader_tag_method()` to change how an already enqueued script is loaded.
