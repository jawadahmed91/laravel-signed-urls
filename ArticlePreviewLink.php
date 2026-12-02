<?php

declare(strict_types=1);

namespace LaravelExamples\SignedUrls;

use DateTimeInterface;
use Illuminate\Contracts\Routing\UrlGenerator;

final readonly class ArticlePreviewLink
{
    public function __construct(private UrlGenerator $urls)
    {
    }

    public function issue(int $articleId, DateTimeInterface $expiresAt): string
    {
        return $this->urls->temporarySignedRoute(
            'articles.preview',
            $expiresAt,
            ['article' => $articleId],
        );
    }
}
