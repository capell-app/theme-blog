<?php

declare(strict_types=1);

it('lets the corner-rounding setting reach the theme controls', function (): void {
    $css = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/css/theme-blog.css');

    expect(substr_count($css, 'border-radius: var(--theme-radius-value, 0.2rem);'))->toBeGreaterThanOrEqual(2)
        ->and($css)->not->toContain('border-radius: 0.2rem;');
});
