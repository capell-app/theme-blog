<?php

declare(strict_types=1);

use Capell\Core\Facades\CapellCore;
use Capell\Core\Models\Theme;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\FoundationTheme\Data\ThemeDemoInstallData;
use Capell\FoundationTheme\Support\Demo\ThemeDemoPageInstaller;
use Capell\Frontend\Facades\Frontend;
use Capell\Frontend\Support\State\FrontendState;
use Capell\LayoutBuilder\Models\Widget;
use Capell\Tests\Support\RenderedHtml;
use Capell\Tests\Support\UnfilledThemeSections;
use Capell\ThemeBlog\Actions\InstallBlogThemeDemoAction;
use Capell\ThemeBlog\BlogThemeServiceProvider;
use Capell\ThemeBlog\Support\Byline;
use Capell\ThemeBlog\Support\Demo\BlogDemoContent;
use Capell\ThemeBlog\Support\Demo\BlogDemoEssays;
use Capell\ThemeBlog\Support\PageStory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

/** @param  array<string, mixed>  $section */
function blogSection(string $view, array $section): string
{
    return UnfilledThemeSections::for(dirname(__DIR__, 2))->render($view, $section);
}

/**
 * The rules of the theme's stylesheet as pairs of selector and declarations.
 *
 * @return list<array{string, string}>
 */
function blogStyleRules(): array
{
    $css = (string) preg_replace('~/\*.*?\*/~s', '', (string) file_get_contents(dirname(__DIR__, 2) . '/resources/css/theme-blog.css'));
    preg_match_all('/([^{};]+)\{([^{}]*)\}/', $css, $rules, PREG_SET_ORDER);

    return array_map(static fn (array $rule): array => [(string) preg_replace('/\s+/', ' ', trim($rule[1])), $rule[2]], $rules);
}

beforeEach(function (): void {
    app('translator')->addNamespace('capell-theme-blog', dirname(__DIR__, 2) . '/resources/lang');
});

/** @return array<string, array{string, array<string, mixed>}> */
function blogSectionsMadeBefore(): array
{
    /** @var array<string, array<string, mixed>&array{type: string}> $stored */
    $stored = json_decode((string) file_get_contents(dirname(__DIR__) . '/Fixtures/sections-made-before.json'), true, flags: JSON_THROW_ON_ERROR);

    return array_map(static fn (array $section): array => [$section['type'], $section], $stored);
}

it('still shows every word, link and picture of a section made before the redesign', function (string $view, array $section): void {
    $html = html_entity_decode(blogSection($view, $section), ENT_QUOTES | ENT_HTML5);

    // The address and the note of the form come with the form, which the Newsletter package draws.
    unset($section['action'], $section['formNote']);

    array_walk_recursive($section, function (mixed $value, string|int $key) use ($html): void {
        if (is_string($value) && $value !== '' && ! in_array($key, ['type', 'style', 'variant'], true)) {
            expect($html)->toContain($value);
        }
    });
})->with(blogSectionsMadeBefore());

it('writes who wrote an article, when, for how long and about what', function (): void {
    $html = blogSection('hero--article', [
        'heading' => 'On benches',
        'author' => 'Ada Lund',
        'publishedAt' => '2026-11-02',
        'readingMinutes' => 7,
        'issue' => 'Issue 14',
        'topic' => 'Tools',
        'topicUrl' => '/topics/tools',
    ]);
    $document = new RenderedHtml($html);

    expect($html)->toContain('By Ada Lund')
        ->and($html)->toContain('7 minute read')
        ->and($html)->toContain('Issue 14')
        ->and($document->count('//time[@datetime="2026-11-02"]'))->toBe(1)
        ->and($document->count('//a[@href="/topics/tools"]'))->toBe(1);
});

it('leaves the byline out when nothing is known, and refuses an unsafe topic link', function (): void {
    expect(blogSection('hero--article', ['heading' => 'On benches']))->not->toContain('eser-byline')
        ->and(blogSection('hero--article', ['heading' => 'On benches', 'topic' => 'Tools', 'topicUrl' => 'javascript:alert(1)']))
        ->toContain('Tools')->not->toContain('javascript:')
        ->and(Byline::from(['author' => 'By Ada Lund'])->authorLine)->toBe('By Ada Lund')
        ->and(Byline::from(['publishedAt' => 'Spring 2026'])->date)->toBe('Spring 2026');
});

