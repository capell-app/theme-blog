<?php

declare(strict_types=1);

use Capell\Core\Enums\PageTypeEnum;
use Capell\Core\Facades\CapellCore;
use Capell\Core\Support\Renderables\RenderableRegistry;
use Capell\Core\ThemeStudio\Actions\ResolveBrandProfileAction;
use Capell\Core\ThemeStudio\Assets\ThemeTokenRenderer;
use Capell\Core\ThemeStudio\Data\BrandProfileData;
use Capell\Core\ThemeStudio\Data\ThemeOverrideData;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\FoundationTheme\Support\Demo\ThemeDemoPageDefinition;
use Capell\LayoutBuilder\Models\Widget;
use Capell\Tests\Support\RenderedHtml;
use Capell\ThemeBlog\BlogThemeServiceProvider;
use Capell\ThemeBlog\Health\ThemeBlogHealthCheck;
use Capell\ThemeBlog\Support\Demo\BlogDemoContent;
use Illuminate\Support\Facades\View;

it('defines the blog layout-native contract', function (): void {
    $definition = BlogThemeServiceProvider::definition();

    expect($definition->package)->toBe('capell-app/theme-blog')
        ->and($definition->key)->toBe(BlogThemeServiceProvider::THEME_KEY)
        ->and($definition->name)->toBe('Blog')
        ->and($definition->includedSections)->toContain('navigation', 'hero', 'features', 'proof', 'content-listing', 'cta', 'footer')
        ->and($definition->presets)->toHaveCount(2)
        ->and($definition->presets[0]->key)->toBe('blog')
        ->and($definition->presets[0]->values['headingFont'])->toBe('fraunces')
        ->and($definition->presets[0]->values['bodyFont'])->toBe('newsreader')
        ->and($definition->runtime->value)->toBe('blade')
        ->and($definition->extends)->toBe('default')
        ->and(ThemeBlogHealthCheck::compatibleCapellApiVersion())->toBe('^1.0');
});

it('checks every live layout-native view without requiring inherited chrome', function (): void {
    $result = (new ThemeBlogHealthCheck)->requiredViewsCheck();

    expect($result->passed)->toBeTrue()
        ->and($result->message)->toBe('All required theme Blade views are present.');
});

it('renders editor copy through the registered blog widget handlers', function (): void {
    CapellCore::forcePackageInstalled('capell-app/theme-foundation');
    CapellCore::forcePackageInstalled(BlogThemeServiceProvider::$packageName);

    $themeRegistry = resolve(ThemeRegistry::class);
    $provider = new BlogThemeServiceProvider(app());
    $provider->register();
    $provider->boot($themeRegistry);

    expect($themeRegistry->has(BlogThemeServiceProvider::THEME_KEY))->toBeTrue();

    foreach (['hero'] as $type) {
        $entry = resolve(RenderableRegistry::class)->get('layout-widget', 'capell.widget.blog.' . $type);
        $widget = new Widget(['meta' => [
            'type' => $type,
            'heading' => 'An editor-owned section',
            'summary' => 'Visible copy from the registered widget.',
            'items' => [],
        ]]);
        $viewName = $entry->blade;
        throw_unless(is_string($viewName) && view()->exists($viewName), RuntimeException::class, 'Expected a renderable widget view.');
        $document = new RenderedHtml(view($viewName, ['widget' => $widget])->render());

        expect($document->count('//*[self::h1 or self::h2][normalize-space(.)="An editor-owned section"]'))->toBe(1)
            ->and($document->count('//p[normalize-space(.)="Visible copy from the registered widget."]'))->toBe(1);
    }
});

it('seeds a scoped publication frame that places the page copy once', function (): void {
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
            ->and(collect($widgets)->where('widget_key', 'page-content')->values()->all())->toBe($definition->type === PageTypeEnum::NotFound ? [] : [[
                'widget_key' => 'page-content',
                'occurrence' => 1,
                'meta' => ['page_content' => ['content']],
            ]]);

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
        '/theme-blog#features',
        '/theme-blog#author-profiles',
        '/theme-blog-contact',
    ])->and(data_get($homepage->renderData, 'navigation.ctaUrl'))->toBe('/theme-blog-cta');
});

it('renders dated blog posts with BlogPosting and Person JSON-LD', function (): void {
    View::addNamespace('capell-theme-blog', dirname(__DIR__, 2) . '/resources/views');
    $html = View::file(dirname(__DIR__, 2) . '/resources/views/sections/content-listing.blade.php', [
        'section' => ['items' => [['title' => 'A dated post', 'summary' => 'A summary.', 'url' => '/post', 'author' => 'Eleanor Vance', 'publishedAt' => '2026-06-03']]],
    ])->render();

    expect($html)
        ->toContain('datetime="2026-06-03"')
        ->toContain('"@type":"BlogPosting"')
        ->toContain('"@type":"Person"');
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

it('redefines the publication palette tokens when the reader prefers dark mode', function (): void {
    $css = file_get_contents(dirname(__DIR__, 2) . '/resources/css/theme-blog.css');

    expect($css)->not->toBeFalse()
        ->and($css)->toContain('@media (prefers-color-scheme: dark)')
        ->and($css)->toContain('--eser-ink:')
        ->and($css)->toContain('--eser-paper:')
        ->and($css)->toContain('color-scheme: dark;');
});

it('renders each blog identity choice and rejects unsupported choices', function (): void {
    $definition = BlogThemeServiceProvider::definition();
    $groups = $definition->frontendEditorGroups();
    $tokens = $definition->frontendEditorTokens();

    expect($groups['identity'])->toBe(['readingMeasure'])
        ->and($tokens['readingMeasure']['options'])->toBe(['intimate', 'classic', 'wide']);

    foreach ($definition->presets as $preset) {
        expect($preset->values['readingMeasure'] ?? null)->toBe('classic');
    }

    foreach ($tokens['readingMeasure']['options'] as $option) {
        $profile = ResolveBrandProfileAction::run(
            new BrandProfileData,
            $definition,
            new ThemeOverrideData(themeKey: $definition->key, values: ['readingMeasure' => $option]),
        );
        $rendered = (new ThemeTokenRenderer)->css($profile);
        preg_match('/--theme-reading-measure\s*:\s*([^;]+);/', $rendered, $declaration);

        expect($declaration[1] ?? null)->toBe($option);
    }

    $invalid = ResolveBrandProfileAction::run(
        new BrandProfileData,
        $definition,
        new ThemeOverrideData(themeKey: $definition->key, values: ['readingMeasure' => 'unsupported-choice']),
    );

    expect((new ThemeTokenRenderer)->css($invalid))->not->toContain('--theme-reading-measure');
});

it('consumes the blog identity options in the theme stylesheet', function (): void {
    $css = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/css/theme-blog.css');

    foreach (['intimate', 'classic', 'wide'] as $option) {
        $block = 'style(--theme-reading-measure: ' . $option . ')';

        if ($option === 'classic') {
            expect($css)->not->toContain($block);

            continue;
        }

        expect($css)->toContain($block);
    }
});
