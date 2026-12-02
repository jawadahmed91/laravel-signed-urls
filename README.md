# Laravel Signed URLs

Create an expiring Laravel link for an article preview. The signature covers the target and query parameters. The example keeps the article's normal access policy in place.

## Run the example tests

~~~sh
composer install
composer test
~~~

## Add this to an existing Laravel project

1. Use Laravel 13 on PHP 8.3+ and an existing `Article` model. Set `APP_URL` to the canonical HTTPS origin and keep an application key in your environment. For a fresh development app with an empty key, run `php artisan key:generate`. Behind a reverse proxy, configure Laravel to trust the appropriate proxies so the generated and incoming URLs agree.
2. Copy `ArticlePreviewLink.php` to `app/Services/ArticlePreviewLink.php` and change its namespace to `App\Services`. Laravel already binds the routing URL generator interface.
3. In `routes/web.php`, import `App\Models\Article` and `Illuminate\Support\Facades\Gate`. Name the preview route exactly as below. Its policy should check access to the draft itself.

   ~~~php
   Route::get('/articles/{article}/preview', function (Article $article) {
       Gate::authorize('preview', $article);

       return response()->json(['title' => $article->title]);
   })->middleware(['auth', 'signed'])->name('articles.preview');
   ~~~

4. In the authenticated controller that issues links, authorize the preview and inject `App\Services\ArticlePreviewLink`. Issue the link with `$url = $links->issue($article->id, now()->addMinutes(10));`. Use the returned URL as generated, including the query string.
5. Sign in as an allowed user and open an issued link. Confirm that changing the article ID or adding a query parameter returns 403, and that the original link returns 403 after its expiration.
6. Copy `ArticlePreviewLinkTest.php` to `tests/Unit/ArticlePreviewLinkTest.php`, update the service import, and run `php artisan test --filter=ArticlePreviewLinkTest`. Add an app feature assertion for your actual article policy.

[Laravel signed URL documentation](https://laravel.com/docs/13.x/urls#signed-urls)