it('works out the reading time from the text of the page', function (): void {
    expect(PageStory::minutesFor(''))->toBe(0)
        ->and(PageStory::minutesFor('<p>' . str_repeat('word ', 40) . '</p>'))->toBe(1)
        ->and(PageStory::minutesFor('<p>' . str_repeat('word ', 1100) . '</p>'))->toBe(5);
});

it('marks the page being read in the menu, also where the name of the view starts with a dot', function (string $view): void {
    CapellCore::forcePackageInstalled('capell-app/theme-foundation');
    CapellCore::forcePackageInstalled(BlogThemeServiceProvider::$packageName);
    View::addNamespace('capell-theme-blog', dirname(__DIR__, 2) . '/resources/views');
    $provider = new BlogThemeServiceProvider(app());
    $provider->register();
    $provider->boot(resolve(ThemeRegistry::class));
    app()->instance('request', Request::create('/essays'));

    $widget = new Widget(['meta' => [
        'type' => 'navigation',
        'brandName' => 'Offcuts',
        'items' => [['label' => 'Essays', 'url' => '/essays'], ['label' => 'About', 'url' => '/about']],
    ]]);
    /** @var view-string $name */
    $name = $view;
    $document = new RenderedHtml(view($name, ['widget' => $widget])->render());

    expect($document->count('//a[@href="/essays"][@aria-current="page"]'))->toBeGreaterThan(0)
        ->and($document->count('//a[@href="/about"][@aria-current]'))->toBe(0);
})->with(['capell-theme-blog::widget.section', 'capell-theme-blog::.widget.section']);

it('sets the essays in three columns and keeps the ones that follow', function (): void {
    $items = array_map(static fn (int $number): array => ['title' => 'Essay ' . $number, 'url' => '/essay-' . $number], range(1, 7));
    $document = new RenderedHtml(blogSection('essay-index', ['heading' => 'In this issue', 'items' => $items]));

    expect($document->count('//*[contains(@class, "eser-stories-first")]//article'))->toBe(1)
        ->and($document->count('//*[contains(@class, "eser-stories-large")]//article'))->toBe(1)
        ->and($document->count('//*[contains(@class, "eser-stories-list")]//article'))->toBe(3)
        ->and($document->count('//*[contains(@class, "eser-stories-more")]//article'))->toBe(2);
});

it('shows the cover of an issue only when there is one', function (): void {
    $contents = ['heading' => 'In issue 14', 'items' => [['title' => 'On benches', 'author' => 'Ada Lund']]];

    expect(blogSection('issue-contents', [...$contents, 'image' => '/covers/14.webp', 'imageAlt' => 'A potter at the wheel']))
        ->toContain('src="/covers/14.webp"')->toContain('alt="A potter at the wheel"')
        // The other pictures of the front page stand on the paper, so the cover stands on the tint.
        ->toContain('eser-section-tint')
        ->and(blogSection('issue-contents', $contents))->not->toContain('<img')->not->toContain('<figure');
});

it('keeps the drop cap inside the lines it stands beside', function (): void {
    $css = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/css/theme-blog.css');
    preg_match('/::first-letter \{\s*color: var\(--eser-accent-text\);(.*?)\}/s', $css, $rule);
    preg_match('/font-size: ([\d.]+)em/', $rule[1] ?? '', $size);
    preg_match('/line-height: ([\d.]+)/', $rule[1] ?? '', $lineHeight);

    // Its box is at most three lines of 1.7 high, so that the fourth line runs underneath it.
    expect((float) ($size[1] ?? 99) * (float) ($lineHeight[1] ?? 99))->toBeLessThanOrEqual(3 * 1.7)
        ->and($rule[1] ?? '')->toContain('float: left');
});

it('crops or hides only the picture of the page itself, never one that an owner put in the text', function (): void {
    $rules = array_filter(blogStyleRules(), static fn (array $rule): bool => str_contains($rule[0], '.capell-standard-page-content')
        && preg_match('/\bimg\b[^+]*$/', $rule[0]) === 1
        && preg_match('/aspect-ratio|object-fit|display: none/', $rule[1]) === 1);

    expect($rules)->not->toBe([]);

    foreach ($rules as [$selector]) {
        expect($selector)->toEndWith('> img.object-cover:first-child');
    }
});

it('writes no words in the bare accent, nor in the paper colour on it', function (): void {
    foreach (blogStyleRules() as [$selector, $declarations]) {
        expect($declarations)->not->toMatch('/(?<![-\w])color: var\(--eser-accent\)/', $selector);
    }

    $buttons = array_values(array_filter(blogStyleRules(), static fn (array $rule): bool => $rule[0] === '.eser-shell :is(.eser-button, .eser-masthead-cta)'));

    expect($buttons[0][1] ?? '')->toContain('color: var(--eser-on-accent);');
});

