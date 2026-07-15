<?php

declare(strict_types=1);

use Capell\Core\Facades\CapellCore;
use Capell\Core\Support\Renderables\RenderableRegistry;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\FoundationTheme\Support\Demo\ThemeDemoPageDefinition;
use Capell\ThemeBlog\BlogThemeServiceProvider;
use Capell\ThemeBlog\Health\ThemeBlogHealthCheck;
use Capell\ThemeBlog\Support\Demo\BlogDemoContent;

it('defines the blog layout-native contract', function (): void {
    $definition = BlogThemeServiceProvider::definition();

    expect($definition->package)->toBe('capell-app/theme-blog')
        ->and($definition->key)->toBe(BlogThemeServiceProvider::THEME_KEY)
        ->and($definition->name)->toBe('Blog')
        ->and($definition->includedSections)->toContain('navigation', 'hero', 'features', 'proof', 'content-listing', 'cta', 'footer')
        ->and($definition->presets)->toHaveCount(2)
        ->and($definition->presets[0]->key)->toBe('blog')
        ->and($definition->presets[0]->values['headingFont'])->toBe('playfair')
        ->and($definition->presets[0]->values['bodyFont'])->toBe('playfair')
        ->and($definition->runtime->value)->toBe('blade')
        ->and($definition->extends)->toBe('default')
        ->and(ThemeBlogHealthCheck::compatibleCapellApiVersion())->toBe('^1.0');
});

it('checks every live layout-native view without requiring inherited chrome', function (): void {
    $result = (new ThemeBlogHealthCheck)->requiredViewsCheck();

    expect($result->passed)->toBeTrue()
        ->and($result->message)->toBe('All required theme Blade views are present.');
});

it('boots definition-only and registers only blog-owned layout widget keys', function (): void {
    CapellCore::forcePackageInstalled(BlogThemeServiceProvider::$packageName);

    $themeRegistry = resolve(ThemeRegistry::class);
    $provider = new BlogThemeServiceProvider(app());
    $provider->register();
    $provider->boot($themeRegistry);

    expect($themeRegistry->has(BlogThemeServiceProvider::THEME_KEY))->toBeTrue()
        ->and($themeRegistry->has(BlogThemeServiceProvider::THEME_KEY))->toBeTrue()
        ->and(resolve(RenderableRegistry::class)->get('layout-widget', 'capell.widget.blog.hero')->blade)
        ->toBe('capell-theme-blog::widget.section');
});

it('seeds a scoped publication frame with portable page copy after the hero', function (): void {
    $definitions = (new BlogDemoContent)->definitions('blog', 'Blog', 'https://example.test');

    expect($definitions)->not->toBeEmpty();

    foreach ($definitions as $definition) {
        $mainContainer = $definition->containers['main'] ?? null;

        expect($mainContainer)->toBeArray()
            ->and(data_get($mainContainer, 'meta.html_class'))->toBe('eser-shell');

        throw_unless(is_array($mainContainer), RuntimeException::class, 'Blog demo main container must be an array.');

        $widgets = $mainContainer['widgets'] ?? null;

        expect($widgets)->toBeArray();

        throw_unless(is_array($widgets), RuntimeException::class, 'Blog demo widgets must be an array.');

        expect(data_get($widgets, '0.widget_key'))->toStartWith('blog-navigation-')
            ->and(data_get($widgets, '1.widget_key'))->toStartWith('blog-hero-')
            ->and($widgets[2] ?? null)->toBe([
                'widget_key' => 'page-content',
                'occurrence' => 1,
                'meta' => ['page_content' => ['content']],
            ]);

        foreach ($definition->bespokeWidgetComponentKeys() as $componentKey) {
            expect($componentKey)->toStartWith('capell.widget.blog.');
        }
    }
});

it('links the publication navigation to real demo journeys', function (): void {
    $homepage = (new BlogDemoContent)->definitions('blog', 'Blog', 'https://example.test')[0];
    $navigationItems = data_get($homepage->renderData, 'navigation.items');

    throw_unless(is_array($navigationItems), RuntimeException::class, 'Blog demo navigation items must be an array.');

    expect(collect($navigationItems)->pluck('url')->all())->toBe([
        '/theme-blog-directory',
        '/theme-blog-directory#issue-archive',
        '/theme-blog#author-profiles',
    ])->and(data_get($homepage->renderData, 'navigation.ctaUrl'))->toBe('/theme-blog-cta');
});

it('keeps demo proof free of invented publication metrics', function (): void {
    $visibleDemoContent = collect((new BlogDemoContent)->definitions('blog', 'Blog', 'https://example.test'))
        ->map(static fn (ThemeDemoPageDefinition $definition): string => json_encode($definition->renderData, JSON_THROW_ON_ERROR))
        ->implode(' ');

    expect($visibleDemoContent)
        ->not->toContain('41 issues')
        ->not->toContain('18,000 readers')
        ->not->toContain('93% renew')
        ->not->toContain('by the numbers');
});

it('pins the curated publication palette when the reader prefers dark mode', function (): void {
    $css = file_get_contents(dirname(__DIR__, 2) . '/resources/css/theme-blog.css');

    expect($css)->not->toBeFalse()
        ->and($css)->toContain('@media (prefers-color-scheme: dark)')
        ->and($css)->toContain('--eser-ink: oklch(90% 0.015 85);')
        ->and($css)->toContain('--eser-paper: oklch(16% 0.012 265);')
        ->and($css)->toContain('color-scheme: dark;');
});
