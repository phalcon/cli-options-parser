# Changelog

All notable changes are documented here. The format is based on [Keep a Changelog][keep_a_changelog] and this project adheres to [Semantic Versioning][semantic_versioning].

## [3.0.0](https://github.com/phalcon/cli-options-parser/releases/tag/v3.0.0) (2026-12-07)

### Changed

- The minimum PHP version is 8.3.
- The test suite uses PHPUnit 12.
- `Phalcon\Cop\Parser` is `final`. The helper methods `getArgvFromServer()`, `getParamWithEqual()`, `handleArguments()`, `parseAndMergeCommandWithEqualSign()` and `stripSlashes()` are `private`. [#58](https://github.com/phalcon/cli-options-parser/issues/58)

### Added

- `Phalcon\Cop\Parser::parse()` has a second parameter, `$flags`: the names of the options that take no value. A flag is `true`, and the next token becomes a positional argument. For example, `parse(['app', '--dev', 'build'], ['dev'])` gives `['dev' => true, 0 => 'build']`. [#60](https://github.com/phalcon/cli-options-parser/issues/60)
- `Phalcon\Cop\Parser::getString(int|string $key, string $default = ''): string` returns a value as a string. A missing key, or an option with no value, gives `$default`. [#62](https://github.com/phalcon/cli-options-parser/issues/62)
- Mutation tests with Infection, at MSI 100%. [#58](https://github.com/phalcon/cli-options-parser/issues/58)

### Fixed

- An empty argument after an option (`--name ''` or `-n ''`) no longer gives the PHP warning `Uninitialized string offset 0`. The value is an empty string, as before. [#66](https://github.com/phalcon/cli-options-parser/issues/66)

### Upgrade Notes

- A class that extends `Phalcon\Cop\Parser` must use composition: create a `Parser` object and call its public methods. [#58](https://github.com/phalcon/cli-options-parser/issues/58)

## [2.0.0](https://github.com/phalcon/cli-options-parser/releases/tag/v2.0.0) (2023-11-24)

### Changed

- The minimum PHP version is 8.0.
- The code is tidied up, with PHP 8 types.

### Added

- CI with GitHub Actions. [#17](https://github.com/phalcon/cli-options-parser/issues/17)
- Code analysis with Codacy.
- Badges in the README.

### Removed

- The protected method `Parser::getCoalescingDefault()`.

## [1.3.0](https://github.com/phalcon/cli-options-parser/releases/tag/v1.3.0) (2021-08-03)

### Changed

- The minimum PHP version is 7.3.

### Added

- Support for PHP 8.0.

## [1.2.1](https://github.com/phalcon/cli-options-parser/releases/tag/v1.2.1) (2020-03-14)

### Changed

- The Composer archive excludes the development files. [#16](https://github.com/phalcon/cli-options-parser/pull/16)

### Fixed

- `has()` and `get()` document `$key` as a string or an integer, for positional arguments. [#18](https://github.com/phalcon/cli-options-parser/pull/18)

## [1.2.0](https://github.com/phalcon/cli-options-parser/releases/tag/v1.2.0) (2019-10-27)

### Changed

- The maximum PHP version is 7.4.
- The protected method `Parser::getCoalescingDefaul()` is renamed to `Parser::getCoalescingDefault()`.

### Added

- `Parser::has()` and `Parser::get()`. [#12](https://github.com/phalcon/cli-options-parser/pull/12)
- `Parser::getParsedCommands()`. [#13](https://github.com/phalcon/cli-options-parser/pull/13)

## [1.1.0](https://github.com/phalcon/cli-options-parser/releases/tag/v1.1.0) (2018-10-08)

### Changed

- The Phalcon extension is not required.
- An empty input does not throw an exception.

### Removed

- The class `Phalcon\Cop\Exception`.

## [1.0.0](https://github.com/phalcon/cli-options-parser/releases/tag/v1.0.0) (2018-04-18)

### Added

- The first release.

[keep_a_changelog]: https://keepachangelog.com/en/1.1.0/
[semantic_versioning]: https://semver.org/spec/v2.0.0.html