it('sets a drop cap only on a paragraph that opens the article, and in no joined-up script', function (): void {
    $rules = array_filter(blogStyleRules(), static fn (array $rule): bool => str_contains($rule[0], '::first-letter') && str_contains($rule[1], 'float'));
    $selectors = array_column($rules, 0);

    expect($selectors)->not->toBe([]);

    foreach ($selectors as $selector) {
        expect($selector)->not->toContain('first-of-type')
            ->toContain('p:first-child')
            ->toContain(':not(:lang(ar), :lang(fa), :lang(ur))');
    }
});

it('names the writer once when an owner typed the "by" too', function (string $locale, string $typed, string $line, string $initials): void {
    app()->setLocale($locale);
    $byline = Byline::from(['author' => $typed]);

    expect($byline->authorLine)->toBe($line)->and($byline->initials)->toBe($initials);
})->with([
    'a name' => ['en', 'Ada Lund', 'By Ada Lund', 'AL'],
    'by and a name' => ['en', 'By Ada Lund', 'By Ada Lund', 'AL'],
    'another credit' => ['en', 'Translated by Ada Lund', 'Translated by Ada Lund', 'AL'],
    'a name in German' => ['de', 'Ada Lund', 'Von Ada Lund', 'AL'],
    'the German word and a name' => ['de', 'Von Ada Lund', 'Von Ada Lund', 'AL'],
    'a German name of nobility' => ['de', 'Ursula von der Ley', 'Von Ursula von der Ley', 'UL'],
    'a name that starts like the word' => ['en', 'Byron Lund', 'By Byron Lund', 'BL'],
]);

it('marks no link as the page being read on the not-found page', function (): void {
    app()->instance('request', Request::create('/'));

    expect(PageStory::current()->path)->toBe('/');

    Frontend::swap((new FrontendState)->markAsError());

    expect(PageStory::current()->path)->toBe('');
});

it('leaves the settings of the theme alone when the demo is installed', function (): void {
    $theme = Theme::factory()->create(['key' => BlogThemeServiceProvider::THEME_KEY, 'meta' => ['editor' => ['preset' => ['active' => 'midnight']]]]);
    app()->bind(ThemeDemoPageInstaller::class, static fn (): object => new class
    {
        public function handle(): int
        {
            return 3;
        }
    });

    expect(InstallBlogThemeDemoAction::run(new ThemeDemoInstallData([], [], 'https://example.test')))->toBe(3)
        ->and($theme->refresh()->meta)->toBe(['editor' => ['preset' => ['active' => 'midnight']]]);
});

it('gives every demo essay a full text, a writer and a page of its own', function (): void {
    $slugs = array_map(static fn (object $definition): string => $definition->slug, (new BlogDemoContent)->definitions('blog', 'Blog', 'https://example.test'));

    foreach (BlogDemoEssays::all() as $essay) {
        expect(str_word_count(strip_tags(BlogDemoEssays::html($essay))))->toBeGreaterThan(200)
            ->and($essay['author'])->not->toBe('')
            ->and($slugs)->toContain($essay['slug']);
    }
});

it('links the demo only to pages that it installs', function (): void {
    $definitions = (new BlogDemoContent)->definitions('blog', 'Blog', 'https://example.test');
    $slugs = array_map(static fn (object $definition): string => '/' . $definition->slug, $definitions);

    foreach ($definitions as $definition) {
        $widgets = json_encode($definition->widgets, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
        preg_match_all('~"(?:url|homeUrl|ctaUrl|topicUrl)":"(/[^"#]*)~', $widgets, $links);
        preg_match_all('~href=\\\\?"(/[^"#\\\\]*)~', $widgets . json_encode($definition->content, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES), $inText);

        expect(array_diff([...$links[1], ...$inText[1]], $slugs))->toBe([]);
    }
});

it('keeps the suggestions of an error page in line with its sections, off the edge of the window', function (): void {
    $rules = array_column(blogStyleRules(), 1, 0);

    expect($rules['.capell-error-page:has(.eser-shell)'] ?? '')->toContain('padding: 0')
        ->and($rules['.capell-error-page:has(.eser-shell) .capell-error-recovery'] ?? '')->toContain('padding-inline: var(--')->toContain('margin-inline: auto');
});
