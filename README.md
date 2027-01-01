# Theme Blog

<!-- prettier-ignore-start -->

This theme lays a site out like a printed magazine, for a writer or a small journal. The front page opens on a lead story with its picture, then sets the other essays in three columns. The everyday look has dark ink on white paper with deep green touches. The dark look puts cream text on a warm near-black page.

Around the essays you get the contents of an issue with its cover, back-issue lists and author profiles. A glossary shows the meaning of a term when a reader points at it. An article opens with its writer, date, reading time and topic, and a pull quote can stand large on a dark band. You can make the text column narrow, classic or wide.

You build pages from these sections in Layout Builder, the page builder, and add each new essay to a list by hand. A section left empty prints nothing. The subscription panel appears only when the Newsletter package is installed, and its email label and Subscribe button are fixed wording. On a device set to dark mode, either look shows pale text on blue-black with light green touches.

- **Price and availability:** Check current availability and price on the [Capell Marketplace listing](https://capell.app/marketplace/extensions/theme-blog).
- **Licence:** Published under MIT in `composer.json`.
- **Requires:** `PHP ^8.4`, `capell-app/core ^1.0.100`, `capell-app/theme-foundation ^1.0.67`, `capell-app/frontend ^1.0`, `capell-app/layout-builder ^1.0.68`.
- **Install:** `composer require capell-app/theme-blog`.

## Quick Start

1. Install the package: `composer require capell-app/theme-blog`.
2. See it working on a disposable site: run `php artisan capell:theme-blog-demo --sites="Theme demo"`. Choose a new site name so the demo never touches a customer site.
3. Run `php artisan list` and verify the package command signatures are registered.

## For Developers

The provider extends the Foundation default theme and registers Blog definitions, presets, assets, and layout-widget renderables through shared registries.

## Configure

- **Commands:** `php artisan capell:theme-blog-demo`.

## Limits And Pitfalls

- Install the required Capell packages at the versions in `composer.json`: `capell-app/core ^1.0.100`, `capell-app/theme-foundation ^1.0.67`, `capell-app/frontend ^1.0`, `capell-app/layout-builder ^1.0.68`.
- Keep public Blade and cached HTML free of authoring markers, model IDs, permissions, signed editor URLs, and lazy database queries.
- Custom write integrations must preserve invalidation for `theme-blog` cache tags.

## Screens And Workflow

![Blog Homepage](docs/screenshots/blog-homepage.webp)

![Blog Directory](docs/screenshots/blog-directory.webp)

- Blog Homepage (frontend).
- Blog Directory (frontend).
- Blog Detail Article (frontend).
- Blog Contact (frontend).
- Blog Empty State (frontend).
- Blog Page Not Found (frontend).
- Blog Call To Action (frontend).

## Works With

- [Newsletter](../newsletter/README.md): optional integration backed by the interop evidence map.

## Install Impact

- Required packages: `capell-app/core`, `capell-app/theme-foundation`, `capell-app/frontend`, `capell-app/layout-builder`.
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

## Troubleshooting

| Symptom | Likely cause | Check | Fix |
| --- | --- | --- | --- |
| Package surface is missing after install | Provider or manifest is not loaded | Confirm `capell.json`, package `composer.json`, and provider registration | Reinstall the package, refresh Composer autoload, and clear host caches |
| Public output leaks unexpected state | Render data, cache variation, or authoring boundary has regressed | Check public Blade, cache tags, and public-output safety tests | Move data loading out of Blade and rerun the package public-output tests |

## Upgrading

No manual steps between minor versions.

Read [CHANGELOG.md](CHANGELOG.md) before upgrading.

## Next Steps

- [Package docs](docs/README.md)
- [Overview](docs/overview.md)
- [Troubleshooting](#troubleshooting)
- [Developer reference](docs/reference.md)
- [Marketplace assets](docs/assets/marketplace/)
- [Capell content language plan](../../docs/CONTENT_LANGUAGE_PLAN.md)
- [Capell documentation design system](../../docs/DESIGN_SYSTEM.md)
- [Capell and package ERD notes](../../docs/erd/capell-and-package-erds.md)
- Related packages: [Foundation Theme](../theme-foundation/README.md), [Layout Builder](../layout-builder/README.md), [Newsletter](../newsletter/README.md).

<!-- prettier-ignore-end -->
