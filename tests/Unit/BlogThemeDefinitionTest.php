<?php

declare(strict_types=1);

use Capell\ThemeStudio\Blog\BlogThemeServiceProvider;
use Capell\ThemeStudio\Blog\Health\ThemeBlogHealthCheck;

it('defines the blog renderer contract', function (): void {
    $definition = BlogThemeServiceProvider::definition();

    expect($definition->package)->toBe('capell-app/theme-blog')
        ->and($definition->key)->toBe(BlogThemeServiceProvider::THEME_KEY)
        ->and($definition->name)->toBe('Blog')
        ->and($definition->includedSections)->toContain('navigation', 'hero', 'features', 'proof', 'content-listing', 'cta', 'footer')
        ->and($definition->presets)->toHaveCount(2)
        ->and($definition->presets[0]->key)->toBe('blog')
        ->and($definition->runtime->value)->toBe('blade')
        ->and($definition->extends)->toBe('default')
        ->and(ThemeBlogHealthCheck::compatibleCapellApiVersion())->toBe('^4.0');
});
