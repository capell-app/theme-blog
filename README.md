# Theme Blog

<!-- prettier-ignore-start -->

## What This Plugin Adds

Theme Blog is an **Available**, **No schema impact** Capell theme in the **Capell Themes** product group. It ships as `capell-app/theme-blog` and extends these surfaces: frontend.

Theme Blog provides a reading-first Blade presentation with serif typography, publication page patterns, editorial sections, and a focused content measure.

Admins select Blog through theme management, preview it, and adjust shared theme settings. Public pages use its editorial presets and package-owned publication widgets.

Evidence: [`src/BlogThemeServiceProvider.php`](src/BlogThemeServiceProvider.php), [`src/Support/Demo/BlogDemoContent.php`](src/Support/Demo/BlogDemoContent.php), [`tests/Unit/BlogThemeDefinitionTest.php`](tests/Unit/BlogThemeDefinitionTest.php), [`capell.json`](capell.json), [`src/Manifest/ThemeManagementPageContribution.php`](src/Manifest/ThemeManagementPageContribution.php), [`docs/overview.admin.md`](docs/overview.admin.md).

Status details:

- Status: Available
- Tier: premium
- Bundle: themes
- Composer package: `capell-app/theme-blog`
- Namespace: `Capell\ThemeBlog`
- Theme key: `blog`

## Why It Matters

**For developers:** The provider extends the Foundation default theme and registers Blog definitions, presets, assets, and layout-widget renderables through shared registries.

**For teams:** Writers and publication teams get a consistent long-form reading layout while keeping text and images in normal Capell content records.

Evidence: [`src/BlogThemeServiceProvider.php`](src/BlogThemeServiceProvider.php), [`tests/Unit/BlogThemeDefinitionTest.php`](tests/Unit/BlogThemeDefinitionTest.php), [`tests/Unit/PublicOutputSafetyTest.php`](tests/Unit/PublicOutputSafetyTest.php), [`docs/overview.admin.md`](docs/overview.admin.md), [`src/Support/Demo/BlogDemoContent.php`](src/Support/Demo/BlogDemoContent.php).

## Screens And Workflow

Screenshot contract: `docs/screenshots.json`.

![Blog Homepage](docs/screenshots/blog-homepage.webp)

![Blog Directory](docs/screenshots/blog-directory.webp)

Desktop, tablet, and mobile variants remain defined in the screenshot contract; this list groups them by workflow.

- Blog Homepage (frontend, required evidence).
- Blog Directory (frontend, required evidence).
- Blog Detail Article (frontend, required evidence).
- Blog Contact (frontend, supplementary evidence).
- Blog Empty State (frontend, required evidence).
- Blog Page Not Found (frontend, required evidence).
- Blog Call To Action (frontend, required evidence).

## Works With

- [Newsletter](../newsletter/README.md): optional integration backed by the interop evidence map.

## Technical Shape

### Service providers

- `Capell\ThemeBlog\BlogThemeServiceProvider`

### Actions

- `InstallBlogThemeDemoAction`

### Command signatures

- `capell:theme-blog-demo`

### Console command classes

- `DemoCommand`

### Manifest contributions

- `admin-page: Capell\ThemeBlog\Manifest\ThemeManagementPageContribution`

### Health checks

- `Capell\ThemeBlog\Health\ThemeBlogHealthCheck`

### Blade views

