<?php

declare(strict_types=1);

namespace Capell\ThemeBlog;

use Capell\Core\Data\RenderableDefinitionData;
use Capell\Core\Enums\FrontendRuntime;
use Capell\Core\Support\Renderables\RenderableRegistry;
use Capell\Core\ThemeStudio\Data\ThemeDefinitionData;
use Capell\Core\ThemeStudio\Data\ThemePresetData;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\FoundationTheme\Support\Editor\StandardThemeEditorSchema;
use Capell\FoundationTheme\Support\Providers\AbstractThemeServiceProvider;
use Capell\FoundationTheme\Support\Providers\RegistersLayoutNativeThemeDefaults;
use Capell\FoundationTheme\Support\Providers\RegistersOptionalThemeSectionAvailability;
use Capell\ThemeBlog\Providers\ConsoleServiceProvider;
use Override;

final class BlogThemeServiceProvider extends AbstractThemeServiceProvider
{
    use RegistersLayoutNativeThemeDefaults;
    use RegistersOptionalThemeSectionAvailability;

    public const string THEME_KEY = 'blog';

    public static string $packageName = 'capell-app/theme-blog';

    public static function definition(): ThemeDefinitionData
    {
        return new ThemeDefinitionData(
            key: self::THEME_KEY,
            name: 'Blog',
            description: 'Print-voice serif typography, generous measure, nothing shouting. For essayists and journals where the words are the design.',
            package: self::$packageName,
            previewImage: '/vendor/capell/themes/blog.webp',
            tags: ['Editorial', 'Serif', 'Typography', 'Style', 'Print'],
            bestFit: ['Publications & journals', 'Writers & essayists', 'Design studios', 'Editorial brands', 'Any site wanting a print-grade serif voice'],
            presets: [
                new ThemePresetData(
                    key: self::THEME_KEY,
                    name: 'Blog',
                    description: 'Blog visual preset for Capell Theme Studio.',
                    previewImage: '/vendor/capell/themes/blog.webp',
                    values: [
                        'primaryColor' => '#7c2d12',
                        'accentColor' => '#166534',
                        'neutralColor' => '#292524',
                        'surfaceColor' => '#faf8f4',
                        'foregroundColor' => '#1a1a1a',
                        'headingFont' => 'playfair',
                        'bodyFont' => 'playfair',
                        'spacing' => 'airy',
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
                    description: 'A warm, inverted counterpart for late-night reading — cream ink on near-black with a warmed ember accent, keeping the serif, dramatic, airy, flat-card identity intact.',
                    previewImage: '/vendor/capell/themes/blog.webp',
                    values: [
                        'primaryColor' => '#e6b17a',
                        'accentColor' => '#c2703d',
                        'neutralColor' => '#d9d2c7',
                        'surfaceColor' => '#141110',
                        'foregroundColor' => '#f3ede2',
                        'headingFont' => 'playfair',
                        'bodyFont' => 'playfair',
                        'spacing' => 'airy',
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
            ],
            includedSections: ['navigation', 'hero', 'essay-index', 'issue-archive', 'author-profiles', 'subscription-panel', 'editorial-statement', 'serialized-chapters', 'issue-contents', 'quote-context', 'contextual-glossary', 'scroll-position-menu', 'features', 'proof', 'content-listing', 'cta', 'footer'],
            assets: ['css' => 'vendor/capell/themes/blog.css'],
            runtime: FrontendRuntime::Blade,
            frontend: [
                'sectionVariants' => [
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
                ),
            ],
            extends: 'default',
        );
    }

    #[Override]
    public function register(): void
    {
        parent::register();

        $this->app->register(ConsoleServiceProvider::class);
    }

    #[Override]
    protected function bootTheme(ThemeRegistry $registry): void
    {
        $this->registerOptionalThemeSectionAvailability(
            viewName: 'capell-theme-blog::widget.section',
            packageBySection: ['subscription-panel' => 'capell-app/newsletter'],
        );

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
    }

    /**
     * Register only Blog-owned component keys so another theme's output
     * cannot be changed by this provider's boot order.
     */
    private function registerThemeRenderables(): void
    {
        $views = [
            'navigation', 'hero', 'essay-index', 'issue-archive',
            'author-profiles', 'subscription-panel', 'editorial-statement', 'serialized-chapters',
            'issue-contents', 'quote-context', 'contextual-glossary', 'scroll-position-menu',
            'features', 'proof', 'content-listing', 'cta',
            'footer',
        ];

        $registry = resolve(RenderableRegistry::class);

        foreach ($views as $section) {
            $registry->register(new RenderableDefinitionData(
                key: "capell.widget.blog.{$section}",
                type: 'layout-widget',
                blade: 'capell-theme-blog::widget.section',
            ));
        }
    }
}
