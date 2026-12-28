<?php

declare(strict_types=1);

namespace Capell\ThemeBlog\Support\Demo;

use Capell\Core\Enums\LayoutEnum;
use Capell\Core\Enums\PageTypeEnum;
use Capell\FoundationTheme\Contracts\ProvidesThemeDemoContent;
use Capell\FoundationTheme\Support\Demo\ThemeDemoPageDefinition;

/**
 * The demo site of the Blog theme: "Offcuts", an invented quarterly of essays on craft, work and repair.
 *
 * Every link leads to a page of the demo, a part of one, or a mail address. The six pieces of the issue are real pages
 * with their full text, see BlogDemoEssays.
 *
 * @phpstan-import-type Essay from BlogDemoEssays
 */
final class BlogDemoContent implements ProvidesThemeDemoContent
{
    private const string BRAND = 'Offcuts';

    private const string EDITORS_EMAIL = 'editors@offcuts.example';

    /** Where the page's own text stands among the sections. Without it, the text follows the opening section. */
    private const string PAGE_CONTENT = 'page-content';

    /**
     * @return array<int, ThemeDemoPageDefinition>
     */
    public function definitions(string $themeKey, string $themeName, string $baseUrl): array
    {
        $essays = BlogDemoEssays::all();

        return array_map($this->toLayoutNativeDefinition(...), [
            $this->homepage($essays),
            $this->directory($essays),
            $this->article($essays[0], $essays),
            $this->contact(),
            $this->empty($essays),
            $this->notFound($essays),
            $this->subscribe(),
            ...array_map(fn (array $essay): ThemeDemoPageDefinition => $this->article($essay, $essays), array_slice($essays, 1)),
        ]);
    }

    private function toLayoutNativeDefinition(ThemeDemoPageDefinition $definition): ThemeDemoPageDefinition
    {
        $sections = [
            ['type' => 'navigation', ...$this->navigation()],
            ...$definition->sections(),
            ['type' => 'footer', ...$this->footer()],
        ];

        // The not-found page keeps the site's own text for errors, which says the same as its opening.
        if ($definition->type !== PageTypeEnum::NotFound && ! in_array(self::PAGE_CONTENT, array_column($sections, 'type'), true)) {
            array_splice($sections, 2, 0, [['type' => self::PAGE_CONTENT]]);
        }

        $widgets = [['method' => 'pageContentWidget']];
        $containerWidgets = [];

        foreach ($sections as $section) {
            $type = is_string($section['type'] ?? null) ? $section['type'] : '';

            if ($type === self::PAGE_CONTENT) {
                $containerWidgets[] = ['widget_key' => 'page-content', 'occurrence' => 1, 'meta' => ['page_content' => ['content']]];

                continue;
            }

            $key = sprintf('blog-%s-%s-1', $type, $definition->surface);
            $widgets[] = [
                'method' => 'bespokeContentWidget',
                'args' => [$key, sprintf('Blog %s (%s)', ucfirst($type), $definition->surface), "capell.widget.blog.{$type}", $section],
            ];
            $containerWidgets[] = ['widget_key' => $key, 'occurrence' => 1];
        }

        return new ThemeDemoPageDefinition(
            surface: $definition->surface,
            name: $definition->name,
            title: $definition->title,
            slug: $definition->slug,
            content: $definition->content,
            renderData: ['navigation' => $this->navigation(), 'footer' => $this->footer(), ...$definition->renderData],
            type: $definition->type,
            layout: $definition->layout,
            containers: ['main' => ['meta' => ['html_class' => 'eser-shell'], 'widgets' => $containerWidgets]],
            widgets: $widgets,
        );
    }

