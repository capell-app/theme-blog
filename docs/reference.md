# Theme Blog reference

<!-- prettier-ignore-start -->

Developer reference for `capell-app/theme-blog`. Start with the [README](../README.md) for what the extension does and how to install it.

## Package Details

Theme Blog is an **Available** Capell theme in the **Capell Themes** product group. It ships as `capell-app/theme-blog` and extends these surfaces: frontend.

- Status: Available
- Tier: free
- Bundle: themes
- Composer package: `capell-app/theme-blog`
- Namespace: `Capell\ThemeBlog`
- Theme key: `blog`

## Technical Shape

### Service providers

- `Capell\ThemeBlog\BlogThemeServiceProvider`
- `Capell\ThemeBlog\Providers\ConsoleServiceProvider`

### Filament classes

- `BlogWidgetContentExtender`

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
- `packages/theme-blog/resources/views/sections/content-listing--grid.blade.php`
- `packages/theme-blog/resources/views/sections/content-listing.blade.php`
- `packages/theme-blog/resources/views/sections/contextual-glossary--compact.blade.php`
- `packages/theme-blog/resources/views/sections/contextual-glossary.blade.php`
- `packages/theme-blog/resources/views/sections/cta.blade.php`
- `packages/theme-blog/resources/views/sections/editorial-statement.blade.php`
- `packages/theme-blog/resources/views/sections/essay-index--marginalia.blade.php`
- `packages/theme-blog/resources/views/sections/essay-index.blade.php`
- `packages/theme-blog/resources/views/sections/features.blade.php`
- `packages/theme-blog/resources/views/sections/footer.blade.php`
- `packages/theme-blog/resources/views/sections/hero--article.blade.php`
- `packages/theme-blog/resources/views/sections/hero--page.blade.php`
- `packages/theme-blog/resources/views/sections/hero.blade.php`
- `packages/theme-blog/resources/views/sections/issue-archive.blade.php`
- `packages/theme-blog/resources/views/sections/issue-contents--numbered.blade.php`
- `packages/theme-blog/resources/views/sections/issue-contents.blade.php`
- `packages/theme-blog/resources/views/sections/navigation.blade.php`
- `packages/theme-blog/resources/views/sections/partials/byline.blade.php`
- `packages/theme-blog/resources/views/sections/partials/head.blade.php`
- `packages/theme-blog/resources/views/sections/partials/story-title.blade.php`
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

<!-- prettier-ignore-end -->
