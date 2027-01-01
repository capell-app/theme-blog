<?php

declare(strict_types=1);

use Capell\Admin\Filament\Components\Forms\ImageSourcePicker;
use Capell\Admin\Filament\Components\Forms\TranslationsRepeater;
use Capell\Core\Facades\CapellCore;
use Capell\Core\Models\Blueprint;
use Capell\Core\Models\Layout;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\FoundationTheme\Providers\FoundationThemeServiceProvider;
use Capell\LayoutBuilder\Livewire\Filament\LayoutBuilder;
use Capell\LayoutBuilder\Models\Widget;
use Capell\Tests\Support\Concerns\CreatesAdminUser;
use Capell\ThemeBlog\BlogThemeServiceProvider;
use Filament\Schemas\Schema;
use Livewire\Livewire;

uses(CreatesAdminUser::class);

beforeEach(function (): void {
    CapellCore::forcePackageInstalled(FoundationThemeServiceProvider::$packageName);
    CapellCore::forcePackageInstalled(BlogThemeServiceProvider::$packageName);
    $provider = new BlogThemeServiceProvider(app());
    $provider->register();
    $provider->boot(resolve(ThemeRegistry::class));
    test()->actingAsAdmin();
});

afterEach(function (): void {
    CapellCore::clearPackages();
    resolve(ThemeRegistry::class)->reset();
});

/**
 * @param  array<string, mixed>  $meta
 * @return array{picture: bool, words: bool, names: list<string>}
 */
function blogFormOffers(string $component, array $meta = []): array
{
    $widget = Widget::factory()->create([
        'key' => 'section',
        'blueprint_id' => Blueprint::factory()->create(['type' => 'widget'])->getKey(),
        'meta' => ['component' => $component, ...$meta],
    ]);
    $layout = Layout::factory()->create(['containers' => ['main' => ['widgets' => [['widget_key' => $widget->key, 'occurrence' => 1]]]]]);
    $editor = Livewire::test(LayoutBuilder::class, ['layoutId' => $layout->getKey()])->call('openInspectorWidget', 'main', 0)->instance();
    assert($editor instanceof LayoutBuilder);
    $form = $editor->getSchema('inspectorWidgetForm');
    assert($form instanceof Schema);
    $fields = $form->getFlatComponents(withHidden: true);

    return [
        'picture' => array_any($fields, static fn (mixed $field): bool => $field instanceof ImageSourcePicker),
        'words' => array_any($fields, static fn (mixed $field): bool => $field instanceof TranslationsRepeater),
        'names' => array_keys($form->getFlatFields()),
    ];
}

// Outcome: what the form of a section offers reaches the visitor.
it('offers a picture only where the section shows one, and never the words of other widgets', function (string $component): void {
    // Bug caught: a section took a heading, a text and a picture that its page never showed.
    $offers = blogFormOffers($component);

    expect($offers['picture'])->toBe($component === 'capell.widget.blog.hero')
        ->and($offers['words'])->toBeFalse();
})->with(['capell.widget.blog.navigation', 'capell.widget.blog.hero', 'capell.widget.blog.essay-index', 'capell.widget.blog.issue-archive', 'capell.widget.blog.author-profiles', 'capell.widget.blog.subscription-panel', 'capell.widget.blog.editorial-statement', 'capell.widget.blog.serialized-chapters', 'capell.widget.blog.issue-contents', 'capell.widget.blog.quote-context', 'capell.widget.blog.contextual-glossary', 'capell.widget.blog.scroll-position-menu', 'capell.widget.blog.features', 'capell.widget.blog.proof', 'capell.widget.blog.content-listing', 'capell.widget.blog.cta', 'capell.widget.blog.footer']);

it('draws the heading and the text it asks for', function (string $section): void {
    expect(blogFormOffers('capell.widget.blog.' . $section)['names'])->toContain('meta.heading', 'meta.summary');

    $rows = [['title' => 'Row', 'name' => 'Row', 'term' => 'Row', 'text' => 'Row', 'url' => '/row']];
    $view = 'capell-theme-blog::sections.' . $section;
    assert(view()->exists($view));
    $html = view()->make($view, ['section' => [
        'heading' => 'My heading', 'summary' => 'My short text', 'items' => $rows, 'terms' => $rows, 'chapters' => $rows,
    ]])->render();

    expect($html)->toContain('My heading')->toContain('My short text');
})->with(['essay-index', 'issue-archive', 'author-profiles', 'subscription-panel', 'editorial-statement', 'serialized-chapters', 'contextual-glossary', 'features', 'proof', 'content-listing', 'cta']);

it('draws the picture somebody chose for the hero', function (string $look): void {
    $widget = Widget::factory()->create(['meta' => [
        'type' => 'hero', 'variant' => $look, 'heading' => 'Slow reading', 'mediaUrl' => '/images/demo.jpg', 'mediaAlt' => 'Our shop',
        'image_source' => ['type' => 'url', 'url' => '/images/desk.jpg'],
    ]]);

    // Bug caught: the hero took a picture and went on showing the one of the design.
    expect(view('capell-theme-blog::widget.section', ['widget' => $widget])->render())
        ->toContain('/images/desk.jpg')->toContain('Our shop')->not->toContain('/images/demo.jpg');
})->with(['', 'article', 'page']);