- `packages/theme-blog/resources/views/page.blade.php`
- `packages/theme-blog/resources/views/sections/author-profiles--bibliography.blade.php`
- `packages/theme-blog/resources/views/sections/author-profiles.blade.php`
- `packages/theme-blog/resources/views/sections/content-listing.blade.php`
- `packages/theme-blog/resources/views/sections/contextual-glossary--compact.blade.php`
- `packages/theme-blog/resources/views/sections/contextual-glossary.blade.php`
- `packages/theme-blog/resources/views/sections/cta.blade.php`
- `packages/theme-blog/resources/views/sections/editorial-statement.blade.php`
- `packages/theme-blog/resources/views/sections/essay-index--marginalia.blade.php`
- `packages/theme-blog/resources/views/sections/essay-index.blade.php`
- `packages/theme-blog/resources/views/sections/features.blade.php`
- `packages/theme-blog/resources/views/sections/footer.blade.php`
- `packages/theme-blog/resources/views/sections/hero.blade.php`
- `packages/theme-blog/resources/views/sections/issue-archive.blade.php`
- `packages/theme-blog/resources/views/sections/issue-contents--numbered.blade.php`
- `packages/theme-blog/resources/views/sections/issue-contents.blade.php`
- `packages/theme-blog/resources/views/sections/navigation.blade.php`
- `packages/theme-blog/resources/views/sections/proof.blade.php`
- `packages/theme-blog/resources/views/sections/quote-context--medallion-left.blade.php`
- `packages/theme-blog/resources/views/sections/quote-context.blade.php`
- `packages/theme-blog/resources/views/sections/scroll-position-menu--left-rail.blade.php`
- `packages/theme-blog/resources/views/sections/scroll-position-menu.blade.php`
- `packages/theme-blog/resources/views/sections/serialized-chapters--compact.blade.php`
- `packages/theme-blog/resources/views/sections/serialized-chapters.blade.php`
- `packages/theme-blog/resources/views/sections/subscription-panel.blade.php`
- `packages/theme-blog/resources/views/widget/section.blade.php`

### Cache tags

- `theme-blog`


## Data Model

This theme has no schema impact. It relies on core Capell site, page, locale, and theme records instead of declaring package-owned tables.

## Install Impact

- Required packages: `capell-app/core`, `capell-app/theme-foundation`, `capell-app/frontend`.
- Admin navigation: declares `admin-page: ThemeManagementPageContribution`; each Filament page or resource controls its own navigation visibility.
- Admin/editor extensions: none declared.
- Permissions: no package permission declarations or Shield gates detected; host access rules still apply.
- Public routes: none declared.
- Database changes: no package migrations declared.
- Config: no package config files.
- Settings: no package settings declared.
- Queues or schedules: none declared.
- Cache tags: `theme-blog`.
- Commands: `capell:theme-blog-demo`.

## Common Pitfalls

- Keep required Capell packages on compatible v4 releases: `capell-app/core`, `capell-app/theme-foundation`, `capell-app/frontend`.
- Keep public Blade and cached HTML free of authoring markers, model IDs, permissions, signed editor URLs, and lazy database queries.
- Custom write integrations must preserve invalidation for `theme-blog` cache tags.

## Troubleshooting

| Symptom | Likely cause | Check | Fix |
| --- | --- | --- | --- |
| Package surface is missing after install | Provider or manifest is not loaded | Confirm `capell.json`, package `composer.json`, and provider registration | Reinstall the package, refresh Composer autoload, and clear host caches |
| Public output leaks unexpected state | Render data, cache variation, or authoring boundary has regressed | Check public Blade, cache tags, and public-output safety tests | Move data loading out of Blade and rerun the package public-output tests |

## Quick Start

1. Install the package: `composer require capell-app/theme-blog`.
2. See it working: run `php artisan capell:theme-blog-demo`.
3. Open `/theme-blog` and confirm the public output renders without admin state.

## Next Steps

- [Package docs](docs/README.md)
- [Overview](docs/overview.md)
- [Troubleshooting](#troubleshooting)
- [Screenshot contract](docs/screenshots.json)
- [Marketplace assets](docs/assets/marketplace/)
- [Capell content language plan](../../docs/CONTENT_LANGUAGE_PLAN.md)
- [Capell documentation design system](../../docs/DESIGN_SYSTEM.md)
- [Capell and package ERD notes](../../docs/erd/capell-and-package-erds.md)
- Related packages: [Theme Foundation](../theme-foundation/README.md), [Newsletter](../newsletter/README.md).
- Focused tests: `vendor/bin/pest packages/theme-blog/tests --configuration=phpunit.xml`.

<!-- prettier-ignore-end -->
