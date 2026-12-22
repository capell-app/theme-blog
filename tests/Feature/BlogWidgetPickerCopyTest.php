<?php

declare(strict_types=1);

use Capell\Core\Facades\CapellCore;
use Capell\Core\Support\Renderables\RenderableRegistry;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\FoundationTheme\Providers\FoundationThemeServiceProvider;
use Capell\LayoutBuilder\Actions\ResolveWidgetPickerPreviewAction;
use Capell\LayoutBuilder\Data\WidgetPickerPreviewData;
use Capell\LayoutBuilder\Models\Widget;
use Capell\LayoutBuilder\Support\Creator\TypeCreator;
use Capell\ThemeBlog\BlogThemeServiceProvider;
use Illuminate\Support\Facades\Lang;

function blogPickerBoot(): void
{
    CapellCore::forcePackageInstalled(FoundationThemeServiceProvider::$packageName);
    CapellCore::forcePackageInstalled(BlogThemeServiceProvider::$packageName);
    Lang::addNamespace('capell-theme-blog', dirname(__DIR__, 2) . '/resources/lang');

    $provider = new BlogThemeServiceProvider(app());
    $provider->register();
    $provider->boot(resolve(ThemeRegistry::class));
}

function blogPickerDone(): void
{
    CapellCore::clearPackages();
    resolve(ThemeRegistry::class)->reset();
}

function blogPickerCard(string $component, string $storedName): WidgetPickerPreviewData
{
    $widget = new Widget(['key' => 'picker-check', 'name' => $storedName, 'component' => $component, 'status' => true]);
    $widget->setRelation('image', null);
    $widget->setRelation('blueprint', resolve(TypeCreator::class)->defaultWidgetType());

    return ResolveWidgetPickerPreviewAction::run($widget);
}

it('gives every Blog widget a plain name and description in the Add widget picker', function (): void {
    blogPickerBoot();
    $components = array_keys(resolve(RenderableRegistry::class)->allForType('layout-widget'));
    $components = array_values(array_filter($components, static fn (string $key): bool => str_starts_with($key, 'capell.widget.blog.')));

    $generic = __('capell-layout-builder::type.default_widget_description');

    expect($components)->not->toBeEmpty();

    foreach ($components as $component) {
        // Named as the demo content names it, e.g. "Blog Hero (home)".
        $card = blogPickerCard($component, 'Blog Some-section (home)');

        // Bug caught: Blog widgets showed the shared fallback text and an internal "Blog X (surface)" name.
        expect($card->description)->not->toBe('')
            ->and($card->description)->not->toBe($generic)
            ->and($card->description)->not->toContain('general-purpose')
            ->and($card->name)->not->toStartWith('Blog ')
            ->and($card->name)->toContain('(Home)');
    }

    blogPickerDone();
});

it('keeps the name an editor gave a Blog widget', function (): void {
    blogPickerBoot();
    $component = collect(resolve(RenderableRegistry::class)->allForType('layout-widget'))
        ->keys()
        ->first(static fn (string $key): bool => str_starts_with($key, 'capell.widget.blog.'), '');

    expect(blogPickerCard($component, 'Spring banner')->name)->toBe('Spring banner');

    blogPickerDone();
});
