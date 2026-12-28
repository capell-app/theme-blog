<?php

declare(strict_types=1);

use Capell\Tests\Support\UnfilledThemeSections;

/*
 * A section an owner places but does not fill must not publish invented demo
 * content or link to demo pages. Demo content lives only in the demo seed.
 */
$unfilled = UnfilledThemeSections::for(dirname(__DIR__, 2));

it('publishes only allowed output when the section is unfilled', function (string $view) use ($unfilled): void {
    $unfilled->assertUnfilledOutput($view);
})->with($unfilled->views());

it('renders owner data in a filled section', function (): void {
    $html = $unfilled = UnfilledThemeSections::for(dirname(__DIR__, 2));
    $html = $unfilled->render('proof', [
        'eyebrow' => 'Owner kicker',
        'heading' => 'Owner heading',
        'summary' => 'Owner summary',
        'items' => [['title' => 'Owner item', 'summary' => 'Owner detail']],
    ]);

    expect($html)->toContain('Owner kicker')
        ->and($html)->toContain('Owner heading')
        ->and($html)->toContain('Owner summary')
        ->and($html)->toContain('Owner item');
});

it('renders hero actions only with a label and a safe URL', function (): void {
    $html = UnfilledThemeSections::for(dirname(__DIR__, 2))->render('hero', [
        'heading' => 'Owner heading',
        'actions' => [
            ['label' => 'Linked', 'url' => '/start'],
            ['label' => 'No link'],
            ['label' => 'Unsafe', 'url' => 'javascript:alert(1)'],
        ],
    ]);

    expect(substr_count($html, 'eser-button'))->toBe(1)
        ->and($html)->toContain('href="/start"')
        ->and($html)->not->toContain('javascript:')
        ->and($html)->not->toContain('eser-eyebrow');
});

it('renders a cta button only when the owner supplies a label and a URL', function (): void {
    $unfilled = UnfilledThemeSections::for(dirname(__DIR__, 2));

    expect($unfilled->render('cta', ['heading' => 'Owner cta', 'label' => 'Join']))->not->toContain('<a')
        ->and($unfilled->render('cta', ['heading' => 'Owner cta', 'label' => 'Join', 'url' => '/join']))->toContain('href="/join"');
});

it('links the masthead brand to the supplied home URL or the site root and shows no invented text', function (): void {
    $unfilled = UnfilledThemeSections::for(dirname(__DIR__, 2));
    $branded = $unfilled->render('navigation', ['brandName' => 'Owner Review']);

    expect($branded)->toContain('Owner Review')
        ->and($branded)->toContain('href="/"')
        ->and($branded)->not->toContain('eser-masthead-edition')
        ->and($unfilled->render('navigation', ['brandName' => 'Owner Review', 'homeUrl' => '/home']))->toContain('href="/home"');
});

it('renders footer columns only from owner links with a URL', function (): void {
    $html = UnfilledThemeSections::for(dirname(__DIR__, 2))->render('footer', [
        'brandName' => 'Owner Review',
        'columns' => [['heading' => 'Read', 'links' => [['label' => 'Linked', 'url' => '/a'], ['label' => 'Unlinked']]]],
    ]);

    expect($html)->toContain('Linked')
        ->and($html)->not->toContain('Unlinked')
        ->and($html)->not->toContain('eser-footer-note');
});

it('prints a list date for people and keeps the exact date for programs', function (): void {
    $html = UnfilledThemeSections::for(dirname(__DIR__, 2))->render('content-listing', [
        'heading' => 'More from the archive',
        'items' => [
            ['title' => 'A Note on Footnotes', 'publishedAt' => '2026-06-03'],
            ['title' => 'An Undated Letter', 'publishedAt' => 'Spring'],
        ],
    ]);

    expect($html)->toMatch('~<time\s+datetime="2026-06-03"\s*>3 Jun 2026</time~')
        ->toMatch('~>Spring</time~');
});

it('gives a drop cap only to an essay summary long enough to hold it', function (string $summary, bool $hasDropCap): void {
    $html = UnfilledThemeSections::for(dirname(__DIR__, 2))->render('essay-index--marginalia', ['items' => [['title' => 'A note', 'summary' => $summary, 'image' => '/a.webp']]]);

    expect(str_contains($html, 'eser-dropcap'))->toBe($hasDropCap);
})->with([
    'one line' => ['A short note from the editors on what the Review is for.', false],
    'three lines and more' => [str_repeat('A longer note from the editors. ', 8), true],
]);
