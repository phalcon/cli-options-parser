<?php

declare(strict_types=1);

namespace Phalcon\Cop\Tests\Unit\Parser;

use Phalcon\Cop\Parser;
use PHPUnit\Framework\TestCase;

final class GetStringTest extends TestCase
{
    private Parser $parser;

    protected function setUp(): void
    {
        $this->parser = new Parser();
    }

    public function testReturnsDefaultWhenKeyMissing(): void
    {
        $this->parser->parse(['/usr/bin/phalcon', '--foo', 'bar']);

        $this->assertSame('', $this->parser->getString('missing'));
        $this->assertSame('app/migrations', $this->parser->getString('missing', 'app/migrations'));
    }

    public function testReturnsDefaultWhenOptionHasNoValue(): void
    {
        // "--migrations" with no value is stored as bool(true).
        $this->parser->parse(['/usr/bin/phalcon', '--migrations']);

        $this->assertSame('', $this->parser->getString('migrations'));
        $this->assertSame('app/migrations', $this->parser->getString('migrations', 'app/migrations'));
    }

    public function testReturnsEmptyStringValue(): void
    {
        $this->parser->parse(['/usr/bin/phalcon', '--name=']);

        $this->assertSame('', $this->parser->getString('name', 'default'));
    }

    public function testReturnsPositionalArgument(): void
    {
        $this->parser->parse(['/usr/bin/phalcon', 'build', '--dev']);

        $this->assertSame('build', $this->parser->getString(0));
    }

    public function testReturnsStringValue(): void
    {
        $this->parser->parse(['/usr/bin/phalcon', '--migrations', 'db/migrations']);

        $this->assertSame('db/migrations', $this->parser->getString('migrations', 'app/migrations'));
    }
}