    /** @param  list<Essay>  $essays */
    private function homepage(array $essays): ThemeDemoPageDefinition
    {
        [$library, $glaze, $dullTool, $ledger, $kettle, $letters] = $essays;

        return new ThemeDemoPageDefinition(
            surface: 'homepage',
            name: self::BRAND . ' Home',
            title: self::BRAND . ', essays on craft, work and repair',
            slug: 'theme-blog',
            content: '<h2>Made slowly, in Sheffield</h2>'
                . '<p>Offcuts is a quarterly of essays about people who make things and people who mend them. Four of us edit it from a room above a joinery, and everything in it is written by somebody who has done the work or has spent a week beside the person who does.</p>'
                . '<p>An issue costs what it costs to print and post, and every essay is free to read here from the day it comes out. We carry no advertising. Subscribers pay for the writing.</p>'
                . '<p><a href="/theme-blog-contact">More about the magazine, and how to write for us</a></p>',
            renderData: [
                'summary' => 'A quarterly of essays on craft, work and repair, edited in Sheffield and free to read online.',
                'page_image' => 'journal/branch-1',
                'sections' => [
                    [
                        'type' => 'hero',
                        ...$this->byline($library),
                        'heading' => $library['title'],
                        'summary' => $library['summary'],
                        'url' => '/' . $library['slug'],
                        'mediaUrl' => BlogDemoEssays::picture($library['picture']),
                        'mediaAlt' => $library['pictureAlt'],
                    ],
                    [
                        'type' => 'essay-index',
                        'heading' => 'Also in issue 14',
                        'items' => [
                            $this->undated(BlogDemoEssays::item($glaze, picture: true)),
                            $this->undated(BlogDemoEssays::item($dullTool)),
                            $this->undated(BlogDemoEssays::item($ledger, summary: false)),
                            $this->undated(BlogDemoEssays::item($kettle, summary: false)),
                            $this->undated([...BlogDemoEssays::item($letters, summary: false), 'title' => 'Letters: on sharpening, and on not sharpening']),
                        ],
                    ],
                    [
                        'type' => 'quote-context',
                        'quote' => 'A sharp chisel hides your mistakes for you. A dull one hands them back, one at a time, until you stop making them.',
                        'attributionName' => 'Tobias Ferreira',
                        'attributionRole' => 'From The case for the dull tool, in issue 14',
                    ],
                    $this->topics(),
                    [
                        'type' => 'issue-contents',
                        'heading' => 'In issue 14',
                        'summary' => 'Six pieces on shared rooms and worn tools. Posted to subscribers on 2 November 2026, and free to read here, one a week, from the same day.',
                        'image' => BlogDemoEssays::picture('wheel'),
                        'imageAlt' => 'The cover of issue 14: two hands shaping a bowl on a potter\'s wheel',
                        'caption' => 'The cover of issue 14, photographed at the wheel.',
                        'items' => array_map(static fn (array $essay): array => [
                            'section' => $essay['kind'],
                            'title' => $essay['title'],
                            'author' => $essay['author'],
                            'url' => '/' . $essay['slug'],
                        ], [$library, $dullTool, $glaze, $ledger, $kettle, $letters]),
                    ],
                    [
                        'type' => 'author-profiles',
                        'heading' => 'Writers in this issue',
                        'items' => array_map(
                            static fn (string $name): array => ['title' => $name, 'summary' => BlogDemoEssays::WRITERS[$name]],
                            ['Imogen Rask', 'Kofi Adeyemi', 'Tobias Ferreira', 'Hana Whitlow'],
                        ),
                    ],
                    ['type' => self::PAGE_CONTENT],
                    $this->subscribeLine(),
                ],
            ],
            type: PageTypeEnum::Home,
            layout: LayoutEnum::Home,
        );
    }

    /** @param  list<Essay>  $essays */
    private function directory(array $essays): ThemeDemoPageDefinition
    {
        return new ThemeDemoPageDefinition(
            surface: 'directory',
            name: self::BRAND . ' Essays',
            title: 'Essays',
            slug: 'theme-blog-directory',
            content: '',
            renderData: [
                'summary' => 'Every piece in the current issue, newest first, and the issues before it.',
                'sections' => [
                    $this->pageHead('Essays', 'Every piece in the current issue, newest first, and the issues before it.'),
                    [
                        'type' => 'content-listing',
                        'heading' => 'Issue 14, winter 2026',
                        'items' => array_map(static fn (array $essay): array => [...BlogDemoEssays::item($essay, picture: true), 'topic' => $essay['topic']], array_reverse($essays)),
                    ],
                    [
                        'type' => 'issue-archive',
                        'heading' => 'Earlier issues',
                        'summary' => 'Back issues are kept in print. Write to us for a copy.',
                        'items' => [
                            ['title' => 'Issue 13, autumn 2026: Weather', 'summary' => 'Thatchers, sailmakers and a lighthouse painter on work that waits for a dry day.'],
                            ['title' => 'Issue 12, summer 2026: Hands', 'summary' => 'What typists, bakers and bell-ringers know that they cannot write down.'],
                            ['title' => 'Issue 11, spring 2026: Borrowed', 'summary' => 'Tool libraries, shared allotments and a village with one good ladder.'],
                            ['title' => 'Issue 10, winter 2025: Second lives', 'summary' => 'Buildings, boats and coats that are on at least their third owner.'],
                        ],
                    ],
                    $this->subscribeLine(),
                ],
            ],
            layout: LayoutEnum::Results,
        );
    }

