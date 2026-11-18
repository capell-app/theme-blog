<?php

declare(strict_types=1);

use Capell\FoundationTheme\Actions\ResolveNewsletterFormDataAction;
use Capell\FoundationTheme\View\Components\NewsletterForm;
use Illuminate\Contracts\Routing\UrlGenerator;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;

beforeEach(function (): void {
    $packagePath = dirname(__DIR__, 2);
    $packagesPath = dirname($packagePath);

    View::addNamespace('capell-theme-blog', $packagePath . '/resources/views');
    View::addNamespace('capell-theme-foundation', $packagesPath . '/theme-foundation/resources/views');
    app('translator')->addNamespace('capell-theme-blog', $packagePath . '/resources/lang');
    Blade::component(NewsletterForm::class, 'capell::newsletter-form');
});

it('renders a disabled recovery state when Newsletter is unavailable', function (): void {
    $routerWithoutNewsletter = new Router(app('events'), app());

    app()->instance(
        ResolveNewsletterFormDataAction::class,
        new ResolveNewsletterFormDataAction(
            router: $routerWithoutNewsletter,
            urlGenerator: app(UrlGenerator::class),
        ),
    );

    $html = view('capell-theme-blog::sections.subscription-panel', [
        'section' => [
            'heading' => 'Subscribe to the Review',
            'action' => '/subscribe',
            'formNote' => 'Your address is used only to deliver the Review.',
        ],
    ])->render();

    expect($html)
        ->toContain('data-newsletter-unavailable')
        ->toContain('role="note"')
        ->toContain('<fieldset')
        ->toContain('disabled')
        ->toContain('name="email"')
        ->toContain('autocomplete="email"')
        ->toContain('required')
        ->toContain('Your address is used only to deliver the Review.')
        ->not->toContain('<form')
        ->not->toContain('method="get"')
        ->not->toContain('action="/subscribe"');
});

it('posts through the Newsletter integration without exposing email in the URL', function (): void {
    if (! Route::has('capell-newsletter.subscribe')) {
        Route::post('/newsletter/subscribe', static fn (): string => 'subscribed')
            ->name('capell-newsletter.subscribe');
    }

    $html = view('capell-theme-blog::sections.subscription-panel', [
        'section' => [
            'heading' => 'Subscribe to the Review',
            'action' => '/subscribe',
            'formNote' => 'Your address is used only to deliver the Review.',
        ],
    ])->render();

    expect($html)
        ->toContain('data-newsletter-form')
        ->toContain('method="post"')
        ->toContain('action="' . route('capell-newsletter.subscribe', [], false) . '"')
        ->toContain('name="source"')
        ->toContain('value="blog_subscription"')
        ->toContain('aria-describedby="eser-subscribe-privacy"')
        ->not->toContain('method="get"');
});

it('declares Newsletter as an optional integration', function (): void {
    $contents = file_get_contents(dirname(__DIR__, 2) . '/capell.json');

    throw_unless(is_string($contents), RuntimeException::class, 'Unable to read the Theme Blog manifest.');

    $manifest = json_decode($contents, true, flags: JSON_THROW_ON_ERROR);

    throw_unless(is_array($manifest), RuntimeException::class, 'Theme Blog manifest must contain a JSON object.');

    expect(data_get($manifest, 'dependencies.supports'))
        ->toContain('capell-app/newsletter');
});
