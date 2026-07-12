# Theme Blog

<!-- prettier-ignore-start -->

## What This Plugin Adds

Theme Blog is an **Available**, **No schema impact** Capell theme in the **Capell Themes** product group. It ships as `capell-app/theme-blog` and extends these surfaces: frontend.

Print-voice serif typography, generous measure, nothing shouting. For essayists and journals where the words are the design.

After install, admins can select the theme through the core theme management surface. Editors keep using normal Capell content workflows while the package controls public presentation.

Status details:

- Status: Available
- Tier: premium
- Bundle: themes
- Composer package: `capell-app/theme-blog`
- Namespace: `Capell\ThemeBlog`
- Theme key: `blog`

## Why It Matters

**For developers:** The package gives developers package-owned service providers, Actions, and Blade views instead of pushing this behaviour into core or application code.

**For teams:** Print-voice serif typography, generous measure, nothing shouting - for essayists and journals where the words are the design.

## Screens And Workflow

Screenshot contract: `docs/screenshots.json`.

![Blog Homepage](docs/screenshots/blog-homepage.png)

![Blog Directory](docs/screenshots/blog-directory.png)

- Blog Homepage (frontend, required).
- Blog Homepage - Tablet (frontend, optional).
- Blog Homepage - Mobile (frontend, optional).
- Blog Directory (frontend, required).
- Blog Directory - Tablet (frontend, optional).
- Blog Directory - Mobile (frontend, optional).
- Blog Detail Article (frontend, required).
- Blog Detail Article - Tablet (frontend, optional).
- Blog Detail Article - Mobile (frontend, optional).
- Blog Contact (frontend, required).
- Blog Contact - Tablet (frontend, optional).
- Blog Contact - Mobile (frontend, optional).
- Blog Empty State (frontend, required).
- Blog Empty State - Tablet (frontend, optional).
- Blog Empty State - Mobile (frontend, optional).
- Blog Page Not Found (frontend, required).
- Blog Page Not Found - Tablet (frontend, optional).
- Blog Page Not Found - Mobile (frontend, optional).
- Blog Call To Action (frontend, required).
- Blog Call To Action - Tablet (frontend, optional).
- Blog Call To Action - Mobile (frontend, optional).

## Technical Shape

- Service providers: `Capell\ThemeBlog\BlogThemeServiceProvider`.
- Actions: `InstallBlogThemeDemoAction`.
- Command signatures: `capell:theme-blog-demo`.
- Console command classes: `DemoCommand`.
- Manifest contributions: `admin-page: Capell\ThemeBlog\Manifest\ThemeManagementPageContribution`.
- Health checks: `Capell\ThemeBlog\Health\ThemeBlogHealthCheck`.
- Blade views: `packages/theme-blog/resources/views/page.blade.php`, `packages/theme-blog/resources/views/sections/author-profiles--bibliography.blade.php`, `packages/theme-blog/resources/views/sections/author-profiles.blade.php`, `packages/theme-blog/resources/views/sections/content-listing.blade.php`, `packages/theme-blog/resources/views/sections/contextual-glossary--compact.blade.php`, `packages/theme-blog/resources/views/sections/contextual-glossary.blade.php`, `packages/theme-blog/resources/views/sections/cta.blade.php`, `packages/theme-blog/resources/views/sections/editorial-statement.blade.php`, `packages/theme-blog/resources/views/sections/essay-index--marginalia.blade.php`, `packages/theme-blog/resources/views/sections/essay-index.blade.php`, `packages/theme-blog/resources/views/sections/features.blade.php`, `packages/theme-blog/resources/views/sections/hero.blade.php`, `and 12 more`.
- Cache tags: `theme-blog`.

## Data Model

This theme has no schema impact. It relies on core Capell site, page, locale, and theme records instead of declaring package-owned tables.

## Install Impact

- Admin navigation: contributes admin extension points through `capell.json`.
- Permissions: none declared in `capell.json`.
- Public routes: none detected in package route files.
- Database changes: no package migrations declared.
- Settings: no package settings declared.
- Queues or schedules: none detected in standard package paths.
- Cache tags: `theme-blog`.
- Commands: `capell:theme-blog-demo`.

## Common Pitfalls

- Keep public Blade and cached HTML free of authoring markers, model IDs, permissions, signed editor URLs, and lazy database queries.
- Keep `composer.json`, `composer.local.json`, `capell.json`, docs, screenshots, and tests aligned when the package surface changes.

## Troubleshooting

| Symptom | Likely cause | Check | Fix |
| --- | --- | --- | --- |
| Package surface is missing after install | Provider or manifest is not loaded | Confirm `capell.json`, package `composer.json`, and provider registration | Reinstall the package, refresh Composer autoload, and clear host caches |
| Background work does not run | Queue worker or scheduled command is not active | Check package jobs, commands, and host scheduler configuration | Start the queue or scheduler, then run the focused command or package test |
| Public output leaks unexpected state | Render data, cache variation, or authoring boundary has regressed | Check public Blade, cache tags, and public-output safety tests | Move data loading out of Blade and rerun the package public-output tests |

## Quick Start

1. Install the package: `composer require capell-app/theme-blog`.
2. Run the required setup: `php artisan capell:theme-blog-demo`.
3. Verify the package provider is registered and the related frontend, command, or extension point is active.

## Next Steps

- [Package docs](docs/README.md)
- [Overview](docs/overview.md)
- [Screenshot contract](docs/screenshots.json)
- [Marketplace assets](docs/assets/marketplace/)
- [Capell content language plan](../../docs/CONTENT_LANGUAGE_PLAN.md)
- [Capell documentation design system](../../docs/DESIGN_SYSTEM.md)
- [Capell and package ERD notes](../../docs/erd/capell-and-package-erds.md)
- Related packages: [Theme Foundation](../theme-foundation/README.md).
- Focused tests: `vendor/bin/pest packages/theme-blog/tests --configuration=phpunit.xml`.

<!-- prettier-ignore-end -->
