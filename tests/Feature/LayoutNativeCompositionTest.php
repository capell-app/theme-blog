<?php

declare(strict_types=1);

use Capell\LayoutBuilder\Models\Widget;
use Illuminate\Support\Facades\View;

beforeEach(function (): void {
    $packagePath = dirname(__DIR__, 2);

    View::addNamespace('capell-theme-blog', $packagePath . '/resources/views');
    app('translator')->addNamespace('capell-theme-blog', $packagePath . '/resources/lang');
});

it('keeps standalone layout widgets inside the blog token scope', function (): void {
    $widget = Mockery::mock(Widget::class)->makePartial();
    $widget->shouldReceive('getAttribute')
        ->once()
        ->with('meta')
        ->andReturn([
            'type' => 'hero',
            'heading' => 'Scoped publication hero',
        ]);

    $html = view('capell-theme-blog::widget.section', ['widget' => $widget])->render();

    expect($html)
        ->toContain('class="eser-shell contents"')
        ->toContain('Scoped publication hero');
});

it('renders a complete publication masthead and footer', function (): void {
    $navigation = view('capell-theme-blog::sections.navigation', [
        'section' => [
            'brandName' => 'The Quire Review',
            'homeUrl' => '/theme-blog',
            'items' => [
                ['label' => 'Essays', 'url' => '/theme-blog-directory'],
            ],
            'ctaLabel' => 'Subscribe',
            'ctaUrl' => '/theme-blog-cta',
        ],
    ])->render();

    $footer = view('capell-theme-blog::sections.footer', [
        'section' => [
            'brandName' => 'The Quire Review',
            'summary' => 'Quarterly long-form essays.',
            'columns' => [
                [
                    'heading' => 'Contact',
                    'links' => [
                        ['label' => 'Pitch an essay', 'url' => 'mailto:editors@quire.example'],
                    ],
                ],
            ],
        ],
    ])->render();

    expect($navigation)
        ->toContain('<header')
        ->toContain('aria-label="Publication"')
        ->toContain('href="/theme-blog-directory"')
        ->toContain('href="/theme-blog-cta"')
        ->and($footer)
        ->toContain('<footer')
        ->toContain('Quarterly long-form essays.')
        ->toContain('href="mailto:editors@quire.example"');
});

it('lets a long address in the footer go onto the next line', function (): void {
    $footer = view('capell-theme-blog::sections.footer', [
        'section' => ['columns' => [['heading' => 'Contact', 'links' => [['label' => 'editors@thequirereview.example', 'url' => 'mailto:editors@thequirereview.example']]]]],
    ])->render();

    // Catches: on a phone the address ran into the column beside it.
    expect($footer)->toContain('>editors@<wbr>thequirereview.<wbr>example</span')
        ->toContain('href="mailto:editors@thequirereview.example"');
});
