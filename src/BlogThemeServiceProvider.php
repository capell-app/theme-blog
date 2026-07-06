<?php

declare(strict_types=1);

namespace Capell\ThemeStudio\Blog;

use Capell\Core\Data\VendorAssetData;
use Capell\Core\Enums\FrontendRuntime;
use Capell\Core\Enums\VendorAssetEnum;
use Capell\Core\Facades\CapellCore;
use Capell\Core\ThemeStudio\Contracts\SectionRenderer;
use Capell\Core\ThemeStudio\Data\ThemeDefinitionData;
use Capell\Core\ThemeStudio\Data\ThemePresetData;
use Capell\Core\ThemeStudio\Rendering\ViewSectionRenderer;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\FoundationTheme\Rendering\ChromeSplitBladeThemeRenderer;
use Capell\FoundationTheme\Rendering\VariantViewSectionRenderer;
use Capell\FoundationTheme\Support\Editor\StandardThemeEditorSchema;
use Capell\ThemeStudio\Blog\Console\Commands\DemoCommand;
use Illuminate\Support\ServiceProvider;
use Override;

final class BlogThemeServiceProvider extends ServiceProvider
{
    public const string THEME_KEY = 'blog';

    public static string $packageName = 'capell-app/theme-blog';

    public static function definition(): ThemeDefinitionData
    {
        return new ThemeDefinitionData(
            key: self::THEME_KEY,
            name: 'Blog',
            description: 'Print-voice serif typography, generous measure, nothing shouting. For essayists and journals where the words are the design.',
            package: self::$packageName,
            previewImage: '/vendor/capell/themes/blog.jpg',
            tags: ['Editorial', 'Serif', 'Typography', 'Style', 'Print'],
            bestFit: ['Publications & journals', 'Writers & essayists', 'Design studios', 'Editorial brands', 'Any site wanting a print-grade serif voice'],
            includedSections: ['navigation', 'hero', 'essay-index', 'issue-archive', 'author-profiles', 'subscription-panel', 'editorial-statement', 'serialized-chapters', 'issue-contents', 'quote-context', 'contextual-glossary', 'scroll-position-menu', 'features', 'proof', 'content-listing', 'cta', 'footer'],
            presets: [
                new ThemePresetData(
                    key: self::THEME_KEY,
                    name: 'Blog',
                    description: 'Blog visual preset for Capell Theme Studio.',
                    previewImage: '/vendor/capell/themes/blog.jpg',
                    values: [
                        'primaryColor' => '#7c2d12',
                        'accentColor' => '#166534',
                        'neutralColor' => '#292524',
                        'surfaceColor' => '#faf8f4',
                        'foregroundColor' => '#1a1a1a',
                        'headingFont' => 'fraunces',
                        'bodyFont' => 'newsreader',
                        'spacing' => 'airy',
                        'alignment' => 'left',
                        'cardStyle' => 'flat',
                        'navigationStyle' => 'minimal',
                        'layoutPresentation' => 'editorial',
                        'motionIntensity' => 'subtle',
                        'mediaTreatment' => 'framed',
                        'radius' => 'none',
                        'headingScale' => 'dramatic',
                        'cardDensity' => 'comfortable',
                    ],
                ),
                new ThemePresetData(
                    key: 'midnight',
                    name: 'Midnight Edition',
                    description: 'A warm, inverted counterpart for late-night reading — cream ink on near-black with a warmed ember accent, keeping the serif, dramatic, airy, flat-card identity intact.',
                    previewImage: '/vendor/capell/themes/blog.jpg',
                    values: [
                        'primaryColor' => '#e6b17a',
                        'accentColor' => '#c2703d',
                        'neutralColor' => '#d9d2c7',
                        'surfaceColor' => '#141110',
                        'foregroundColor' => '#f3ede2',
                        'headingFont' => 'fraunces',
                        'bodyFont' => 'newsreader',
                        'spacing' => 'airy',
                        'alignment' => 'left',
                        'cardStyle' => 'flat',
                        'navigationStyle' => 'minimal',
                        'layoutPresentation' => 'editorial',
                        'motionIntensity' => 'subtle',
                        'mediaTreatment' => 'framed',
                        'radius' => 'none',
                        'headingScale' => 'dramatic',
                        'cardDensity' => 'comfortable',
                    ],
                ),
            ],
            assets: ['css' => 'vendor/capell/themes/blog.css'],
            runtime: FrontendRuntime::Blade,
            extends: 'default',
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
                'editor' => StandardThemeEditorSchema::definition(),
            ],
        );
    }

    #[Override]
    public function register(): void {}

    public function boot(ThemeRegistry $registry): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([DemoCommand::class]);
        }

        if (! CapellCore::isPackageInstalled(self::$packageName)) {
            return;
        }

        $this->loadTranslationsFrom(__DIR__ . '/../resources/lang', 'capell-theme-blog');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'capell-theme-blog');
        $this->registerVendorCssAssets();

        $sectionRenderers = $this->sectionRenderers();

        $registry->register(
            definition: self::definition(),
            themeRenderer: new ChromeSplitBladeThemeRenderer(
                themeKey: self::THEME_KEY,
                layoutView: 'capell-theme-blog::page',
                sectionRenderers: $sectionRenderers,
            ),
            sectionRenderers: array_values($sectionRenderers),
        );
    }

    private function registerVendorCssAssets(): void
    {
        CapellCore::registerVendorAsset(new VendorAssetData(
            type: VendorAssetEnum::TailwindImport,
            value: 'resources/css/theme-blog.css',
            packageName: self::$packageName,
            condition: 'theme-css:blog',
        ));
        CapellCore::registerVendorAsset(VendorAssetData::tailwindSource('resources/views/**/*.blade.php', self::$packageName));
    }

    /**
     * @return array<string, SectionRenderer>
     */
    private function sectionRenderers(): array
    {
        return [
            'navigation' => new ViewSectionRenderer(self::THEME_KEY, 'navigation', 'capell-theme-foundation::theme.chrome.navigation', failLoudly: true),
            'hero' => new ViewSectionRenderer(self::THEME_KEY, 'hero', 'capell-theme-blog::sections.hero', failLoudly: true),
            'essay-index' => new VariantViewSectionRenderer(
                themeKey: self::THEME_KEY,
                sectionKey: 'essay-index',
                baseView: 'capell-theme-blog::sections.essay-index',
                variantViews: ['marginalia' => 'capell-theme-blog::sections.essay-index--marginalia'],
                failLoudly: true,
            ),
            'issue-archive' => new ViewSectionRenderer(self::THEME_KEY, 'issue-archive', 'capell-theme-blog::sections.issue-archive', failLoudly: true),
            'author-profiles' => new VariantViewSectionRenderer(
                themeKey: self::THEME_KEY,
                sectionKey: 'author-profiles',
                baseView: 'capell-theme-blog::sections.author-profiles',
                variantViews: ['bibliography' => 'capell-theme-blog::sections.author-profiles--bibliography'],
                failLoudly: true,
            ),
            'subscription-panel' => new ViewSectionRenderer(self::THEME_KEY, 'subscription-panel', 'capell-theme-blog::sections.subscription-panel', failLoudly: true),
            'editorial-statement' => new ViewSectionRenderer(self::THEME_KEY, 'editorial-statement', 'capell-theme-blog::sections.editorial-statement', failLoudly: true),
            'serialized-chapters' => new VariantViewSectionRenderer(
                themeKey: self::THEME_KEY,
                sectionKey: 'serialized-chapters',
                baseView: 'capell-theme-blog::sections.serialized-chapters',
                variantViews: ['compact' => 'capell-theme-blog::sections.serialized-chapters--compact'],
                failLoudly: true,
            ),
            'issue-contents' => new VariantViewSectionRenderer(
                themeKey: self::THEME_KEY,
                sectionKey: 'issue-contents',
                baseView: 'capell-theme-blog::sections.issue-contents',
                variantViews: ['numbered' => 'capell-theme-blog::sections.issue-contents--numbered'],
                failLoudly: true,
            ),
            'quote-context' => new VariantViewSectionRenderer(
                themeKey: self::THEME_KEY,
                sectionKey: 'quote-context',
                baseView: 'capell-theme-blog::sections.quote-context',
                variantViews: ['medallion-left' => 'capell-theme-blog::sections.quote-context--medallion-left'],
                failLoudly: true,
            ),
            'contextual-glossary' => new VariantViewSectionRenderer(
                themeKey: self::THEME_KEY,
                sectionKey: 'contextual-glossary',
                baseView: 'capell-theme-blog::sections.contextual-glossary',
                variantViews: ['compact' => 'capell-theme-blog::sections.contextual-glossary--compact'],
                failLoudly: true,
            ),
            'scroll-position-menu' => new VariantViewSectionRenderer(
                themeKey: self::THEME_KEY,
                sectionKey: 'scroll-position-menu',
                baseView: 'capell-theme-blog::sections.scroll-position-menu',
                variantViews: ['left-rail' => 'capell-theme-blog::sections.scroll-position-menu--left-rail'],
                failLoudly: true,
            ),
            'features' => new ViewSectionRenderer(self::THEME_KEY, 'features', 'capell-theme-blog::sections.features', failLoudly: true),
            'proof' => new ViewSectionRenderer(self::THEME_KEY, 'proof', 'capell-theme-blog::sections.proof', failLoudly: true),
            'content-listing' => new ViewSectionRenderer(self::THEME_KEY, 'content-listing', 'capell-theme-blog::sections.content-listing', failLoudly: true),
            'cta' => new ViewSectionRenderer(self::THEME_KEY, 'cta', 'capell-theme-blog::sections.cta', failLoudly: true),
            'footer' => new ViewSectionRenderer(self::THEME_KEY, 'footer', 'capell-theme-foundation::theme.chrome.footer', failLoudly: true),
        ];
    }
}