    /**
     * @param  Essay  $essay
     * @param  list<Essay>  $essays
     */
    private function article(array $essay, array $essays): ThemeDemoPageDefinition
    {
        $others = array_values(array_filter($essays, static fn (array $other): bool => $other['slug'] !== $essay['slug']));
        $writer = BlogDemoEssays::WRITERS[$essay['author']] ?? null;

        return new ThemeDemoPageDefinition(
            surface: $essay['surface'],
            name: self::BRAND . ' ' . $essay['title'],
            title: $essay['title'],
            slug: $essay['slug'],
            content: BlogDemoEssays::html($essay),
            renderData: [
                'summary' => $essay['summary'],
                'page_image' => 'journal/' . $essay['picture'] . '-1',
                'sections' => [
                    [
                        'type' => 'hero',
                        'variant' => 'article',
                        'trail' => [['label' => 'Essays', 'url' => '/theme-blog-directory']],
                        ...$this->byline($essay),
                        // The article counts its own words.
                        'readingMinutes' => null,
                        'publishedAt' => $essay['date'],
                        'issue' => 'Issue 14',
                        'heading' => $essay['title'],
                        'summary' => $essay['summary'],
                        'mediaAlt' => $essay['pictureAlt'],
                        'caption' => $essay['caption'],
                    ],
                    [
                        'type' => 'scroll-position-menu',
                        'variant' => 'left-rail',
                        'heading' => 'In this piece',
                        'items' => array_map(static fn (string $anchor, string $label): array => ['anchor' => $anchor, 'label' => $label], array_keys($essay['parts']), $essay['parts']),
                    ],
                    ['type' => self::PAGE_CONTENT],
                    ...($writer === null ? [] : [[
                        'type' => 'author-profiles',
                        'items' => [['title' => $essay['author'], 'summary' => $writer]],
                    ]]),
                    [
                        'type' => 'content-listing',
                        'variant' => 'grid',
                        'heading' => 'More from issue 14',
                        'items' => array_map(static fn (array $other): array => BlogDemoEssays::item($other, summary: false, picture: true), array_slice($others, 0, 3)),
                    ],
                    $this->subscribeLine(),
                ],
            ],
        );
    }

    private function contact(): ThemeDemoPageDefinition
    {
        $email = self::EDITORS_EMAIL;

        return new ThemeDemoPageDefinition(
            surface: 'contact',
            name: self::BRAND . ' About and contact',
            title: 'About and contact',
            slug: 'theme-blog-contact',
            content: <<<HTML
                <h2>Write to the editors</h2>
                <p>Email <a href="mailto:{$email}">{$email}</a>, or send a letter to Offcuts Press, The Joinery, 14 Example Row, Sheffield. A person opens all of it, and you will hear back within a week.</p>
                <h2>Write for us</h2>
                <p>We want essays of up to 3,000 words by people who do the work they are writing about. Send a paragraph that says what you do and what you noticed. Please do not send a finished piece first.</p>
                <p>Every writer is paid, on acceptance, at the same rate.</p>
                HTML,
            renderData: [
                'summary' => 'Who makes Offcuts, how to reach us, and how to write for the magazine.',
                'page_image' => 'journal/desk-1',
                'sections' => [
                    $this->pageHead('About and contact', 'Four people edit Offcuts from a room above a joinery in Sheffield. Here is how to reach us, and how to write for the magazine.'),
                    [
                        'type' => 'editorial-statement',
                        'heading' => 'How we work',
                        'items' => [
                            ['title' => 'Four issues a year', 'summary' => 'Posted in February, May, August and November. The gaps are where the editing happens.'],
                            ['title' => 'One week beside the work', 'summary' => 'Our reporters stay for a week. A day is long enough to be shown things and too short to see any.'],
                            ['title' => 'Free to read, paid to write', 'summary' => 'Every essay is open here from the day it comes out. Subscriptions pay the writers.'],
                        ],
                    ],
                    $this->subscribeLine(),
                ],
            ],
        );
    }

