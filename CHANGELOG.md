# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

- `Added` for new features.
- `Changed` for changes in existing functionality.
- `Deprecated` for soon-to-be removed features.
- `Removed` for now removed features.
- `Fixed` for any bug fixes.
- `Security` in case of vulnerabilities

## [2.4.0] - 2026.12.08

### Added

- Added PHPUnit tests, PHPStan analysis and a GitHub Actions workflow.
- Tested up to PHP v8.5.

### Changed

- `kebabCase` and `snakeCase` replace accented Latin letters with their ASCII equivalents 
  (such as `é` with `e` and `ß` with `ss`) instead of a hyphen or underscore. Output for ASCII strings is unchanged.
- `isValidUuid` accepts UUID versions 6 and 8, so it returns `true` 
  for valid v6 and v8 UUIDs which previously returned `false`.
- `hasComplexity` counts lengths and special characters in characters instead of bytes for valid UTF-8 strings,
so multibyte strings may give a different result than before. For example, `😀` was counted as 4 characters
and 4 special characters, and is now counted as 1 of each. Invalid UTF-8 strings are still counted in bytes.
- `uuid7` starts each millisecond's sequence in the lower half of its range, and no longer waits for the clock to 
catch up after it moves backwards.
- Performance improvements in the `kebabCase`, `snakeCase`, `random` and `uuid7` methods.

### Removed

- Removed the `ext-iconv` requirement.

### Fixed

- Fixed `isValidUuid` returning `true` for a UUID followed by a newline. It now returns `false`.
- Fixed documented default of the `snakeCase` `$lowercase` parameter.
- Fixed "depreciated" typos.

## [2.3.3] - 2026.07.18

### Changed

- Performance improvements in `uuid4` and `binToUuid` methods.

### Fixed

- Fixed bug where UUIDv7's were incrementing the timestamp by 1ms.
- Fixed bug where `isValidUuid` was returning false for valid UUIDv7's.

## [2.3.2] - 2026.07.03

### Changed

- Updated the `kebabCase` function to replace single quotes `'` with blank space instead of a hyphen `-`.

## [2.3.1]- 2026.01.14

### Fixed

- Fixed bug where numeric types were returning incorrect length in the `random` method.

## [2.3.0]- 2025.12.18

### Added

- Added `isValidUuid`, `binToUuid` and `uuidToBin` methods.

## [2.2.1]- 2024.12.23

### Added

- Tested up to PHP v8.4.
- Updated GitHub issue templates.

## [2.2.0] - 2024.12.06

### Added

- Added `uid` and `hasComplexity` methods.

### Changed

- Expanded functionality of `random` function.
- Deprecated methods which have been replaced with native PHP 8 functions.

## [2.1.0] - 2024.10.01

### Added

- Added `uuid4` and `uuid7` methods.

### Deprecated

- Deprecated `uuid` method in favor of `uuid4` and `uuid7`.

## [2.0.0] - 2023.01.26

### Added

- Added support for PHP 8.

## [1.2.0] - 2021.01.29

### Added

- Added `hasSpace` method.

### Changed

- Modified the `random` method.

## [1.1.0] - 2020.12.30

### Added

- Added `random` and `uuid` methods.

## [1.0.0] - 2020.07.27

### Added

- Initial release.