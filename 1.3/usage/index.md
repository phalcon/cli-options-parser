---
title: "Usage"
description: "How to parse a command line, and the public methods of the parser."
version: "1.3"
---

> Documentation Index
> Fetch the complete documentation index at: https://cop.phalcon.io/llms.txt
> Use this file to discover all available pages before exploring further.

# Usage

> **Note**
>
> `has()`, `get()` and `getParsedCommands()` came in 1.2. In 1.0 and 1.1, the parser has `parse()` and `getBoolean()` only.

```php
use Phalcon\Cop\Parser;

$parser = new Parser();

// Parse params from the $argv
$params = $parser->parse($argv);

// Parse params from the $_SERVER['argv']
$params = $parser->parse();

// After parsing input, Parser provides a way to gets booleans:
$parser->getBoolean('foo');

// Get param `foo` or return TRUE as a default value
$parser->getBoolean('foo', true);
```

## Methods

- `get($key, $default = null)` (1.2 and later): the value of `$key` in the result of the last `parse()`, or `$default` when the result has no `$key`.
- `getBoolean(string $key, bool $default = false): bool`: the value of `$key` as a boolean. An option with no value gives `true`; `y`, `yes`, `true`, `1` and `on` give `true`; `n`, `no`, `false`, `0` and `off` give `false`. A missing key or another value gives `$default`.
- `getParsedCommands(): array` (1.2 and later): the result of the last `parse()`.
- `has($key): bool` (1.2 and later): `true` when the result of the last `parse()` has `$key`.
- `parse(array $argv = []): array`: parses `$argv` (`$_SERVER['argv']` when `$argv` is empty) without its first item, the script name, and returns the options and the arguments.

Source: https://cop.phalcon.io/1.3/usage/index.mdx