    /** @param  list<Essay>  $essays */
    private function empty(array $essays): ThemeDemoPageDefinition
    {
        return new ThemeDemoPageDefinition(
            surface: 'empty',
            name: self::BRAND . ' Nothing here yet',
            title: 'Nothing on this topic yet',
            slug: 'theme-blog-empty',
            content: '',
            renderData: [
                'summary' => 'No essays on this topic have been published yet.',
                'sections' => [
                    [
                        ...$this->pageHead('Nothing on this topic yet', 'We have not published an essay on this one. These are the newest pieces we have.'),
                        'actions' => [
                            ['label' => 'See all essays', 'url' => '/theme-blog-directory', 'style' => 'primary'],
                            ['label' => 'Suggest a topic', 'url' => 'mailto:' . self::EDITORS_EMAIL, 'style' => 'secondary'],
                        ],
                    ],
                    $this->newest($essays),
                ],
            ],
        );
    }

    /** @param  list<Essay>  $essays */
    private function notFound(array $essays): ThemeDemoPageDefinition
    {
        return new ThemeDemoPageDefinition(
            surface: 'not-found',
            name: self::BRAND . ' 404',
            title: 'We cannot find that page',
            slug: 'theme-blog-404',
            content: '',
            renderData: [
                'summary' => 'The page has moved or the link has a mistake in it.',
                'sections' => [
                    [
                        ...$this->pageHead('We cannot find that page', 'It has moved, or the link has a mistake in it. The essays are all still here.'),
                        'actions' => [
                            ['label' => 'Go to the front page', 'url' => '/theme-blog', 'style' => 'primary'],
                            ['label' => 'See all essays', 'url' => '/theme-blog-directory', 'style' => 'secondary'],
                        ],
                    ],
                    $this->newest($essays),
                ],
            ],
            type: PageTypeEnum::NotFound,
            layout: LayoutEnum::System,
        );
    }

    private function subscribe(): ThemeDemoPageDefinition
    {
        return new ThemeDemoPageDefinition(
            surface: 'cta',
            name: self::BRAND . ' Subscribe',
            title: 'Subscribe',
            slug: 'theme-blog-cta',
            content: '<h2>What arrives</h2>'
                . '<p>A 96-page issue, four times a year, printed on uncoated paper that takes a pencil. It comes in a card envelope, flat, with your name written by hand because there are not so many of you that we cannot.</p>'
                . '<p>Between issues you get each essay by email on the day it comes out. That part is free, and you can stop it from any email.</p>',
            renderData: [
                'summary' => 'Four issues a year by post, and each essay by email on the day it comes out.',
                'page_image' => 'journal/wheel-1',
                'sections' => [
                    $this->pageHead('Subscribe', 'Four issues a year by post, and each essay by email on the day it comes out.'),
                    [
                        ...$this->subscribeLine(),
                        'heading' => 'Start with the emails, add the paper when you like',
                        'items' => [
                            ['title' => 'By email, free', 'summary' => 'Each essay on the day it comes out, and nothing else.'],
                            ['title' => 'By post, £36 a year', 'summary' => 'Four printed issues, sent anywhere in the United Kingdom, and the emails.'],
                            ['title' => 'As a gift, £36', 'summary' => 'A year of issues for somebody else, with a card from you in the first one.'],
                        ],
                    ],
                    [
                        'type' => 'cta',
                        'heading' => 'Paying by post, or for a library',
                        'summary' => 'Write to us and we will send an invoice with the next issue.',
                        'actions' => [['label' => 'Email the editors', 'url' => 'mailto:' . self::EDITORS_EMAIL, 'style' => 'secondary']],
                    ],
                ],
            ],
        );
    }

    /** @return array<string, mixed> */
    private function pageHead(string $heading, string $summary): array
    {
        return [
            'type' => 'hero',
            'variant' => 'page',
            'trail' => [['label' => 'Front page', 'url' => '/theme-blog']],
            'heading' => $heading,
            'summary' => $summary,
        ];
    }

    /**
     * @param  Essay  $essay
     * @return array<string, mixed>
     */
    private function byline(array $essay): array
    {
        return [
            ...($essay['author'] === 'Readers' ? ['byline' => 'From readers'] : ['author' => $essay['author']]),
            'readingMinutes' => BlogDemoEssays::item($essay)['readingMinutes'],
            'topic' => $essay['topic'],
            'topicUrl' => '/theme-blog#features',
        ];
    }

