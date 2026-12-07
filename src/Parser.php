<?php

/**
 * This file is part of the Cop package.
 *
 * (c) Phalcon Team <team@phalconphp.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Phalcon\Cop;

/**
 * Phalcon\Cop\Parser
 *
 * @package Phalcon\Cop
 */
final class Parser
{
    /** @var array<int, string> */
    private array $flags = [];

    /** @var array<array-key, mixed> */
    private array $parsedCommands = [];

    /**
     * Get value from parsed parameters.
     *
     * @param string|int $key     The parameter's "key"
     * @param mixed      $default A default value in case the key is not set
     *
     * @return mixed
     */
    public function get(int|string $key, mixed $default = null): mixed
    {
        if (!$this->has($key)) {
            return $default;
        }

        return $this->parsedCommands[$key];
    }

    /**
     * Get boolean from parsed parameters.
     *
     * @param string $key     The parameter's "key"
     * @param bool   $default A default value in case the key is not set
     *
     * @return bool
     */
    public function getBoolean(string $key, bool $default = false): bool
    {
        if (!$this->has($key)) {
            return $default;
        }

        if (
            is_bool($this->parsedCommands[$key]) ||
            is_int($this->parsedCommands[$key])
        ) {
            return (bool)$this->parsedCommands[$key];
        }

        return match ($this->parsedCommands[$key]) {
            'y',
            'yes',
            'true',
            '1',
            'on' => true,
            'n',
            'no',
            'false',
            '0',
            'off' => false,
            default => $default,
        };
    }

    /**
     * @return array<array-key, mixed>
     */
    public function getParsedCommands(): array
    {
        return $this->parsedCommands;
    }

    /**
     * Get string from parsed parameters.
     *
     * An option with no value gives the default.
     *
     * @param string|int $key     The parameter's "key"
     * @param string     $default A default value in case the key is not set
     *                            or the option has no value
     *
     * @return string
     */
    public function getString(int|string $key, string $default = ''): string
    {
        $value = $this->get($key);

        return is_string($value) ? $value : $default;
    }

    /**
     * Check if parsed parameters has param.
     *
     * @param string|int $key The parameter's "key"
     *
     * @return bool
     */
    public function has(int|string $key): bool
    {
        return isset($this->parsedCommands[$key]);
    }

    /**
     * Parse console input.
     *
     * @param array<int, string> $argv  Arguments to parse. Defaults to empty array
     * @param array<int, string> $flags Names of the options that take no value,
     *                                  without dashes. Only for this call
     *
     * @return array<array-key, mixed>
     */
    public function parse(array $argv = [], array $flags = []): array
    {
        if (empty($argv)) {
            $argv = $this->getArgvFromServer();
        }

        array_shift($argv);
        $this->flags          = $flags;
        $this->parsedCommands = [];

        return $this->handleArguments($argv);
    }

    /**
     * Gets array of arguments passed from the input.
     *
     * @return array<int, string>
     */
    private function getArgvFromServer(): array
    {
        /** @var array<int, string> $argv */
        $argv = empty($_SERVER['argv']) ? [] : $_SERVER['argv'];

        return $argv;
    }

    /**
     * @param string $arg   The argument passed
     * @param int    $eqPos The position of where the equals sign is located
     *
     * @return array<string, string>
     */
    private function getParamWithEqual(string $arg, int $eqPos): array
    {
        $key = $this->stripSlashes(substr($arg, 0, $eqPos));

        return [$key => substr($arg, $eqPos + 1)];
    }

    /**
     * Handle received parameters
     *
     * @param array<int, string> $argv The array with the arguments passed in the CLI
     *
     * @return array<array-key, mixed>
     */
    private function handleArguments(array $argv): array
    {
        $count    = count($argv);
        $position = 0;
        while ($position < $count) {
            $argument = $argv[$position];
            $next     = $argv[$position + 1] ?? null;
            $value    = $next === null || str_starts_with($next, '-') ? null : $next;

            $position += match (true) {
                str_starts_with($argument, '--') => $this->handleLongOption($argument, $value),
                str_starts_with($argument, '-')  => $this->handleShortOptions($argument, $value),
                default                          => $this->handlePositional($argument),
            };
        }

        return $this->parsedCommands;
    }

    /**
     * Handle a long option: --foo, --foo value, --foo=bar
     *
     * @param string      $argument The option
     * @param string|null $value    The next argument, if it is not an option
     *
     * @return int The number of arguments used
     */
    private function handleLongOption(string $argument, ?string $value): int
    {
        if ($this->parseAndMergeCommandWithEqualSign($argument)) {// --foo=bar
            return 1;
        }

        $key = $this->stripSlashes($argument);
        if ($value !== null && !$this->isFlag($key)) {// --foo value
            $this->parsedCommands[$key] = $value;

            return 2;
        }

        $this->parsedCommands[$key] = $this->parsedCommands[$key] ?? true; // --foo

        return 1;
    }

    /**
     * Handle a positional argument
     *
     * @param string $argument The argument
     *
     * @return int The number of arguments used
     */
    private function handlePositional(string $argument): int
    {
        $this->parsedCommands[] = $argument;

        return 1;
    }

    /**
     * Handle short options: -k=value, -abc, -abc value
     *
     * A flag letter is true. The other letters take the value.
     *
     * @param string      $argument The options
     * @param string|null $value    The next argument, if it is not an option
     *
     * @return int The number of arguments used
     */
    private function handleShortOptions(string $argument, ?string $value): int
    {
        if ($this->parseAndMergeCommandWithEqualSign($argument)) {// -k=value
            return 1;
        }

        $letters    = str_split(substr($argument, 1));
        $takesValue = $value !== null && array_diff($letters, $this->flags) !== [];
        foreach ($letters as $letter) {
            $this->parsedCommands[$letter] = $takesValue && !$this->isFlag($letter) ? $value : true;
        }

        return $takesValue ? 2 : 1;
    }

    /**
     * Check if an option takes no value.
     *
     * @param string $key The option name, without dashes
     *
     * @return bool
     */
    private function isFlag(string $key): bool
    {
        return in_array($key, $this->flags, true);
    }

    /**
     * Parse command `foo=bar`
     *
     * @param string $command
     *
     * @return bool
     */
    private function parseAndMergeCommandWithEqualSign(string $command): bool
    {
        $eqPos = strpos($command, '=');

        if ($eqPos !== false) {
            $this->parsedCommands = array_merge(
                $this->parsedCommands,
                $this->getParamWithEqual($command, $eqPos)
            );

            return true;
        }

        return false;
    }

    /**
     * Delete dashes from param
     *
     * @param string $argument
     *
     * @return string
     */
    private function stripSlashes(string $argument): string
    {
        if (!str_starts_with($argument, '-')) {
            return $argument;
        }

        $argument = substr($argument, 1);

        return $this->stripSlashes($argument);
    }
}
