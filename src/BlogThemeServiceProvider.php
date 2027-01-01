<?php

declare(strict_types=1);

namespace Capell\ThemeBlog;

use Capell\Core\Data\RenderableDefinitionData;
use Capell\Core\Enums\FrontendRuntime;
use Capell\Core\Support\Renderables\RenderableRegistry;
use Capell\Core\ThemeStudio\Data\ThemeDefinitionData;
use Capell\Core\ThemeStudio\Data\ThemePresetData;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\FoundationTheme\Support\Assets\PackagedThemeStylesheet;
use Capell\FoundationTheme\Support\Editor\StandardThemeEditorSchema;
use Capell\FoundationTheme\Support\Providers\AbstractThemeServiceProvider;
use Capell\FoundationTheme\Support\Providers\RegistersLayoutNativeThemeDefaults;
use Capell\FoundationTheme\Support\Providers\RegistersOptionalThemeSectionAvailability;
use Capell\FoundationTheme\Support\Providers\RegistersWidgetPickerCopy;
use Capell\LayoutBuilder\Contracts\Extenders\WidgetContentExtender;
use Capell\LayoutBuilder\Enums\WidgetGeneralFieldEnum;
use Capell\ThemeBlog\Filament\Extenders\BlogWidgetContentExtender;
use Capell\ThemeBlog\Providers\ConsoleServiceProvider;
use Capell\ThemeBlog\Support\PageStory;
use Capell\ThemeBlog\Support\UploadedPicture;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Support\Facades\View;
use Override;

final class BlogThemeServiceProvider extends AbstractThemeServiceProvider
{
    use RegistersLayoutNativeThemeDefaults;
    use RegistersOptionalThemeSectionAvailability;
    use RegistersWidgetPickerCopy;

    public const string THEME_KEY = 'blog';

    /** @var list<string> */
    private const array WIDGET_SECTIONS = [
        'navigation', 'hero', 'essay-index', 'issue-archive',
        'author-profiles', 'subscription-panel', 'editorial-statement', 'serialized-chapters',
        'issue-contents', 'quote-context', 'contextual-glossary', 'scroll-position-menu',
        'features', 'proof', 'content-listing', 'cta',
        'footer',
    ];

    /** The icon of each section in the Add widget window. */
    private const array WIDGET_ICONS = [
        'navigation' => 'heroicon-o-bars-3',
        'hero' => 'heroicon-o-photo',
        'essay-index' => 'heroicon-o-newspaper',
        'issue-archive' => 'heroicon-o-archive-box',
        'author-profiles' => 'heroicon-o-user-group',
        'subscription-panel' => 'heroicon-o-envelope',
        'editorial-statement' => 'heroicon-o-pencil-square',
        'serialized-chapters' => 'heroicon-o-book-open',
        'issue-contents' => 'heroicon-o-numbered-list',
        'quote-context' => 'heroicon-o-chat-bubble-bottom-center-text',
        'contextual-glossary' => 'heroicon-o-language',
        'scroll-position-menu' => 'heroicon-o-bookmark',
        'features' => 'heroicon-o-star',
        'proof' => 'heroicon-o-check-badge',
        'content-listing' => 'heroicon-o-list-bullet',
        'cta' => 'heroicon-o-cursor-arrow-rays',
        'footer' => 'heroicon-o-bars-3-bottom-left',
    ];

    public static string $packageName = 'capell-app/theme-blog';