    /**
     * The front page says who wrote a piece and how long it is; the list of essays gives its date.
     *
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    private function undated(array $item): array
    {
        unset($item['publishedAt']);

        return $item;
    }

    /** @return array<string, mixed> */
    private function topics(): array
    {
        $topics = [
            'Workshops' => 'Rooms where things are made, and how they are laid out.',
            'Materials' => 'Clay, oak, paper, wool, and what each will and will not do.',
            'Libraries' => 'Shared rooms for reading, borrowing and quiet work.',
            'Repair' => 'Mending, patching and the people who still do it for a living.',
            'Tools' => 'Hand tools, their upkeep, and the habits they teach.',
            'Apprenticeship' => 'How a trade is passed from one pair of hands to the next.',
        ];

        return [
            'type' => 'features',
            'heading' => 'Topics',
            'summary' => 'Every essay since issue 1 is filed under one of six subjects.',
            'items' => array_map(
                static fn (string $title, string $summary): array => ['title' => $title, 'summary' => $summary],
                array_keys($topics),
                $topics,
            ),
        ];
    }

    /**
     * @param  list<Essay>  $essays
     * @return array<string, mixed>
     */
    private function newest(array $essays): array
    {
        return [
            'type' => 'content-listing',
            'variant' => 'grid',
            'heading' => 'Newest essays',
            'items' => array_map(
                static fn (array $essay): array => BlogDemoEssays::item($essay, summary: false, picture: true),
                array_slice(array_reverse($essays), 1, 3),
            ),
        ];
    }

    /** @return array<string, mixed> */
    private function subscribeLine(): array
    {
        return [
            'type' => 'subscription-panel',
            'heading' => 'Four issues a year by post, and each essay by email on the day it comes out.',
        ];
    }

    /** @return array<string, mixed> */
    private function navigation(): array
    {
        return [
            'brandName' => self::BRAND,
            'edition' => 'Essays on craft, work and repair',
            'homeUrl' => '/theme-blog',
            'items' => [
                ['label' => 'Essays', 'url' => '/theme-blog-directory'],
                ['label' => 'Issues', 'url' => '/theme-blog-directory#issue-archive'],
                ['label' => 'Topics', 'url' => '/theme-blog#features'],
                ['label' => 'Writers', 'url' => '/theme-blog#author-profiles'],
                ['label' => 'About', 'url' => '/theme-blog-contact'],
            ],
            'ctaLabel' => 'Subscribe',
            'ctaUrl' => '/theme-blog-cta',
        ];
    }

    /** @return array<string, mixed> */
    private function footer(): array
    {
        return [
            'brandName' => self::BRAND,
            'homeUrl' => '/theme-blog',
            'summary' => 'A quarterly of essays on craft, work and repair. Edited in Sheffield and posted to readers in February, May, August and November.',
            'columns' => [
                [
                    'heading' => 'Read',
                    'links' => [
                        ['label' => 'Essays', 'url' => '/theme-blog-directory'],
                        ['label' => 'Issues', 'url' => '/theme-blog-directory#issue-archive'],
                        ['label' => 'Topics', 'url' => '/theme-blog#features'],
                        ['label' => 'Writers', 'url' => '/theme-blog#author-profiles'],
                    ],
                ],
                [
                    'heading' => 'About',
                    'links' => [
                        ['label' => 'Who we are', 'url' => '/theme-blog-contact#editorial-statement'],
                        ['label' => 'Write for us', 'url' => '/theme-blog-contact'],
                        ['label' => 'Email the editors', 'url' => 'mailto:' . self::EDITORS_EMAIL],
                    ],
                ],
                [
                    'heading' => 'Subscribers',
                    'links' => [
                        ['label' => 'Subscribe', 'url' => '/theme-blog-cta'],
                        ['label' => 'Give a subscription', 'url' => '/theme-blog-cta#subscription-panel'],
                        ['label' => 'Change your address', 'url' => 'mailto:' . self::EDITORS_EMAIL],
                    ],
                ],
            ],
            'legal' => '© 2026 Offcuts Press. The magazine, its writers and its readers are invented for this demo.',
        ];
    }
}
