<?php

declare(strict_types=1);

use Capell\Tests\Support\UnfilledThemeSections;

/*
 * A section an owner places but does not fill must not publish invented demo
 * content or link to demo pages. Demo content lives only in the demo seed.
 */
$unfilled = UnfilledThemeSections::for(dirname(__DIR__, 2));

it('publishes nothing for a content section placed without content', function (string $view) use ($unfilled): void {
    expect($unfilled->published($view))->toBe(['text' => '', 'links' => [], 'media' => 0, 'controls' => 0]);
})->with($unfilled->contentViews());

it('publishes no placeholder or demo-page link, and no functional-section link or media, when unfilled', function (string $view) use ($unfilled): void {
    expect($unfilled->violations($view))->toBe([]);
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