    public static function definition(): ThemeDefinitionData
    {
        return new ThemeDefinitionData(
            key: self::THEME_KEY,
            name: 'Blog',
            description: 'For writers and magazines, with a lead story, the current issue and essays to read.',
            package: self::$packageName,
            previewImage: '/vendor/capell/themes/blog.webp',
            tags: ['Editorial', 'Serif', 'Typography', 'Style', 'Print'],
            bestFit: ['Publications & journals', 'Writers & essayists', 'Design studios', 'Editorial brands', 'Any site wanting a print-grade serif voice'],
            presets: [
                new ThemePresetData(
                    key: self::THEME_KEY,
                    name: 'Blog',
                    description: 'Green on white paper, with a soft serif for headings and a reading serif for text.',
                    previewImage: '/vendor/capell/themes/blog.webp',
                    values: [
                        'primaryColor' => '#0e5a4f',
                        'accentColor' => '#0e5a4f',
                        'neutralColor' => '#565e6b',
                        'surfaceColor' => '#ffffff',
                        'foregroundColor' => '#1c2430',
                        'headingFont' => 'fraunces',
                        'bodyFont' => 'newsreader',
                        'spacing' => 'balanced',
                        'alignment' => 'left',
                        'cardStyle' => 'flat',
                        'navigationStyle' => 'minimal',
                        'layoutPresentation' => 'editorial',
                        'motionIntensity' => 'subtle',
                        'mediaTreatment' => 'framed',
                        'radius' => 'none',
                        'headingScale' => 'expressive',
                        'cardDensity' => 'comfortable',
                        'readingMeasure' => 'classic',
                    ],
                ),
                new ThemePresetData(
                    key: 'midnight',
                    name: 'Midnight Edition',
                    description: 'Cream ink on near-black with an ember accent, for late-night reading.',
                    previewImage: '/vendor/capell/themes/blog.webp',
                    values: [
                        'primaryColor' => '#e6b17a',
                        'accentColor' => '#c2703d',
                        'neutralColor' => '#d9d2c7',
                        'surfaceColor' => '#141110',
                        'foregroundColor' => '#f3ede2',
                        'spacing' => 'balanced',
                        'alignment' => 'left',
                        'cardStyle' => 'flat',
                        'navigationStyle' => 'minimal',
                        'layoutPresentation' => 'editorial',
                        'motionIntensity' => 'subtle',
                        'mediaTreatment' => 'framed',
                        'radius' => 'none',
                        'headingScale' => 'expressive',
                        'cardDensity' => 'comfortable',
                        'readingMeasure' => 'classic',
                    ],
                    typePairing: 'newsreader+source-serif',
                ),
            ],
            includedSections: ['navigation', 'hero', 'essay-index', 'issue-archive', 'author-profiles', 'subscription-panel', 'editorial-statement', 'serialized-chapters', 'issue-contents', 'quote-context', 'contextual-glossary', 'scroll-position-menu', 'features', 'proof', 'content-listing', 'cta', 'footer'],
            assets: ['css' => PackagedThemeStylesheet::publicPath(self::THEME_KEY)],
            runtime: FrontendRuntime::Blade,
            frontend: [
                'runtime' => ['uses_foundation_script' => true],
                // The site's own header and footer, drawn by Foundation, wear this theme's colours.
                'siteShell' => 'eser-shell',
                'sectionVariants' => [
                    'hero' => ['default', 'article', 'page'],
                    'content-listing' => ['default', 'grid'],
                    'essay-index' => ['default', 'marginalia'],
                    'author-profiles' => ['default', 'bibliography'],
                    'serialized-chapters' => ['default', 'compact'],
                    'issue-contents' => ['default', 'numbered'],
                    'quote-context' => ['default', 'medallion-left'],
                    'contextual-glossary' => ['default', 'compact'],
                    'scroll-position-menu' => ['default', 'left-rail'],
                ],
                'editor' => StandardThemeEditorSchema::withExtraTokens(
                    groups: ['identity' => ['readingMeasure']],
                    tokens: ['readingMeasure' => ['options' => ['intimate', 'classic', 'wide']]],
                    without: ['overlayTreatment'],
                ),
                // Blog paints with the accent alone.
                'colourUses' => ['primaryColor' => false],
            ],
            extends: 'default',
        );
    }

    #[Override]
    public function register(): void
    {
        parent::register();

        $this->app->register(ConsoleServiceProvider::class);
        $this->app->tag(BlogWidgetContentExtender::class, WidgetContentExtender::TAG);
    }

    #[Override]
    protected function bootTheme(ThemeRegistry $registry): void
    {
        $this->registerOptionalThemeSectionAvailability(
            viewName: 'capell-theme-blog::widget.section',
            packageBySection: ['subscription-panel' => 'capell-app/newsletter'],
        );

        // The menu marks the page being read, and an article opens on what its page already knows. A widget drawn as an
        // anonymous component carries a leading dot in its view name.
        View::composer(['capell-theme-blog::widget.section', 'capell-theme-blog::.widget.section'], static function (ViewContract $view): void {
            $view->with('pageStory', PageStory::current());
            $view->with('sectionMeta', UploadedPicture::inSection($view->getData()['widget'] ?? null));
        });

        $this->bootLayoutNativeThemeDefaults(
            registry: $registry,
            packageName: self::$packageName,
            translationNamespace: 'capell-theme-blog',
            translationsPath: __DIR__ . '/../resources/lang',
            viewNamespace: 'capell-theme-blog',
            viewsPath: __DIR__ . '/../resources/views',
            cssSource: 'resources/css/theme-blog.css',
            cssCondition: 'theme-css:blog',
            definition: self::definition(),
            registerThemeRenderables: function (): void {
                $this->registerThemeRenderables();
            },
        );

        // After the theme's translations are loaded, so the registry reads them even when it was resolved first.
        $this->registerWidgetPickerCopy(
            'capell-theme-blog',
            'Blog',
            array_combine(self::WIDGET_SECTIONS, array_map(static fn (string $section): string => "capell.widget.blog.{$section}", self::WIDGET_SECTIONS)),
            static fn (string $key, string $field): mixed => trans('capell-theme-blog::widget_picker.' . $key . '.' . $field),
            self::WIDGET_ICONS,
            ['capell.widget.blog.hero' => [WidgetGeneralFieldEnum::Picture]],
        );
    }

    /**
     * Register only Blog-owned component keys so another theme's output
     * cannot be changed by this provider's boot order.
     */
    private function registerThemeRenderables(): void
    {
        $registry = resolve(RenderableRegistry::class);

        foreach (self::WIDGET_SECTIONS as $section) {
            $registry->register(new RenderableDefinitionData(
                key: "capell.widget.blog.{$section}",
                type: 'layout-widget',
                blade: 'capell-theme-blog::widget.section',
            ));
        }
    }
}
