<?php

declare(strict_types=1);

use Capell\Core\Facades\CapellCore;
use Capell\Core\Models\Blueprint;
use Capell\Core\Models\Layout;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\FoundationTheme\Providers\FoundationThemeServiceProvider;
use Capell\LayoutBuilder\Livewire\Filament\LayoutBuilder;
use Capell\LayoutBuilder\Models\Widget;
use Capell\LayoutBuilder\Testing\WidgetFormRules;
use Capell\Tests\Support\Concerns\CreatesAdminUser;
use Capell\ThemeBlog\BlogThemeServiceProvider;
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

it('shows at most six fields of a section at first, and no name twice', function (string $component): void {
    $widget = Widget::factory()->create([
        'key' => 'section',
        'blueprint_id' => Blueprint::factory()->create(['type' => 'widget'])->getKey(),
        'meta' => ['component' => $component, 'heading' => 'Heading'],
    ]);
    $layout = Layout::factory()->create(['containers' => ['main' => ['widgets' => [['widget_key' => $widget->key, 'occurrence' => 1]]]]]);
    $editor = Livewire::test(LayoutBuilder::class, ['layoutId' => $layout->getKey()])->call('openInspectorWidget', 'main', 0);

    // Bug caught: a section with so many fields at once that nobody finds the words among them.
    expect(WidgetFormRules::broken($editor->instance()))->toBe([]);
})->with(['capell.widget.blog.hero', 'capell.widget.blog.issue-contents']);

it('shows a cover that is stored as an address as the picture', function (): void {
    $widget = Widget::factory()->create([
        'key' => 'section',
        'blueprint_id' => Blueprint::factory()->create(['type' => 'widget'])->getKey(),
        'meta' => ['component' => 'capell.widget.blog.issue-contents', 'heading' => 'Heading', 'image' => '/images/cover.jpg'],
    ]);
    $layout = Layout::factory()->create(['containers' => ['main' => ['widgets' => [['widget_key' => $widget->key, 'occurrence' => 1]]]]]);
    $editor = Livewire::test(LayoutBuilder::class, ['layoutId' => $layout->getKey()])->call('openInspectorWidget', 'main', 0);

    // Bug caught: the page showed the cover of an issue, and the panel an empty box with the cover's description folded away.
    expect($editor->html())->toMatch('~layout-builder-widget-picture-shown">\s*<img\s+src="/images/cover\.jpg"~');
});

it('takes a button that writes an email or rings a number, and refuses a script', function (string $component, string $address, bool $isTaken): void {
    $widget = Widget::factory()->create([
        'key' => 'section',
        'blueprint_id' => Blueprint::factory()->create(['type' => 'widget'])->getKey(),
        'meta' => ['component' => $component, 'heading' => 'Heading', 'actions' => [['label' => 'Write', 'url' => '/write']]],
    ]);
    $layout = Layout::factory()->create(['containers' => ['main' => ['widgets' => [['widget_key' => $widget->key, 'occurrence' => 1]]]]]);
    $editor = Livewire::test(LayoutBuilder::class, ['layoutId' => $layout->getKey()])->call('openInspectorWidget', 'main', 0);
    $rows = $editor->get('inspectorWidgetData.meta.actions');
    $field = 'inspectorWidgetData.meta.actions.' . array_key_first(is_array($rows) ? $rows : []) . '.url';
    $editor->set($field, $address)->call('saveInspectorWidget');

    // Bug caught: with one such button the whole block could not be saved any more.
    $isTaken ? $editor->assertHasNoErrors() : $editor->assertHasErrors([$field]);
    expect(data_get($widget->refresh()->meta, 'actions.0.url'))->toBe($isTaken ? $address : '/write');
})->with(['capell.widget.blog.hero', 'capell.widget.blog.cta'])->with([
    'email' => ['mailto:desk@example.test', true],
    'telephone' => ['tel:+4420700', true],
    'script' => ['javascript:alert(1)', false],
    'data' => ['data:text/html,x', false],
    'another host without a scheme' => ['//example.test', false],
]);
