<?php declare(strict_types=1);

namespace AnalyticsSnippetTest\Stdlib;

use AnalyticsSnippet\Stdlib\ExcludedPaths;
use PHPUnit\Framework\TestCase;

class ExcludedPathsTest extends TestCase
{
    /**
     * @dataProvider providerPaths
     */
    public function testMatch(string $path, bool $expected): void
    {
        $this->assertSame($expected, ExcludedPaths::match($path, [
            '/bot-challenge',
            '/api',
            '*/rss',
            '*/sitemap-*.xml',
        ]));
    }

    public function providerPaths(): array
    {
        return [
            'exact' => ['/bot-challenge', true],
            'prefix' => ['/api/items', true],
            'other prefix' => ['/api-local/items', false],
            'end' => ['/s/site/search/rss', true],
            'inside' => ['/s/site/rss/2', true],
            'star inside' => ['/s/site/sitemap-2.xml', true],
            'page' => ['/s/site/page/about', false],
            'root' => ['/', false],
        ];
    }

    public function testEmptyListMatchesNothing(): void
    {
        $this->assertFalse(ExcludedPaths::match('/bot-challenge', ['', '/', '*']));
    }
}
