---
title: "Changelog"
description: "The changes of each release of Phalcon Cop 3.0."
version: "3.0"
---

> Documentation Index
> Fetch the complete documentation index at: https://cop.phalcon.io/llms.txt
> Use this file to discover all available pages before exploring further.

# Changelog

The changes of each release that this documentation covers, newest first. The source is [`CHANGELOG.md`](https://github.com/phalcon/cli-options-parser/blob/master/CHANGELOG.md) of the repository.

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

[keep_a_changelog]: https://keepachangelog.com/en/1.1.0/
[semantic_versioning]: https://semver.org/spec/v2.0.0.html

Source: https://cop.phalcon.io/3.0/changelog/index.mdx
