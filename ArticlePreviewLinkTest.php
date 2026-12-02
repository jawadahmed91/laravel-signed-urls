<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Routing\RouteCollection;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\Carbon;
use LaravelExamples\SignedUrls\ArticlePreviewLink;
use PHPUnit\Framework\TestCase;

final class ArticlePreviewLinkTest extends TestCase
{
    private UrlGenerator $urls;

    protected function setUp(): void
    {
        Carbon::setTestNow('2026-01-01 12:00:00 UTC');
        $routes = new RouteCollection();
        $routes->add((new Route('GET', 'articles/{article}/preview', static fn () => 'ok'))->name('articles.preview'));
        $this->urls = new UrlGenerator($routes, Request::create('https://app.example.test'));
        $this->urls->setKeyResolver(static fn () => 'example-test-signing-key');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
    }

    public function test_it_signs_the_path_and_query_string(): void
    {
        $url = $this->issue();

        self::assertTrue($this->urls->hasValidSignature(Request::create($url)));
        self::assertFalse($this->urls->hasValidSignature(Request::create(str_replace('/7/', '/8/', $url))));
        self::assertFalse($this->urls->hasValidSignature(Request::create($url.'&extra=1')));
    }

    public function test_it_rejects_the_link_after_expiration(): void
    {
        $url = $this->issue();
        Carbon::setTestNow('2026-01-01 12:11:00 UTC');

        self::assertFalse($this->urls->hasValidSignature(Request::create($url)));
    }

    private function issue(): string
    {
        return (new ArticlePreviewLink($this->urls))->issue(7, Carbon::now()->addMinutes(10));
    }
}
